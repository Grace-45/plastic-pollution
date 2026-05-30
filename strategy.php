<?php
$pageTitle = 'Strategy | PlasticPollutions';
$current_page = 'strategy';
include __DIR__ . '/includes/templates/header.php';
?>

<main class="wrap">
  <header class="hero">
    <h1>Our Strategy</h1>
    <p>A comprehensive roadmap for a plastic-free future at Pentecost University and beyond.</p>
  </header>

  <div class="grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
    <section class="card" style="margin: 0;">
      <h2 style="color: var(--primary)">Long-term Vision</h2>
      <p>To establish Pentecost University as a global model for circular economy practices and zero-plastic waste campuses by 2030.</p>
      <div style="margin-top: 2rem; padding: 1.5rem; background: var(--slate-50); border-radius: 12px; border-left: 4px solid var(--primary);">
        <p style="margin: 0; font-style: italic; color: var(--slate-600);">"We don't just clean up plastic; we redefine how we use it."</p>
      </div>
    </section>

    <div class="card" style="padding: 0; overflow: hidden; border: none; border-radius: 24px; box-shadow: var(--shadow); height: 100%; min-height: 250px; margin: 0;">
      <img src="images/Reducing Plastics_.jpg" alt="Reducing Plastics" style="width: 100%; height: 100%; object-fit: cover; display: block;">
    </div>

    <section class="card" style="margin: 0;">
      <h2 style="color: var(--secondary)">Core Policies</h2>
      <ul style="padding-left: 1.25rem; color: var(--slate-600); margin: 0;">
        <li style="margin-bottom: 0.75rem;"><strong>Zero Single-Use:</strong> Phasing out single-use plastics in all campus cafeterias by 2026.</li>
        <li style="margin-bottom: 0.75rem;"><strong>Manufacturer Accountability:</strong> Prioritizing vendors who use sustainable packaging.</li>
        <li style="margin-bottom: 0.75rem;"><strong>On-Campus Sorting:</strong> Mandatory waste segregation at the source for all student hostels.</li>
      </ul>
    </section>
  </div>

  <section class="card" style="margin-top: 2rem;">
    <h2 style="text-align: center; margin-bottom: 2.5rem;">Strategic Framework</h2>
    <div style="display: flex; justify-content: space-around; align-items: center; flex-wrap: wrap; gap: 2rem; text-align: center;">
      <div style="flex: 1; min-width: 200px;">
        <div style="width: 64px; height: 64px; background: var(--primary); color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; font-weight: 800; font-size: 1.5rem;">1</div>
        <h3>Education</h3>
        <p class="muted">Raising awareness and changing mindsets.</p>
      </div>
      <div style="font-size: 2rem; color: var(--slate-300); transform: rotate(0deg);">→</div>
      <div style="flex: 1; min-width: 200px;">
        <div style="width: 64px; height: 64px; background: var(--secondary); color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; font-weight: 800; font-size: 1.5rem;">2</div>
        <h3>Action</h3>
        <p class="muted">Cleanups and policy enforcement.</p>
      </div>
      <div style="font-size: 2rem; color: var(--slate-300);">→</div>
      <div style="flex: 1; min-width: 200px;">
        <div style="width: 64px; height: 64px; background: var(--dark); color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; font-weight: 800; font-size: 1.5rem;">3</div>
        <h3>Sustainability</h3>
        <p class="muted">Long-term ecological balance.</p>
      </div>
    </div>
  </section>

  <section class="card" style="margin-top: 2rem; background: var(--slate-900); color: #fff; border: none;">
    <div style="max-width: 800px; margin: 0 auto; text-align: center;">
      <h2>Our 2025-2027 Goals</h2>
      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-top: 2rem; text-align: left;">
        <div>
          <h4 style="color: var(--primary)">Reduction</h4>
          <p style="color: var(--slate-400)">Reduce total campus plastic waste by 40% through reusable container programs.</p>
        </div>
        <div>
          <h4 style="color: var(--primary)">Infrastructure</h4>
          <p style="color: var(--slate-400)">Install 50 high-tech recycling bins with IoT tracking across campus.</p>
        </div>
      </div>
    </div>
  </section>
</main>

<?php include __DIR__ . '/includes/templates/footer.php'; ?>
