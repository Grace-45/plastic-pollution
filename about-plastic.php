<?php
$pageTitle = 'About Plastic | PlasticPollutions';
$current_page = 'about';
include __DIR__ . '/includes/templates/header.php';
?>

<main class="wrap">
  <header class="hero">
    <h1>The Plastic Problem</h1>
    <p>Understanding the lifecycle of plastic and its impact on our environment.</p>
  </header>

  <div class="grid" style="display: grid; grid-template-columns: 1fr; gap: 3rem; margin-top: 2rem;">
    <!-- Introduction Section with Image -->
    <section class="grid" style="display: grid; grid-template-columns: 0.9fr 1.1fr; gap: 2.5rem; align-items: center; margin: 0;">
      <div class="card" style="padding: 0; overflow: hidden; border: none; border-radius: 24px; box-shadow: var(--shadow); height: 100%; min-height: 350px; margin: 0;">
        <img src="images/Drowning in plastic_ solutions for Uganda’s environmental destruction.jpg" alt="Plastic Pollution Crisis" style="width: 100%; height: 100%; object-fit: cover; display: block;">
      </div>
      <div class="card" style="height: 100%; display: flex; flex-direction: column; justify-content: center; margin: 0;">
        <h2 style="color: var(--danger); margin-top: 0;">A Global Crisis</h2>
        <p style="font-size: 1.05rem; line-height: 1.7; color: var(--slate-700);">
          Every year, millions of tons of plastic waste enter our oceans and landfill ecosystems. In local communities, single-use plastics clog drainage systems, cause flooding, and break down into harmful microplastics that enter the food chain.
        </p>
        <p style="font-size: 1.05rem; line-height: 1.7; color: var(--slate-700); margin-bottom: 0;">
          By understanding the source and choosing sustainable alternatives, we can turn the tide on plastic waste.
        </p>
      </div>
    </section>

    <!-- Crisis Overview & Video Section -->
    <section class="grid" style="display: grid; grid-template-columns: 1.15fr 0.85fr; gap: 2.5rem; align-items: stretch; margin: 0;">
      <!-- Video Player & Accessibility -->
      <div class="card" style="padding: 2rem; display: flex; flex-direction: column; justify-content: space-between; margin: 0;">
        <div>
          <h3 style="margin-top: 0; margin-bottom: 1.5rem; font-weight: 800; font-size: 1.4rem; color: var(--slate-900);">
            <i class="fa-solid fa-circle-play" style="color: var(--primary);"></i> Educational Documentary
          </h3>
          <!-- Responsive Video Container -->
          <div style="position: relative; width: 100%; padding-bottom: 56.25%; height: 0; border-radius: 16px; overflow: hidden; box-shadow: var(--shadow); background: #000;">
            <iframe 
              src="https://www.youtube.com/embed/qPIHJRIpLRk?cc_load_policy=1" 
              title="Plastic Pollution: How Humans are Turning the World into Plastic" 
              style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: none;"
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
              allowfullscreen>
            </iframe>
          </div>
        </div>

        <div style="margin-top: 1.5rem;">
          <!-- Accessibility banner -->
          <div style="background: rgba(25, 118, 210, 0.08); border-left: 4px solid var(--secondary); padding: 0.75rem 1rem; border-radius: 8px; font-size: 0.85rem; color: var(--slate-700); margin-bottom: 1rem; display: flex; align-items: center; gap: 0.75rem;">
            <i class="fa-solid fa-universal-access" style="color: var(--secondary); font-size: 1.25rem;"></i>
            <span><strong>Accessibility Support:</strong> Closed Captions (CC) are enabled by default. Click the CC button in the player controls to configure.</span>
          </div>

          <!-- Transcript Accordion -->
          <details style="background: var(--slate-50); border: 1px solid var(--slate-200); border-radius: 12px; padding: 0.5rem 1rem;">
            <summary style="font-weight: 700; color: var(--slate-800); cursor: pointer; list-style: none; display: flex; justify-content: space-between; align-items: center; font-size: 0.9rem;">
              <span><i class="fa-solid fa-file-lines" style="margin-right: 0.5rem; color: var(--primary);"></i> View Full Text Transcript</span>
              <i class="fa-solid fa-chevron-down" style="font-size: 0.8rem; opacity: 0.7;"></i>
            </summary>
            <div style="margin-top: 1rem; font-size: 0.85rem; line-height: 1.6; max-height: 250px; overflow-y: auto; color: var(--slate-600); border-top: 1px solid var(--slate-200); padding-top: 0.75rem;">
              <p><strong>[0:00 - 1:30] Introduction:</strong> Plastic is a wonder material. It's cheap, robust, and can take almost any shape. It has revolutionized medicine, food preservation, and space travel. However, its greatest quality—durability—is also its biggest curse.</p>
              <p><strong>[1:30 - 3:15] The History of Growth:</strong> Since the mid-20th century, plastic production has grown exponentially. Half of all plastic ever made was created in the last 15 years. Over 40% of this is single-use packaging that is discarded within minutes of usage.</p>
              <p><strong>[3:15 - 5:00] Where Does It Go?</strong> Much of our plastic waste ends up in the natural environment. Landfills are overflowing, and rivers act as superhighways carrying plastics into the oceans, forming massive garbage patches in sea currents.</p>
              <p><strong>[5:00 - 7:30] Microplastics & Biomagnification:</strong> Sunlight and waves break large plastics into microplastics. These tiny particles absorb toxic chemicals, are eaten by marine life, and bioaccumulate up the food chain, ultimately returning to human diets.</p>
              <p><strong>[7:30 - 9:00] Conclusion & Solutions:</strong> To solve the crisis, we must address the root cause. This means demanding systemic changes, improving global recycling infrastructures, and replacing single-use products with fully biodegradable alternatives.</p>
            </div>
          </details>
        </div>
      </div>

      <!-- Crisis Overview Info -->
      <div class="card" style="padding: 2.5rem; display: flex; flex-direction: column; justify-content: center; margin: 0;">
        <h3 style="color: var(--danger); margin-top: 0; font-size: 1.6rem; font-weight: 800; letter-spacing: -0.02em;">
          <i class="fa-solid fa-triangle-exclamation"></i> Plastic Pollution Crisis: Overview
        </h3>
        <p style="font-size: 1.02rem; line-height: 1.7; color: var(--slate-700); margin-top: 1rem;">
          The global plastic pollution crisis is one of the most pressing environmental challenges of our generation. Unlike organic materials, synthetic plastics do not biodegrade. Instead, they fragment into smaller and smaller micro-particles that persist in ecosystems indefinitely.
        </p>
        
        <div style="margin-top: 1.5rem; display: flex; flex-direction: column; gap: 1rem;">
          <div style="display: flex; gap: 1rem; align-items: flex-start;">
            <div style="width: 32px; height: 32px; border-radius: 50%; background: rgba(239, 68, 68, 0.1); display: flex; align-items: center; justify-content: center; color: var(--danger); flex-shrink: 0;"><i class="fa-solid fa-clock-rotate-left"></i></div>
            <div>
              <h4 style="margin: 0; font-weight: 700; color: var(--slate-800); font-size: 0.95rem;">Persistence in Ecosystems</h4>
              <p style="margin: 0.2rem 0 0; font-size: 0.85rem; color: var(--slate-600);">A single plastic bottle can take up to 450 years to break down, releasing toxins all the while.</p>
            </div>
          </div>
          
          <div style="display: flex; gap: 1rem; align-items: flex-start;">
            <div style="width: 32px; height: 32px; border-radius: 50%; background: rgba(239, 68, 68, 0.1); display: flex; align-items: center; justify-content: center; color: var(--danger); flex-shrink: 0;"><i class="fa-solid fa-fish"></i></div>
            <div>
              <h4 style="margin: 0; font-weight: 700; color: var(--slate-800); font-size: 0.95rem;">Threat to Marine & Bird Life</h4>
              <p style="margin: 0.2rem 0 0; font-size: 0.85rem; color: var(--slate-600);">Over 100,000 marine mammals and 1 million seabirds die annually from plastic ingestion or entanglement.</p>
            </div>
          </div>

          <div style="display: flex; gap: 1rem; align-items: flex-start;">
            <div style="width: 32px; height: 32px; border-radius: 50%; background: rgba(239, 68, 68, 0.1); display: flex; align-items: center; justify-content: center; color: var(--danger); flex-shrink: 0;"><i class="fa-solid fa-biohazard"></i></div>
            <div>
              <h4 style="margin: 0; font-weight: 700; color: var(--slate-800); font-size: 0.95rem;">Microplastic Bioaccumulation</h4>
              <p style="margin: 0.2rem 0 0; font-size: 0.85rem; color: var(--slate-600);">Microplastics have been discovered in drinking water, sea salts, human bloodstreams, and lungs.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Plastic Types Cards -->
    <section>
      <h2 style="text-align: center; margin-bottom: 2rem;">Common Plastic Types</h2>
      <div class="grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
        
        <div class="card" style="text-align: center;">
          <div style="font-size: 3rem; color: var(--slate-400); font-weight: 800; margin-bottom: 1rem;">PETE 1</div>
          <h3 style="margin-bottom: 0.5rem; color: var(--primary);">Polyethylene Terephthalate</h3>
          <p class="muted" style="font-size: 0.9rem;">Water bottles, soft drink bottles. Easily recyclable.</p>
        </div>
        
        <div class="card" style="text-align: center;">
          <div style="font-size: 3rem; color: var(--slate-400); font-weight: 800; margin-bottom: 1rem;">HDPE 2</div>
          <h3 style="margin-bottom: 0.5rem; color: var(--secondary);">High-Density Polyethylene</h3>
          <p class="muted" style="font-size: 0.9rem;">Milk jugs, shampoo bottles. Highly recyclable.</p>
        </div>
        
        <div class="card" style="text-align: center;">
          <div style="font-size: 3rem; color: var(--slate-400); font-weight: 800; margin-bottom: 1rem;">PVC 3</div>
          <h3 style="margin-bottom: 0.5rem; color: var(--danger);">Polyvinyl Chloride</h3>
          <p class="muted" style="font-size: 0.9rem;">Pipes, medical tubing. Rarely recycled, highly toxic.</p>
        </div>

      </div>
    </section>

    <!-- Recycling Guide & Alternative Image -->
    <section class="grid" style="display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 2rem; margin-top: 2rem; align-items: stretch; margin: 0;">
      <div class="card" style="background: var(--slate-50); border-left: 4px solid var(--secondary); height: 100%; margin: 0;">
        <h2>Recycling Guide</h2>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-top: 1.5rem;">
          <div>
            <h4 style="color: var(--secondary); margin-bottom: 0.5rem;">✅ What to Recycle</h4>
            <ul style="padding-left: 1.25rem; color: var(--slate-700); font-size: 0.9rem; line-height: 1.6;">
              <li>Clean, empty plastic bottles (caps on)</li>
              <li>Clean plastic tubs and jugs</li>
              <li>Clean aluminum cans</li>
            </ul>
          </div>
          <div>
            <h4 style="color: var(--danger); margin-bottom: 0.5rem;">❌ What NOT to Recycle</h4>
            <ul style="padding-left: 1.25rem; color: var(--slate-700); font-size: 0.9rem; line-height: 1.6;">
              <li>Plastic bags and wraps (they jam machines)</li>
              <li>Food-soiled containers</li>
              <li>Styrofoam packaging</li>
            </ul>
          </div>
        </div>
      </div>
      <div class="card" style="padding: 0; overflow: hidden; border: none; height: 100%; margin: 0; border-radius: 24px; box-shadow: var(--shadow);">
        <img src="images/recycle guide.jpg" alt="Recycling Guide" style="width: 100%; height: 100%; object-fit: cover; display: block;">
      </div>
    </section>

  </div>
</main>

<?php include __DIR__ . '/includes/templates/footer.php'; ?>
