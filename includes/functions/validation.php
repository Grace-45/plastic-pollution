<?php
declare(strict_types=1);

/**
 * Validates if a string is a valid email address.
 */
if (!function_exists('validate_email')) {
    function validate_email(string $email): bool
    {
        return (bool) filter_var($email, FILTER_VALIDATE_EMAIL);
    }
}

/**
 * HTML encoding helper to prevent XSS
 */
if (!function_exists('h')) {
    function h(string $v): string { 
        return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); 
    }
}
