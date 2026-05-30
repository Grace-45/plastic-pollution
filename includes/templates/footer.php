  <footer style="background: var(--slate-900); padding: 4rem 2rem; border-top: 1px solid var(--slate-800); margin-top: 4rem;">
    <div class="wrap grid" style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
      <div style="text-align: left;">
        <h3 style="color: var(--primary); font-weight: 800; font-size: 1.5rem; margin-bottom: 1rem;">PlasticPollutions</h3>
        <p style="color: var(--slate-400); font-size: 0.9rem; line-height: 1.6;">Leading the charge against single-use plastics at Pentecost University and beyond. Join our movement today.</p>
        
        <!-- Social Media Buttons Section -->
        <div style="display: flex; gap: 0.75rem; margin-top: 1.5rem;">
          <a href="https://facebook.com/plasticpollutions" target="_blank" style="display: flex; width: 40px; height: 40px; border-radius: 50%; background: var(--slate-800); align-items: center; justify-content: center; transition: background 0.2s; color: #fff;" onmouseover="this.style.background='var(--primary)'" onmouseout="this.style.background='var(--slate-800)'" title="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
          <a href="https://instagram.com/plasticpollutions" target="_blank" style="display: flex; width: 40px; height: 40px; border-radius: 50%; background: var(--slate-800); align-items: center; justify-content: center; transition: background 0.2s; color: #fff;" onmouseover="this.style.background='var(--primary)'" onmouseout="this.style.background='var(--slate-800)'" title="Instagram"><i class="fa-brands fa-instagram"></i></a>
          <a href="https://twitter.com/plasticpollutions" target="_blank" style="display: flex; width: 40px; height: 40px; border-radius: 50%; background: var(--slate-800); align-items: center; justify-content: center; transition: background 0.2s; color: #fff;" onmouseover="this.style.background='var(--primary)'" onmouseout="this.style.background='var(--slate-800)'" title="Twitter/X"><i class="fa-brands fa-x-twitter"></i></a>
          <a href="https://linkedin.com/company/plasticpollutions" target="_blank" style="display: flex; width: 40px; height: 40px; border-radius: 50%; background: var(--slate-800); align-items: center; justify-content: center; transition: background 0.2s; color: #fff;" onmouseover="this.style.background='var(--primary)'" onmouseout="this.style.background='var(--slate-800)'" title="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
          <a href="https://youtube.com/plasticpollutions" target="_blank" style="display: flex; width: 40px; height: 40px; border-radius: 50%; background: var(--slate-800); align-items: center; justify-content: center; transition: background 0.2s; color: #fff;" onmouseover="this.style.background='var(--primary)'" onmouseout="this.style.background='var(--slate-800)'" title="YouTube"><i class="fa-brands fa-youtube"></i></a>
        </div>
      </div>
      
      <div style="text-align: left;">
        <h4 style="color: #fff; margin-bottom: 1rem;">Quick Links</h4>
        <ul style="list-style: none; padding: 0; color: var(--slate-400); font-size: 0.9rem; line-height: 2;">
          <li><a href="<?= SITE_URL ?>/index.php" style="color: inherit; text-decoration: none;">Home</a></li>
          <li><a href="<?= SITE_URL ?>/about-plastic.php" style="color: inherit; text-decoration: none;">About Plastic</a></li>
          <li><a href="<?= SITE_URL ?>/strategy.php" style="color: inherit; text-decoration: none;">Our Strategy</a></li>
          <li><a href="<?= SITE_URL ?>/campaigns.php" style="color: inherit; text-decoration: none;">Campaigns</a></li>
        </ul>
      </div>
      
      <div style="text-align: left;">
        <h4 style="color: #fff; margin-bottom: 1rem;">Get Involved</h4>
        <ul style="list-style: none; padding: 0; color: var(--slate-400); font-size: 0.9rem; line-height: 2;">
          <li><a href="<?= SITE_URL ?>/how-to-help.php" style="color: inherit; text-decoration: none;">Volunteer</a></li>
          <li><a href="<?= SITE_URL ?>/index.php#donate" style="color: inherit; text-decoration: none;">Donate</a></li>
          <li><a href="<?= SITE_URL ?>/latest.php" style="color: inherit; text-decoration: none;">News & Updates</a></li>
          <li><a href="<?= SITE_URL ?>/contact.php" style="color: inherit; text-decoration: none;">Contact Us</a></li>
        </ul>
      </div>
    </div>
    
    <div style="text-align: center; color: var(--slate-500); font-size: 0.85rem; margin-top: 3rem; padding-top: 1.5rem; border-top: 1px solid var(--slate-800); display: flex; justify-content: space-between; flex-wrap: wrap; gap: 1rem; align-items: center; max-width: 1200px; margin-left: auto; margin-right: auto;">
      <span>&copy; <?= date('Y') ?> PlasticPollutions Action Group. Pentecost University. All rights reserved.</span>
      <span style="display: flex; gap: 1.25rem;">
        <a href="<?= SITE_URL ?>/cookie-policy.php" style="color: inherit; text-decoration: none; hover: text-decoration: underline;">Cookie Policy</a>
        <a href="javascript:void(0)" id="open-cookie-preferences" style="color: inherit; text-decoration: none; hover: text-decoration: underline;"><i class="fa-solid fa-cookie-bite"></i> Cookie Preferences</a>
      </span>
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

  <!-- Cookie Consent Banner -->
  <style>
    .cookie-banner {
      position: fixed;
      bottom: 2rem;
      left: 2rem;
      right: 2rem;
      background: rgba(15, 23, 42, 0.95);
      backdrop-filter: blur(12px);
      color: #fff;
      padding: 1.5rem 2rem;
      border-radius: 20px;
      z-index: 5000;
      max-width: 800px;
      margin: 0 auto;
      box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.5);
      border: 1px solid var(--slate-800);
      opacity: 0;
      transition: opacity 0.5s ease-in-out;
    }
    .cookie-banner.show {
      opacity: 1;
    }
    .cookie-content {
      display: flex;
      flex-direction: column;
      gap: 1rem;
      width: 100%;
    }
    .cookie-content p {
      margin: 0;
      font-size: 0.95rem;
      line-height: 1.6;
      color: var(--slate-300);
    }
    .cookie-buttons {
      display: flex;
      gap: 1rem;
      justify-content: flex-end;
      align-items: center;
      flex-wrap: wrap;
      margin-top: 0.5rem;
    }
    .cookie-categories {
      display: flex;
      gap: 1rem;
      margin-right: auto;
      background: rgba(30, 41, 59, 0.8);
      padding: 0.5rem 1rem;
      border-radius: 12px;
      border: 1px solid var(--slate-700);
    }
    .cookie-categories label {
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
      color: #fff;
      margin: 0;
      cursor: pointer;
      font-size: 0.8rem;
      font-weight: 600;
    }
    .cookie-categories input[type="checkbox"] {
      width: auto;
      margin: 0;
      cursor: pointer;
    }
  </style>

  <div id="cookie-banner" class="cookie-banner" style="display: none;">
    <div class="cookie-content">
      <p>🍪 We use cookies to enhance your experience. By continuing to visit this site you agree to our use of cookies.</p>
      <div class="cookie-buttons">
        <div class="cookie-categories">
          <label><input type="checkbox" id="cookie-essential" checked disabled> Essential</label>
          <label><input type="checkbox" id="cookie-analytics" checked> Analytics</label>
          <label><input type="checkbox" id="cookie-marketing"> Marketing</label>
        </div>
        <button id="learn-more-cookies" class="btn btn-link btn-sm alt" style="background: transparent; color: var(--slate-400); padding: 0.6rem 1.25rem;">Learn More</button>
        <button id="accept-cookies" class="btn btn-primary btn-sm" style="padding: 0.6rem 2rem;">Accept</button>
      </div>
    </div>
  </div>

  <script>
    window.csrfToken = <?= json_encode($csrf ?? '') ?>;
    window.siteUrl = <?= json_encode(SITE_URL) ?>;
  </script>
  <script src="<?= SITE_URL ?>/assets/js/main.js"></script>
  <script src="<?= SITE_URL ?>/assets/js/cookie.js"></script>
  <script src="<?= SITE_URL ?>/assets/js/validation.js"></script>
</body>
</html>
