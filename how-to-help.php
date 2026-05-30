<?php
$pageTitle = 'How You Can Help | PlasticPollutions';
$current_page = 'help';
require_once __DIR__ . '/includes/templates/header.php';

$pdo = db();

// Fetch unique number of people who have pledged
$pledgeCount = (int) $pdo->query('SELECT COUNT(DISTINCT user_id) FROM pledges')->fetchColumn();

// Fetch logged in user's pledges to pre-fill checkboxes
$userPledges = [];
if ($loggedIn) {
    $uid = (int) $_SESSION['user_id'];
    $stmt = $pdo->prepare('SELECT pledge_type FROM pledges WHERE user_id = ?');
    $stmt->execute([$uid]);
    $userPledges = $stmt->fetchAll(PDO::FETCH_COLUMN);
}
?>

<style>
  /* ─── Tabs styling ─────────────────────────────────────────── */
  .help-tabs {
    display: flex;
    justify-content: center;
    gap: 0.5rem;
    margin: 2.5rem 0 1.5rem;
    border-bottom: 2px solid var(--slate-200);
    padding-bottom: 0.5rem;
    flex-wrap: wrap;
  }
  .help-tab-btn {
    background: none;
    border: none;
    font-family: inherit;
    font-size: 1rem;
    font-weight: 700;
    color: var(--slate-500);
    padding: 0.75rem 1.5rem;
    cursor: pointer;
    border-radius: 12px;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    gap: 0.5rem;
  }
  .help-tab-btn:hover {
    color: var(--slate-800);
    background: var(--slate-100);
  }
  .help-tab-btn.active {
    color: var(--primary);
    background: rgba(46, 125, 50, 0.08);
  }
  .help-tab-content {
    display: none;
    animation: fadeInHelp 0.4s ease forwards;
  }
  .help-tab-content.active {
    display: block;
  }
  @keyframes fadeInHelp {
    from { opacity: 0; transform: translateY(12px); }
    to { opacity: 1; transform: translateY(0); }
  }

  /* ─── Lifestyle cards ──────────────────────────────────────── */
  .tip-card {
    background: #fff;
    border: 1px solid var(--slate-200);
    border-radius: 20px;
    padding: 2rem;
    box-shadow: var(--shadow);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    display: flex;
    flex-direction: column;
    gap: 1rem;
  }
  .tip-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-lg);
  }
  .tip-icon {
    font-size: 2.5rem;
    color: var(--primary);
  }
  .tip-card h3 {
    margin: 0;
    font-size: 1.25rem;
    font-weight: 800;
    color: var(--slate-900);
  }
  .tip-card ul {
    padding-left: 1.25rem;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
  }
  .tip-card li {
    font-size: 0.9rem;
    color: var(--slate-600);
  }

  /* ─── Pledge List Checkboxes ────────────────────────────────── */
  .pledge-list {
    display: grid;
    gap: 1rem;
    margin: 2rem 0;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
  }
  .pledge-item {
    background: var(--slate-50);
    border: 1px solid var(--slate-200);
    border-radius: 12px;
    padding: 1rem 1.5rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    cursor: pointer;
    transition: background 0.2s, border-color 0.2s;
  }
  .pledge-item:hover {
    background: #fff;
    border-color: var(--primary);
  }
  .pledge-item input[type="checkbox"] {
    width: 20px;
    height: 20px;
    accent-color: var(--primary);
    cursor: pointer;
  }
  .pledge-item span {
    font-size: 1rem;
    font-weight: 600;
    color: var(--slate-800);
  }

  /* ─── Resource Downloads ────────────────────────────────────── */
  .resource-card {
    background: #fff;
    border: 1px solid var(--slate-200);
    border-radius: 16px;
    padding: 1.5rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    box-shadow: var(--shadow);
    transition: transform 0.2s;
  }
  .resource-card:hover {
    transform: translateY(-2px);
  }
  .resource-info {
    display: flex;
    align-items: center;
    gap: 1rem;
  }
  .resource-info i {
    font-size: 2.25rem;
    color: var(--danger);
  }
  .resource-title {
    font-weight: 700;
    color: var(--slate-800);
    font-size: 0.95rem;
  }
  .resource-size {
    font-size: 0.8rem;
    color: var(--slate-400);
    margin-top: 0.2rem;
  }

  /* ─── Share buttons ────────────────────────────────────────── */
  .share-grid {
    display: flex;
    justify-content: center;
    gap: 1rem;
    flex-wrap: wrap;
    margin: 1.5rem 0;
  }
  .share-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1.5rem;
    border-radius: 12px;
    color: #fff;
    font-weight: 700;
    text-decoration: none;
    font-size: 0.9rem;
    transition: opacity 0.2s;
  }
  .share-btn:hover {
    opacity: 0.9;
  }
  .share-fb { background: #1877F2; }
  .share-tw { background: #1DA1F2; }
  .share-li { background: #0A66C2; }
</style>

<main class="wrap">
  <header class="hero">
    <h1>How You Can Help</h1>
    <p>Small actions lead to big changes. Join our mission through volunteering, donations, or daily lifestyle changes.</p>
  </header>

  <!-- Section 1: Ways to Contribute -->
  <section class="card" style="margin-bottom: 3rem;">
    <h2 style="text-align: center; font-size: 1.75rem; margin-bottom: 0.5rem; color: var(--slate-900);">Ways to Contribute</h2>
    <p class="muted" style="text-align: center; max-width: 600px; margin: 0 auto;">Select an option below to explore how you can take action today to clean up our campus and support sustainable goals.</p>
    
    <div class="help-tabs">
      <button class="help-tab-btn active" onclick="switchHelpTab('donate-tab', this)"><i class="fa-solid fa-hand-holding-dollar"></i> Donate</button>
      <button class="help-tab-btn" onclick="switchHelpTab('volunteer-tab', this)"><i class="fa-solid fa-users"></i> Volunteer</button>
      <button class="help-tab-btn" onclick="switchHelpTab('advocate-tab', this)"><i class="fa-solid fa-bullhorn"></i> Advocate</button>
      <button class="help-tab-btn" onclick="switchHelpTab('lifestyle-tab', this)"><i class="fa-solid fa-seedling"></i> Lifestyle Changes</button>
    </div>

    <!-- Tab 1: Donate -->
    <div id="donate-tab" class="help-tab-content active" style="margin-top: 2rem;">
      <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem; margin: 0; align-items: center;">
        <div>
          <h3 style="font-size: 1.5rem; color: var(--slate-800); margin-top: 0;">Empower Our Campaigns</h3>
          <p class="muted">Your donations fund recycling equipment, transportation for cleanups, and educational materials. Every contribution makes a massive difference in keeping our campus plastic-free.</p>
          <ul style="color: var(--slate-600); line-height: 1.8; font-size: 0.95rem; margin-bottom: 1.5rem;">
            <li><strong>GH₵ 10</strong> buys sorting bags for campus cleanup events.</li>
            <li><strong>GH₵ 50</strong> helps print 100+ educational brochures.</li>
            <li><strong>GH₵ 250</strong> funds custom sorting bins on campus routes.</li>
          </ul>
          <a href="<?= SITE_URL ?>/index.php#donate" class="btn" style="background: var(--secondary);"><i class="fa-solid fa-heart"></i> Go to Donation Section</a>
        </div>
        <div style="background: var(--slate-50); padding: 2.5rem; border-radius: 20px; border: 1px solid var(--slate-200); text-align: center;">
          <div style="font-size: 3rem; font-weight: 800; color: var(--slate-900);">GH₵ 8,420</div>
          <p class="muted">Raised of GH₵ 10,000 target</p>
          <div style="width: 100%; height: 10px; background: var(--slate-200); border-radius: 5px; margin-top: 1.5rem; overflow: hidden;">
            <div style="width: 84.2%; height: 100%; background: var(--secondary);"></div>
          </div>
          <p style="font-size: 0.85rem; font-weight: 700; color: var(--secondary); margin-top: 0.75rem;">84.2% Complete</p>
        </div>
      </div>
    </div>

    <!-- Tab 2: Volunteer -->
    <div id="volunteer-tab" class="help-tab-content" style="margin-top: 2rem;">
      <h3 style="font-size: 1.5rem; color: var(--slate-800); margin-top: 0; text-align: center;">Be a Force for Change</h3>
      <p class="muted" style="text-align: center; max-width: 650px; margin: 0 auto 2rem;">Join our team of students and faculty members. Volunteers clean campuses, audit waste, host talks, and manage operations.</p>
      <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin: 0;">
        <div style="background: var(--slate-50); padding: 1.5rem; border-radius: 16px; border: 1px solid var(--slate-200);">
          <h4 style="margin-top: 0; color: var(--primary);"><i class="fa-solid fa-broom"></i> Campus Audits</h4>
          <p class="muted" style="font-size: 0.85rem;">Help inventory plastic waste generated on campus to help us build target-driven recycling metrics.</p>
        </div>
        <div style="background: var(--slate-50); padding: 1.5rem; border-radius: 16px; border: 1px solid var(--slate-200);">
          <h4 style="margin-top: 0; color: var(--secondary);"><i class="fa-solid fa-chalkboard-user"></i> Workshops</h4>
          <p class="muted" style="font-size: 0.85rem;">Visit university groups and community schools to present interactive plastic mitigation tutorials.</p>
        </div>
        <div style="background: var(--slate-50); padding: 1.5rem; border-radius: 16px; border: 1px solid var(--slate-200);">
          <h4 style="margin-top: 0; color: var(--accent);"><i class="fa-solid fa-truck-ramp-box"></i> Logistics</h4>
          <p class="muted" style="font-size: 0.85rem;">Assist in managing plastic collection points, sorting operations, and transport to recycle hubs.</p>
        </div>
      </div>
      <div style="text-align: center; margin-top: 2rem;">
        <a href="#volunteer-form-section" class="btn" onclick="scrollToVolunteer()"><i class="fa-solid fa-user-plus"></i> Go to Sign Up Form</a>
      </div>
    </div>

    <!-- Tab 3: Advocate -->
    <div id="advocate-tab" class="help-tab-content" style="margin-top: 2rem;">
      <h3 style="font-size: 1.5rem; color: var(--slate-800); margin-top: 0; text-align: center;">Spread the Word</h3>
      <p class="muted" style="text-align: center; max-width: 600px; margin: 0 auto 2rem;">Your voice is a powerful tool. Share our campaigns, report single-use plastic violations, and encourage friends and family to join.</p>
      
      <div class="share-grid">
        <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode(SITE_URL) ?>" target="_blank" rel="noopener" class="share-btn share-fb">
          <i class="fa-brands fa-facebook"></i> Share on Facebook
        </a>
        <a href="https://twitter.com/intent/tweet?url=<?= urlencode(SITE_URL) ?>&text=Join%20the%20movement%20for%20a%20plastic-free%20campus%20at%20Pentecost%20University!" target="_blank" rel="noopener" class="share-btn share-tw">
          <i class="fa-brands fa-x-twitter"></i> Post to Twitter/X
        </a>
        <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= urlencode(SITE_URL) ?>" target="_blank" rel="noopener" class="share-btn share-li">
          <i class="fa-brands fa-linkedin"></i> Share on LinkedIn
        </a>
      </div>
    </div>

    <!-- Tab 4: Lifestyle Changes -->
    <div id="lifestyle-tab" class="help-tab-content" style="margin-top: 2rem;">
      <h3 style="font-size: 1.5rem; color: var(--slate-800); margin-top: 0; text-align: center;">Make Personal Commitments</h3>
      <p class="muted" style="text-align: center; max-width: 600px; margin: 0 auto 2rem;">Over 80% of plastic pollution comes from simple daily habits. Altering your routine can stop thousands of single-use items from entering landfills.</p>
      <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem; margin: 0;">
        <div style="background: var(--slate-50); padding: 1.5rem; border-radius: 12px; border: 1px solid var(--slate-200);">
          <div style="font-weight: 700; color: var(--slate-800); margin-bottom: 0.5rem;"><i class="fa-solid fa-mug-hot" style="color: var(--primary);"></i> Bring Your Own Mug</div>
          <p class="muted" style="font-size: 0.85rem; margin: 0;">Use reusable travel mugs for coffee and tea instead of paper cups lined with polyethylene.</p>
        </div>
        <div style="background: var(--slate-50); padding: 1.5rem; border-radius: 12px; border: 1px solid var(--slate-200);">
          <div style="font-weight: 700; color: var(--slate-800); margin-bottom: 0.5rem;"><i class="fa-solid fa-utensils" style="color: var(--primary);"></i> Say No to Cutlery</div>
          <p class="muted" style="font-size: 0.85rem; margin: 0;">Decline plastic spoons, forks, and straws. Carry a reusable silverware travel pack.</p>
        </div>
        <div style="background: var(--slate-50); padding: 1.5rem; border-radius: 12px; border: 1px solid var(--slate-200);">
          <div style="font-weight: 700; color: var(--slate-800); margin-bottom: 0.5rem;"><i class="fa-solid fa-basket-shopping" style="color: var(--primary);"></i> Buy in Bulk</div>
          <p class="muted" style="font-size: 0.85rem; margin: 0;">Choose items in bulk to reduce total plastic packaging volume. Bring cloth storage bags.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Section 2: Volunteer Signup Form -->
  <section class="card" id="volunteer-form-section" style="margin-bottom: 3rem; scroll-margin-top: 100px;">
    <div style="max-width: 700px; margin: 0 auto;">
      <h2 style="font-size: 1.75rem; text-align: center; color: var(--slate-900); margin-bottom: 0.5rem;"><i class="fa-solid fa-handshake-angle" style="color: var(--primary);"></i> Volunteer Sign-up Form</h2>
      <p class="muted" style="text-align: center; margin-bottom: 2rem;">Commit your time and skills. Help us drive sustainable, plastic-free solutions across our campus.</p>
      
      <div id="volunteerMsg" class="notice"></div>

      <form id="volunteerForm" onsubmit="submitVolunteerForm(event)" style="display: grid; gap: 1.25rem;">
        <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 1.25rem; margin: 0;">
          <div class="form-group" style="margin: 0;">
            <label for="volFullName">Full Name</label>
            <input type="text" id="volFullName" placeholder="e.g. Isaac Boateng" required>
          </div>
          <div class="form-group" style="margin: 0;">
            <label for="volEmail">Email Address</label>
            <input type="email" id="volEmail" placeholder="e.g. isaac@example.com" required>
          </div>
        </div>

        <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 1.25rem; margin: 0;">
          <div class="form-group" style="margin: 0;">
            <label for="volPhone">Phone Number</label>
            <input type="tel" id="volPhone" placeholder="e.g. +233 50 123 4567" required>
          </div>
          <div class="form-group" style="margin: 0;">
            <label for="volSkills">Primary Skill / Area of Interest</label>
            <select id="volSkills" required>
              <option value="" disabled selected>Select your skill...</option>
              <option value="Cleanup Operations">Cleanup Operations & Waste Collection</option>
              <option value="Community Education">Community Education & Workshops</option>
              <option value="Data Auditing">Data Auditing & Research</option>
              <option value="Social Media Outreach">Social Media & Advocacy</option>
              <option value="Event Planning">Event Management & Coordination</option>
            </select>
          </div>
        </div>

        <div class="form-group" style="margin: 0;">
          <label style="margin-bottom: 0.75rem;">Availability</label>
          <div style="display: flex; gap: 2rem; align-items: center; background: var(--slate-50); padding: 0.85rem 1.25rem; border-radius: 12px; border: 1px solid var(--slate-200);">
            <label style="display: inline-flex; align-items: center; gap: 0.5rem; margin: 0; cursor: pointer; font-weight: 500; color: var(--slate-700);">
              <input type="checkbox" name="volAvailability[]" value="Weekdays" style="width: auto; cursor: pointer;"> Weekdays
            </label>
            <label style="display: inline-flex; align-items: center; gap: 0.5rem; margin: 0; cursor: pointer; font-weight: 500; color: var(--slate-700);">
              <input type="checkbox" name="volAvailability[]" value="Weekends" style="width: auto; cursor: pointer;"> Weekends
            </label>
          </div>
        </div>

        <button type="submit" class="btn" id="volSubmitBtn" style="margin-top: 1rem;"><i class="fa-solid fa-paper-plane"></i> Submit Application</button>
      </form>
    </div>
  </section>

  <!-- Section 3: Interactive Pledge System -->
  <section class="card" style="margin-bottom: 3rem;">
    <div style="max-width: 800px; margin: 0 auto; text-align: center;">
      <h2 style="font-size: 2rem; margin-bottom: 0.5rem; color: var(--slate-900);">Take the "Plastic-Free" Pledge</h2>
      <p style="font-size: 1.15rem; font-weight: 600; color: var(--primary);" id="pledgeCounterText">
        <i class="fa-solid fa-users"></i> <span id="pledgeCountNum"><?= $pledgeCount ?></span> people have taken the pledge
      </p>
      <p class="muted">Commit to tangible, daily habits. Help us track and build collective ecological impact.</p>
      
      <div id="pledgeMsg" class="notice"></div>
      
      <form id="pledgeForm" onsubmit="submitPledgeForm(event)">
        <div class="pledge-list">
          <label class="pledge-item">
            <input type="checkbox" name="pledges[]" value="straws" <?= in_array('straws', $userPledges) ? 'checked' : '' ?>>
            <span>🥤 I will refuse single-use plastic straws</span>
          </label>
          <label class="pledge-item">
            <input type="checkbox" name="pledges[]" value="bottle" <?= in_array('bottle', $userPledges) ? 'checked' : '' ?>>
            <span>💧 I will carry a reusable water bottle</span>
          </label>
          <label class="pledge-item">
            <input type="checkbox" name="pledges[]" value="bags" <?= in_array('bags', $userPledges) ? 'checked' : '' ?>>
            <span>🛍️ I will use cloth bags for shopping</span>
          </label>
          <label class="pledge-item">
            <input type="checkbox" name="pledges[]" value="recycle" <?= in_array('recycle', $userPledges) ? 'checked' : '' ?>>
            <span>♻️ I will recycle all plastic waste correctly</span>
          </label>
          <label class="pledge-item">
            <input type="checkbox" name="pledges[]" value="educate" <?= in_array('educate', $userPledges) ? 'checked' : '' ?>>
            <span>📣 I will educate 3 friends about plastic pollution</span>
          </label>
          <label class="pledge-item">
            <input type="checkbox" name="pledges[]" value="cleanups" <?= in_array('cleanups', $userPledges) ? 'checked' : '' ?>>
            <span>🧹 I will participate in cleanup events</span>
          </label>
        </div>

        <?php if ($loggedIn): ?>
          <div style="display: flex; flex-direction: column; align-items: center; gap: 1rem;">
            <button type="submit" class="btn" id="pledgeBtn" style="padding: 0.85rem 3rem;"><i class="fa-solid fa-check-double"></i> Save / Commit My Pledge</button>
            <?php if (!empty($userPledges)): ?>
              <a href="<?= SITE_URL ?>/pledge-certificate.php" class="btn alt" style="padding: 0.6rem 2rem; font-size: 0.85rem;"><i class="fa-solid fa-award"></i> View My Certificate</a>
            <?php endif; ?>
          </div>
        <?php else: ?>
          <div style="background: var(--slate-100); padding: 1.5rem; border-radius: 12px; border: 1px solid var(--slate-200); display: inline-block;">
            <p style="margin: 0 0 1rem 0; font-size: 0.95rem; font-weight: 600; color: var(--slate-700);">Sign in to save your pledge and generate a printable certificate.</p>
            <button type="button" class="btn" onclick="document.getElementById('openSignup').click()"><i class="fa-solid fa-user-plus"></i> Join the Pledge</button>
          </div>
        <?php endif; ?>
      </form>
    </div>
  </section>

  <!-- Recent Pledges Wall -->
  <section class="card" style="margin-bottom: 3rem; background: var(--slate-50); border: none;">
    <h3 style="text-align: center; margin-bottom: 2rem; font-size: 1.5rem; color: var(--slate-900); font-weight: 800;">Recent Pledges Wall</h3>
    <div id="pledgeGrid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 1.5rem;">
      <div style="text-align:center; padding:2rem; width:100%; color:var(--slate-400);">Loading recent pledges...</div>
    </div>
  </section>

  <!-- Section 4: Lifestyle Tips -->
  <section class="card" style="margin-bottom: 3rem;">
    <h2 style="font-size: 1.75rem; text-align: center; color: var(--slate-900); margin-bottom: 0.5rem;">Daily Eco Swaps</h2>
    <p class="muted" style="text-align: center; max-width: 600px; margin: 0 auto 2.5rem;">Replacing everyday plastics with sustainable options is much easier than it looks. Try these simple alternatives.</p>
    
    <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 2rem; margin: 0;">
      <!-- Tip 1 -->
      <div class="tip-card">
        <div class="tip-icon"><i class="fa-solid fa-kitchen-sink"></i></div>
        <h3>Kitchen Swaps</h3>
        <ul>
          <li>Replace cling wrap with organic beeswax wraps.</li>
          <li>Store leftovers in glass or stainless steel containers.</li>
          <li>Choose wooden, bamboo, or loofah dish scrubbing brushes.</li>
        </ul>
      </div>
      <!-- Tip 2 -->
      <div class="tip-card">
        <div class="tip-icon"><i class="fa-solid fa-soap"></i></div>
        <h3>Bathroom Alternatives</h3>
        <ul>
          <li>Switch to packaging-free solid shampoo and conditioner bars.</li>
          <li>Use bamboo toothbrushes with compostable bristles.</li>
          <li>Replace plastic liquid soap dispensers with solid bar soaps.</li>
        </ul>
      </div>
      <!-- Tip 3 -->
      <div class="tip-card">
        <div class="tip-icon"><i class="fa-solid fa-mug-saucer"></i></div>
        <h3>On the Go</h3>
        <ul>
          <li>Carry a pocket set of bamboo cutlery and a steel straw.</li>
          <li>Use vacuum-insulated reusable metal water bottles.</li>
          <li>Bring your own cloth napkin and folding reusable shopping bag.</li>
        </ul>
      </div>
      <!-- Tip 4 -->
      <div class="tip-card">
        <div class="tip-icon"><i class="fa-solid fa-cart-shopping"></i></div>
        <h3>Grocery Shopping</h3>
        <ul>
          <li>Shop at bulk stores and bring reusable canvas jars.</li>
          <li>Choose fresh produce from farmers markets (mostly package-free).</li>
          <li>Decline plastic bags at checkout; keep mesh bags handy.</li>
        </ul>
      </div>
    </div>
  </section>

  <!-- Section 5: Resource Library -->
  <section class="card" style="margin-bottom: 3rem;">
    <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 2.5rem; margin: 0; align-items: start;">
      
      <!-- Downloads -->
      <div>
        <h2 style="font-size: 1.5rem; color: var(--slate-900); margin-top: 0; margin-bottom: 0.5rem;"><i class="fa-solid fa-book-bookmark" style="color: var(--primary);"></i> Action &amp; Resource Guides</h2>
        <p class="muted" style="margin-bottom: 1.5rem;">Download printable brochures and challenge worksheets designed by our team to guide your path to plastic neutrality.</p>
        
        <div style="display: grid; gap: 1rem;">
          <!-- Guide 1 -->
          <div class="resource-card">
            <div class="resource-info">
              <i class="fa-solid fa-file-pdf"></i>
              <div>
                <div class="resource-title">10-Day Plastic Free Challenge</div>
                <div class="resource-size">PDF Document • 1.2 MB</div>
              </div>
            </div>
            <button class="btn alt btn-sm" onclick="triggerDownload('10-Day Plastic Free Challenge')" style="padding: 0.5rem 1rem; font-size: 0.8rem;"><i class="fa-solid fa-download"></i></button>
          </div>
          <!-- Guide 2 -->
          <div class="resource-card">
            <div class="resource-info">
              <i class="fa-solid fa-file-pdf"></i>
              <div>
                <div class="resource-title">Recycling Guide for Beginners</div>
                <div class="resource-size">PDF Document • 950 KB</div>
              </div>
            </div>
            <button class="btn alt btn-sm" onclick="triggerDownload('Recycling Guide for Beginners')" style="padding: 0.5rem 1rem; font-size: 0.8rem;"><i class="fa-solid fa-download"></i></button>
          </div>
          <!-- Guide 3 -->
          <div class="resource-card">
            <div class="resource-info">
              <i class="fa-solid fa-file-pdf"></i>
              <div>
                <div class="resource-title">Letter to Your MP Template</div>
                <div class="resource-size">PDF Document • 450 KB</div>
              </div>
            </div>
            <button class="btn alt btn-sm" onclick="triggerDownload('Letter to Your MP Template')" style="padding: 0.5rem 1rem; font-size: 0.8rem;"><i class="fa-solid fa-download"></i></button>
          </div>
        </div>
      </div>

      <!-- Video Embed -->
      <div>
        <h2 style="font-size: 1.5rem; color: var(--slate-900); margin-top: 0; margin-bottom: 0.5rem;"><i class="fa-brands fa-youtube" style="color: #FF0000;"></i> Educational Videos</h2>
        <p class="muted" style="margin-bottom: 1.5rem;">Watch these curated, official documentaries to learn more about the global microplastics crisis and human solutions.</p>
        <div style="position: relative; width: 100%; padding-bottom: 56.25%; height: 0; border-radius: 16px; overflow: hidden; box-shadow: var(--shadow); border: 1px solid var(--slate-200);">
          <iframe 
            style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: 0;"
            src="https://www.youtube.com/embed/YFZS3Vh4nbo" 
            title="Plastic Pollution Video"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
            allowfullscreen>
          </iframe>
        </div>
        <p class="muted" style="font-size: 0.75rem; text-align: center; margin-top: 0.75rem;">
          <i class="fa-solid fa-closed-captioning"></i> Captions and accessibility transcripts are available on the YouTube site.
        </p>
      </div>

    </div>
  </section>
</main>

<script>
  // ─── Interactive tabs script ────────────────────────────────
  function switchHelpTab(tabId, btnEl) {
    // Hide all contents
    const contents = document.querySelectorAll('.help-tab-content');
    contents.forEach(c => c.classList.remove('active'));

    // Deactivate all buttons
    const buttons = document.querySelectorAll('.help-tab-btn');
    buttons.forEach(b => b.classList.remove('active'));

    // Activate selected content and button
    document.getElementById(tabId).classList.add('active');
    btnEl.classList.add('active');
  }

  function scrollToVolunteer() {
    setTimeout(() => {
      const el = document.getElementById('volunteer-form-section');
      if (el) el.scrollIntoView({ behavior: 'smooth' });
    }, 100);
  }

  // ─── Volunteer form AJAX ─────────────────────────────────────
  async function submitVolunteerForm(e) {
    e.preventDefault();
    const btn = document.getElementById('volSubmitBtn');
    const msgEl = document.getElementById('volunteerMsg');
    const form = document.getElementById('volunteerForm');
    const originalText = btn.innerHTML;

    // Availability collection
    const availabilityCheckboxes = document.querySelectorAll('input[name="volAvailability[]"]:checked');
    const availability = Array.from(availabilityCheckboxes).map(cb => cb.value);

    const payload = {
      csrf: <?= json_encode($csrf) ?>,
      full_name: document.getElementById('volFullName').value.trim(),
      email: document.getElementById('volEmail').value.trim(),
      phone: document.getElementById('volPhone').value.trim(),
      skills: document.getElementById('volSkills').value,
      availability: availability
    };

    try {
      btn.disabled = true;
      btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Submitting...';
      
      const res = await fetch('processing/volunteer-signup.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      });
      
      const data = await res.json();
      if (!res.ok || !data.ok) throw data;

      msg(msgEl, data.message, true);
      form.reset();
    } catch (err) {
      msg(msgEl, err.message || 'An error occurred during volunteer signup. Please try again.', false);
    } finally {
      btn.disabled = false;
      btn.innerHTML = originalText;
    }
  }

  // ─── Pledge form AJAX ────────────────────────────────────────
  async function submitPledgeForm(e) {
    e.preventDefault();
    const btn = document.getElementById('pledgeBtn');
    const msgEl = document.getElementById('pledgeMsg');
    const originalText = btn.innerHTML;

    // Get checked pledge checkboxes
    const checkedPledges = document.querySelectorAll('input[name="pledges[]"]:checked');
    const pledges = Array.from(checkedPledges).map(cb => cb.value);

    const payload = {
      csrf: <?= json_encode($csrf) ?>,
      pledges: pledges
    };

    try {
      btn.disabled = true;
      btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Saving commitments...';

      const res = await fetch('processing/pledge-submit.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      });

      const data = await res.json();
      if (!res.ok || !data.ok) throw data;

      msg(msgEl, data.message, true);
      
      // Update local pledge count number dynamically if new pledges added
      // Or reload page to let PHP handle pre-fill states & display view certificate button
      setTimeout(() => {
        location.reload();
      }, 1500);

    } catch (err) {
      msg(msgEl, err.message || 'Failed to submit pledges. Make sure you are logged in.', false);
    } finally {
      btn.disabled = false;
      btn.innerHTML = originalText;
    }
  }

  // ─── Recent pledges wall ─────────────────────────────────────
  async function loadRecentPledgesWall() {
    try {
      const res = await fetch('api.php?action=pledge_list');
      const data = await res.json();
      const grid = document.getElementById('pledgeGrid');
      
      if (data.ok && data.pledges.length > 0) {
        grid.innerHTML = data.pledges.map(p => {
          // Format date slightly
          const date = new Date(p.created_at);
          const formatted = date.toLocaleDateString(undefined, { month: 'short', day: 'numeric' });
          return `
            <div style="padding: 1.5rem; background: #fff; border-radius: 16px; box-shadow: var(--shadow); border: 1px solid var(--slate-100);">
              <div style="font-size: 2rem; margin-bottom: 0.5rem; text-align: center;">🌱</div>
              <p style="margin-top: 0; font-size: 0.9rem; font-style: italic; line-height: 1.6; color: var(--slate-700); text-align: center;">
                "${p.pledge_text || 'Committed to reducing plastic waste!'}"
              </p>
              <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--slate-100); padding-top: 0.75rem; margin-top: 1rem;">
                <span style="font-size: 0.8rem; font-weight: 700; color: var(--primary);">– ${p.first_name}</span>
                <span style="font-size: 0.75rem; color: var(--slate-400);">${formatted}</span>
              </div>
            </div>
          `;
        }).join('');
      } else {
        grid.innerHTML = '<div style="text-align:center; padding:2rem; width:100%; color:var(--slate-400);">Be the first to make a pledge!</div>';
      }
    } catch (e) {
      document.getElementById('pledgeGrid').innerHTML = '<div style="text-align:center; padding:2rem; width:100%; color:var(--slate-400);">Unable to load pledges wall.</div>';
    }
  }

  // ─── Resource Downloads ──────────────────────────────────────
  function triggerDownload(guideName) {
    alert('Mock download started: "' + guideName + '.pdf"\nIn production, this download will serve the official PDF guide.');
  }

  document.addEventListener('DOMContentLoaded', () => {
    loadRecentPledgesWall();
  });
</script>

<?php include __DIR__ . '/includes/templates/footer.php'; ?>
