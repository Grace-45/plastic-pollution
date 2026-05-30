<?php
$pageTitle = 'Contact Us | PlasticPollutions';
$current_page = 'contact';
include __DIR__ . '/includes/templates/header.php';
?>

<main class="wrap">
  <header class="hero">
    <h1>Contact Us</h1>
    <p>Have questions or want to volunteer? Send us a message and we'll get back to you.</p>
  </header>

  <div class="grid" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap:2rem; margin:3rem 0;">
    <section class="card">
      <h2>Send a Message</h2>
      <div id="contactMsg" class="notice"></div>
      <form id="contactForm">
        <div class="form-group"><label>Name</label><input id="name" required></div>
        <div class="form-group"><label>Email</label><input type="email" id="email" required></div>
        <div class="form-group"><label>Subject</label><input id="subject" required></div>
        <div class="form-group"><label>Message</label><textarea id="message" rows="5" required></textarea></div>
        <button type="submit" class="btn" id="submitBtn" style="width:100%">Send Message</button>
      </form>
    </section>

    <section class="card" style="background:var(--slate-900); color:#fff; border:none;">
      <h2>Information</h2>
      <p style="color:var(--slate-400)">Reach out through other channels or visit our campus office.</p>
      <div style="margin-top:2rem">
        <h3 style="color:var(--primary)">Email</h3>
        <p>contact@plasticpollutions.edu.gh</p>
        <h3 style="color:var(--primary); margin-top:1.5rem">Address</h3>
        <p>Pentecost University, Phase 1<br>Sowutuom, Accra</p>
      </div>
    </section>
  </div>
</main>

<script>
  window.addEventListener('DOMContentLoaded', () => {
    document.getElementById('contactForm').onsubmit = async (e) => {
      e.preventDefault();
      const btn = document.getElementById('submitBtn');
      const box = document.getElementById('contactMsg');
      try {
        btn.disabled = true;
        const data = await api('contact', {
          csrf,
          name: name.value.trim(),
          email: email.value.trim(),
          subject: subject.value.trim(),
          message: message.value.trim()
        });
        msg(box, data.message);
        contactForm.reset();
      } catch (e) { msg(box, e.message || 'Error sending message', false); }
      finally { btn.disabled = false; }
    };
  });
</script>

<?php include __DIR__ . '/includes/templates/footer.php'; ?>
