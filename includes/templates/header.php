<?php
declare(strict_types=1);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/database.php';

$csrf = csrf_token();
$loggedIn  = isset($_SESSION['user_id']);
$userName  = $loggedIn ? (string) ($_SESSION['user_name']  ?? '') : '';
$userEmail = $loggedIn ? (string) ($_SESSION['user_email'] ?? '') : '';
$userPuid  = $loggedIn ? (string) ($_SESSION['puid']       ?? '') : '';
$isAdmin   = $loggedIn && !empty($_SESSION['is_admin']);

function is_active(string $page, string $currentPage): string {
    return $page === $currentPage ? 'active-link' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $pageTitle ?? 'PlasticPollutions' ?></title>
  
  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  
  <!-- FontAwesome 6 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
  <!-- Stylesheets -->
  <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
  <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/responsive.css">
</head>
<body>
  <nav>
    <div class="nav-wrap">
      <div style="font-weight:800; font-size:1.25rem; color:var(--primary); display:flex; align-items:center; gap:0.5rem;">
        <i class="fa-solid fa-leaf"></i> PlasticPollutions
      </div>
      <div class="nav-links">
        <a href="<?= SITE_URL ?>/index.php" class="<?= is_active('home', $current_page ?? '') ?>">Home</a>
        <a href="<?= SITE_URL ?>/about-plastic.php" class="<?= is_active('about', $current_page ?? '') ?>">What to Do About Plastic</a>
        <a href="<?= SITE_URL ?>/latest.php" class="<?= is_active('latest', $current_page ?? '') ?>">Latest on Plastic</a>
        <a href="<?= SITE_URL ?>/strategy.php" class="<?= is_active('strategy', $current_page ?? '') ?>">Strategy</a>
        <a href="<?= SITE_URL ?>/campaigns.php" class="<?= is_active('campaigns', $current_page ?? '') ?>">Campaigns</a>
        <a href="<?= SITE_URL ?>/how-to-help.php" class="<?= is_active('help', $current_page ?? '') ?>">How You Can Help</a>
        <a href="<?= SITE_URL ?>/contact.php" class="<?= is_active('contact', $current_page ?? '') ?>">Contact Us</a>
        <a href="<?= SITE_URL ?>/developers.php" class="<?= is_active('developers', $current_page ?? '') ?>">Developers</a>
      </div>
      <div class="row" style="gap:1rem">
        <?php if ($loggedIn): ?>
          <a href="<?= SITE_URL ?>/dashboard/index.php" class="btn" style="padding: 0.6rem 1.25rem; font-size: 0.8rem; border-radius: 10px; background: var(--secondary);">Dashboard</a>
          <?php if ($isAdmin): ?>
            <a href="<?= SITE_URL ?>/admin.php" class="btn" style="padding: 0.6rem 1.25rem; font-size: 0.8rem; border-radius: 10px; background: #7c3aed;"><i class="fa-solid fa-gear"></i> Admin</a>
          <?php endif; ?>
          <button class="btn alt" id="logoutBtn" style="padding: 0.6rem 1.25rem; font-size: 0.8rem; border-radius: 10px; color: var(--danger); border-color: var(--danger);">Logout</button>
        <?php else: ?>
          <button class="btn" id="openSignup" style="padding: 0.6rem 1.25rem; font-size: 0.8rem; border-radius: 10px;">Sign Up Now</button>
        <?php endif; ?>
        <span id="visitorCount" class="badge" style="background:var(--slate-700)">...</span>
      </div>
    </div>
  </nav>
