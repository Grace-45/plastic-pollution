<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../includes/config/database.php';
require_once __DIR__ . '/../includes/functions/auth.php';
require_once __DIR__ . '/../includes/functions/validation.php';

require_post();

// Require user to be logged in
$userId = current_user_id();
if (!$userId) {
    json_response(['ok' => false, 'message' => 'Please log in to submit your pledge.'], 401);
}

// Retrieve JSON input
$input = json_decode(file_get_contents('php://input') ?: '[]', true);
if (!is_array($input)) {
    $input = [];
}

// CSRF validation
if (!verify_csrf($input['csrf'] ?? null)) {
    json_response(['ok' => false, 'message' => 'Invalid CSRF token.'], 419);
}

// Validate selection
$selected = $input['pledges'] ?? [];
if (!is_array($selected) || empty($selected)) {
    json_response(['ok' => false, 'message' => 'Please select at least one pledge option.'], 422);
}

// Allowed pledge types and their descriptions
$pledgeMap = [
    'straws'   => 'I will refuse single-use plastic straws',
    'bottle'   => 'I will carry a reusable water bottle',
    'bags'     => 'I will use cloth bags for shopping',
    'recycle'  => 'I will recycle all plastic waste correctly',
    'educate'  => 'I will educate 3 friends about plastic pollution',
    'cleanups' => 'I will participate in cleanup events'
];

// Filter valid pledges
$toInsert = [];
foreach ($selected as $key) {
    if (isset($pledgeMap[$key])) {
        $toInsert[$key] = $pledgeMap[$key];
    }
}

if (empty($toInsert)) {
    json_response(['ok' => false, 'message' => 'Invalid pledge options selected.'], 422);
}

try {
    $pdo = db();
    $pdo->beginTransaction();

    // Remove existing pledges for this user so they are replaced by the new checked selection
    $deleteStmt = $pdo->prepare('DELETE FROM pledges WHERE user_id = ?');
    $deleteStmt->execute([$userId]);

    // Insert new pledges
    $insertStmt = $pdo->prepare('INSERT INTO pledges (user_id, pledge_type, pledge_text) VALUES (?, ?, ?)');
    foreach ($toInsert as $type => $text) {
        $insertStmt->execute([$userId, $type, $text]);
    }

    $pdo->commit();

    json_response([
        'ok' => true,
        'message' => 'Thank you! Your pledge commitments have been successfully updated.'
    ]);
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    json_response([
        'ok' => false,
        'message' => 'A database error occurred: ' . $e->getMessage()
    ], 500);
}
