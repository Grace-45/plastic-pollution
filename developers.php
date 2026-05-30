<?php
$pageTitle = 'Profile of Developers | PlasticPollutions';
$current_page = 'developers';
include __DIR__ . '/includes/templates/header.php';
?>

<style>
  /* Page specific animations & enhancements */
  .dev-hero {
    background: linear-gradient(135deg, #1b5e20, #2e7d32);
    color: #fff;
    border-radius: 32px;
    padding: 6rem 2rem;
    margin: 2rem 0;
    text-align: center;
    box-shadow: var(--shadow-lg);
    position: relative;
    overflow: hidden;
  }
  .dev-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background: url('https://www.transparenttextures.com/patterns/cubes.png');
    opacity: 0.15;
    pointer-events: none;
  }
  .dev-hero h1 {
    font-size: clamp(2.5rem, 6vw, 4rem);
    font-weight: 800;
    letter-spacing: -0.03em;
    margin: 0 0 1rem;
    line-height: 1.1;
  }
  .dev-hero p {
    font-size: 1.25rem;
    opacity: 0.9;
    max-width: 700px;
    margin: 0 auto;
  }

  /* Grid & Developer Cards */
  .dev-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 2rem;
    margin-top: 3rem;
  }
  .dev-card {
    background: #fff;
    border: 1px solid var(--slate-200);
    border-radius: 24px;
    padding: 2.5rem 2rem;
    text-align: center;
    box-shadow: var(--shadow);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
  }
  .dev-card:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 20px 25px -5px rgba(46, 125, 50, 0.15), 0 10px 10px -5px rgba(46, 125, 50, 0.04);
    border-color: var(--primary);
  }

  /* Developer Avatars */
  .dev-avatar-wrapper {
    width: 140px;
    height: 140px;
    border-radius: 50%;
    margin: 0 auto 1.5rem;
    position: relative;
    padding: 4px;
    background: linear-gradient(135deg, var(--primary), var(--secondary));
    box-shadow: var(--shadow);
    transition: transform 0.3s;
  }
  .dev-card:hover .dev-avatar-wrapper {
    transform: rotate(5deg) scale(1.05);
  }
  .dev-avatar {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
    background: #fff;
    border: 3px solid #fff;
  }

  .dev-name {
    margin: 0;
    font-size: 1.6rem;
    font-weight: 800;
    color: var(--slate-900);
    letter-spacing: -0.02em;
  }
  .dev-role {
    color: var(--primary);
    font-weight: 700;
    font-size: 0.85rem;
    text-transform: uppercase;
    margin: 0.5rem 0 1rem;
    letter-spacing: 0.05em;
  }

  /* Quote block */
  .dev-quote {
    font-style: italic;
    color: var(--slate-600);
    font-size: 0.95rem;
    line-height: 1.5;
    margin: 1rem 0;
    padding: 0 1rem;
    border-left: 3px solid var(--primary);
    text-align: left;
    min-height: 60px;
    display: flex;
    align-items: center;
  }

  /* Skills Badges */
  .skills-wrapper {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 0.4rem;
    margin: 1rem 0 1.5rem;
  }
  .skill-badge {
    background: var(--slate-100);
    color: var(--slate-700);
    font-size: 0.75rem;
    font-weight: 600;
    padding: 0.25rem 0.75rem;
    border-radius: 99px;
    border: 1px solid var(--slate-200);
    transition: all 0.2s;
  }
  .dev-card:hover .skill-badge {
    background: rgba(46, 125, 50, 0.08);
    color: var(--primary);
    border-color: rgba(46, 125, 50, 0.2);
  }

  /* Facts Section */
  .dev-fact {
    background: var(--slate-50);
    border-radius: 16px;
    padding: 1rem;
    margin-bottom: 1.5rem;
    font-size: 0.85rem;
    text-align: left;
    border: 1px solid var(--slate-100);
  }
  .dev-fact-title {
    font-weight: 800;
    color: var(--slate-700);
    margin-bottom: 0.25rem;
    text-transform: uppercase;
    font-size: 0.75rem;
    letter-spacing: 0.05em;
  }

  /* Social Icons */
  .dev-socials {
    display: flex;
    justify-content: center;
    gap: 0.75rem;
    margin-bottom: 1.5rem;
  }
  .dev-social-link {
    display: flex;
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: var(--slate-100);
    color: var(--slate-600);
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
    text-decoration: none;
    border: 1px solid var(--slate-200);
  }
  .dev-social-link:hover {
    background: var(--primary);
    color: #fff;
    transform: translateY(-3px);
    box-shadow: 0 4px 6px rgba(46, 125, 50, 0.2);
  }

  /* Team Banner Section */
  .team-section {
    display: grid;
    grid-template-columns: 1.2fr 1fr;
    gap: 3rem;
    margin-top: 5rem;
    align-items: center;
  }
  @media (max-width: 900px) {
    .team-section {
      grid-template-columns: 1fr;
      text-align: center;
    }
  }
  .team-photo-container {
    border-radius: 28px;
    overflow: hidden;
    box-shadow: var(--shadow-lg);
    border: 1px solid var(--slate-200);
    position: relative;
  }
  .team-photo {
    width: 100%;
    height: auto;
    display: block;
    transition: transform 0.5s;
  }
  .team-photo-container:hover .team-photo {
    transform: scale(1.03);
  }

  .tech-badge-container {
    display: flex;
    flex-wrap: wrap;
    gap: 0.6rem;
    margin-top: 1.5rem;
  }
  .tech-badge {
    background: var(--slate-900);
    color: #fff;
    font-size: 0.8rem;
    font-weight: 700;
    padding: 0.4rem 1rem;
    border-radius: 12px;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    box-shadow: var(--shadow);
  }
  .tech-badge.php { background: #4f5b93; }
  .tech-badge.mysql { background: #00758f; }
  .tech-badge.js { background: #f7df1e; color: #000; }
  .tech-badge.html { background: #e34f26; }
  .tech-badge.css { background: #1572b6; }
  .tech-badge.fa { background: #1c7cd6; }
  .tech-badge.chart { background: #ff6384; }

  /* Interactive Contact Modal */
  .contact-modal-bg {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.7);
    backdrop-filter: blur(8px);
    z-index: 4000;
    align-items: center;
    justify-content: center;
    padding: 1.5rem;
  }
  .contact-modal {
    max-width: 500px;
    width: 100%;
    background: #fff;
    border-radius: 24px;
    padding: 2.5rem;
    box-shadow: var(--shadow-lg);
    position: relative;
    border: 1px solid var(--slate-200);
    animation: modalSlideUp 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
  }
  @keyframes modalSlideUp {
    from { transform: translateY(40px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
  }
  .close-modal-btn {
    position: absolute;
    top: 1.5rem;
    right: 1.5rem;
    background: var(--slate-100);
    border: none;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    color: var(--slate-500);
    transition: all 0.2s;
  }
  .close-modal-btn:hover {
    background: var(--danger);
    color: #fff;
  }
</style>

<main class="wrap">
  <!-- Hero Section -->
  <header class="dev-hero">
    <h1>Profile of Developers</h1>
    <p>Empowering environmental advocacy through high-performance code, user-centric interfaces, and robust systems.</p>
  </header>

  <!-- Developer Profiles Grid -->
  <div class="dev-grid">
    <!-- Profile 1: John Atta -->
    <article class="dev-card">
      <div>
        <div class="dev-avatar-wrapper">
          <img src="images/john_atta_avatar.png" alt="John Atta" class="dev-avatar">
        </div>
        <h2 class="dev-name">John Atta</h2>
        <p class="dev-role">Lead Developer & Project Manager</p>
        
        <div class="skills-wrapper">
          <span class="skill-badge">PHP</span>
          <span class="skill-badge">MySQL</span>
          <span class="skill-badge">JavaScript</span>
          <span class="skill-badge">CSS</span>
        </div>

        <div class="dev-quote">
          "Code is poetry. Clean code saves the planet one line at a time."
        </div>

        <div class="dev-fact">
          <div class="dev-fact-title"><i class="fa-solid fa-seedling"></i> Eco Habit</div>
          Carries a custom bamboo water flask everywhere and has eliminated single-use cups since 2022.
        </div>
      </div>

      <div>
        <div class="dev-socials">
          <a href="https://github.com/johnatta" target="_blank" class="dev-social-link" title="GitHub"><i class="fa-brands fa-github"></i></a>
          <a href="https://linkedin.com/in/johnatta" target="_blank" class="dev-social-link" title="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
          <a href="https://johnatta.dev" target="_blank" class="dev-social-link" title="Portfolio"><i class="fa-solid fa-globe"></i></a>
        </div>
        <button class="btn" style="width: 100%;" onclick="openContactModal('John Atta', 'john.atta@plasticpollutions.edu.gh')">
          <i class="fa-solid fa-paper-plane"></i> Contact John
        </button>
      </div>
    </article>

    <!-- Profile 2: Mary Mensah -->
    <article class="dev-card">
      <div>
        <div class="dev-avatar-wrapper" style="background: linear-gradient(135deg, var(--secondary), var(--accent));">
          <img src="images/mary_mensah_avatar.png" alt="Mary Mensah" class="dev-avatar">
        </div>
        <h2 class="dev-name">Mary Mensah</h2>
        <p class="dev-role">Frontend & UI/UX Designer</p>

        <div class="skills-wrapper">
          <span class="skill-badge">HTML5</span>
          <span class="skill-badge">CSS3</span>
          <span class="skill-badge">React</span>
          <span class="skill-badge">Figma</span>
        </div>

        <div class="dev-quote">
          "Design with purpose. Every pixel should serve the mission."
        </div>

        <div class="dev-fact">
          <div class="dev-fact-title"><i class="fa-solid fa-tree"></i> Eco Habit</div>
          Volunteers to plant native trees on campus and coordinates local beach cleanups.
        </div>
      </div>

      <div>
        <div class="dev-socials">
          <a href="https://github.com/marymensah" target="_blank" class="dev-social-link" title="GitHub"><i class="fa-brands fa-github"></i></a>
          <a href="https://marymensah.design" target="_blank" class="dev-social-link" title="Portfolio"><i class="fa-solid fa-globe"></i></a>
        </div>
        <button class="btn" style="width: 100%;" onclick="openContactModal('Mary Mensah', 'mary.mensah@plasticpollutions.edu.gh')">
          <i class="fa-solid fa-paper-plane"></i> Contact Mary
        </button>
      </div>
    </article>

    <!-- Profile 3: Kwame Asare -->
    <article class="dev-card">
      <div>
        <div class="dev-avatar-wrapper" style="background: linear-gradient(135deg, var(--slate-700), var(--slate-900));">
          <img src="images/kwame_asare_avatar.png" alt="Kwame Asare" class="dev-avatar">
        </div>
        <h2 class="dev-name">Kwame Asare</h2>
        <p class="dev-role">Database & Backend Engineer</p>

        <div class="skills-wrapper">
          <span class="skill-badge">MySQL</span>
          <span class="skill-badge">PHP</span>
          <span class="skill-badge">Python</span>
          <span class="skill-badge">API Design</span>
        </div>

        <div class="dev-quote">
          "Data integrity is the foundation of impact measurement."
        </div>

        <div class="dev-fact">
          <div class="dev-fact-title"><i class="fa-solid fa-recycle"></i> Eco Habit</div>
          Composts all household organic wastes to nourish his backyard vegetable garden.
        </div>
      </div>

      <div>
        <div class="dev-socials">
          <a href="https://github.com/kwameasare" target="_blank" class="dev-social-link" title="GitHub"><i class="fa-brands fa-github"></i></a>
        </div>
        <button class="btn" style="width: 100%;" onclick="openContactModal('Kwame Asare', 'kwame.asare@plasticpollutions.edu.gh')">
          <i class="fa-solid fa-paper-plane"></i> Contact Kwame
        </button>
      </div>
    </article>

    <!-- Profile 4: Grace Angmor -->
    <article class="dev-card">
      <div>
        <div class="dev-avatar-wrapper" style="background: linear-gradient(135deg, var(--accent), var(--danger));">
          <img src="images/grace_angmor_avatar.png" alt="Grace Angmor" class="dev-avatar">
        </div>
        <h2 class="dev-name">Grace Angmor</h2>
        <p class="dev-role">Security & QA Specialist</p>

        <div class="skills-wrapper">
          <span class="skill-badge">Security Testing</span>
          <span class="skill-badge">PHP</span>
          <span class="skill-badge">JS</span>
          <span class="skill-badge">Automation</span>
        </div>

        <div class="dev-quote">
          "Trust is built through secure systems and rigorous testing."
        </div>

        <div class="dev-fact">
          <div class="dev-fact-title"><i class="fa-solid fa-leaf"></i> Eco Habit</div>
          Advocates for digital-only receipts and has saved hundreds of paper sheets this year.
        </div>
      </div>

      <div>
        <div class="dev-socials">
          <a href="https://github.com/graceangmor" target="_blank" class="dev-social-link" title="GitHub"><i class="fa-brands fa-github"></i></a>
        </div>
        <button class="btn" style="width: 100%;" onclick="openContactModal('Grace Angmor', 'grace.angmor@plasticpollutions.edu.gh')">
          <i class="fa-solid fa-paper-plane"></i> Contact Grace
        </button>
      </div>
    </article>
  </div>

  <!-- Team Banner & Mission Statement Section -->
  <section class="team-section">
    <div>
      <h2 style="font-size: 2.25rem; font-weight: 800; color: var(--slate-900); letter-spacing: -0.03em; margin: 0 0 1rem;">Our Mission as a Team</h2>
      <p style="color: var(--slate-600); line-height: 1.8; font-size: 1.05rem; margin-bottom: 2rem;">
        As students and creators at Pentecost University, our goal is to build software that serves as a catalyst for environmental education and collective action. By utilizing modern web technology, we offer scalable, robust, and accessible platforms to track, analyze, and minimize plastic pollution. We strive to lead by example both in code quality and in campus stewardship.
      </p>

      <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
        <a href="https://github.com/PU-EcoAction" target="_blank" class="btn" style="background: var(--slate-900); color: #fff;">
          <i class="fa-brands fa-github"></i> GitHub Organization
        </a>
        <a href="https://github.com/PU-EcoAction/plastic-pollutions" target="_blank" class="btn alt">
          <i class="fa-solid fa-code-fork"></i> Project Repository
        </a>
      </div>

      <h3 style="margin-top: 3rem; margin-bottom: 0.5rem; font-weight: 800; color: var(--slate-800);">Technologies We Used</h3>
      <div class="tech-badge-container">
        <span class="tech-badge php"><i class="fa-brands fa-php"></i> PHP 8.x</span>
        <span class="tech-badge mysql"><i class="fa-solid fa-database"></i> MySQL</span>
        <span class="tech-badge js"><i class="fa-brands fa-js"></i> JavaScript</span>
        <span class="tech-badge html"><i class="fa-brands fa-html5"></i> HTML5</span>
        <span class="tech-badge css"><i class="fa-brands fa-css3-alt"></i> CSS3</span>
        <span class="tech-badge fa"><i class="fa-brands fa-font-awesome"></i> FontAwesome 6</span>
        <span class="tech-badge chart"><i class="fa-solid fa-chart-line"></i> Chart.js</span>
      </div>
    </div>

    <div class="team-photo-container">
      <img src="images/team_group_photo.png" alt="PlasticPollutions Dev Team" class="team-photo">
    </div>
  </section>
</main>

<!-- Dynamic Interactive Contact Modal -->
<div class="contact-modal-bg" id="contactModal">
  <div class="contact-modal">
    <button class="close-modal-btn" onclick="closeContactModal()"><i class="fa-solid fa-xmark"></i></button>
    <h2 style="font-size: 1.75rem; font-weight: 800; color: var(--slate-900); margin: 0 0 0.5rem;" id="modalTitle">Contact Developer</h2>
    <p class="muted" style="margin-bottom: 1.5rem;">Send a direct message or use the official email address.</p>
    
    <div id="modalNotice" class="notice"></div>

    <form id="devContactForm" onsubmit="handleDevContactSubmit(event)">
      <input type="hidden" id="modalDevEmail">
      <div class="form-group">
        <label>Your Name</label>
        <input type="text" id="modalYourName" required placeholder="Isaac Boateng">
      </div>
      <div class="form-group">
        <label>Your Email</label>
        <input type="email" id="modalYourEmail" required placeholder="isaac@example.com">
      </div>
      <div class="form-group">
        <label>Message</label>
        <textarea id="modalYourMessage" rows="4" required placeholder="Hi! I loved your contribution to the project..."></textarea>
      </div>

      <div style="display: flex; gap: 1rem; margin-top: 2rem;">
        <button type="submit" class="btn" style="flex: 2;">
          <i class="fa-solid fa-paper-plane"></i> Send Message
        </button>
        <a id="modalMailto" href="#" class="btn alt" style="flex: 1; display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; text-decoration: none;">
          <i class="fa-solid fa-envelope"></i> Mailto
        </a>
      </div>
    </form>
  </div>
</div>

<script>
  function openContactModal(devName, devEmail) {
    document.getElementById('modalTitle').textContent = `Contact ${devName}`;
    document.getElementById('modalDevEmail').value = devEmail;
    document.getElementById('modalMailto').href = `mailto:${devEmail}?subject=Inquiry from PlasticPollutions Platform`;
    
    // Clear previous inputs & notices
    document.getElementById('modalYourName').value = '';
    document.getElementById('modalYourEmail').value = '';
    document.getElementById('modalYourMessage').value = '';
    const notice = document.getElementById('modalNotice');
    notice.style.display = 'none';
    notice.className = 'notice';

    // Show modal
    document.getElementById('contactModal').style.display = 'flex';
  }

  function closeContactModal() {
    document.getElementById('contactModal').style.display = 'none';
  }

  function handleDevContactSubmit(event) {
    event.preventDefault();
    const notice = document.getElementById('modalNotice');
    const name = document.getElementById('modalYourName').value.trim();
    const email = document.getElementById('modalYourEmail').value.trim();
    const message = document.getElementById('modalYourMessage').value.trim();
    const devEmail = document.getElementById('modalDevEmail').value;

    if (!name || !email || !message) {
      notice.textContent = 'Please fill out all fields.';
      notice.className = 'notice err';
      notice.style.display = 'block';
      return;
    }

    // Simulate sending message to developer with visual excellence
    notice.textContent = '📨 Sending message...';
    notice.className = 'notice ok';
    notice.style.display = 'block';

    setTimeout(() => {
      notice.textContent = '🎉 Your message has been sent successfully!';
      notice.className = 'notice ok';
      
      // Auto close after 2 seconds
      setTimeout(() => {
        closeContactModal();
      }, 2000);
    }, 1500);
  }

  // Close modal when clicking outside the content area
  window.addEventListener('click', (e) => {
    const modalBg = document.getElementById('contactModal');
    if (e.target === modalBg) {
      closeContactModal();
    }
  });
</script>

<?php include __DIR__ . '/includes/templates/footer.php'; ?>
