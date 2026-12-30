<?php
/**
 * Environment variable loader.
 * Loads key=value pairs from .env without overwriting existing system/Render env vars.
 * Supports both CLOUDFLARE_* and CF_* variable names.
 */

if (!function_exists('load_env_file')) {
    function load_env_file(string $path): void
    {
        if (!is_file($path)) {
            return;
        }

        $lines = @file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return;
        }

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || str_starts_with($trimmed, '#')) {
                continue;
            }

            if (str_starts_with($trimmed, 'export ')) {
                $trimmed = trim(substr($trimmed, 7));
            }

            $eqPos = strpos($trimmed, '=');
            if ($eqPos === false) {
                continue;
            }

            $name = trim(substr($trimmed, 0, $eqPos));
            $value = trim(substr($trimmed, $eqPos + 1));

            if ($name === '') {
                continue;
            }

            // Strip matching single or double quotes
            $len = strlen($value);
            if ($len >= 2) {
                $first = $value[0];
                $last = $value[$len - 1];
                if (($first === '"' && $last === '"') || ($first === "'" && $last === "'")) {
                    $value = substr($value, 1, -1);
                }
            }

            // Never overwrite existing environment variables (e.g. Render / Docker env)
            $existing = getenv($name);
            if ($existing !== false && $existing !== '') {
                continue;
            }
            if (isset($_ENV[$name]) && $_ENV[$name] !== '') {
                continue;
            }
            if (isset($_SERVER[$name]) && $_SERVER[$name] !== '') {
                continue;
            }

            putenv($name . '=' . $value);
            $_ENV[$name] = $value;
            $_SERVER[$name] = $value;
        }
    }
}

if (!function_exists('env_get')) {
    /**
     * Retrieve the first non-empty environment value from a list of candidate keys.
     *
     * @param string|array $keys
     * @param mixed $default
     * @return mixed
     */
    function env_get($keys, $default = null)
    {
        $candidates = is_array($keys) ? $keys : [$keys];
        foreach ($candidates as $key) {
            $val = getenv($key);
            if ($val !== false && $val !== '') {
                return $val;
            }
            if (isset($_ENV[$key]) && $_ENV[$key] !== '') {
                return $_ENV[$key];
            }
            if (isset($_SERVER[$key]) && $_SERVER[$key] !== '') {
                return $_SERVER[$key];
            }
        }
        return $default;
    }
}

load_env_file(dirname(__DIR__) . '/.env');
