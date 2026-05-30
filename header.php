<?php
declare(strict_types=1);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/db.php';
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
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary: #10b981;
      --primary-dark: #059669;
      --secondary: #0ea5e9;
      --dark: #0f172a;
      --light: #f8fafc;
      --slate-50: #f8fafc;
      --slate-100: #f1f5f9;
      --slate-200: #e2e8f0;
      --slate-300: #cbd5e1;
      --slate-400: #94a3b8;
      --slate-500: #64748b;
      --slate-600: #475569;
      --slate-700: #334155;
      --slate-800: #1e293b;
      --slate-900: #0f172a;
      --danger: #ef4444;
      --success: #22c55e;
      --glass: rgba(255, 255, 255, 0.7);
      --glass-dark: rgba(15, 23, 42, 0.8);
      --shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
      --shadow-lg: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 10px 10px -5px rgb(0 0 0 / 0.04);
      --radius: 16px;
    }

    * { box-sizing: border-box; }
    body { 
      margin: 0; 
      font-family: 'Inter', system-ui, sans-serif; 
      background: var(--light); 
      color: var(--slate-800); 
      line-height: 1.6;
    }
    
    .wrap { max-width: 1200px; margin: 0 auto; padding: 0 1.5rem; }
    .row { display: flex; gap: 1rem; flex-wrap: wrap; align-items: center; }

    /* Navigation */
    nav { 
      position: sticky; 
      top: 0; 
      background: var(--glass-dark); 
      backdrop-filter: blur(12px);
      color: #fff; 
      padding: 0.75rem 0; 
      z-index: 1000;
      box-shadow: var(--shadow);
    }
    .nav-wrap { 
      max-width: 1400px; margin: 0 auto; padding: 0 1.5rem; 
      display: flex; justify-content: space-between; align-items: center; 
      flex-wrap: wrap; gap: 1rem;
    }
    .nav-links { display: flex; gap: 1.5rem; align-items: center; }
    .nav-links a { 
      color: rgba(255,255,255,0.7); text-decoration: none; font-weight: 600; 
      font-size: 0.85rem; transition: all 0.2s; padding: 0.5rem 0;
      border-bottom: 2px solid transparent;
    }
    .nav-links a:hover { color: #fff; }
    .nav-links a.active-link { color: #fff; border-bottom-color: var(--primary); }

    /* Hero Section */
    .hero { 
      background: linear-gradient(135deg, #064e3b, #0d9488); 
      color: #fff; border-radius: 32px; padding: 5rem 2rem; margin: 2rem 0;
      text-align: center; box-shadow: var(--shadow-lg); position: relative; overflow: hidden;
    }
    .hero::before {
      content: ''; position: absolute; inset: 0;
      background: url('https://www.transparenttextures.com/patterns/cubes.png');
      opacity: 0.1; pointer-events: none;
    }
    .hero h1 { font-size: clamp(2.5rem, 6vw, 4rem); font-weight: 800; letter-spacing: -0.03em; margin: 0 0 1.5rem; line-height: 1.1; }
    .hero p { font-size: 1.25rem; opacity: 0.9; max-width: 700px; margin: 0 auto; }

    /* Layout Grid */
    .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 2rem; margin: 2rem 0; }

    /* Cards */
    .card { 
      background: #fff; border: 1px solid var(--slate-200); border-radius: 24px; 
      padding: 2.5rem; box-shadow: var(--shadow); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .card:hover { transform: translateY(-6px); box-shadow: var(--shadow-lg); }
    .card h2 { font-size: 1.75rem; font-weight: 800; color: var(--slate-900); margin: 0 0 1.25rem; letter-spacing: -0.02em; }
    .muted { color: var(--slate-500); font-size: 0.95rem; }

    /* Stats Section */
    .stats-container { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2.5rem; margin: 4rem 0; text-align: center; }
    .stat-item h3 { font-size: 3rem; font-weight: 800; color: var(--primary); margin: 0; line-height: 1; }
    .stat-item p { font-weight: 700; color: var(--slate-500); margin: 0.75rem 0 0; text-transform: uppercase; letter-spacing: 0.1em; font-size: 0.8rem; }

    /* Forms */
    .form-group { margin-bottom: 1.5rem; }
    label { font-size: 0.875rem; font-weight: 700; display: block; margin-bottom: 0.6rem; color: var(--slate-700); }
    input, textarea, select { 
      width: 100%; padding: 0.85rem 1.25rem; border: 1px solid var(--slate-200); 
      border-radius: 12px; font-family: inherit; font-size: 1rem; background: var(--slate-50);
      transition: all 0.2s;
    }
    input:focus, textarea:focus, select:focus { 
      outline: none; border-color: var(--primary); background: #fff;
      box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
    }

    /* Buttons */
    .btn { 
      border: none; border-radius: 12px; padding: 0.85rem 2rem; cursor: pointer; 
      font-weight: 700; font-family: inherit; transition: all 0.2s;
      display: inline-flex; align-items: center; justify-content: center; gap: 0.75rem;
      text-decoration: none; font-size: 0.95rem;
    }
    .btn:active { transform: scale(0.98); }
    .btn { background: var(--primary); color: #fff; }
    .btn:hover { background: var(--primary-dark); box-shadow: 0 10px 15px -3px rgba(16, 185, 129, 0.3); }
    .btn.alt { background: var(--slate-200); color: var(--slate-800); }
    .btn.alt:hover { background: var(--slate-300); }
    .btn:disabled { opacity: 0.6; cursor: not-allowed; }

    /* Notice/Messages */
    .notice { padding: 1.25rem; border-radius: 12px; margin: 1.5rem 0; font-size: 0.95rem; display: none; font-weight: 600; }
    .ok   { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
    .err,
    .fail { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

    /* Slider */
    .slider { height: 400px; position: relative; overflow: hidden; border-radius: 24px; box-shadow: var(--shadow); }
    .slide { 
      position: absolute; inset: 0; display: flex; flex-direction: column; justify-content: center; 
      align-items: center; color: #fff; opacity: 0; transition: opacity 1s cubic-bezier(0.4, 0, 0.2, 1);
      background-size: cover; background-position: center; text-align: center; padding: 3rem;
    }
    .slide.active { opacity: 1; }
    .slide::after { content: ''; position: absolute; inset: 0; background: linear-gradient(to bottom, rgba(0,0,0,0.2), rgba(0,0,0,0.7)); z-index: 1; }
    .slide > * { position: relative; z-index: 2; }
    .slide h3 { font-size: 2.5rem; font-weight: 800; margin: 0 0 1rem; letter-spacing: -0.02em; }
    .slide p { font-size: 1.2rem; opacity: 0.9; max-width: 600px; }

    /* Tables */
    .table { width: 100%; border-collapse: separate; border-spacing: 0; margin: 1.5rem 0; }
    .table th { text-align: left; padding: 1rem; background: var(--slate-50); color: var(--slate-600); font-weight: 700; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.1em; border-bottom: 2px solid var(--slate-100); }
    .table td { padding: 1rem; border-bottom: 1px solid var(--slate-100); font-size: 0.95rem; }
    .table tr:last-child td { border-bottom: none; }

    /* Badges */
    .badge { background: var(--primary); color: #fff; padding: 0.35rem 1rem; border-radius: 999px; font-size: 0.75rem; font-weight: 800; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }

    footer { padding: 5rem 0; background: var(--slate-900); color: var(--slate-400); margin-top: 5rem; text-align: center; }
  </style>
</head>
<body>
  <nav>
    <div class="nav-wrap">
      <strong style="font-size: 1.25rem; letter-spacing: -0.03em; font-weight: 800; color: #fff;">PlasticPollutions</strong>
      <div class="nav-links">
        <a href="index.php" class="<?= is_active('home', $current_page ?? '') ?>">Home</a>
        <a href="about-plastic.php" class="<?= is_active('about', $current_page ?? '') ?>">About Plastic</a>
        <a href="strategy.php" class="<?= is_active('strategy', $current_page ?? '') ?>">Strategy</a>
        <a href="campaigns.php" class="<?= is_active('campaigns', $current_page ?? '') ?>">Campaigns</a>
        <a href="latest.php" class="<?= is_active('news', $current_page ?? '') ?>">News</a>
        <a href="how-to-help.php" class="<?= is_active('help', $current_page ?? '') ?>">How to Help</a>
        <a href="contact.php" class="<?= is_active('contact', $current_page ?? '') ?>">Contact</a>
        <a href="developers.php" class="<?= is_active('developers', $current_page ?? '') ?>">Developers</a>
      </div>
      <div class="row" style="gap:1rem">
        <?php if ($loggedIn): ?>
          <a href="dashboard.php" class="btn" style="padding: 0.6rem 1.25rem; font-size: 0.8rem; border-radius: 10px; background: var(--secondary);">Dashboard</a>
          <?php if ($isAdmin): ?>
            <a href="admin.php" class="btn" style="padding: 0.6rem 1.25rem; font-size: 0.8rem; border-radius: 10px; background: #7c3aed;">⚙ Admin</a>
          <?php endif; ?>
          <button class="btn alt" id="logoutBtn" style="padding: 0.6rem 1.25rem; font-size: 0.8rem; border-radius: 10px; color: var(--danger); border-color: var(--danger);">Logout</button>
        <?php else: ?>
          <button class="btn" id="openSignup" style="padding: 0.6rem 1.25rem; font-size: 0.8rem; border-radius: 10px;">Join Us</button>
        <?php endif; ?>
        <span id="visitorCount" class="badge" style="background:var(--slate-700)">...</span>
      </div>
    </div>
  </nav>
