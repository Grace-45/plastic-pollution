<?php
$pageTitle = 'Profile | Dashboard';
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
        <a href="profile.php" class="btn" style="text-align: left; justify-content: flex-start;">Edit Profile</a>
        <a href="change-password.php" class="btn alt" style="text-align: left; justify-content: flex-start; background: transparent; border: 1px solid var(--slate-200);">Security</a>
        <a href="delete-account.php" class="btn alt" style="text-align: left; justify-content: flex-start; color: var(--danger); background: transparent; border: 1px solid var(--slate-200);">Danger Zone</a>
      </nav>
    </div>
  </aside>

  <!-- Main Content -->
  <main style="flex: 1;">
    <div class="card">
      <h2>Profile Settings</h2>
      <p class="muted">Update your personal information and contact details.</p>
      
      <div id="profMsg" class="notice"></div>
      
      <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-top: 2rem;">
        <div class="form-group">
          <label>First Name</label>
          <input type="text" id="profFirst" required>
        </div>
        <div class="form-group">
          <label>Last Name</label>
          <input type="text" id="profLast" required>
        </div>
      </div>
      <div class="form-group">
        <label>Email Address</label>
        <input type="email" id="profEmail" required>
      </div>
      
      <button class="btn" id="profSave" style="margin-top: 1rem;">Save Changes</button>
    </div>
  </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', async () => {
    try {
        const data = await api('profile_get', {}, 'GET');
        document.getElementById('profFirst').value = data.user.first_name;
        document.getElementById('profLast').value = data.user.last_name;
        document.getElementById('profEmail').value = data.user.email;
    } catch (_) {}

    document.getElementById('profSave').onclick = async function() {
        const msgEl = document.getElementById('profMsg');
        try {
            this.disabled = true;
            this.textContent = 'Saving...';
            const data = await api('profile_update', {
                csrf: window.csrfToken,
                first_name: document.getElementById('profFirst').value.trim(),
                last_name: document.getElementById('profLast').value.trim(),
                email: document.getElementById('profEmail').value.trim()
            });
            msg(msgEl, data.message);
        } catch (e) {
            msg(msgEl, e.message || 'Failed to update', false);
        } finally {
            this.disabled = false;
            this.textContent = 'Save Changes';
        }
    };
});
</script>

<?php require_once __DIR__ . '/../includes/templates/footer.php'; ?>
