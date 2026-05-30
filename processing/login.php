<?php
require_once __DIR__ . '/../includes/config/database.php';
require_once __DIR__ . '/../includes/functions/auth.php';
require_once __DIR__ . '/../includes/functions/validation.php';

require_post();
$input = json_decode(file_get_contents('php://input') ?: '[]', true);
if (!is_array($input)) $input = [];

if (!verify_csrf($input['csrf'] ?? null)) {
    json_response(['ok' => false, 'message' => 'Invalid CSRF token'], 419);
}

$email = strtolower(trim((string) ($input['email'] ?? '')));
$password = (string) ($input['password'] ?? '');
if (!validate_email($email) || $password === '') {
    json_response(['ok' => false, 'message' => 'Invalid credentials'], 422);
}

$pdo = db();
$stmt = $pdo->prepare(
    'SELECT user_id, first_name, last_name, email, unique_reg_number, password_hash, failed_attempts, lockout_time, role FROM users WHERE email = ? LIMIT 1'
);
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user) {
    json_response(['ok' => false, 'message' => 'Invalid credentials'], 401);
}

$now = new DateTimeImmutable('now');
if (!empty($user['lockout_time']) && new DateTimeImmutable((string) $user['lockout_time']) > $now) {
    $diff = (new DateTimeImmutable((string) $user['lockout_time']))->getTimestamp() - $now->getTimestamp();
    json_response(['ok' => false, 'message' => 'Account locked', 'locked_for' => $diff], 423);
}

if (!password_verify($password, (string) $user['password_hash'])) {
    $attempts = (int) $user['failed_attempts'] + 1;
    if ($attempts >= MAX_ATTEMPTS) {
        $lockUntil = $now->modify('+' . LOCKOUT_MINUTES . ' minutes')->format('Y-m-d H:i:s');
        $upd = $pdo->prepare('UPDATE users SET failed_attempts = 0, lockout_time = ? WHERE user_id = ?');
        $upd->execute([$lockUntil, $user['user_id']]);
        $log = $pdo->prepare('INSERT INTO login_attempts (ip_address, email, was_successful) VALUES (?, ?, 0)');
        $log->execute([$_SERVER['REMOTE_ADDR'] ?? '127.0.0.1', $email]);
        json_response(['ok' => false, 'message' => 'Account locked for ' . LOCKOUT_MINUTES . ' minutes'], 423);
    }
    $upd = $pdo->prepare('UPDATE users SET failed_attempts = ? WHERE user_id = ?');
    $upd->execute([$attempts, $user['user_id']]);
    $log = $pdo->prepare('INSERT INTO login_attempts (ip_address, email, was_successful) VALUES (?, ?, 0)');
    $log->execute([$_SERVER['REMOTE_ADDR'] ?? '127.0.0.1', $email]);
    json_response(['ok' => false, 'message' => "Invalid credentials. Attempt {$attempts}/" . MAX_ATTEMPTS], 401);
}

$upd = $pdo->prepare('UPDATE users SET failed_attempts = 0, lockout_time = NULL WHERE user_id = ?');
$upd->execute([$user['user_id']]);

$_SESSION['user_id']   = (int) $user['user_id'];
$_SESSION['user_name']  = trim($user['first_name'] . ' ' . $user['last_name']);
$_SESSION['user_email'] = $user['email'];
$_SESSION['puid']       = $user['unique_reg_number'];
$_SESSION['is_admin']   = ($user['role'] === 'admin');

$log = $pdo->prepare('INSERT INTO login_attempts (ip_address, email, was_successful) VALUES (?, ?, 1)');
$log->execute([$_SERVER['REMOTE_ADDR'] ?? '127.0.0.1', $email]);

json_response([
    'ok' => true,
    'message' => 'Login successful',
    'user' => [
        'name' => $_SESSION['user_name'],
        'email' => $_SESSION['user_email'],
        'puid' => $_SESSION['puid'],
    ],
]);
