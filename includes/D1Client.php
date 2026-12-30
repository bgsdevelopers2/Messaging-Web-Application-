<?php
/**
 * Cloudflare D1 REST API (/query) Client.
 * Supports parameterized `?` bindings, atomic batch() execution,
 * cURL transport with TLS file_get_contents stream fallback, and ping().
 */

require_once __DIR__ . '/env.php';

class D1Client
{
    private string $accountId;
    private string $apiToken;
    private string $databaseId;
    private string $endpoint;
    private int $timeout;
    private ?string $lastError = null;

    public function __construct(
        ?string $accountId = null,
        ?string $apiToken = null,
        ?string $databaseId = null,
        int $timeout = 20
    ) {
        $this->accountId = (string)($accountId ?? env_get(['CLOUDFLARE_ACCOUNT_ID', 'CF_ACCOUNT_ID'], ''));
        $this->apiToken = (string)($apiToken ?? env_get(['CLOUDFLARE_API_TOKEN', 'CF_API_TOKEN'], ''));
        $this->databaseId = (string)($databaseId ?? env_get(['CLOUDFLARE_D1_DATABASE_ID', 'CF_D1_DATABASE_ID'], ''));
        $this->timeout = $timeout;

        if ($this->accountId === '' || $this->apiToken === '' || $this->databaseId === '') {
            throw new RuntimeException('Cloudflare D1 credentials are not configured.');
        }

        $this->endpoint = sprintf(
            'https://api.cloudflare.com/client/v4/accounts/%s/d1/database/%s/query',
            rawurlencode($this->accountId),
            rawurlencode($this->databaseId)
        );
    }

    public function getLastError(): ?string
    {
        return $this->lastError;
    }

    /**
     * Execute a single parameterized SQL statement against Cloudflare D1.
     *
     * @return array{results: array, meta: array, success: bool}
     */
    public function query(string $sql, array $params = []): array
    {
        $payload = ['sql' => $sql];
        if (!empty($params)) {
            $payload['params'] = $this->normalizeParams($params);
        }

        $decoded = $this->postJson($payload);
        $first = $decoded['result'][0] ?? [];

        return [
            'results' => $first['results'] ?? [],
            'meta' => $first['meta'] ?? [],
            'success' => (bool)($first['success'] ?? $decoded['success'] ?? false),
        ];
    }

    /**
     * Execute multiple parameterized statements atomically in a single D1 batch request.
     *
     * @param array<int, array{sql: string, params?: array}> $statements
     * @return array<int, array{results: array, meta: array, success: bool}>
     */
    public function batch(array $statements): array
    {
        if (empty($statements)) {
            return [];
        }

        $batchPayload = [];
        foreach ($statements as $stmt) {
            $item = ['sql' => (string)$stmt['sql']];
            if (!empty($stmt['params'])) {
                $item['params'] = $this->normalizeParams($stmt['params']);
            }
            $batchPayload[] = $item;
        }

        $decoded = $this->postJson(['batch' => $batchPayload]);
        $results = [];
        foreach (($decoded['result'] ?? []) as $entry) {
            $results[] = [
                'results' => $entry['results'] ?? [],
                'meta' => $entry['meta'] ?? [],
                'success' => (bool)($entry['success'] ?? false),
            ];
        }

        return $results;
    }

    /**
     * Health check against the live D1 database.
     */
    public function ping(): bool
    {
        try {
            $res = $this->query('SELECT 1 AS ok');
            return !empty($res['success']) && isset($res['results'][0]['ok']) && (int)$res['results'][0]['ok'] === 1;
        } catch (Throwable $e) {
            $this->lastError = $e->getMessage();
            return false;
        }
    }

    private function normalizeParams(array $params): array
    {
        $normalized = [];
        foreach (array_values($params) as $val) {
            if (is_bool($val)) {
                $normalized[] = $val ? 1 : 0;
            } elseif (is_int($val) || is_float($val) || is_null($val)) {
                $normalized[] = $val;
            } else {
                $normalized[] = (string)$val;
            }
        }
        return $normalized;
    }

    private function postJson(array $payload): array
    {
        $this->lastError = null;
        $body = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($body === false) {
            throw new RuntimeException('Failed to encode D1 JSON payload: ' . json_last_error_msg());
        }

        if (extension_loaded('curl')) {
            [$statusCode, $responseBody, $transportError] = $this->sendWithCurl($body);
        } else {
            [$statusCode, $responseBody, $transportError] = $this->sendWithStream($body);
        }

        if ($transportError !== null) {
            $this->lastError = $transportError;
            throw new RuntimeException('D1 transport error: ' . $transportError);
        }

        $decoded = json_decode($responseBody, true);
        if (!is_array($decoded)) {
            $this->lastError = "Invalid JSON response from D1 (HTTP {$statusCode})";
            throw new RuntimeException($this->lastError);
        }

        if ($statusCode >= 400 || empty($decoded['success'])) {
            $msg = $this->extractApiError($decoded, $statusCode);
            $this->lastError = $msg;
            throw new RuntimeException($msg);
        }

        return $decoded;
    }

    private function sendWithCurl(string $body): array
    {
        $ch = curl_init($this->endpoint);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $this->apiToken,
                'Content-Type: application/json',
            ],
            CURLOPT_POSTFIELDS => $body,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
        ]);

        $responseBody = curl_exec($ch);
        $statusCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_errno($ch) ? curl_error($ch) : null;
        curl_close($ch);

        if ($responseBody === false) {
            return [$statusCode, '', $curlError ?: 'Unknown cURL failure'];
        }

        return [$statusCode, (string)$responseBody, null];
    }

    private function sendWithStream(string $body): array
    {
        $context = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => "Authorization: Bearer {$this->apiToken}\r\n"
                          . "Content-Type: application/json\r\n"
                          . "Content-Length: " . strlen($body) . "\r\n",
                'content' => $body,
                'timeout' => $this->timeout,
                'ignore_errors' => true,
            ],
            'ssl' => [
                'verify_peer' => true,
                'verify_peer_name' => true,
            ],
        ]);

        $errMsg = null;
        set_error_handler(static function ($severity, $message) use (&$errMsg) {
            $errMsg = $message;
            return true;
        });
        $responseBody = file_get_contents($this->endpoint, false, $context);
        restore_error_handler();

        $statusCode = 0;
        if (isset($http_response_header) && is_array($http_response_header)) {
            foreach ($http_response_header as $hdr) {
                if (preg_match('#^HTTP/\S+\s+(\d{3})#i', $hdr, $m)) {
                    $statusCode = (int)$m[1];
                }
            }
        }

        if ($responseBody === false) {
            return [$statusCode, '', $errMsg ?: 'TLS stream request failed'];
        }

        return [$statusCode, (string)$responseBody, null];
    }

    private function extractApiError(array $decoded, int $statusCode): string
    {
        if (!empty($decoded['errors']) && is_array($decoded['errors'])) {
            $parts = [];
            foreach ($decoded['errors'] as $err) {
                $parts[] = ($err['code'] ?? '') . ': ' . ($err['message'] ?? json_encode($err));
            }
            return 'Cloudflare D1 error (' . $statusCode . '): ' . implode('; ', $parts);
        }
        return 'Cloudflare D1 request failed with HTTP ' . $statusCode;
    }
}
