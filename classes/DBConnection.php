<?php
if (!defined('base_app')) {
    require_once dirname(__DIR__) . '/initialize.php';
}
require_once base_app . 'includes/D1Client.php';

class D1Result
{
    private array $rows;
    private int $cursor = 0;
    public int $num_rows;

    public function __construct(array $rows = [])
    {
        $this->rows = array_values($rows);
        $this->num_rows = count($this->rows);
    }

    public function fetch_assoc(): ?array
    {
        if (!isset($this->rows[$this->cursor])) {
            return null;
        }
        return $this->rows[$this->cursor++];
    }

    public function fetch_array(): ?array
    {
        $assoc = $this->fetch_assoc();
        if ($assoc === null) {
            return null;
        }
        return array_merge(array_values($assoc), $assoc);
    }

    public function fetch_all(): array
    {
        return $this->rows;
    }

    public function data_seek(int $offset = 0): bool
    {
        if ($offset < 0 || $offset > $this->num_rows) {
            return false;
        }
        $this->cursor = $offset;
        return true;
    }
}

class D1ConnectionAdapter
{
    private D1Client $client;
    public int $insert_id = 0;
    public int $affected_rows = 0;
    public string $error = '';

    public function __construct(?D1Client $client = null)
    {
        $this->client = $client ?? new D1Client();
    }

    public function client(): D1Client
    {
        return $this->client;
    }

    /**
     * Execute a SQL query (optionally with positional ? bindings).
     *
     * @return D1Result|bool
     */
    public function query(string $sql, array $params = [])
    {
        $this->error = '';
        $this->insert_id = 0;
        $this->affected_rows = 0;

        try {
            $res = $this->client->query($sql, $params);
            $meta = $res['meta'] ?? [];
            $this->insert_id = (int)($meta['last_row_id'] ?? 0);
            $this->affected_rows = (int)($meta['changes'] ?? 0);

            $trimmed = ltrim($sql);
            if (preg_match('/^(SELECT|PRAGMA|WITH|EXPLAIN)\b/i', $trimmed)) {
                return new D1Result($res['results'] ?? []);
            }
            return true;
        } catch (Throwable $e) {
            $this->error = $e->getMessage();
            error_log('[D1 Error] ' . $this->error);
            return false;
        }
    }

    /**
     * Execute a parameterized SQL statement and return D1Result|bool.
     */
    public function prepared(string $sql, array $params = [])
    {
        return $this->query($sql, $params);
    }

    /**
     * Execute multiple SQL statements atomically via D1 batch API.
     *
     * @param array<int, array{sql: string, params?: array}> $statements
     * @return array|false
     */
    public function batch(array $statements)
    {
        $this->error = '';
        try {
            return $this->client->batch($statements);
        } catch (Throwable $e) {
            $this->error = $e->getMessage();
            error_log('[D1 Batch Error] ' . $this->error);
            return false;
        }
    }

    public function ping(): bool
    {
        return $this->client->ping();
    }

    public function real_escape_string($value): string
    {
        return str_replace(["\\", "\0", "\n", "\r", "'", '"', "\x1a"], ["\\\\", "\\0", "\\n", "\\r", "''", '\"', "\\Z"], (string)$value);
    }

    public function close(): bool
    {
        return true;
    }
}

class DBConnection
{
    public D1ConnectionAdapter $conn;
    private static ?D1ConnectionAdapter $sharedConn = null;

    public function __construct()
    {
        if (self::$sharedConn === null) {
            self::$sharedConn = new D1ConnectionAdapter();
        }
        $this->conn = self::$sharedConn;
    }

    public function __destruct()
    {
        // Shared stateless HTTP client; no persistent socket to close.
    }
}
