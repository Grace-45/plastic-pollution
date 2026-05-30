  <footer style="background: var(--slate-900); padding: 4rem 2rem; border-top: 1px solid var(--slate-800); margin-top: 4rem;">
    <div class="wrap grid" style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
      <div style="text-align: left;">
        <h3 style="color: var(--primary); font-weight: 800; font-size: 1.5rem; margin-bottom: 1rem;">PlasticPollutions</h3>
        <p style="color: var(--slate-400); font-size: 0.9rem; line-height: 1.6;">Leading the charge against single-use plastics at Pentecost University and beyond. Join our movement today.</p>
        
        <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
          <a href="#" style="display: flex; width: 40px; height: 40px; border-radius: 50%; background: var(--slate-800); align-items: center; justify-content: center; transition: background 0.2s;" onmouseover="this.style.background='var(--primary)'" onmouseout="this.style.background='var(--slate-800)'"><img src="social-icons/facebook.png" alt="Facebook" style="width: 20px;"></a>
          <a href="#" style="display: flex; width: 40px; height: 40px; border-radius: 50%; background: var(--slate-800); align-items: center; justify-content: center; transition: background 0.2s;" onmouseover="this.style.background='var(--primary)'" onmouseout="this.style.background='var(--slate-800)'"><img src="social-icons/instagram.png" alt="Instagram" style="width: 20px;"></a>
          <a href="#" style="display: flex; width: 40px; height: 40px; border-radius: 50%; background: var(--slate-800); align-items: center; justify-content: center; transition: background 0.2s;" onmouseover="this.style.background='var(--primary)'" onmouseout="this.style.background='var(--slate-800)'"><img src="social-icons/x.png" alt="X (Twitter)" style="width: 20px;"></a>
          <a href="#" style="display: flex; width: 40px; height: 40px; border-radius: 50%; background: var(--slate-800); align-items: center; justify-content: center; transition: background 0.2s;" onmouseover="this.style.background='var(--primary)'" onmouseout="this.style.background='var(--slate-800)'"><img src="social-icons/whatsapp.png" alt="WhatsApp" style="width: 20px;"></a>
        </div>
      </div>
      
      <div style="text-align: left;">
        <h4 style="color: #fff; margin-bottom: 1rem;">Quick Links</h4>
        <ul style="list-style: none; padding: 0; color: var(--slate-400); font-size: 0.9rem; line-height: 2;">
          <li><a href="index.php" style="color: inherit; text-decoration: none;">Home</a></li>
          <li><a href="about-plastic.php" style="color: inherit; text-decoration: none;">About Plastic</a></li>
          <li><a href="strategy.php" style="color: inherit; text-decoration: none;">Our Strategy</a></li>
          <li><a href="campaigns.php" style="color: inherit; text-decoration: none;">Campaigns</a></li>
        </ul>
      </div>
      
      <div style="text-align: left;">
        <h4 style="color: #fff; margin-bottom: 1rem;">Get Involved</h4>
        <ul style="list-style: none; padding: 0; color: var(--slate-400); font-size: 0.9rem; line-height: 2;">
          <li><a href="how-to-help.php" style="color: inherit; text-decoration: none;">Volunteer</a></li>
          <li><a href="index.php#donate" style="color: inherit; text-decoration: none;">Donate</a></li>
          <li><a href="latest.php" style="color: inherit; text-decoration: none;">News & Updates</a></li>
          <li><a href="contact.php" style="color: inherit; text-decoration: none;">Contact Us</a></li>
        </ul>
      </div>
    </div>
    <div style="text-align: center; color: var(--slate-500); font-size: 0.85rem; margin-top: 3rem; padding-top: 1.5rem; border-top: 1px solid var(--slate-800);">
      &copy; <?= date('Y') ?> PlasticPollutions Action Group. Pentecost University. All rights reserved.
    </div>
  </footer>

  <!-- Signup Modal (Global) -->
  <div class="popup-bg" id="signupModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.7); backdrop-filter: blur(8px); z-index: 2000; align-items: center; justify-content: center; padding: 1.5rem;">
    <div class="card" style="max-width: 550px; width: 100%; border: none;">
      <h2>Join the Movement</h2>
      <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 1rem; margin: 0;">
        <div class="form-group"><label>First Name</label><input id="suFirst" placeholder="Isaac"></div>
        <div class="form-group"><label>Last Name</label><input id="suLast" placeholder="Boateng"></div>
      </div>
      <div class="form-group"><label>Email Address</label><input id="suEmail" type="email" placeholder="isaac@example.com"></div>
      <div class="form-group"><label>Create Password</label><input id="suPass" type="password" placeholder="••••••••"></div>
      <div id="suMsg" class="notice"></div>
      <div class="row" style="margin-top: 2.5rem;">
        <button class="btn" id="signupBtn" style="flex: 2;">Create Account</button>
        <button class="btn alt" onclick="document.getElementById('signupModal').style.display='none'" style="flex: 1;">Cancel</button>
      </div>
    </div>
  </div>

  <!-- Cookie Banner (Global) -->
  <div id="cookieBanner" style="position: fixed; bottom: 1.5rem; left: 1.5rem; right: 1.5rem; background: var(--slate-900); color: #fff; padding: 1.5rem 2rem; border-radius: 20px; display: flex; justify-content: space-between; align-items: center; z-index: 3000; max-width: 700px; margin: 0 auto; box-shadow: var(--shadow-lg); display: none;">
    <div style="display: flex; align-items: center; gap: 1.5rem;">
      <div style="font-size: 2rem;">🍪</div>
      <div>
        <div style="font-weight: 700; margin-bottom: 0.15rem;">Cookie Transparency</div>
        <div style="font-size: 0.85rem; opacity: 0.7;">We use cookies for security and session management.</div>
      </div>
    </div>
    <div style="display: flex; gap: 0.75rem;">
      <button class="btn alt" onclick="localStorage.setItem('pp_cookie_v3','rejected'); document.getElementById('cookieBanner').style.display='none'" style="background: transparent; color: #fff; border: 1px solid var(--slate-600); padding: 0.6rem 1.5rem;">Reject</button>
      <button class="btn" onclick="localStorage.setItem('pp_cookie_v3','ok'); document.getElementById('cookieBanner').style.display='none'" style="background: #fff; color: var(--slate-900); padding: 0.6rem 1.5rem;">Accept All</button>
    </div>
  </div>

  <script>
    const csrf = <?= json_encode($csrf ?? '') ?>;
    
    async function api(action, payload = {}, method = 'POST') {
      const opts = { method, headers: { 'Content-Type': 'application/json' } };
      if (method === 'POST') opts.body = JSON.stringify(payload);
      const res = await fetch(`api.php?action=${action}`, opts);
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
        const data = await api('register', {
          csrf,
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
            await api('logout', { csrf });
          } catch(_) {}
          location.href = 'index.php';
        };
      }

      // Cookie Banner
      const cb = document.getElementById('cookieBanner');
      if (cb && !localStorage.getItem('pp_cookie_v3')) {
        cb.style.display = 'flex';
      }
    });
  </script>
</body>
</html>
