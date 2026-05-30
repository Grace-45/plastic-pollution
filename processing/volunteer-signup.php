<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../includes/config/database.php';
require_once __DIR__ . '/../includes/functions/auth.php';
require_once __DIR__ . '/../includes/functions/validation.php';

require_post();

// Retrieve JSON input
$input = json_decode(file_get_contents('php://input') ?: '[]', true);
if (!is_array($input)) {
    $input = [];
}

// CSRF validation
if (!verify_csrf($input['csrf'] ?? null)) {
    json_response(['ok' => false, 'message' => 'Invalid CSRF token.'], 419);
}

// Capture fields
$fullName = trim((string) ($input['full_name'] ?? ''));
$email = strtolower(trim((string) ($input['email'] ?? '')));
$phone = trim((string) ($input['phone'] ?? ''));
$availability = $input['availability'] ?? []; // Expected to be array, e.g. ["Weekdays", "Weekends"]
$skills = trim((string) ($input['skills'] ?? ''));

// Validate inputs
if ($fullName === '') {
    json_response(['ok' => false, 'message' => 'Full name is required.'], 422);
}
if (!validate_email($email)) {
    json_response(['ok' => false, 'message' => 'Please provide a valid email address.'], 422);
}
if ($phone === '') {
    json_response(['ok' => false, 'message' => 'Phone number is required.'], 422);
}

// Convert availability array to comma-separated string
if (is_array($availability)) {
    $availabilityStr = implode(', ', array_map('strval', $availability));
} else {
    $availabilityStr = trim((string) $availability);
}

if ($availabilityStr === '') {
    json_response(['ok' => false, 'message' => 'Please select your availability.'], 422);
}
if ($skills === '') {
    json_response(['ok' => false, 'message' => 'Please select a primary skill.'], 422);
}

// Map user_id if logged in
$userId = current_user_id();

try {
    $pdo = db();
    $stmt = $pdo->prepare(
        'INSERT INTO volunteers (user_id, full_name, email, phone, availability, skills, status) 
         VALUES (?, ?, ?, ?, ?, ?, "pending")'
    );
    $stmt->execute([$userId, $fullName, $email, $phone, $availabilityStr, $skills]);

    json_response([
        'ok' => true,
        'message' => 'Thank you for signing up! Our volunteer coordinator will contact you soon.'
    ]);
} catch (PDOException $e) {
    json_response([
        'ok' => false,
        'message' => 'A database error occurred: ' . $e->getMessage()
    ], 500);
}
