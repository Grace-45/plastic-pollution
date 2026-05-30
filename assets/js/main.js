async function api(action, payload = {}, method = 'POST') {
  const opts = { method, headers: { 'Content-Type': 'application/json' } };
  if (method === 'POST') opts.body = JSON.stringify(payload);
  
  const baseUrl = window.siteUrl || '';
  const url = action.startsWith('http') || action.startsWith('/') ? action : `${baseUrl}/api.php?action=${action}`;
  
  const res = await fetch(url, opts);
  const data = await res.json().catch(() => ({ ok: false, message: 'Server error' }));
  if (!res.ok || !data.ok) throw data;
  return data;
}

async function loadVisitorCount() {
  try {
    const data = await api('visit', {}, 'GET');
    const el = document.getElementById('visitorCount');
    if (el) el.textContent = `Visits: ${data.visits}`;
  } catch (_) {}
}

function msg(el, text, good = true) {
  if (!el) return;
  el.textContent = text;
  el.className = 'notice ' + (good ? 'ok' : 'fail');
  el.style.display = 'block';
}

async function register() {
  const suMsg = document.getElementById('suMsg');
  const btn = document.getElementById('signupBtn');
  const modal = document.getElementById('signupModal');
  try {
    btn.disabled = true; btn.textContent = 'Creating...';
    const data = await api(`${window.siteUrl}/processing/register.php`, {
      csrf: window.csrfToken,
      first_name: document.getElementById('suFirst').value.trim(),
      last_name: document.getElementById('suLast').value.trim(),
      email: document.getElementById('suEmail').value.trim(),
      password: document.getElementById('suPass').value
    });
    msg(suMsg, data.message);
    document.getElementById('suFirst').value=''; 
    document.getElementById('suLast').value=''; 
    document.getElementById('suEmail').value=''; 
    document.getElementById('suPass').value='';
    setTimeout(() => modal.style.display = 'none', 3000);
  } catch (e) { msg(suMsg, e.message || 'Registration failed', false); }
  finally { btn.disabled = false; btn.textContent = 'Create Account'; }
}

window.addEventListener('DOMContentLoaded', () => {
  loadVisitorCount();
  
  // Global Modal Triggers
  const openBtn = document.getElementById('openSignup');
  const modal = document.getElementById('signupModal');
  if (openBtn && modal) {
    openBtn.onclick = () => modal.style.display = 'flex';
  }
  
  const signupBtn = document.getElementById('signupBtn');
  if (signupBtn) signupBtn.onclick = register;

  // Global Logout
  const logoutBtn = document.getElementById('logoutBtn');
  if (logoutBtn) {
    logoutBtn.onclick = async () => {
      try {
        await api(`${window.siteUrl}/processing/logout.php`, { csrf: window.csrfToken });
      } catch(_) {}
      location.href = 'index.php';
    };
  }
});
