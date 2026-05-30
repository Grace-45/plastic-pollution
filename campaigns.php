<?php
$pageTitle = 'Campaigns | PlasticPollutions';
$current_page = 'campaigns';
include __DIR__ . '/includes/templates/header.php';
?>

<main class="wrap">
  <header class="hero">
    <h1>Our Campaigns</h1>
    <p>Driving change through advocacy, collaboration, and grassroots action.</p>
  </header>

  <div style="display: grid; gap: 3rem;">
    <section class="card" style="display: grid; grid-template-columns: 1fr 1fr; gap: 2.5rem; align-items: center; overflow: hidden; padding: 0;">
      <div style="padding: 3rem;">
        <span class="badge" style="margin-bottom: 1rem;">Policy Advocacy</span>
        <h2 style="font-size: 2rem; margin-bottom: 1.5rem;">Influencing Local Policy</h2>
        <p>Our team works closely with the Pentecost University administration and local municipal authorities to implement stricter plastic use regulations.</p>
        <div style="margin-top: 1.5rem; display: flex; gap: 1rem; align-items: center;">
          <div style="text-align: center; padding: 1rem; background: var(--slate-50); border-radius: 12px; flex: 1;">
            <div style="font-size: 1.5rem; font-weight: 800; color: var(--primary);">85%</div>
            <div style="font-size: 0.75rem; color: var(--slate-500); text-transform: uppercase;">Policy Approval</div>
          </div>
          <div style="text-align: center; padding: 1rem; background: var(--slate-50); border-radius: 12px; flex: 1;">
            <div style="font-size: 1.5rem; font-weight: 800; color: var(--primary);">12</div>
            <div style="font-size: 0.75rem; color: var(--slate-500); text-transform: uppercase;">Active Bylaws</div>
          </div>
        </div>
      </div>
      <div style="background: url('images/AI generated Plastic pollution from waste single use plastic professional photography 42601465 St___.jpg') center/cover; height: 100%; min-height: 400px;"></div>
    </section>

    <section class="card" style="display: grid; grid-template-columns: 1fr 1fr; gap: 2.5rem; align-items: center; overflow: hidden; padding: 0;">
      <div style="background: url('images/6403624466542652.jpg') center/cover; height: 100%; min-height: 400px;"></div>
      <div style="padding: 3rem;">
        <span class="badge" style="margin-bottom: 1rem; background: var(--secondary);">Manufacturer Collaboration</span>
        <h2 style="font-size: 2rem; margin-bottom: 1.5rem;">The "Circular Partnership"</h2>
        <p>We collaborate with plastic manufacturers to redesign packaging for reuse. By influencing the source, we reduce the environmental burden significantly.</p>
        <ul style="margin-top: 1.5rem; padding-left: 1.25rem; color: var(--slate-600);">
          <li style="margin-bottom: 0.5rem;">Redesigning water sachet packaging.</li>
          <li style="margin-bottom: 0.5rem;">Implementing take-back schemes with local bottling companies.</li>
        </ul>
      </div>
    </section>

    <section class="card" style="text-align: center; padding: 4rem 2rem;">
      <h2 style="margin-bottom: 3rem;">Our Impact in Numbers</h2>
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem;">
        <div>
          <div style="font-size: 3rem; font-weight: 800; color: var(--primary);">1.2M+</div>
          <p class="muted">Plastic Bottles Recycled</p>
        </div>
        <div>
          <div style="font-size: 3rem; font-weight: 800; color: var(--secondary);">50k+</div>
          <p class="muted">Awareness Brochures Distributed</p>
        </div>
        <div>
          <div style="font-size: 3rem; font-weight: 800; color: var(--dark);">500+</div>
          <p class="muted">Campus Events Held</p>
        </div>
      </div>
    </section>
  </div>
</main>

<?php include __DIR__ . '/includes/templates/footer.php'; ?>
