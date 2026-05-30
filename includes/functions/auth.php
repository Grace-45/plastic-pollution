<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!function_exists('current_user_id')) {
    function current_user_id(): ?int
    {
        return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
    }
}

if (!function_exists('require_auth')) {
    function require_auth(): int
    {
        $uid = current_user_id();
        if (!$uid) {
            if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
                http_response_code(401);
                echo json_encode(['ok' => false, 'message' => 'Unauthorized']);
                exit;
            }
            header('Location: ' . SITE_URL . '/index.php');
            exit;
        }
        return $uid;
    }
}

if (!function_exists('require_admin')) {
    function require_admin(): int
    {
        $uid = require_auth();
        if (empty($_SESSION['is_admin'])) {
            if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
                http_response_code(403);
                echo json_encode(['ok' => false, 'message' => 'Forbidden']);
                exit;
            }
            header('Location: ' . SITE_URL . '/index.php');
            exit;
        }
        return $uid;
    }
}

if (!function_exists('json_response')) {
    function json_response(array $data, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data);
        exit;
    }
}

if (!function_exists('require_post')) {
    function require_post() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            json_response(['ok' => false, 'message' => 'Method not allowed'], 405);
        }
    }
}
