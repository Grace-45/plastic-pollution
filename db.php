<?php
declare(strict_types=1);

/**
 * Database bootstrap for root-level scripts.
 * Delegates to includes/config/config.php for all credentials.
 *
 * INFINITYFREE SETUP:
 *   Edit includes/config/config.php and fill in your
 *   DB_HOST, DB_NAME, DB_USER, DB_PASS from the InfinityFree cPanel.
 */

require_once __DIR__ . '/includes/config/config.php';

// ── PDO connection singleton ──────────────────────────────────────
if (!function_exists('db')) {
    function db(): PDO
    {
        static $pdo = null;
        if ($pdo instanceof PDO) {
            return $pdo;
        }
        try {
            $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            if (str_contains($_SERVER['REQUEST_URI'] ?? '', 'api.php')) {
                json_response(['ok' => false, 'message' => 'Database connection failed'], 500);
            }
            die('Database connection failed. Check includes/config/config.php credentials.');
        }
        return $pdo;
    }
}

// ── Helpers ───────────────────────────────────────────────────────
if (!function_exists('json_response')) {
    function json_response(array $payload, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload);
        exit;
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
}

if (!function_exists('verify_csrf')) {
    function verify_csrf(?string $token): bool
    {
        return isset($_SESSION['csrf_token'])
            && is_string($token)
            && hash_equals($_SESSION['csrf_token'], $token);
    }
}

if (!function_exists('require_post')) {
    function require_post(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            json_response(['ok' => false, 'message' => 'Method not allowed'], 405);
        }
    }
}

if (!function_exists('h')) {
    function h(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}
