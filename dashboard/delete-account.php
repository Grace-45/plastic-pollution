<?php
$pageTitle = 'Danger Zone | Dashboard';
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
        <a href="change-password.php" class="btn alt" style="text-align: left; justify-content: flex-start; background: transparent; border: 1px solid var(--slate-200);">Security</a>
        <a href="delete-account.php" class="btn" style="text-align: left; justify-content: flex-start; background: var(--danger); color: #fff;">Danger Zone</a>
      </nav>
    </div>
  </aside>

  <!-- Main Content -->
  <main style="flex: 1;">
    <div class="card" style="border-color: #fca5a5;">
      <h2 style="color: var(--danger);">Delete Account</h2>
      <p class="muted">Once you delete your account, there is no going back. Please be certain.</p>
      
      <div id="delMsg" class="notice"></div>
      
      <div class="form-group" style="margin-top: 2rem;">
        <label>To verify, type <span style="color:var(--danger)">DELETE</span> below:</label>
        <input type="text" id="delVerify" placeholder="DELETE">
      </div>
      
      <button class="btn" id="delBtn" style="margin-top: 1rem; background: var(--danger);">Permanently Delete My Account</button>
    </div>
  </main>
</div>

<script>
document.getElementById('delBtn').onclick = async function() {
    const msgEl = document.getElementById('delMsg');
    if (document.getElementById('delVerify').value !== 'DELETE') {
        return msg(msgEl, 'Please type DELETE to confirm', false);
    }
    if (!confirm('Are you absolutely sure? This action cannot be undone.')) return;
    
    try {
        this.disabled = true;
        this.textContent = 'Deleting...';
        await api('account_delete', { csrf: window.csrfToken });
        location.href = '../index.php';
    } catch (e) {
        msg(msgEl, e.message || 'Failed to delete account', false);
        this.disabled = false;
        this.textContent = 'Permanently Delete My Account';
    }
};
</script>

<?php require_once __DIR__ . '/../includes/templates/footer.php'; ?>
