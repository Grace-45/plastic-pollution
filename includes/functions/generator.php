<?php
declare(strict_types=1);

/**
 * Generates a unique visitor/registration ID.
 */
if (!function_exists('generate_visitor_id')) {
    function generate_visitor_id(PDO $pdo): string
    {
        do {
            $candidate = 'PU' . random_int(100000, 999999);
            if (!preg_match('/^PU\d{6}$/', $candidate)) {
                continue;
            }
            $stmt = $pdo->prepare('SELECT COUNT(*) FROM users WHERE unique_reg_number = ?');
            $stmt->execute([$candidate]);
            $exists = (int) $stmt->fetchColumn() > 0;
        } while ($exists);
        return $candidate;
    }
}
