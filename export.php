<?php
/**
 * PlasticPollutions - Secure CSV Export
 * Access restricted to logged-in admins only.
 * Usage: export.php?type=users|donations|messages|pledges
 */
declare(strict_types=1);
session_start();
require_once __DIR__ . '/includes/config/database.php';

// ── Guard: admin only ─────────────────────────────────────────────
if (empty($_SESSION['user_id']) || empty($_SESSION['is_admin'])) {
    http_response_code(403);
    die('Forbidden: Admin access required.');
}

$type    = $_GET['type'] ?? '';
$allowed = ['users', 'donations', 'messages', 'pledges'];

if (!in_array($type, $allowed, true)) {
    http_response_code(400);
    die('Invalid export type. Allowed: ' . implode(', ', $allowed));
}

$pdo  = db();
$date = date('Y-m-d');

// ── Query by type ─────────────────────────────────────────────────
switch ($type) {
    case 'users':
        $stmt = $pdo->query('
            SELECT u.unique_reg_number AS "User ID",
                   u.first_name        AS "First Name",
                   u.last_name         AS "Last Name",
                   u.email             AS "Email",
                   u.role              AS "Role",
                   COUNT(d.donation_id) AS "Total Donations",
                   COALESCE(SUM(d.amount), 0) AS "Total Amount (GH₵)",
                   u.created_at        AS "Registered At"
            FROM users u
            LEFT JOIN donations d ON d.user_id = u.user_id
            WHERE u.is_deleted = 0
            GROUP BY u.user_id
            ORDER BY u.created_at DESC
        ');
        $filename = "plasticpollutions-users-{$date}.csv";
        break;

    case 'donations':
        $stmt = $pdo->query('
            SELECT d.donation_id AS "Txn ID",
                   u.unique_reg_number AS "User ID",
                   u.first_name  AS "First Name",
                   u.last_name   AS "Last Name",
                   u.email       AS "Email",
                   d.amount      AS "Amount (GH₵)",
                   d.payment_method AS "Payment Method",
                   d.donation_date  AS "Donated At"
            FROM donations d
            JOIN users u ON u.user_id = d.user_id
            ORDER BY d.donation_date DESC
        ');
        $filename = "plasticpollutions-donations-{$date}.csv";
        break;

    case 'messages':
        $stmt = $pdo->query('
            SELECT message_id AS "ID",
                   name       AS "Name",
                   email      AS "Email",
                   subject    AS "Subject",
                   message    AS "Message",
                   status     AS "Status",
                   submitted_at AS "Received At"
            FROM messages
            ORDER BY submitted_at DESC
        ');
        $filename = "plasticpollutions-messages-{$date}.csv";
        break;

    case 'pledges':
        $stmt = $pdo->query('
            SELECT p.pledge_id   AS "ID",
                   u.unique_reg_number AS "User ID",
                   u.first_name  AS "First Name",
                   u.last_name   AS "Last Name",
                   p.pledge_type AS "Pledge Type",
                   p.pledge_date AS "Pledged At"
            FROM pledges p
            JOIN users u ON u.user_id = p.user_id
            ORDER BY p.pledge_date DESC
        ');
        $filename = "plasticpollutions-pledges-{$date}.csv";
        break;

    default:
        die('Invalid type');
}

$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ── Stream CSV headers ─────────────────────────────────────────────
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: no-cache, no-store');
header('Pragma: no-cache');

$out = fopen('php://output', 'w');

// UTF-8 BOM so Excel opens it correctly
fwrite($out, "\xEF\xBB\xBF");

if (!empty($rows)) {
    // Column headers from array keys
    fputcsv($out, array_keys($rows[0]));
    foreach ($rows as $row) {
        fputcsv($out, $row);
    }
} else {
    fputcsv($out, ['No data available for this export.']);
}

fclose($out);
exit;
