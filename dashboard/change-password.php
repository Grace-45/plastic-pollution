<?php
$pageTitle = 'Security | Dashboard';
$current_page = 'dashboard';
require_once __DIR__ . '/../includes/templates/header.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit;
}
?>

<div class="wrap" style="margin: 3rem auto; display: flex; gap: 2rem; min-height: 60vh;">
  <!-- Sidebar -->
  <aside style="width: 250px; flex-shrink: 0;">
    <div class="card" style="padding: 1.5rem;">
      <h3 style="margin-top: 0; color: var(--primary); font-size: 1.25rem;">My Account</h3>
      <nav style="display: flex; flex-direction: column; gap: 0.5rem; margin-top: 1.5rem;">
        <a href="index.php" class="btn alt" style="text-align: left; justify-content: flex-start; background: transparent; border: 1px solid var(--slate-200);">Overview</a>
        <a href="profile.php" class="btn alt" style="text-align: left; justify-content: flex-start; background: transparent; border: 1px solid var(--slate-200);">Edit Profile</a>
        <a href="change-password.php" class="btn" style="text-align: left; justify-content: flex-start;">Security</a>
        <a href="delete-account.php" class="btn alt" style="text-align: left; justify-content: flex-start; color: var(--danger); background: transparent; border: 1px solid var(--slate-200);">Danger Zone</a>
      </nav>
    </div>
  </aside>

  <!-- Main Content -->
  <main style="flex: 1;">
    <div class="card">
      <h2>Change Password</h2>
      <p class="muted">Ensure your account is using a long, random password to stay secure.</p>
      
      <div id="passMsg" class="notice"></div>
      
      <div class="form-group" style="margin-top: 2rem;">
        <label>Current Password</label>
        <input type="password" id="passCurrent">
      </div>
      <div class="form-group">
        <label>New Password</label>
        <input type="password" id="passNew">
      </div>
      <div class="form-group">
        <label>Confirm New Password</label>
        <input type="password" id="passConfirm">
      </div>
      
      <button class="btn" id="passSave" style="margin-top: 1rem;">Update Password</button>
    </div>
  </main>
</div>

<script>
document.getElementById('passSave').onclick = async function() {
    const msgEl = document.getElementById('passMsg');
    const newP = document.getElementById('passNew').value;
    const confP = document.getElementById('passConfirm').value;
    
    if (newP !== confP) {
        return msg(msgEl, 'New passwords do not match', false);
    }
    
    try {
        this.disabled = true;
        this.textContent = 'Updating...';
        const data = await api('password_change', {
            csrf: window.csrfToken,
            current_password: document.getElementById('passCurrent').value,
            new_password: newP
        });
        msg(msgEl, data.message);
        document.getElementById('passCurrent').value = '';
        document.getElementById('passNew').value = '';
        document.getElementById('passConfirm').value = '';
    } catch (e) {
        msg(msgEl, e.message || 'Failed to update password', false);
    } finally {
        this.disabled = false;
        this.textContent = 'Update Password';
    }
};
</script>

<?php require_once __DIR__ . '/../includes/templates/footer.php'; ?>
