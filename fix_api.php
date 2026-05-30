<?php
$content = file_get_contents('api.php');

// Fix the message_id bug
$content = str_replace('SELECT message_id as id, first_name, last_name, email, puid, password_hash, failed_attempts, lock_until, is_admin', 'SELECT user_id, first_name, last_name, email, unique_reg_number, password_hash, failed_attempts, lockout_time, role', $content);
$content = str_replace('SELECT message_id as id, amount, created_at FROM donations', 'SELECT donation_id as id, amount, donation_date as created_at FROM donations', $content);

// Fix the WHERE post_id = ? bug in users table
$content = str_replace('UPDATE users SET failed_attempts = 0, lockout_time = ? WHERE post_id = ?', 'UPDATE users SET failed_attempts = 0, lockout_time = ? WHERE user_id = ?', $content);
$content = str_replace('UPDATE users SET failed_attempts = ? WHERE post_id = ?', 'UPDATE users SET failed_attempts = ? WHERE user_id = ?', $content);
$content = str_replace('UPDATE users SET failed_attempts = 0, lock_until = NULL WHERE post_id = ?', 'UPDATE users SET failed_attempts = 0, lockout_time = NULL WHERE user_id = ?', $content);
$content = str_replace('SELECT first_name, last_name, email FROM users WHERE post_id = ?', 'SELECT first_name, last_name, email FROM users WHERE user_id = ?', $content);
$content = str_replace('UPDATE users SET first_name = ?, last_name = ?, email = ? WHERE post_id = ?', 'UPDATE users SET first_name = ?, last_name = ?, email = ? WHERE user_id = ?', $content);
$content = str_replace('SELECT password_hash FROM users WHERE post_id = ?', 'SELECT password_hash FROM users WHERE user_id = ?', $content);
$content = str_replace('UPDATE users SET password_hash = ? WHERE post_id = ?', 'UPDATE users SET password_hash = ? WHERE user_id = ?', $content);
$content = str_replace('DELETE FROM users WHERE post_id = ?', 'DELETE FROM users WHERE user_id = ?', $content);
$content = str_replace('UPDATE users SET role = ? WHERE post_id = ?', 'UPDATE users SET role = ? WHERE user_id = ?', $content);

// Fix puid and is_admin in login
$content = str_replace("\$_SESSION['puid']       = \$user['puid'];", "\$_SESSION['puid']       = \$user['unique_reg_number'];", $content);
$content = str_replace("\$_SESSION['is_admin']   = (bool) \$user['is_admin'];", "\$_SESSION['is_admin']   = (\$user['role'] === 'admin');", $content);
$content = str_replace("'puid' => \$_SESSION['puid'],", "'unique_reg_number' => \$_SESSION['puid'],", $content);

// Inject Login attempts logging
$content = str_replace(
    "\$upd->execute([\$lockUntil, \$user['user_id']]);", 
    "\$upd->execute([\$lockUntil, \$user['user_id']]);
            \$log = \$pdo->prepare('INSERT INTO login_attempts (ip_address, email, was_successful) VALUES (?, ?, 0)');
            \$log->execute([\$_SERVER['REMOTE_ADDR'] ?? '127.0.0.1', \$email]);", 
    $content
);
$content = str_replace(
    "\$upd->execute([\$attempts, \$user['user_id']]);", 
    "\$upd->execute([\$attempts, \$user['user_id']]);
        \$log = \$pdo->prepare('INSERT INTO login_attempts (ip_address, email, was_successful) VALUES (?, ?, 0)');
        \$log->execute([\$_SERVER['REMOTE_ADDR'] ?? '127.0.0.1', \$email]);", 
    $content
);
$content = str_replace(
    "\$_SESSION['user_id']   = (int) \$user['user_id'];", 
    "\$_SESSION['user_id']   = (int) \$user['user_id'];
    \$log = \$pdo->prepare('INSERT INTO login_attempts (ip_address, email, was_successful) VALUES (?, ?, 1)');
    \$log->execute([\$_SERVER['REMOTE_ADDR'] ?? '127.0.0.1', \$email]);", 
    $content
);

file_put_contents('api.php', $content);
echo "Fixes applied.";
