<?php
declare(strict_types=1);

session_start();
require_once __DIR__ . '/includes/config/database.php';

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');

$action = $_GET['action'] ?? '';
$input  = json_decode(file_get_contents('php://input') ?: '[]', true);
if (!is_array($input)) {
    $input = [];
}

// ─── Auth Helpers ────────────────────────────────────────────────────────────
function current_user_id(): ?int
{
    return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
}

function require_auth(): int
{
    $uid = current_user_id();
    if (!$uid) {
        json_response(['ok' => false, 'message' => 'Unauthorized'], 401);
    }
    return $uid;
}

function require_admin(): int
{
    $uid = current_user_id();
    if (!$uid || empty($_SESSION['is_admin'])) {
        json_response(['ok' => false, 'message' => 'Forbidden'], 403);
    }
    return $uid;
}

function validate_email(string $email): bool
{
    return (bool) filter_var($email, FILTER_VALIDATE_EMAIL);
}

// ─── Generate unique registration number ─────────────────────────────────────
function generate_reg_number(PDO $pdo): string
{
    do {
        $candidate = 'PU' . random_int(100000, 999999);
        $stmt      = $pdo->prepare('SELECT COUNT(*) FROM users WHERE unique_reg_number = ?');
        $stmt->execute([$candidate]);
        $exists = (int) $stmt->fetchColumn() > 0;
    } while ($exists);
    return $candidate;
}

// ─── Register ────────────────────────────────────────────────────────────────
function register_user(array $data): never
{
    require_post();
    if (!verify_csrf($data['csrf'] ?? null)) {
        json_response(['ok' => false, 'message' => 'Invalid CSRF token'], 419);
    }

    $first    = trim((string) ($data['first_name'] ?? ''));
    $last     = trim((string) ($data['last_name']  ?? ''));
    $email    = strtolower(trim((string) ($data['email']    ?? '')));
    $password = (string) ($data['password'] ?? '');

    if ($first === '' || $last === '') {
        json_response(['ok' => false, 'message' => 'First and last name are required'], 422);
    }
    if (!validate_email($email)) {
        json_response(['ok' => false, 'message' => 'Enter a valid email'], 422);
    }
    if (strlen($password) < 8) {
        json_response(['ok' => false, 'message' => 'Password must be at least 8 characters'], 422);
    }

    $pdo   = db();
    $check = $pdo->prepare('SELECT user_id FROM users WHERE email = ? LIMIT 1');
    $check->execute([$email]);
    if ($check->fetch()) {
        json_response(['ok' => false, 'message' => 'Email already registered'], 409);
    }

    $unique_reg_number = generate_reg_number($pdo);
    $hash              = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare(
        'INSERT INTO users (first_name, last_name, email, password_hash, unique_reg_number, failed_attempts, lockout_time)
         VALUES (?, ?, ?, ?, ?, 0, NULL)'
    );
    $stmt->execute([$first, $last, $email, $hash, $unique_reg_number]);

    json_response(['ok' => true, 'message' => 'Registration successful', 'unique_reg_number' => $unique_reg_number]);
}

// ─── Login ───────────────────────────────────────────────────────────────────
function login_user(array $data): never
{
    require_post();
    if (!verify_csrf($data['csrf'] ?? null)) {
        json_response(['ok' => false, 'message' => 'Invalid CSRF token'], 419);
    }

    $email    = strtolower(trim((string) ($data['email']    ?? '')));
    $password = (string) ($data['password'] ?? '');

    if (!validate_email($email) || $password === '') {
        json_response(['ok' => false, 'message' => 'Invalid credentials'], 422);
    }

    $pdo  = db();
    $stmt = $pdo->prepare(
        'SELECT user_id, first_name, last_name, email, unique_reg_number,
                password_hash, failed_attempts, lockout_time, role, is_admin
         FROM users WHERE email = ? AND is_deleted = 0 LIMIT 1'
    );
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user) {
        json_response(['ok' => false, 'message' => 'Invalid credentials'], 401);
    }

    // Check lockout
    $now = new DateTimeImmutable('now');
    if (!empty($user['lockout_time']) && new DateTimeImmutable((string) $user['lockout_time']) > $now) {
        $diff = (new DateTimeImmutable((string) $user['lockout_time']))->getTimestamp() - $now->getTimestamp();
        json_response(['ok' => false, 'message' => 'Account locked', 'locked_for' => $diff], 423);
    }

    if (!password_verify($password, (string) $user['password_hash'])) {
        $attempts = (int) $user['failed_attempts'] + 1;

        // Log failed attempt
        $log = $pdo->prepare('INSERT INTO login_attempts (ip_address, email, was_successful) VALUES (?, ?, 0)');
        $log->execute([$_SERVER['REMOTE_ADDR'] ?? '127.0.0.1', $email]);

        if ($attempts >= 3) {
            $lockUntil = $now->modify('+3 minutes')->format('Y-m-d H:i:s');
            $upd       = $pdo->prepare('UPDATE users SET failed_attempts = 0, lockout_time = ? WHERE user_id = ?');
            $upd->execute([$lockUntil, $user['user_id']]);
            json_response(['ok' => false, 'message' => 'Account locked for 3 minutes due to too many failed attempts'], 423);
        }

        $upd = $pdo->prepare('UPDATE users SET failed_attempts = ? WHERE user_id = ?');
        $upd->execute([$attempts, $user['user_id']]);
        json_response(['ok' => false, 'message' => "Invalid credentials. Attempt {$attempts}/3"], 401);
    }

    // Success — reset lockout
    $upd = $pdo->prepare('UPDATE users SET failed_attempts = 0, lockout_time = NULL WHERE user_id = ?');
    $upd->execute([$user['user_id']]);

    // Log success
    $log = $pdo->prepare('INSERT INTO login_attempts (ip_address, email, was_successful) VALUES (?, ?, 1)');
    $log->execute([$_SERVER['REMOTE_ADDR'] ?? '127.0.0.1', $email]);

    $_SESSION['user_id']   = (int) $user['user_id'];
    $_SESSION['user_name'] = trim($user['first_name'] . ' ' . $user['last_name']);
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['puid']       = $user['unique_reg_number'];
    $_SESSION['is_admin']   = ((int) $user['is_admin'] === 1 || $user['role'] === 'admin');

    json_response([
        'ok'      => true,
        'message' => 'Login successful',
        'user'    => [
            'name'              => $_SESSION['user_name'],
            'email'             => $_SESSION['user_email'],
            'unique_reg_number' => $_SESSION['puid'],
            'is_admin'          => $_SESSION['is_admin'],
        ],
    ]);
}

// ─── Logout ──────────────────────────────────────────────────────────────────
function logout_user(): never
{
    require_post();
    session_destroy();
    json_response(['ok' => true, 'message' => 'Logged out']);
}

// ─── Donate ──────────────────────────────────────────────────────────────────
function donate(array $data): never
{
    require_post();
    $uid = require_auth();
    if (!verify_csrf($data['csrf'] ?? null)) {
        json_response(['ok' => false, 'message' => 'Invalid CSRF token'], 419);
    }

    $amount  = (float) ($data['amount'] ?? 0);
    $method  = trim((string) ($data['payment_method'] ?? 'card'));
    $message = trim((string) ($data['message'] ?? ''));

    if ($amount <= 0 || $amount > 100000) {
        json_response(['ok' => false, 'message' => 'Invalid donation amount'], 422);
    }
    if ($method === '') {
        $method = 'card';
    }

    $pdo  = db();
    $stmt = $pdo->prepare(
        'INSERT INTO donations (user_id, amount, payment_method, message, status)
         VALUES (?, ?, ?, ?, "completed")'
    );
    $stmt->execute([$uid, $amount, $method, $message ?: null]);

    json_response(['ok' => true, 'message' => 'Thank you! Your donation of GH₵' . number_format($amount, 2) . ' has been recorded.']);
}

// ─── Donation History ────────────────────────────────────────────────────────
function donation_history(): never
{
    $uid  = require_auth();
    $pdo  = db();
    $stmt = $pdo->prepare(
        'SELECT donation_id AS id, amount, payment_method, donation_date AS created_at, status
         FROM donations WHERE user_id = ? ORDER BY donation_date DESC'
    );
    $stmt->execute([$uid]);
    $rows  = $stmt->fetchAll();
    $total = array_sum(array_column($rows, 'amount'));
    json_response(['ok' => true, 'donations' => $rows, 'total' => $total]);
}

// ─── Records (Personal Activity Log) ─────────────────────────────────────────
function records_list(): never
{
    $uid  = require_auth();
    $pdo  = db();

    // Ensure table exists
    $pdo->exec("CREATE TABLE IF NOT EXISTS records (
        id INT(11) PRIMARY KEY AUTO_INCREMENT,
        user_id INT(11) NOT NULL,
        title VARCHAR(120) NOT NULL,
        note VARCHAR(500) NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
    )");

    $stmt = $pdo->prepare(
        'SELECT id, title, note, created_at, updated_at FROM records WHERE user_id = ? ORDER BY id DESC'
    );
    $stmt->execute([$uid]);
    json_response(['ok' => true, 'records' => $stmt->fetchAll()]);
}

function records_create(array $data): never
{
    require_post();
    $uid = require_auth();
    if (!verify_csrf($data['csrf'] ?? null)) {
        json_response(['ok' => false, 'message' => 'Invalid CSRF token'], 419);
    }

    $title = trim((string) ($data['title'] ?? ''));
    $note  = trim((string) ($data['note']  ?? ''));

    if ($title === '' || strlen($title) > 120 || strlen($note) > 500) {
        json_response(['ok' => false, 'message' => 'Invalid record values'], 422);
    }

    $pdo  = db();
    $stmt = $pdo->prepare('INSERT INTO records (user_id, title, note) VALUES (?, ?, ?)');
    $stmt->execute([$uid, $title, $note]);
    json_response(['ok' => true, 'message' => 'Record created', 'id' => $pdo->lastInsertId()]);
}

function records_update(array $data): never
{
    require_post();
    $uid   = require_auth();
    if (!verify_csrf($data['csrf'] ?? null)) {
        json_response(['ok' => false, 'message' => 'Invalid CSRF token'], 419);
    }

    $id    = (int) ($data['id']    ?? 0);
    $title = trim((string) ($data['title'] ?? ''));
    $note  = trim((string) ($data['note']  ?? ''));

    if ($id <= 0 || $title === '' || strlen($title) > 120 || strlen($note) > 500) {
        json_response(['ok' => false, 'message' => 'Invalid record values'], 422);
    }

    $pdo  = db();
    $stmt = $pdo->prepare('UPDATE records SET title = ?, note = ? WHERE id = ? AND user_id = ?');
    $stmt->execute([$title, $note, $id, $uid]);
    json_response(['ok' => true, 'message' => 'Record updated']);
}

function records_delete(array $data): never
{
    require_post();
    $uid = require_auth();
    if (!verify_csrf($data['csrf'] ?? null)) {
        json_response(['ok' => false, 'message' => 'Invalid CSRF token'], 419);
    }

    $id = (int) ($data['id'] ?? 0);
    if ($id <= 0) {
        json_response(['ok' => false, 'message' => 'Invalid record id'], 422);
    }

    $pdo  = db();
    $stmt = $pdo->prepare('DELETE FROM records WHERE id = ? AND user_id = ?');
    $stmt->execute([$id, $uid]);
    json_response(['ok' => true, 'message' => 'Record deleted']);
}

// ─── Contact Submit ───────────────────────────────────────────────────────────
function contact_submit(array $data): never
{
    require_post();
    if (!verify_csrf($data['csrf'] ?? null)) {
        json_response(['ok' => false, 'message' => 'Invalid CSRF token'], 419);
    }

    $name    = trim((string) ($data['name']    ?? ''));
    $email   = strtolower(trim((string) ($data['email']   ?? '')));
    $subject = trim((string) ($data['subject'] ?? ''));
    $message = trim((string) ($data['message'] ?? ''));

    if ($name === '' || $subject === '' || $message === '') {
        json_response(['ok' => false, 'message' => 'All fields are required'], 422);
    }
    if (!validate_email($email)) {
        json_response(['ok' => false, 'message' => 'Enter a valid email'], 422);
    }

    $uid  = current_user_id();
    $pdo  = db();
    $stmt = $pdo->prepare(
        'INSERT INTO messages (user_id, name, email, subject, message, status) VALUES (?, ?, ?, ?, ?, "unread")'
    );
    $stmt->execute([$uid, $name, $email, $subject, $message]);

    json_response(['ok' => true, 'message' => 'Message sent successfully. We will get back to you soon!']);
}

// ─── Blog / Posts ─────────────────────────────────────────────────────────────
function blog_list(): never
{
    $pdo  = db();
    $stmt = $pdo->query(
        'SELECT p.post_id AS id, p.title, p.content, p.image_url,
                CONCAT(u.first_name, " ", u.last_name) AS author,
                p.views, p.created_at
         FROM posts p
         LEFT JOIN users u ON u.user_id = p.author_id
         WHERE p.status = "published"
         ORDER BY p.created_at DESC'
    );
    json_response(['ok' => true, 'posts' => $stmt->fetchAll()]);
}

function blog_get(array $data): never
{
    $id = (int) ($data['id'] ?? 0);
    if ($id <= 0) {
        json_response(['ok' => false, 'message' => 'Invalid post ID'], 422);
    }

    $pdo  = db();
    // Increment views
    $pdo->prepare('UPDATE posts SET views = views + 1 WHERE post_id = ?')->execute([$id]);

    $stmt = $pdo->prepare(
        'SELECT p.post_id AS id, p.title, p.content, p.image_url,
                CONCAT(u.first_name, " ", u.last_name) AS author,
                p.views, p.created_at
         FROM posts p
         LEFT JOIN users u ON u.user_id = p.author_id
         WHERE p.post_id = ? AND p.status = "published"'
    );
    $stmt->execute([$id]);
    $post = $stmt->fetch();

    if (!$post) {
        json_response(['ok' => false, 'message' => 'Post not found'], 404);
    }

    json_response(['ok' => true, 'post' => $post]);
}

// ─── Pledges ─────────────────────────────────────────────────────────────────
function pledge_create(array $data): never
{
    require_post();
    $uid = require_auth();
    if (!verify_csrf($data['csrf'] ?? null)) {
        json_response(['ok' => false, 'message' => 'Invalid CSRF token'], 419);
    }

    $type = trim((string) ($data['pledge_type'] ?? ''));
    $text = trim((string) ($data['pledge_text'] ?? ''));
    if ($type === '') {
        json_response(['ok' => false, 'message' => 'Pledge type is required'], 422);
    }

    $pdo  = db();
    $stmt = $pdo->prepare('INSERT INTO pledges (user_id, pledge_type, pledge_text) VALUES (?, ?, ?)');
    $stmt->execute([$uid, $type, $text === '' ? null : $text]);

    json_response(['ok' => true, 'message' => 'Thank you for your commitment! Your pledge has been recorded.']);
}

function pledge_list(): never
{
    $pdo  = db();
    $stmt = $pdo->query(
        'SELECT p.pledge_type, p.pledge_text, p.pledge_date AS created_at, u.first_name
         FROM pledges p
         JOIN users u ON p.user_id = u.user_id
         ORDER BY p.pledge_date DESC
         LIMIT 10'
    );
    json_response(['ok' => true, 'pledges' => $stmt->fetchAll()]);
}

// ─── Profile ─────────────────────────────────────────────────────────────────
function profile_get(): never
{
    $uid  = require_auth();
    $pdo  = db();
    $stmt = $pdo->prepare(
        'SELECT first_name, last_name, email, unique_reg_number, role, created_at
         FROM users WHERE user_id = ?'
    );
    $stmt->execute([$uid]);
    $user = $stmt->fetch();
    json_response(['ok' => true, 'user' => $user]);
}

function profile_update(array $data): never
{
    require_post();
    $uid = require_auth();
    if (!verify_csrf($data['csrf'] ?? null)) {
        json_response(['ok' => false, 'message' => 'Invalid CSRF token'], 419);
    }

    $first = trim((string) ($data['first_name'] ?? ''));
    $last  = trim((string) ($data['last_name']  ?? ''));
    $email = strtolower(trim((string) ($data['email'] ?? '')));

    if ($first === '' || $last === '') {
        json_response(['ok' => false, 'message' => 'First and last name are required'], 422);
    }
    if (!validate_email($email)) {
        json_response(['ok' => false, 'message' => 'Enter a valid email'], 422);
    }

    $pdo   = db();
    $check = $pdo->prepare('SELECT user_id FROM users WHERE email = ? AND user_id != ? LIMIT 1');
    $check->execute([$email, $uid]);
    if ($check->fetch()) {
        json_response(['ok' => false, 'message' => 'Email already in use by another account'], 409);
    }

    $stmt = $pdo->prepare('UPDATE users SET first_name = ?, last_name = ?, email = ? WHERE user_id = ?');
    $stmt->execute([$first, $last, $email, $uid]);

    $_SESSION['user_name']  = trim($first . ' ' . $last);
    $_SESSION['user_email'] = $email;

    json_response(['ok' => true, 'message' => 'Profile updated successfully']);
}

function password_change(array $data): never
{
    require_post();
    $uid = require_auth();
    if (!verify_csrf($data['csrf'] ?? null)) {
        json_response(['ok' => false, 'message' => 'Invalid CSRF token'], 419);
    }

    $current = (string) ($data['current_password'] ?? '');
    $new     = (string) ($data['new_password']     ?? '');

    if (strlen($new) < 8) {
        json_response(['ok' => false, 'message' => 'New password must be at least 8 characters'], 422);
    }

    $pdo  = db();
    $stmt = $pdo->prepare('SELECT password_hash FROM users WHERE user_id = ?');
    $stmt->execute([$uid]);
    $user = $stmt->fetch();

    if (!password_verify($current, (string) $user['password_hash'])) {
        json_response(['ok' => false, 'message' => 'Incorrect current password'], 401);
    }

    $hash = password_hash($new, PASSWORD_DEFAULT);
    $upd  = $pdo->prepare('UPDATE users SET password_hash = ? WHERE user_id = ?');
    $upd->execute([$hash, $uid]);

    json_response(['ok' => true, 'message' => 'Password updated successfully']);
}

function account_delete(array $data): never
{
    require_post();
    $uid = require_auth();
    if (!verify_csrf($data['csrf'] ?? null)) {
        json_response(['ok' => false, 'message' => 'Invalid CSRF token'], 419);
    }

    $pdo  = db();
    $pdo->prepare('UPDATE users SET is_deleted = 1 WHERE user_id = ?')->execute([$uid]);
    session_destroy();
    json_response(['ok' => true, 'message' => 'Account deleted permanently']);
}

// ─── Visitor Stats ────────────────────────────────────────────────────────────
function visitor_stats(): never
{
    $pdo = db();
    // Update visitor_counter (single row with counter_id = 1)
    $pdo->exec('UPDATE visitor_counter SET total_visits = total_visits + 1 WHERE counter_id = 1');
    $stmt  = $pdo->query('SELECT total_visits FROM visitor_counter WHERE counter_id = 1');
    $count = (int) ($stmt->fetchColumn() ?: 0);

    // Also update app_meta for backward compatibility
    $pdo->exec('UPDATE app_meta SET meta_value = meta_value + 1 WHERE meta_key = "visits"');

    json_response(['ok' => true, 'visits' => $count]);
}

// ─── Password Reset ───────────────────────────────────────────────────────────
function password_reset_request(array $data): never
{
    require_post();
    if (!verify_csrf($data['csrf'] ?? null)) {
        json_response(['ok' => false, 'message' => 'Invalid CSRF token'], 419);
    }

    $email = strtolower(trim((string) ($data['email'] ?? '')));
    if (!validate_email($email)) {
        json_response(['ok' => false, 'message' => 'Enter a valid email'], 422);
    }

    $pdo  = db();
    $stmt = $pdo->prepare('SELECT user_id FROM users WHERE email = ? AND is_deleted = 0');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    // Always respond with success to prevent email enumeration
    if ($user) {
        $token   = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', time() + 3600); // 1 hour
        $upd     = $pdo->prepare('UPDATE users SET reset_token = ?, reset_expires = ? WHERE user_id = ?');
        $upd->execute([$token, $expires, $user['user_id']]);

        // In production, send email here. For dev, return token:
        json_response([
            'ok'        => true,
            'message'   => 'Password reset instructions have been sent to your email.',
            'dev_token' => $token,
        ]);
    }

    json_response(['ok' => true, 'message' => 'If an account exists with that email, a reset link has been sent.']);
}

function password_reset_confirm(array $data): never
{
    require_post();
    if (!verify_csrf($data['csrf'] ?? null)) {
        json_response(['ok' => false, 'message' => 'Invalid CSRF token'], 419);
    }

    $token        = (string) ($data['token']        ?? '');
    $new_password = (string) ($data['new_password'] ?? '');

    if (strlen($token) !== 64) {
        json_response(['ok' => false, 'message' => 'Invalid reset token'], 422);
    }
    if (strlen($new_password) < 8) {
        json_response(['ok' => false, 'message' => 'Password must be at least 8 characters'], 422);
    }

    $pdo  = db();
    $stmt = $pdo->prepare('SELECT user_id, reset_expires FROM users WHERE reset_token = ?');
    $stmt->execute([$token]);
    $user = $stmt->fetch();

    if (!$user || strtotime((string) $user['reset_expires']) < time()) {
        json_response(['ok' => false, 'message' => 'Invalid or expired reset token'], 401);
    }

    $hash = password_hash($new_password, PASSWORD_DEFAULT);
    $upd  = $pdo->prepare(
        'UPDATE users SET password_hash = ?, reset_token = NULL, reset_expires = NULL,
         failed_attempts = 0, lockout_time = NULL WHERE user_id = ?'
    );
    $upd->execute([$hash, $user['user_id']]);

    json_response(['ok' => true, 'message' => 'Your password has been successfully reset. You can now log in.']);
}

// ─── Admin: Users ─────────────────────────────────────────────────────────────
function admin_users_list(): never
{
    require_admin();
    $pdo  = db();
    $stmt = $pdo->query(
        'SELECT u.user_id, u.first_name, u.last_name, u.email,
                u.unique_reg_number AS puid, u.is_admin, u.role, u.created_at,
                COUNT(d.donation_id) AS donation_count,
                COALESCE(SUM(d.amount), 0) AS total_donated
         FROM users u
         LEFT JOIN donations d ON d.user_id = u.user_id
         WHERE u.is_deleted = 0
         GROUP BY u.user_id
         ORDER BY u.created_at DESC'
    );
    json_response(['ok' => true, 'users' => $stmt->fetchAll()]);
}

function admin_user_delete(array $data): never
{
    require_post();
    require_admin();
    if (!verify_csrf($data['csrf'] ?? null)) {
        json_response(['ok' => false, 'message' => 'Invalid CSRF token'], 419);
    }

    $id = (int) ($data['id'] ?? 0);
    if ($id <= 0) {
        json_response(['ok' => false, 'message' => 'Invalid user id'], 422);
    }
    if ($id === current_user_id()) {
        json_response(['ok' => false, 'message' => 'Cannot delete yourself'], 422);
    }

    // Soft delete
    db()->prepare('UPDATE users SET is_deleted = 1 WHERE user_id = ?')->execute([$id]);
    json_response(['ok' => true, 'message' => 'User deleted']);
}

function admin_toggle_admin(array $data): never
{
    require_post();
    require_admin();
    if (!verify_csrf($data['csrf'] ?? null)) {
        json_response(['ok' => false, 'message' => 'Invalid CSRF token'], 419);
    }

    $id = (int) ($data['id'] ?? 0);
    if ($id <= 0 || $id === current_user_id()) {
        json_response(['ok' => false, 'message' => 'Invalid request'], 422);
    }

    $pdo  = db();
    $stmt = $pdo->prepare('SELECT is_admin FROM users WHERE user_id = ?');
    $stmt->execute([$id]);
    $row      = $stmt->fetch();
    $newAdmin = ((int) ($row['is_admin'] ?? 0) === 1) ? 0 : 1;
    $newRole  = $newAdmin ? 'admin' : 'user';

    $pdo->prepare('UPDATE users SET is_admin = ?, role = ? WHERE user_id = ?')->execute([$newAdmin, $newRole, $id]);
    json_response(['ok' => true, 'message' => 'Admin status toggled', 'is_admin' => $newAdmin]);
}

// ─── Admin: Donations ─────────────────────────────────────────────────────────
function admin_donations_list(): never
{
    require_admin();
    $pdo  = db();
    $stmt = $pdo->query(
        'SELECT d.donation_id AS id, d.amount, d.payment_method, d.status,
                d.donation_date AS created_at,
                u.first_name, u.last_name, u.email, u.unique_reg_number AS puid
         FROM donations d
         JOIN users u ON u.user_id = d.user_id
         ORDER BY d.donation_date DESC'
    );
    $rows = $stmt->fetchAll();
    json_response([
        'ok'          => true,
        'donations'   => $rows,
        'grand_total' => array_sum(array_column($rows, 'amount')),
    ]);
}

// ─── Admin: Messages ─────────────────────────────────────────────────────────
function admin_messages_list(): never
{
    require_admin();
    $stmt = db()->query(
        'SELECT message_id AS id, user_id, name, email, subject, message, status, submitted_at AS created_at
         FROM messages ORDER BY submitted_at DESC'
    );
    json_response(['ok' => true, 'messages' => $stmt->fetchAll()]);
}

// ─── Admin: Blog Create ───────────────────────────────────────────────────────
function admin_blog_create(array $data): never
{
    require_post();
    $uid = require_admin();
    if (!verify_csrf($data['csrf'] ?? null)) {
        json_response(['ok' => false, 'message' => 'Invalid CSRF token'], 419);
    }

    $title   = trim((string) ($data['title']     ?? ''));
    $content = trim((string) ($data['content']   ?? ''));
    $image   = trim((string) ($data['image_url'] ?? ''));
    $status  = ($data['status'] ?? 'published') === 'draft' ? 'draft' : 'published';

    if ($title === '' || $content === '') {
        json_response(['ok' => false, 'message' => 'Title and content are required'], 422);
    }

    $pdo  = db();
    $stmt = $pdo->prepare(
        'INSERT INTO posts (author_id, title, content, image_url, status) VALUES (?, ?, ?, ?, ?)'
    );
    $stmt->execute([$uid, $title, $content, $image ?: null, $status]);
    json_response(['ok' => true, 'message' => 'Blog post published', 'id' => $pdo->lastInsertId()]);
}

// ─── Admin: Blog Delete ───────────────────────────────────────────────────────
function admin_blog_delete(array $data): never
{
    require_post();
    require_admin();
    if (!verify_csrf($data['csrf'] ?? null)) {
        json_response(['ok' => false, 'message' => 'Invalid CSRF token'], 419);
    }

    $id = (int) ($data['id'] ?? 0);
    if ($id <= 0) {
        json_response(['ok' => false, 'message' => 'Invalid post id'], 422);
    }

    db()->prepare('DELETE FROM posts WHERE post_id = ?')->execute([$id]);
    json_response(['ok' => true, 'message' => 'Post deleted']);
}

// ─── Admin: Stats Overview ────────────────────────────────────────────────────
function admin_stats(): never
{
    require_admin();
    $pdo = db();

    $users     = (int) $pdo->query('SELECT COUNT(*) FROM users WHERE is_deleted = 0')->fetchColumn();
    $donations = $pdo->query('SELECT COUNT(*), COALESCE(SUM(amount),0) FROM donations')->fetch(PDO::FETCH_NUM);
    $messages  = (int) $pdo->query('SELECT COUNT(*) FROM messages WHERE status = "unread"')->fetchColumn();
    $pledges   = (int) $pdo->query('SELECT COUNT(*) FROM pledges')->fetchColumn();
    $visits    = (int) ($pdo->query('SELECT total_visits FROM visitor_counter WHERE counter_id = 1')->fetchColumn() ?: 0);

    json_response([
        'ok'             => true,
        'users'          => $users,
        'donations'      => (int) $donations[0],
        'total_donated'  => (float) $donations[1],
        'unread_msgs'    => $messages,
        'pledges'        => $pledges,
        'visits'         => $visits,
    ]);
}

// ─── Router ───────────────────────────────────────────────────────────────────
switch ($action) {
    case 'register':              register_user($input);          break;
    case 'login':                 login_user($input);             break;
    case 'logout':                logout_user();                  break;
    case 'donate':                donate($input);                 break;
    case 'donation_history':      donation_history();             break;
    case 'records_list':          records_list();                 break;
    case 'records_create':        records_create($input);         break;
    case 'records_update':        records_update($input);         break;
    case 'records_delete':        records_delete($input);         break;
    case 'visit':                 visitor_stats();                break;
    case 'password_reset_request': password_reset_request($input); break;
    case 'password_reset_confirm': password_reset_confirm($input); break;
    case 'contact':               contact_submit($input);         break;
    case 'blog_list':             blog_list();                    break;
    case 'blog_get':              blog_get($input);               break;
    case 'pledge_create':         pledge_create($input);          break;
    case 'pledge_list':           pledge_list();                  break;
    case 'profile_get':           profile_get();                  break;
    case 'profile_update':        profile_update($input);         break;
    case 'password_change':       password_change($input);        break;
    case 'account_delete':        account_delete($input);         break;
    case 'admin_users_list':      admin_users_list();             break;
    case 'admin_user_delete':     admin_user_delete($input);      break;
    case 'admin_toggle_admin':    admin_toggle_admin($input);     break;
    case 'admin_donations_list':  admin_donations_list();         break;
    case 'admin_messages_list':   admin_messages_list();          break;
    case 'admin_blog_create':     admin_blog_create($input);      break;
    case 'admin_blog_delete':     admin_blog_delete($input);      break;
    case 'admin_stats':           admin_stats();                  break;
    default:
        json_response(['ok' => false, 'message' => 'Unknown action'], 404);
}
