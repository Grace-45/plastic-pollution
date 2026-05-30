<?php
$pageTitle    = 'Cookie Policy — PlasticPollutions';
$current_page = 'cookie-policy';
include __DIR__ . '/includes/templates/header.php';
?>

<style>
  /* ─── Cookie-Policy page styles ─────────────────────────────── */
  .cp-hero {
    background: linear-gradient(135deg, #064e3b, #0d9488);
    color: #fff;
    border-radius: 32px;
    padding: 4rem 2rem;
    margin: 2rem auto;
    text-align: center;
    max-width: 1200px;
    box-shadow: var(--shadow-lg);
    position: relative;
    overflow: hidden;
  }
  .cp-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background: url('https://www.transparenttextures.com/patterns/cubes.png');
    opacity: 0.08;
    pointer-events: none;
  }
  .cp-hero > * { position: relative; z-index: 2; }
  .cp-hero h1 {
    font-size: clamp(2rem, 5vw, 3rem);
    font-weight: 800;
    letter-spacing: -0.03em;
    margin: 0 0 1rem;
    line-height: 1.15;
  }
  .cp-hero p {
    font-size: 1.15rem;
    opacity: 0.9;
    max-width: 650px;
    margin: 0 auto;
  }

  .cp-body {
    max-width: 900px;
    margin: 3rem auto 4rem;
    padding: 0 1.5rem;
  }

  .cp-section {
    background: #fff;
    border: 1px solid var(--slate-200);
    border-radius: 24px;
    padding: 2.5rem;
    margin-bottom: 2rem;
    box-shadow: var(--shadow);
    transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.3s;
  }
  .cp-section:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-lg);
  }
  .cp-section h2 {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-size: 1.5rem;
    font-weight: 800;
    color: var(--slate-900);
    margin: 0 0 1.25rem;
    letter-spacing: -0.02em;
  }
  .cp-section h2 i {
    color: var(--primary);
    font-size: 1.25rem;
  }
  .cp-section h3 {
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--slate-800);
    margin: 1.75rem 0 0.75rem;
  }
  .cp-section p,
  .cp-section li {
    color: var(--slate-600);
    font-size: 0.95rem;
    line-height: 1.75;
  }
  .cp-section ul {
    padding-left: 1.5rem;
    margin: 0.5rem 0;
  }
  .cp-section ul li {
    margin-bottom: 0.4rem;
  }

  /* Cookie table */
  .cookie-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    margin: 1.25rem 0;
    border-radius: 16px;
    overflow: hidden;
    border: 1px solid var(--slate-200);
  }
  .cookie-table thead th {
    background: var(--slate-50);
    color: var(--slate-600);
    text-align: left;
    padding: 1rem 1.25rem;
    font-size: 0.8rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    border-bottom: 2px solid var(--slate-200);
  }
  .cookie-table tbody td {
    padding: 1rem 1.25rem;
    font-size: 0.9rem;
    color: var(--slate-600);
    border-bottom: 1px solid var(--slate-100);
    vertical-align: top;
  }
  .cookie-table tbody tr:last-child td {
    border-bottom: none;
  }
  .cookie-table tbody tr:hover {
    background: var(--slate-50);
  }
  .cookie-badge {
    display: inline-block;
    padding: 0.25rem 0.75rem;
    border-radius: 999px;
    font-size: 0.7rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.05em;
  }
  .cookie-badge.essential { background: #dcfce7; color: #166534; }
  .cookie-badge.analytics { background: #dbeafe; color: #1e40af; }
  .cookie-badge.marketing { background: #fef3c7; color: #92400e; }

  /* Browser cards */
  .browser-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    margin: 1.25rem 0 0.5rem;
  }
  .browser-card {
    background: var(--slate-50);
    border: 1px solid var(--slate-200);
    border-radius: 16px;
    padding: 1.5rem;
    text-align: center;
    transition: transform 0.2s, box-shadow 0.2s;
  }
  .browser-card:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow);
  }
  .browser-card i {
    font-size: 2rem;
    margin-bottom: 0.75rem;
    display: block;
  }
  .browser-card .name {
    font-weight: 700;
    font-size: 0.95rem;
    color: var(--slate-800);
    margin-bottom: 0.35rem;
  }
  .browser-card .steps {
    font-size: 0.8rem;
    color: var(--slate-500);
    line-height: 1.5;
  }

  /* Manage preferences CTA */
  .cp-cta {
    background: linear-gradient(135deg, var(--slate-900), var(--slate-800));
    border-radius: 24px;
    padding: 2.5rem;
    text-align: center;
    color: #fff;
    margin-top: 2rem;
  }
  .cp-cta h2 {
    color: #fff;
    justify-content: center;
  }
  .cp-cta p {
    color: var(--slate-400);
    max-width: 550px;
    margin: 0 auto 1.5rem;
  }

  /* Last updated note */
  .cp-updated {
    text-align: center;
    color: var(--slate-400);
    font-size: 0.8rem;
    margin-top: 1.5rem;
    font-style: italic;
  }
</style>

<!-- Hero -->
<section class="cp-hero">
  <h1><i class="fa-solid fa-cookie-bite"></i> Cookie Policy</h1>
  <p>Transparency is part of our mission. Here's exactly how we use cookies on the PlasticPollutions platform.</p>
</section>

<div class="cp-body">

  <!-- 1. What Are Cookies -->
  <section class="cp-section">
    <h2><i class="fa-solid fa-circle-info"></i> What Are Cookies?</h2>
    <p>
      Cookies are small text files stored on your device (computer, tablet, or smartphone) when you visit a website.
      They help the website remember your preferences, keep you signed in, and understand how you interact with the
      pages you visit.
    </p>
    <p>
      Cookies are widely used across the internet and are essential for many features you rely on every day, such as
      keeping items in a shopping cart, remembering your language preference, or tracking the effectiveness of
      environmental awareness campaigns like ours.
    </p>
    <p>
      You can think of cookies as small "memory notes" that websites leave on your browser so they can serve you
      better the next time you visit.
    </p>
  </section>

  <!-- 2. Types of Cookies We Use -->
  <section class="cp-section">
    <h2><i class="fa-solid fa-layer-group"></i> Types of Cookies We Use</h2>
    <p>
      We categorise our cookies into three groups. You can manage your preferences for non-essential categories
      at any time using the cookie banner or the
      <a href="javascript:void(0)" id="cp-open-prefs" style="color: var(--primary); font-weight: 700;">Cookie Preferences</a> link
      in our footer.
    </p>

    <table class="cookie-table">
      <thead>
        <tr>
          <th>Cookie Name</th>
          <th>Category</th>
          <th>Purpose</th>
          <th>Duration</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td><code>PHPSESSID</code></td>
          <td><span class="cookie-badge essential">Essential</span></td>
          <td>Maintains your session while logged in; required for authentication, CSRF protection, and form security.</td>
          <td>Session</td>
        </tr>
        <tr>
          <td><code>cookie_consent</code></td>
          <td><span class="cookie-badge essential">Essential</span></td>
          <td>Records that you have acknowledged the cookie notice so the banner is not shown on every page load.</td>
          <td>365 days</td>
        </tr>
        <tr>
          <td><code>pp_cookie_prefs</code></td>
          <td><span class="cookie-badge essential">Essential</span></td>
          <td>Stores your granular cookie category choices (analytics, marketing) in local storage.</td>
          <td>Persistent</td>
        </tr>
        <tr>
          <td><code>_ga / _ga_*</code></td>
          <td><span class="cookie-badge analytics">Analytics</span></td>
          <td>Google Analytics — measures page views, traffic sources, and user engagement to help us understand the reach of our environmental campaigns.</td>
          <td>2 years</td>
        </tr>
        <tr>
          <td><code>_gid</code></td>
          <td><span class="cookie-badge analytics">Analytics</span></td>
          <td>Google Analytics — distinguishes unique visitors within a 24-hour period.</td>
          <td>24 hours</td>
        </tr>
        <tr>
          <td><code>_fbp</code></td>
          <td><span class="cookie-badge marketing">Marketing</span></td>
          <td>Facebook Pixel — used if social sharing widgets or embedded Facebook content is active on a page.</td>
          <td>90 days</td>
        </tr>
        <tr>
          <td><code>YSC / VISITOR_INFO*</code></td>
          <td><span class="cookie-badge marketing">Marketing</span></td>
          <td>YouTube — set when embedded videos are played; tracks viewing statistics and preferences.</td>
          <td>Session / 180 days</td>
        </tr>
      </tbody>
    </table>

    <h3>Essential Cookies</h3>
    <p>
      These cookies are strictly necessary for the website to function. They enable core features like user
      authentication, session management, and security. You cannot opt out of essential cookies because the site
      would not work properly without them.
    </p>

    <h3>Analytics Cookies</h3>
    <p>
      Analytics cookies help us measure how visitors interact with our platform. The data collected — such as
      which pages are viewed most often, how long users stay, and which campaigns attract the most attention — is
      aggregated and anonymised. This information directly supports our environmental mission by helping us
      optimise content and outreach.
    </p>

    <h3>Marketing Cookies</h3>
    <p>
      Marketing cookies are set by third-party services embedded in our pages (e.g., YouTube videos, social media
      sharing buttons). These cookies may track your browsing activity across different websites to deliver relevant
      content and advertising. You can choose to opt out of marketing cookies without affecting your core experience.
    </p>
  </section>

  <!-- 3. How to Manage Cookies -->
  <section class="cp-section">
    <h2><i class="fa-solid fa-sliders"></i> How to Manage Cookies in Your Browser</h2>
    <p>
      Most web browsers allow you to control cookies through their settings. Below are quick instructions for
      the most popular browsers. Disabling cookies may affect certain features of our website.
    </p>

    <div class="browser-grid">
      <div class="browser-card">
        <i class="fa-brands fa-chrome" style="color: #4285F4;"></i>
        <div class="name">Google Chrome</div>
        <div class="steps">Settings → Privacy and Security → Cookies and other site data</div>
      </div>
      <div class="browser-card">
        <i class="fa-brands fa-firefox-browser" style="color: #FF7139;"></i>
        <div class="name">Mozilla Firefox</div>
        <div class="steps">Settings → Privacy &amp; Security → Cookies and Site Data</div>
      </div>
      <div class="browser-card">
        <i class="fa-brands fa-edge" style="color: #0078D4;"></i>
        <div class="name">Microsoft Edge</div>
        <div class="steps">Settings → Cookies and site permissions → Manage and delete cookies</div>
      </div>
      <div class="browser-card">
        <i class="fa-brands fa-safari" style="color: #006CFF;"></i>
        <div class="name">Apple Safari</div>
        <div class="steps">Preferences → Privacy → Manage Website Data</div>
      </div>
    </div>

    <p style="margin-top: 1.25rem;">
      For additional help, visit
      <a href="https://www.allaboutcookies.org/manage-cookies/" target="_blank" rel="noopener" style="color: var(--primary); font-weight: 600;">allaboutcookies.org</a>
      for comprehensive guides on managing cookies across all browsers and devices.
    </p>
  </section>

  <!-- 4. Third-Party Cookies -->
  <section class="cp-section">
    <h2><i class="fa-solid fa-share-nodes"></i> Third-Party Cookies</h2>
    <p>
      Some content on our site is provided by third-party services. These services may set their own cookies
      when you interact with their content. We do not control third-party cookies, but we only embed services
      that align with our mission and privacy standards.
    </p>

    <h3><i class="fa-brands fa-youtube" style="color: #FF0000;"></i> YouTube (Video Embeds)</h3>
    <p>
      We embed environmental documentary and awareness videos from YouTube. When you play a video, YouTube may
      set cookies to track viewing statistics. We use the privacy-enhanced mode (<code>youtube-nocookie.com</code>)
      where possible to minimise tracking.
    </p>

    <h3><i class="fa-brands fa-google" style="color: #4285F4;"></i> Google Fonts</h3>
    <p>
      Our site loads the <em>Inter</em> and <em>Poppins</em> typefaces from Google Fonts. Google may collect
      anonymised usage statistics (such as font popularity and CSS requests) but does not set advertising cookies
      through this service.
    </p>

    <h3><i class="fa-solid fa-chart-simple" style="color: #E37400;"></i> Google Analytics</h3>
    <p>
      If you accept analytics cookies, we use Google Analytics 4 (GA4) to understand how our campaigns perform.
      Data is anonymised and used solely to improve our environmental outreach. You can opt out globally via the
      <a href="https://tools.google.com/dlpage/gaoptout" target="_blank" rel="noopener" style="color: var(--primary); font-weight: 600;">Google Analytics Opt-Out Browser Add-on</a>.
    </p>

    <h3><i class="fa-brands fa-facebook" style="color: #1877F2;"></i> Social Media Embeds</h3>
    <p>
      Links and sharing buttons for Facebook, X (Twitter), Instagram, LinkedIn, and YouTube are present in our
      footer. These may load third-party scripts that set cookies when you interact with them. Each platform has
      its own cookie and privacy policy.
    </p>
  </section>

  <!-- 5. Your Rights -->
  <section class="cp-section">
    <h2><i class="fa-solid fa-shield-halved"></i> Your Privacy Rights</h2>
    <p>You have the right to:</p>
    <ul>
      <li><strong>Accept or reject</strong> non-essential cookies when first visiting our site.</li>
      <li><strong>Change your preferences</strong> at any time via the "Cookie Preferences" link in the footer.</li>
      <li><strong>Delete cookies</strong> already stored through your browser settings (see section above).</li>
      <li><strong>Request information</strong> about any personal data we may hold by contacting us.</li>
    </ul>
    <p>
      Withdrawing consent does not affect the lawfulness of processing based on consent given before withdrawal.
    </p>
  </section>

  <!-- 6. Contact -->
  <section class="cp-section">
    <h2><i class="fa-solid fa-envelope"></i> Contact Us About Privacy</h2>
    <p>
      If you have any questions, concerns, or requests related to cookies or your privacy, please contact
      our team:
    </p>
    <ul>
      <li><strong>Organisation:</strong> PlasticPollutions Action Group, Pentecost University</li>
      <li><strong>Email:</strong> <a href="mailto:privacy@plasticpollutions.org" style="color: var(--primary); font-weight: 600;">privacy@plasticpollutions.org</a></li>
      <li><strong>Phone:</strong> +233 (0) 302 416 999</li>
      <li><strong>Address:</strong> Pentecost University, P.O. Box KN 1739, Kaneshie, Accra, Ghana</li>
    </ul>
    <p>
      We aim to respond to all privacy-related enquiries within <strong>5 working days</strong>.
    </p>
  </section>

  <!-- Manage Preferences CTA -->
  <section class="cp-section cp-cta">
    <h2><i class="fa-solid fa-cookie-bite"></i> Manage Your Cookie Preferences</h2>
    <p>
      You can update your cookie choices at any time. Click the button below to re-open the cookie consent banner
      and adjust your settings.
    </p>
    <button class="btn" id="cp-manage-btn" style="padding: 0.85rem 2.5rem; font-size: 1rem;">
      <i class="fa-solid fa-sliders"></i> Open Cookie Settings
    </button>
  </section>

  <p class="cp-updated">
    This cookie policy was last updated on <?= date('F j, Y') ?>.
  </p>

</div>

<script>
  // Wire the on-page manage button and inline preferences link
  document.addEventListener('DOMContentLoaded', function () {
    var manageBtn = document.getElementById('cp-manage-btn');
    var inlineLink = document.getElementById('cp-open-prefs');

    function openPrefs() {
      var prefLink = document.getElementById('open-cookie-preferences');
      if (prefLink) prefLink.click();
    }

    if (manageBtn) manageBtn.addEventListener('click', openPrefs);
    if (inlineLink) inlineLink.addEventListener('click', function (e) {
      e.preventDefault();
      openPrefs();
    });
  });
</script>

<?php include __DIR__ . '/includes/templates/footer.php'; ?>
