<?php
/**
 * Application Configuration
 * ─────────────────────────────────────────────────────────────────
 *  Supports environment variables (highly recommended for Render)
 *  Falls back to local XAMPP configuration if not defined.
 * ─────────────────────────────────────────────────────────────────
 */

// ── DATABASE CONFIGURATION ────────────────────────────────────────
// Reads from Render environment variables first, falls back to XAMPP local
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_NAME', getenv('DB_NAME') ?: 'plasticpollutions_db');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');
define('DB_PORT', getenv('DB_PORT') ?: '3306');

// ── SITE URL ──────────────────────────────────────────────────────
// Auto-detect based on current host (works perfectly on Render & local)
if (isset($_SERVER['HTTP_HOST'])) {
    $protocol  = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
    $docRoot   = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']);
    $currentDir = str_replace('\\', '/', dirname(__DIR__, 2));

    $subFolder = '';
    if (stripos($currentDir, $docRoot) === 0) {
        $subFolder = substr($currentDir, strlen($docRoot));
    }
    $subFolder = rtrim($subFolder, '/');
    define('SITE_URL', $protocol . $_SERVER['HTTP_HOST'] . $subFolder);
} else {
    define('SITE_URL', 'http://localhost:8080/plastic');
}

// ── SECURITY ──────────────────────────────────────────────────────
define('LOCKOUT_MINUTES', 3);
define('MAX_ATTEMPTS',    3);
