<?php
require_once __DIR__ . '/../includes/config/database.php';
require_once __DIR__ . '/../includes/functions/auth.php';
require_once __DIR__ . '/../includes/functions/validation.php';
require_once __DIR__ . '/../includes/functions/generator.php';

require_post();
$input = json_decode(file_get_contents('php://input') ?: '[]', true);
if (!is_array($input)) $input = [];

if (!verify_csrf($input['csrf'] ?? null)) {
    json_response(['ok' => false, 'message' => 'Invalid CSRF token'], 419);
}

$first = trim((string) ($input['first_name'] ?? ''));
$last = trim((string) ($input['last_name'] ?? ''));
$email = strtolower(trim((string) ($input['email'] ?? '')));
$password = (string) ($input['password'] ?? '');

if ($first === '' || $last === '') {
    json_response(['ok' => false, 'message' => 'First and last name are required'], 422);
}
if (!validate_email($email)) {
    json_response(['ok' => false, 'message' => 'Enter a valid email'], 422);
}
if (strlen($password) < 8) {
    json_response(['ok' => false, 'message' => 'Password must be at least 8 characters'], 422);
}

$pdo = db();
$check = $pdo->prepare('SELECT user_id FROM users WHERE email = ? LIMIT 1');
$check->execute([$email]);
if ($check->fetch()) {
    json_response(['ok' => false, 'message' => 'Email already exists'], 409);
}

$unique_reg_number = generate_visitor_id($pdo);
$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare(
    'INSERT INTO users (first_name, last_name, email, password_hash, unique_reg_number, failed_attempts, lockout_time)
     VALUES (?, ?, ?, ?, ?, 0, NULL)'
);
$stmt->execute([$first, $last, $email, $hash, $unique_reg_number]);

json_response(['ok' => true, 'message' => 'Registration successful', 'unique_reg_number' => $unique_reg_number]);
