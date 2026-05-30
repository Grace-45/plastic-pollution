<?php
session_start();
require_once __DIR__ . '/includes/config/database.php';

// Guard: must be logged in as admin
if (empty($_SESSION['is_admin'])) {
    header('Location: index.php');
    exit;
}

$pageTitle    = 'Admin Panel | PlasticPollutions';
$current_page = 'admin';
$csrf         = csrf_token();
$userName     = $_SESSION['user_name'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= h($pageTitle) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --primary: #10b981; --danger: #ef4444; --warn: #f59e0b;
      --slate-50: #f8fafc; --slate-100: #f1f5f9; --slate-200: #e2e8f0;
      --slate-400: #94a3b8; --slate-500: #64748b; --slate-700: #334155;
      --slate-800: #1e293b; --slate-900: #0f172a;
    }
    body { font-family: 'Inter', sans-serif; background: var(--slate-900); color: #e2e8f0; display: flex; min-height: 100vh; }

    /* Sidebar */
    .sidebar { width: 260px; background: #0a1628; border-right: 1px solid #1e293b; display: flex; flex-direction: column; flex-shrink: 0; position: fixed; top: 0; left: 0; height: 100vh; overflow-y: auto; z-index: 100; }
    .sidebar-logo { padding: 1.75rem 1.5rem; border-bottom: 1px solid #1e293b; }
    .sidebar-logo strong { font-size: 1.1rem; font-weight: 800; color: var(--primary); }
    .sidebar-logo span { display: block; font-size: 0.75rem; color: var(--slate-500); margin-top: 0.25rem; }
    .nav-item { display: flex; align-items: center; gap: 0.75rem; padding: 0.85rem 1.5rem; cursor: pointer; border-left: 3px solid transparent; transition: all 0.2s; color: var(--slate-400); font-size: 0.9rem; font-weight: 600; }
    .nav-item:hover { background: #112240; color: #fff; }
    .nav-item.active { background: #112240; color: var(--primary); border-left-color: var(--primary); }
    .nav-item .icon { font-size: 1.1rem; width: 20px; text-align: center; }
    .sidebar-footer { margin-top: auto; padding: 1.5rem; border-top: 1px solid #1e293b; }

    /* Main */
    .main { margin-left: 260px; flex: 1; display: flex; flex-direction: column; min-height: 100vh; }
    .topbar { background: var(--slate-800); border-bottom: 1px solid #334155; padding: 1rem 2rem; display: flex; align-items: center; justify-content: space-between; }
    .topbar h2 { font-size: 1.1rem; font-weight: 700; }
    .content { padding: 2rem; flex: 1; }

    /* Panel tabs */
    .panel { display: none; }
    .panel.active { display: block; }
    h3.section-title { font-size: 1.25rem; margin-bottom: 1.5rem; padding-bottom: 0.75rem; border-bottom: 1px solid #334155; }

    /* Stats row */
    .stats-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.25rem; margin-bottom: 2rem; }
    .stat-box { background: var(--slate-800); border: 1px solid #334155; border-radius: 12px; padding: 1.5rem; }
    .stat-box .val { font-size: 2rem; font-weight: 800; color: var(--primary); }
    .stat-box .lbl { font-size: 0.8rem; color: var(--slate-400); margin-top: 0.25rem; }

    /* Table */
    .tbl-wrap { overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; font-size: 0.875rem; }
    th { text-align: left; padding: 0.75rem 1rem; background: #1a2a42; color: var(--slate-400); font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; }
    td { padding: 0.85rem 1rem; border-bottom: 1px solid #1e293b; vertical-align: middle; }
    tr:hover td { background: #1a2a42; }

    /* Badges */
    .badge { padding: 0.25rem 0.6rem; border-radius: 999px; font-size: 0.7rem; font-weight: 700; }
    .badge-green { background: #052e16; color: #34d399; }
    .badge-slate { background: #1e293b; color: var(--slate-400); }
    .badge-warn  { background: #451a03; color: #fbbf24; }

    /* Buttons */
    .btn { display: inline-block; padding: 0.5rem 1rem; border-radius: 8px; border: none; cursor: pointer; font-size: 0.8rem; font-weight: 700; transition: opacity 0.2s; font-family: inherit; }
    .btn:hover { opacity: 0.85; }
    .btn-primary { background: var(--primary); color: #fff; }
    .btn-danger  { background: var(--danger); color: #fff; }
    .btn-warn    { background: var(--warn); color: #000; }
    .btn-ghost   { background: transparent; border: 1px solid #334155; color: var(--slate-400); }

    /* Form */
    .form-group { margin-bottom: 1rem; }
    .form-group label { display: block; font-size: 0.8rem; font-weight: 700; color: var(--slate-400); margin-bottom: 0.4rem; }
    .form-group input, .form-group textarea { width: 100%; padding: 0.75rem; background: #1a2a42; border: 1px solid #334155; border-radius: 8px; color: #e2e8f0; font-family: inherit; font-size: 0.9rem; }
    .form-group textarea { resize: vertical; min-height: 120px; }
    .notice { padding: 0.75rem 1rem; border-radius: 8px; margin-bottom: 1rem; font-size: 0.875rem; display: none; }
    .notice.ok   { background: #052e16; color: #34d399; display: block; }
    .notice.fail { background: #450a0a; color: #fca5a5; display: block; }

    /* Card */
    .card { background: var(--slate-800); border: 1px solid #334155; border-radius: 16px; padding: 1.5rem; margin-bottom: 1.5rem; }

    /* Expandable message */
    .msg-preview { max-width: 300px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
  </style>
</head>
<body>

<aside class="sidebar">
  <div class="sidebar-logo">
    <strong>🌿 PlasticPollutions</strong>
    <span>Admin Control Panel</span>
  </div>
  <nav style="flex:1; padding-top:1rem;">
    <div class="nav-item active" onclick="showPanel('overview')"><span class="icon">📊</span> Overview</div>
    <div class="nav-item" onclick="showPanel('users')"><span class="icon">👥</span> Users</div>
    <div class="nav-item" onclick="showPanel('donations')"><span class="icon">💰</span> Donations</div>
    <div class="nav-item" onclick="showPanel('blog')"><span class="icon">📝</span> Blog Posts</div>
    <div class="nav-item" onclick="showPanel('messages')"><span class="icon">✉️</span> Messages</div>
  </nav>
  <div class="sidebar-footer">
    <div style="font-size:0.8rem; color:var(--slate-500); margin-bottom:0.75rem;">Logged in as <strong style="color:#e2e8f0"><?= h($userName) ?></strong></div>
    <a href="index.php" class="btn btn-ghost" style="width:100%; text-align:center; display:block; margin-bottom:0.5rem;">← Back to Site</a>
    <button class="btn btn-danger" style="width:100%;" onclick="logout()">Logout</button>
  </div>
</aside>

<div class="main">
  <div class="topbar">
    <h2 id="panelTitle">Overview</h2>
    <span style="font-size:0.8rem; color:var(--slate-500);"><?= date('l, F j Y') ?></span>
  </div>

  <div class="content">

    <!-- ── Overview ── -->
    <div class="panel active" id="panel-overview">
      <div class="stats-row" id="overviewStats">
        <div class="stat-box"><div class="val" id="statUsers">…</div><div class="lbl">Registered Users</div></div>
        <div class="stat-box"><div class="val" id="statDonations">GH₵ …</div><div class="lbl">Total Donations</div></div>
        <div class="stat-box"><div class="val" id="statPosts">…</div><div class="lbl">Blog Posts</div></div>
        <div class="stat-box"><div class="val" id="statMessages">…</div><div class="lbl">Contact Messages</div></div>
      </div>

      <!-- Export Panel -->
      <div style="background: var(--slate-800); border: 1px solid #334155; border-radius: 16px; padding: 1.75rem;">
        <h4 style="margin-bottom: 0.5rem; color: #e2e8f0;">📥 Data Exports</h4>
        <p style="font-size:0.85rem; color:var(--slate-400); margin-bottom:1.5rem;">Download data as CSV files compatible with Excel and Google Sheets.</p>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem;">
          <a href="export.php?type=users" class="btn btn-primary" style="text-align:center; text-decoration:none;">👥 Export Users</a>
          <a href="export.php?type=donations" class="btn btn-primary" style="text-align:center; text-decoration:none; background:#0ea5e9;">💰 Export Donations</a>
          <a href="export.php?type=messages" class="btn btn-primary" style="text-align:center; text-decoration:none; background:#8b5cf6;">✉️ Export Messages</a>
          <a href="export.php?type=pledges" class="btn btn-primary" style="text-align:center; text-decoration:none; background:#f59e0b; color:#000;">🤝 Export Pledges</a>
        </div>
      </div>
    </div>

    <!-- ── Users ── -->
    <div class="panel" id="panel-users">
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem; padding-bottom:0.75rem; border-bottom:1px solid #334155;">
        <h3 style="margin:0;">Registered Users</h3>
        <a href="export.php?type=users" class="btn btn-primary" style="text-decoration:none; padding:0.4rem 1rem; font-size:0.8rem;">⬇ Export CSV</a>
      </div>
      <div class="tbl-wrap">
        <table>
          <thead><tr><th>Name</th><th>Email</th><th>PUID</th><th>Donations</th><th>Role</th><th>Joined</th><th>Actions</th></tr></thead>
          <tbody id="usersTable"><tr><td colspan="7" style="text-align:center;color:var(--slate-400);padding:2rem;">Loading...</td></tr></tbody>
        </table>
      </div>
    </div>

    <!-- ── Donations ── -->
    <div class="panel" id="panel-donations">
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem; padding-bottom:0.75rem; border-bottom:1px solid #334155;">
        <h3 style="margin:0;">All Donations</h3>
        <a href="export.php?type=donations" class="btn btn-primary" style="text-decoration:none; padding:0.4rem 1rem; font-size:0.8rem; background:#0ea5e9;">⬇ Export CSV</a>
      </div>
      <div class="stats-row" style="grid-template-columns: 1fr 1fr;">
        <div class="stat-box"><div class="val" id="donGrandTotal">GH₵ …</div><div class="lbl">Total Raised</div></div>
        <div class="stat-box"><div class="val" id="donCount">…</div><div class="lbl">Total Transactions</div></div>
      </div>
      <div class="tbl-wrap">
        <table>
          <thead><tr><th>Donor</th><th>Email</th><th>Amount</th><th>Date</th></tr></thead>
          <tbody id="donationsTable"><tr><td colspan="4" style="text-align:center;color:var(--slate-400);padding:2rem;">Loading...</td></tr></tbody>
        </table>
      </div>
    </div>

    <!-- ── Blog ── -->
    <div class="panel" id="panel-blog">
      <h3 class="section-title">Blog Posts</h3>
      <div class="card">
        <h4 style="margin-bottom:1rem;">Publish New Post</h4>
        <div id="blogMsg" class="notice"></div>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
          <div class="form-group"><label>Title</label><input id="blogTitle" placeholder="Post title…"></div>
          <div class="form-group"><label>Author</label><input id="blogAuthor" placeholder="e.g. Admin Team" value="Admin"></div>
        </div>
        <div class="form-group"><label>Image URL (optional)</label><input id="blogImage" placeholder="https://…"></div>
        <div class="form-group"><label>Content</label><textarea id="blogContent" placeholder="Write the post content here…"></textarea></div>
        <button class="btn btn-primary" onclick="publishPost()">Publish Post</button>
      </div>

      <div class="tbl-wrap">
        <table>
          <thead><tr><th>Title</th><th>Author</th><th>Published</th><th>Actions</th></tr></thead>
          <tbody id="blogTable"><tr><td colspan="4" style="text-align:center;color:var(--slate-400);padding:2rem;">Loading...</td></tr></tbody>
        </table>
      </div>
    </div>

    <!-- ── Messages ── -->
    <div class="panel" id="panel-messages">
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem; padding-bottom:0.75rem; border-bottom:1px solid #334155;">
        <h3 style="margin:0;">Contact Messages</h3>
        <a href="export.php?type=messages" class="btn btn-primary" style="text-decoration:none; padding:0.4rem 1rem; font-size:0.8rem; background:#8b5cf6;">⬇ Export CSV</a>
      </div>
      <div class="tbl-wrap">
        <table>
          <thead><tr><th>Name</th><th>Email</th><th>Subject</th><th>Message</th><th>Date</th></tr></thead>
          <tbody id="messagesTable"><tr><td colspan="5" style="text-align:center;color:var(--slate-400);padding:2rem;">Loading...</td></tr></tbody>
        </table>
      </div>
    </div>

  </div><!-- /content -->
</div><!-- /main -->

<script>
  const csrf = <?= json_encode($csrf) ?>;

  // ── Helpers ──────────────────────────────────────────────────────
  async function api(action, body = {}, method = 'POST') {
    const opts = { method, headers: { 'Content-Type': 'application/json' } };
    const url = `api.php?action=${action}`;
    if (method === 'POST') opts.body = JSON.stringify(body);
    const r = await fetch(method === 'GET' ? url + '&' + new URLSearchParams(body) : url, opts);
    const data = await r.json();
    if (!r.ok || !data.ok) throw data;
    return data;
  }

  function msg(el, text, ok = true) {
    el.className = 'notice ' + (ok ? 'ok' : 'fail');
    el.textContent = text;
  }

  // ── Panel switching ───────────────────────────────────────────────
  const panelTitles = { overview:'Overview', users:'Registered Users', donations:'Donations', blog:'Blog Posts', messages:'Contact Messages' };

  function showPanel(name) {
    document.querySelectorAll('.panel').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
    document.getElementById('panel-' + name).classList.add('active');
    document.querySelectorAll('.nav-item')[Object.keys(panelTitles).indexOf(name)].classList.add('active');
    document.getElementById('panelTitle').textContent = panelTitles[name];

    if (name === 'users')     loadUsers();
    if (name === 'donations') loadDonations();
    if (name === 'blog')      loadBlog();
    if (name === 'messages')  loadMessages();
  }

  // ── Overview stats ────────────────────────────────────────────────
  async function loadOverview() {
    try {
      const [u, d, b, m] = await Promise.all([
        api('admin_users_list', {}, 'GET'),
        api('admin_donations_list', {}, 'GET'),
        api('blog_list', {}, 'GET'),
        api('admin_messages_list', {}, 'GET'),
      ]);
      document.getElementById('statUsers').textContent = u.users.length;
      document.getElementById('statDonations').textContent = 'GH₵ ' + Number(d.grand_total).toFixed(2);
      document.getElementById('statPosts').textContent = b.posts.length;
      document.getElementById('statMessages').textContent = m.messages.length;
    } catch (e) { console.error('Overview load failed', e); }
  }

  // ── Users ─────────────────────────────────────────────────────────
  async function loadUsers() {
    try {
      const { users } = await api('admin_users_list', {}, 'GET');
      const tb = document.getElementById('usersTable');
      if (!users.length) { tb.innerHTML = '<tr><td colspan="7" style="text-align:center;color:var(--slate-400);padding:2rem;">No users yet.</td></tr>'; return; }
      tb.innerHTML = users.map(u => `
        <tr>
          <td><strong>${u.first_name} ${u.last_name}</strong></td>
          <td style="color:var(--slate-400)">${u.email}</td>
          <td><span class="badge badge-slate">${u.puid}</span></td>
          <td>GH₵ ${Number(u.total_donated).toFixed(2)}<br><small style="color:var(--slate-500)">${u.donation_count} txn(s)</small></td>
          <td>${u.is_admin == 1 ? '<span class="badge badge-warn">Admin</span>' : '<span class="badge badge-slate">User</span>'}</td>
          <td style="color:var(--slate-400);font-size:0.8rem;">${new Date(u.created_at).toLocaleDateString()}</td>
          <td>
            <button class="btn btn-warn" onclick="toggleAdmin(${u.id})" style="margin-right:0.25rem;">Toggle Admin</button>
            <button class="btn btn-danger" onclick="deleteUser(${u.id}, '${u.first_name}')">Delete</button>
          </td>
        </tr>
      `).join('');
    } catch(e) { console.error(e); }
  }

  async function toggleAdmin(id) {
    try { await api('admin_toggle_admin', { csrf, id }); loadUsers(); }
    catch(e) { alert(e.message); }
  }

  async function deleteUser(id, name) {
    if (!confirm(`Permanently delete user "${name}"? This cannot be undone.`)) return;
    try { await api('admin_user_delete', { csrf, id }); loadUsers(); loadOverview(); }
    catch(e) { alert(e.message); }
  }

  // ── Donations ─────────────────────────────────────────────────────
  async function loadDonations() {
    try {
      const { donations, grand_total } = await api('admin_donations_list', {}, 'GET');
      document.getElementById('donGrandTotal').textContent = 'GH₵ ' + Number(grand_total).toFixed(2);
      document.getElementById('donCount').textContent = donations.length;
      const tb = document.getElementById('donationsTable');
      if (!donations.length) { tb.innerHTML = '<tr><td colspan="4" style="text-align:center;color:var(--slate-400);padding:2rem;">No donations yet.</td></tr>'; return; }
      tb.innerHTML = donations.map(d => `
        <tr>
          <td><strong>${d.first_name} ${d.last_name}</strong><br><small class="badge badge-slate">${d.puid}</small></td>
          <td style="color:var(--slate-400)">${d.email}</td>
          <td style="font-size:1.1rem;font-weight:700;color:var(--primary);">GH₵ ${Number(d.amount).toFixed(2)}</td>
          <td style="color:var(--slate-400);font-size:0.8rem;">${new Date(d.created_at).toLocaleString()}</td>
        </tr>
      `).join('');
    } catch(e) { console.error(e); }
  }

  // ── Blog ──────────────────────────────────────────────────────────
  async function loadBlog() {
    try {
      const { posts } = await api('blog_list', {}, 'GET');
      const tb = document.getElementById('blogTable');
      if (!posts.length) { tb.innerHTML = '<tr><td colspan="4" style="text-align:center;color:var(--slate-400);padding:2rem;">No posts yet.</td></tr>'; return; }
      tb.innerHTML = posts.map(p => `
        <tr>
          <td><strong>${p.title}</strong></td>
          <td style="color:var(--slate-400)">${p.author}</td>
          <td style="color:var(--slate-400);font-size:0.8rem;">${new Date(p.created_at).toLocaleDateString()}</td>
          <td><button class="btn btn-danger" onclick="deletePost(${p.id})">Delete</button></td>
        </tr>
      `).join('');
    } catch(e) { console.error(e); }
  }

  async function publishPost() {
    const msgEl = document.getElementById('blogMsg');
    try {
      await api('admin_blog_create', {
        csrf,
        title: document.getElementById('blogTitle').value.trim(),
        content: document.getElementById('blogContent').value.trim(),
        author: document.getElementById('blogAuthor').value.trim(),
        image_url: document.getElementById('blogImage').value.trim()
      });
      msg(msgEl, 'Post published successfully!');
      document.getElementById('blogTitle').value = '';
      document.getElementById('blogContent').value = '';
      document.getElementById('blogImage').value = '';
      loadBlog();
    } catch(e) { msg(msgEl, e.message || 'Failed to publish', false); }
  }

  async function deletePost(id) {
    if (!confirm('Delete this blog post permanently?')) return;
    try { await api('admin_blog_delete', { csrf, id }); loadBlog(); }
    catch(e) { alert(e.message); }
  }

  // ── Messages ──────────────────────────────────────────────────────
  async function loadMessages() {
    try {
      const { messages } = await api('admin_messages_list', {}, 'GET');
      const tb = document.getElementById('messagesTable');
      if (!messages.length) { tb.innerHTML = '<tr><td colspan="5" style="text-align:center;color:var(--slate-400);padding:2rem;">No messages yet.</td></tr>'; return; }
      tb.innerHTML = messages.map(m => `
        <tr>
          <td><strong>${m.name}</strong></td>
          <td style="color:var(--slate-400)">${m.email}</td>
          <td><strong>${m.subject}</strong></td>
          <td class="msg-preview" title="${m.message.replace(/"/g, '&quot;')}">${m.message}</td>
          <td style="color:var(--slate-400);font-size:0.8rem;">${new Date(m.created_at).toLocaleDateString()}</td>
        </tr>
      `).join('');
    } catch(e) { console.error(e); }
  }

  async function logout() {
    await fetch('api.php?action=logout', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ csrf }) });
    location.href = 'index.php';
  }

  // ── Init ──────────────────────────────────────────────────────────
  loadOverview();
</script>
</body>
</html>
