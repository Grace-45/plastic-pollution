<?php
$pageTitle = 'Reset Password | PlasticPollutions';
$current_page = 'login';
include __DIR__ . '/includes/templates/header.php';

$token = $_GET['token'] ?? '';
?>

<main class="wrap" style="display: flex; justify-content: center; align-items: center; min-height: 60vh; padding: 2rem;">
  <div class="card" style="width: 100%; max-width: 500px;">
    
    <?php if ($token): ?>
      <h2 style="text-align: center; margin-bottom: 0.5rem;">Create New Password</h2>
      <p class="muted" style="text-align: center; margin-bottom: 2rem;">Enter your new password below.</p>
      
      <form id="resetForm">
        <input type="hidden" id="resetToken" value="<?= h($token) ?>">
        <div class="form-group">
          <label>New Password (min 8 characters)</label>
          <input type="password" id="newPass" placeholder="••••••••" required>
        </div>
        <div id="resetMsg" class="notice"></div>
        <button type="submit" class="btn" id="resetBtn" style="width: 100%; margin-top: 1rem;">Reset Password</button>
      </form>
      
    <?php else: ?>
      <h2 style="text-align: center; margin-bottom: 0.5rem;">Forgot Password?</h2>
      <p class="muted" style="text-align: center; margin-bottom: 2rem;">Enter your email address and we'll send you a link to reset your password.</p>
      
      <form id="requestForm">
        <div class="form-group">
          <label>Email Address</label>
          <input type="email" id="reqEmail" placeholder="you@example.com" required>
        </div>
        <div id="reqMsg" class="notice"></div>
        <button type="submit" class="btn" id="reqBtn" style="width: 100%; margin-top: 1rem;">Send Reset Link</button>
      </form>
      
      <div style="text-align: center; margin-top: 2rem;">
        <a href="index.php" style="color: var(--slate-500); text-decoration: none; font-size: 0.9rem;">&larr; Back to Login</a>
      </div>
    <?php endif; ?>
    
  </div>
</main>

<script>
  window.addEventListener('DOMContentLoaded', () => {
    const requestForm = document.getElementById('requestForm');
    const resetForm = document.getElementById('resetForm');
    
    if (requestForm) {
      const reqBtn = document.getElementById('reqBtn');
      const reqMsg = document.getElementById('reqMsg');
      
      requestForm.onsubmit = async (e) => {
        e.preventDefault();
        try {
          reqBtn.disabled = true;
          reqBtn.textContent = 'Sending...';
          
          const res = await fetch('api.php?action=password_reset_request', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
              csrf: <?= json_encode($csrf) ?>,
              email: document.getElementById('reqEmail').value.trim()
            })
          });
          
          const data = await res.json();
          if (!res.ok || !data.ok) throw data;
          
          msg(reqMsg, data.message);
          
          // For local development, automatically redirect using the dev token
          if (data.dev_token) {
            setTimeout(() => {
              window.location.href = 'reset-password.php?token=' + data.dev_token;
            }, 3000);
          }
        } catch (err) {
          msg(reqMsg, err.message || 'Failed to send reset link', false);
        } finally {
          reqBtn.disabled = false;
          reqBtn.textContent = 'Send Reset Link';
        }
      };
    }
    
    if (resetForm) {
      const resetBtn = document.getElementById('resetBtn');
      const resetMsg = document.getElementById('resetMsg');
      
      resetForm.onsubmit = async (e) => {
        e.preventDefault();
        try {
          resetBtn.disabled = true;
          resetBtn.textContent = 'Resetting...';
          
          const res = await fetch('api.php?action=password_reset_confirm', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
              csrf: <?= json_encode($csrf) ?>,
              token: document.getElementById('resetToken').value,
              new_password: document.getElementById('newPass').value
            })
          });
          
          const data = await res.json();
          if (!res.ok || !data.ok) throw data;
          
          msg(resetMsg, data.message);
          
          setTimeout(() => {
            window.location.href = 'index.php';
          }, 3000);
        } catch (err) {
          msg(resetMsg, err.message || 'Failed to reset password', false);
        } finally {
          resetBtn.disabled = false;
          resetBtn.textContent = 'Reset Password';
        }
      };
    }
  });
</script>

<?php include __DIR__ . '/includes/templates/footer.php'; ?>
