<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/includes/config/database.php';
require_once __DIR__ . '/includes/functions/auth.php';
require_once __DIR__ . '/includes/functions/validation.php';

// Force authentication
$userId = current_user_id();
if (!$userId) {
    header('Location: ' . SITE_URL . '/index.php');
    exit;
}

$pdo = db();
$stmt = $pdo->prepare('SELECT p.pledge_type, p.pledge_text, p.pledge_date FROM pledges p WHERE p.user_id = ? ORDER BY p.pledge_date ASC');
$stmt->execute([$userId]);
$userPledges = $stmt->fetchAll();

if (empty($userPledges)) {
    // No pledges taken yet, redirect to help page
    header('Location: ' . SITE_URL . '/how-to-help.php?error=no_pledges');
    exit;
}

$userName = trim(($_SESSION['user_name'] ?? 'Environmental Advocate'));
$memberId = ($_SESSION['puid'] ?? 'PU------');
// Find the date of the first pledge
$pledgeDateStr = $userPledges[0]['pledge_date'];
$pledgeDate = new DateTime($pledgeDateStr);
$formattedDate = $pledgeDate->format('F j, Y');

$pageTitle = 'Pledge Certificate — PlasticPollutions';
$current_page = 'dashboard';
include __DIR__ . '/includes/templates/header.php';
?>

<style>
  /* ─── Certificate styles ────────────────────────────────────── */
  .cert-container {
    max-width: 900px;
    margin: 4rem auto;
    padding: 0 1.5rem;
  }

  .cert-frame {
    background: #fff;
    border: 12px double var(--primary);
    border-radius: 4px;
    padding: 4rem;
    position: relative;
    box-shadow: var(--shadow-lg);
    text-align: center;
    background-image: radial-gradient(circle, rgba(16, 185, 129, 0.02) 1px, transparent 1px);
    background-size: 24px 24px;
  }

  .cert-corner-tl, .cert-corner-tr, .cert-corner-bl, .cert-corner-br {
    position: absolute;
    width: 30px;
    height: 30px;
    border: 4px solid var(--primary-dark);
  }
  .cert-corner-tl { top: 15px; left: 15px; border-right: none; border-bottom: none; }
  .cert-corner-tr { top: 15px; right: 15px; border-left: none; border-bottom: none; }
  .cert-corner-bl { bottom: 15px; left: 15px; border-right: none; border-top: none; }
  .cert-corner-br { bottom: 15px; right: 15px; border-left: none; border-top: none; }

  .cert-header {
    font-family: 'Poppins', sans-serif;
    color: var(--primary-dark);
    margin-bottom: 2rem;
  }
  .cert-header .logo-icon {
    font-size: 3rem;
    color: var(--primary);
    margin-bottom: 0.5rem;
    display: inline-block;
  }
  .cert-header h1 {
    font-size: 2.25rem;
    font-weight: 800;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    margin: 0;
  }
  .cert-header p {
    font-size: 0.9rem;
    font-weight: 600;
    color: var(--slate-500);
    letter-spacing: 0.25em;
    text-transform: uppercase;
    margin-top: 0.25rem;
  }

  .cert-body {
    margin: 2.5rem 0;
  }
  .cert-body .presented {
    font-size: 1.1rem;
    font-style: italic;
    color: var(--slate-500);
    margin-bottom: 1rem;
  }
  .cert-body .recipient-name {
    font-family: 'Poppins', sans-serif;
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--slate-900);
    border-bottom: 2px solid var(--slate-300);
    display: inline-block;
    padding-bottom: 0.5rem;
    margin-bottom: 1.5rem;
    min-width: 300px;
    max-width: 100%;
  }
  .cert-body .statement {
    font-size: 1.1rem;
    line-height: 1.6;
    max-width: 650px;
    margin: 0 auto 2rem;
    color: var(--slate-700);
  }

  .cert-commitments {
    background: var(--slate-50);
    border: 1px solid var(--slate-200);
    border-radius: 12px;
    padding: 2rem;
    text-align: left;
    max-width: 600px;
    margin: 0 auto 3rem;
  }
  .cert-commitments h3 {
    margin-top: 0;
    margin-bottom: 1rem;
    color: var(--slate-800);
    font-size: 1rem;
    text-align: center;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    border-bottom: 1px solid var(--slate-200);
    padding-bottom: 0.5rem;
  }
  .cert-commitments ul {
    list-style: none;
    padding: 0;
    margin: 0;
  }
  .cert-commitments li {
    padding: 0.5rem 0;
    font-size: 0.95rem;
    color: var(--slate-700);
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
  }
  .cert-commitments li i {
    color: var(--primary);
    margin-top: 0.2rem;
  }

  .cert-footer {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    max-width: 650px;
    margin: 0 auto;
    gap: 2rem;
  }
  .cert-signature, .cert-date {
    flex: 1;
    border-top: 1px solid var(--slate-300);
    padding-top: 0.5rem;
    font-size: 0.85rem;
    color: var(--slate-600);
  }
  .cert-signature-name {
    font-family: 'Poppins', sans-serif;
    font-weight: 700;
    color: var(--slate-800);
  }
  .cert-seal {
    width: 100px;
    height: 100px;
    background: radial-gradient(circle, #f59e0b 60%, #d97706 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 1.75rem;
    position: relative;
    box-shadow: 0 4px 10px rgba(217, 119, 6, 0.4);
    transform: translateY(-10px);
  }
  .cert-seal::before {
    content: '';
    position: absolute;
    inset: -6px;
    border: 2px dashed #f59e0b;
    border-radius: 50%;
  }
  .cert-seal-ribbon-l, .cert-seal-ribbon-r {
    position: absolute;
    width: 20px;
    height: 60px;
    background: #d97706;
    z-index: -1;
    bottom: -30px;
  }
  .cert-seal-ribbon-l {
    left: 25px;
    transform: rotate(15deg);
    clip-path: polygon(0% 0%, 100% 0%, 100% 100%, 50% 85%, 0% 100%);
  }
  .cert-seal-ribbon-r {
    right: 25px;
    transform: rotate(-15deg);
    clip-path: polygon(0% 0%, 100% 0%, 100% 100%, 50% 85%, 0% 100%);
  }

  .cert-actions {
    text-align: center;
    margin-top: 2rem;
    display: flex;
    justify-content: center;
    gap: 1rem;
  }

  /* ─── Media Print Query ─────────────────────────────────────── */
  @media print {
    body {
      background: #fff;
      color: #000;
    }
    nav, footer, .cert-actions, .cert-corner-tl, .cert-corner-tr, .cert-corner-bl, .cert-corner-br {
      display: none !important;
    }
    .cert-container {
      margin: 0;
      padding: 0;
      max-width: 100%;
    }
    .cert-frame {
      border: 8px double #1b5e20;
      box-shadow: none;
      padding: 2rem;
      background: none;
    }
    .cert-commitments {
      border: 1px solid #ccc;
      background: #fafafa;
    }
  }
</style>

<div class="cert-container">
  <div class="cert-frame">
    <!-- Corner Borders -->
    <div class="cert-corner-tl"></div>
    <div class="cert-corner-tr"></div>
    <div class="cert-corner-bl"></div>
    <div class="cert-corner-br"></div>

    <!-- Header -->
    <div class="cert-header">
      <div class="logo-icon"><i class="fa-solid fa-leaf"></i></div>
      <h1>Certificate of Commitment</h1>
      <p>PlasticPollutions Action Group</p>
    </div>

    <!-- Body -->
    <div class="cert-body">
      <div class="presented">This certificate is proudly presented to</div>
      <div class="recipient-name"><?= h($userName) ?></div>
      <div class="statement">
        for dedicating personal action and commitment to reducing plastic pollution, preserving our campus ecosystems,
        and advocating for a sustainable, plastic-free future at Pentecost University.
      </div>

      <!-- Commitments List -->
      <div class="cert-commitments">
        <h3>Pledged Commitments</h3>
        <ul>
          <?php foreach ($userPledges as $pledge): ?>
            <li>
              <i class="fa-solid fa-circle-check"></i>
              <span><?= h($pledge['pledge_text']) ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>

    <!-- Footer -->
    <div class="cert-footer">
      <div class="cert-date">
        <div>Date of Pledge</div>
        <div style="font-weight: 700; color: var(--slate-800); margin-top: 0.25rem;"><?= $formattedDate ?></div>
      </div>
      
      <!-- Gold Seal -->
      <div class="cert-seal">
        <i class="fa-solid fa-medal"></i>
        <div class="cert-seal-ribbon-l"></div>
        <div class="cert-seal-ribbon-r"></div>
      </div>

      <div class="cert-signature">
        <div>Authorized Signature</div>
        <div class="cert-signature-name" style="margin-top: 0.25rem;">Pentecost University Executive</div>
      </div>
    </div>
  </div>

  <!-- Actions -->
  <div class="cert-actions">
    <a href="<?= SITE_URL ?>/dashboard/index.php" class="btn alt"><i class="fa-solid fa-arrow-left"></i> Back to Dashboard</a>
    <button class="btn" onclick="window.print()"><i class="fa-solid fa-print"></i> Print / Save as PDF</button>
  </div>
</div>

<?php include __DIR__ . '/includes/templates/footer.php'; ?>
