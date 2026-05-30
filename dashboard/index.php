<?php
$pageTitle = 'Dashboard | PlasticPollutions';
$current_page = 'dashboard';
require_once __DIR__ . '/../includes/templates/header.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit;
}

$userId = (int) $_SESSION['user_id'];
$pdo = db();

// Fetch user's active pledges
$stmt = $pdo->prepare('SELECT pledge_type, pledge_text, pledge_date FROM pledges WHERE user_id = ? ORDER BY pledge_date ASC');
$stmt->execute([$userId]);
$userPledges = $stmt->fetchAll();

// Fetch volunteer status if applicable
$volStmt = $pdo->prepare('SELECT status, registered_at FROM volunteers WHERE user_id = ? ORDER BY registered_at DESC LIMIT 1');
$volStmt->execute([$userId]);
$volunteerRecord = $volStmt->fetch();
?>

<div class="wrap" style="margin: 3rem auto; display: flex; gap: 2rem; min-height: 60vh;">
  <!-- Sidebar -->
  <aside style="width: 250px; flex-shrink: 0;">
    <div class="card" style="padding: 1.5rem;">
      <h3 style="margin-top: 0; color: var(--primary); font-size: 1.25rem;">My Account</h3>
      <nav style="display: flex; flex-direction: column; gap: 0.5rem; margin-top: 1.5rem;">
        <a href="index.php" class="btn" style="text-align: left; justify-content: flex-start;">Overview</a>
        <a href="profile.php" class="btn alt" style="text-align: left; justify-content: flex-start; background: transparent; border: 1px solid var(--slate-200);">Edit Profile</a>
        <a href="change-password.php" class="btn alt" style="text-align: left; justify-content: flex-start; background: transparent; border: 1px solid var(--slate-200);">Security</a>
        <a href="delete-account.php" class="btn alt" style="text-align: left; justify-content: flex-start; color: var(--danger); background: transparent; border: 1px solid var(--slate-200);">Danger Zone</a>
      </nav>
    </div>
  </aside>

  <!-- Main Content -->
  <main style="flex: 1;">
    <div class="card">
      <h2 style="font-size: 2rem; color: var(--slate-900); margin-bottom: 0.5rem;">Welcome back, <?= h($userName) ?>!</h2>
      <p class="muted">Manage your account settings and track your environmental impact.</p>
      
      <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem; margin-top: 2rem;">
        
        <!-- Member ID Card -->
        <div style="background: var(--slate-50); padding: 1.5rem; border-radius: var(--radius); border: 1px solid var(--slate-200); display: flex; flex-direction: column; justify-content: space-between;">
          <div>
            <div style="font-size: 2rem; font-weight: 800; color: var(--primary); line-height: 1;">ID</div>
            <div style="color: var(--slate-500); font-weight: 600; margin-top: 0.5rem; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em;">Your Member ID</div>
          </div>
          <div style="margin-top: 1.5rem; font-family: monospace; font-size: 1.25rem; background: #fff; padding: 0.5rem; text-align: center; border-radius: 8px; border: 1px dashed var(--slate-300);"><?= h($userPuid) ?></div>
        </div>

        <!-- Volunteer Status Card -->
        <div style="background: var(--slate-50); padding: 1.5rem; border-radius: var(--radius); border: 1px solid var(--slate-200); display: flex; flex-direction: column; justify-content: space-between;">
          <div>
            <div style="font-size: 2rem; font-weight: 800; color: var(--secondary); line-height: 1;"><i class="fa-solid fa-handshake"></i></div>
            <div style="color: var(--slate-500); font-weight: 600; margin-top: 0.5rem; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em;">Volunteer Status</div>
          </div>
          <div style="margin-top: 1.5rem;">
            <?php if ($volunteerRecord): ?>
              <?php
              $status = $volunteerRecord['status'];
              $badgeClass = 'bg-warning';
              $badgeStyle = 'background: #f59e0b; color: #fff; padding: 0.25rem 0.75rem; border-radius: 999px; font-weight: 700; font-size: 0.8rem;';
              if ($status === 'approved') {
                  $badgeStyle = 'background: #10b981; color: #fff; padding: 0.25rem 0.75rem; border-radius: 999px; font-weight: 700; font-size: 0.8rem;';
              } elseif ($status === 'active') {
                  $badgeStyle = 'background: #059669; color: #fff; padding: 0.25rem 0.75rem; border-radius: 999px; font-weight: 700; font-size: 0.8rem;';
              }
              ?>
              <div style="display: flex; justify-content: space-between; align-items: center;">
                <span class="muted" style="font-size: 0.85rem;">Status:</span>
                <span style="<?= $badgeStyle ?>"><?= ucfirst($status) ?></span>
              </div>
            <?php else: ?>
              <div style="text-align: center;">
                <a href="<?= SITE_URL ?>/how-to-help.php#volunteer-form-section" class="btn alt btn-sm" style="font-size: 0.8rem; padding: 0.4rem 1rem; width: 100%;">Sign Up as Volunteer</a>
              </div>
            <?php endif; ?>
          </div>
        </div>

      </div>

      <!-- Pledges Card -->
      <div style="margin-top: 2rem; background: var(--slate-50); padding: 2rem; border-radius: var(--radius); border: 1px solid var(--slate-200);">
        <h3 style="margin-top: 0; color: var(--slate-900); font-size: 1.25rem; font-weight: 700; display: flex; align-items: center; gap: 0.5rem;">
          <i class="fa-solid fa-leaf" style="color: var(--primary);"></i> My Pledges
        </h3>
        
        <?php if (!empty($userPledges)): ?>
          <p class="muted" style="font-size: 0.9rem; margin-bottom: 1.5rem;">You have committed to the following environmental pledges:</p>
          <ul style="list-style: none; padding: 0; margin: 0 0 2rem 0; display: grid; gap: 0.75rem;">
            <?php foreach ($userPledges as $pledge): ?>
              <li style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.95rem; color: var(--slate-700);">
                <i class="fa-solid fa-circle-check" style="color: var(--primary);"></i>
                <?= h($pledge['pledge_text']) ?>
              </li>
            <?php endforeach; ?>
          </ul>
          
          <div style="border-top: 1px solid var(--slate-200); padding-top: 1.5rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
            <span class="muted" style="font-size: 0.85rem;"><i class="fa-solid fa-award"></i> Pledges locked in. Thank you for your commitment!</span>
            <a href="<?= SITE_URL ?>/pledge-certificate.php" class="btn" style="padding: 0.6rem 1.5rem; font-size: 0.85rem;"><i class="fa-solid fa-print"></i> Get Pledge Certificate</a>
          </div>
        <?php else: ?>
          <p class="muted" style="font-size: 0.95rem; margin: 1rem 0 1.5rem 0;">You have not made any plastic-free pledges yet. Take the first step and commit to change!</p>
          <a href="<?= SITE_URL ?>/how-to-help.php" class="btn" style="padding: 0.6rem 1.5rem; font-size: 0.85rem;">Browse & Take Pledges</a>
        <?php endif; ?>
      </div>

    </div>
  </main>
</div>

<?php require_once __DIR__ . '/../includes/templates/footer.php'; ?>
