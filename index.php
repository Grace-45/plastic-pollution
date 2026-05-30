<?php
$pageTitle = 'PlasticPollutions | Pentecost University';
$current_page = 'home';
include __DIR__ . '/includes/templates/header.php';
?>

<!-- ═══════════════════════════════════════════════════
     HOMEPAGE STYLES
═══════════════════════════════════════════════════ -->
<style>
/* ── Reset & helpers ── */
.hp-section { padding: 5rem 0; }

/* ── HERO ── */
.hero-fs {
  position: relative;
  height: 100vh;
  min-height: 620px;
  max-height: 900px;
  overflow: hidden;
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: center;
  color: #fff;
}
.hero-fs .hs-slide {
  position: absolute;
  inset: 0;
  background-size: cover;
  background-position: center;
  opacity: 0;
  transition: opacity 1.4s ease-in-out;
  transform: scale(1.04);
  transition: opacity 1.4s ease-in-out, transform 8s ease;
}
.hero-fs .hs-slide.active {
  opacity: 1;
  transform: scale(1);
}
.hero-fs .hs-overlay {
  position: absolute;
  inset: 0;
  background: linear-gradient(170deg,
    rgba(6,78,59,0.82) 0%,
    rgba(15,23,42,0.65) 50%,
    rgba(6,78,59,0.5) 100%);
  z-index: 1;
}
.hero-fs .hs-content {
  position: relative;
  z-index: 2;
  max-width: 820px;
  padding: 0 2rem;
  animation: fadeUp 1s ease both;
}
@keyframes fadeUp {
  from { opacity:0; transform: translateY(30px); }
  to   { opacity:1; transform: translateY(0); }
}
.hero-fs h1 {
  font-size: clamp(2.8rem, 7vw, 5rem);
  font-weight: 900;
  line-height: 1.08;
  letter-spacing: -0.03em;
  margin: 0 0 1.5rem;
  text-shadow: 0 4px 20px rgba(0,0,0,0.35);
}
.hero-fs h1 span {
  color: #6ee7b7;
}
.hero-fs p {
  font-size: clamp(1.05rem, 2.2vw, 1.35rem);
  opacity: 0.92;
  margin: 0 auto 2.5rem;
  max-width: 640px;
  line-height: 1.65;
  text-shadow: 0 2px 8px rgba(0,0,0,0.25);
}
.hero-fs .hs-cta {
  display: flex;
  gap: 1rem;
  justify-content: center;
  flex-wrap: wrap;
}
.btn-hero {
  padding: 0.9rem 2.2rem;
  border-radius: 999px;
  font-weight: 700;
  font-size: 0.95rem;
  text-decoration: none;
  transition: all 0.25s;
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  cursor: pointer;
  border: none;
}
.btn-hero-primary {
  background: #6ee7b7;
  color: #064e3b;
  box-shadow: 0 8px 25px rgba(110,231,183,0.4);
}
.btn-hero-primary:hover { background: #a7f3d0; transform: translateY(-2px); box-shadow: 0 12px 35px rgba(110,231,183,0.5); }
.btn-hero-outline {
  background: rgba(255,255,255,0.12);
  color: #fff;
  border: 2px solid rgba(255,255,255,0.45);
  backdrop-filter: blur(8px);
}
.btn-hero-outline:hover { background: rgba(255,255,255,0.22); transform: translateY(-2px); }

/* Slide dots */
.hs-dots {
  position: absolute;
  bottom: 2rem;
  left: 50%;
  transform: translateX(-50%);
  z-index: 3;
  display: flex;
  gap: 0.5rem;
}
.hs-dot {
  width: 8px; height: 8px;
  border-radius: 50%;
  background: rgba(255,255,255,0.4);
  transition: all 0.3s;
  cursor: pointer;
}
.hs-dot.active { background: #6ee7b7; width: 26px; border-radius: 4px; }

/* Scroll hint */
.scroll-hint {
  position: absolute;
  bottom: 2rem;
  right: 2rem;
  z-index: 3;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 0.4rem;
  color: rgba(255,255,255,0.55);
  font-size: 0.7rem;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.12em;
}
.scroll-hint-line {
  width: 1px;
  height: 50px;
  background: linear-gradient(to bottom, transparent, rgba(255,255,255,0.55));
  animation: scrollLine 1.8s ease-in-out infinite;
}
@keyframes scrollLine {
  0%,100% { transform: scaleY(0); transform-origin: top; }
  50% { transform: scaleY(1); transform-origin: top; }
}

/* ── STATS BAR ── */
.stats-bar {
  background: #fff;
  border-radius: 24px;
  margin: -3rem auto 0;
  max-width: 1100px;
  padding: 0 2rem;
  position: relative;
  z-index: 10;
  box-shadow: 0 25px 60px rgba(0,0,0,0.12);
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  overflow: hidden;
}
.stat-cell {
  padding: 2.2rem 1.5rem;
  text-align: center;
  position: relative;
}
.stat-cell:not(:last-child)::after {
  content: '';
  position: absolute;
  right: 0; top: 20%; bottom: 20%;
  width: 1px;
  background: var(--slate-200);
}
.stat-cell .stat-icon {
  width: 44px; height: 44px;
  border-radius: 12px;
  display: flex; align-items: center; justify-content: center;
  font-size: 1.2rem;
  margin: 0 auto 0.75rem;
}
.stat-cell h3 {
  font-size: 2.4rem;
  font-weight: 900;
  margin: 0 0 0.25rem;
  letter-spacing: -0.02em;
  background: linear-gradient(135deg, var(--primary), #059669);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}
.stat-cell p {
  margin: 0;
  font-size: 0.82rem;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.1em;
  color: var(--slate-400);
}

/* ── PARTNERS MARQUEE ── */
.partners-wrap {
  max-width: 1200px;
  margin: 5rem auto 0;
  padding: 0 1.5rem;
}
.partners-label {
  text-align: center;
  font-size: 0.72rem;
  font-weight: 800;
  text-transform: uppercase;
  letter-spacing: 0.18em;
  color: var(--slate-400);
  margin-bottom: 2rem;
}
.marquee-outer {
  overflow: hidden;
  position: relative;
}
.marquee-outer::before, .marquee-outer::after {
  content: '';
  position: absolute;
  top: 0; bottom: 0;
  width: 80px;
  z-index: 2;
}
.marquee-outer::before { left: 0; background: linear-gradient(to right, var(--light), transparent); }
.marquee-outer::after  { right: 0; background: linear-gradient(to left, var(--light), transparent); }
.marquee-track {
  display: flex;
  gap: 3.5rem;
  animation: marqueeScroll 22s linear infinite;
  width: max-content;
}
.marquee-track:hover { animation-play-state: paused; }
@keyframes marqueeScroll {
  from { transform: translateX(0); }
  to   { transform: translateX(-50%); }
}
.partner-chip {
  display: flex;
  align-items: center;
  gap: 0.6rem;
  font-weight: 800;
  font-size: 0.88rem;
  color: var(--slate-500);
  white-space: nowrap;
  padding: 0.6rem 1.4rem;
  border-radius: 999px;
  border: 1.5px solid var(--slate-200);
  background: #fff;
  transition: all 0.2s;
  letter-spacing: 0.04em;
}
.partner-chip:hover {
  border-color: var(--primary);
  color: var(--primary);
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(46,125,50,0.12);
}
.partner-chip i { font-size: 1rem; }

/* ── FEATURE SPLIT SECTIONS ── */
.feature-wrap {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 1.5rem;
  display: flex;
  flex-direction: column;
  gap: 5rem;
}
.feature-split {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 4rem;
  align-items: center;
}
.feature-split.reverse { direction: rtl; }
.feature-split.reverse > * { direction: ltr; }
.feature-img-wrap {
  position: relative;
  border-radius: 28px;
  overflow: hidden;
  aspect-ratio: 4/3;
  box-shadow: 0 30px 70px rgba(0,0,0,0.15);
}
.feature-img-wrap img {
  width: 100%; height: 100%;
  object-fit: cover;
  display: block;
  transition: transform 0.6s ease;
}
.feature-img-wrap:hover img { transform: scale(1.04); }
.feature-img-badge {
  position: absolute;
  bottom: 1.5rem; left: 1.5rem;
  background: rgba(255,255,255,0.95);
  backdrop-filter: blur(8px);
  border-radius: 14px;
  padding: 0.75rem 1.25rem;
  display: flex;
  align-items: center;
  gap: 0.75rem;
  box-shadow: 0 8px 24px rgba(0,0,0,0.12);
}
.feature-img-badge .fib-icon {
  width: 38px; height: 38px;
  border-radius: 10px;
  display: flex; align-items: center; justify-content: center;
  font-size: 1.1rem;
  background: linear-gradient(135deg, var(--primary), #059669);
  color: #fff;
}
.feature-img-badge .fib-text { font-size: 0.78rem; }
.feature-img-badge .fib-text strong { display: block; font-size: 1rem; color: var(--slate-800); }
.feature-text { }
.feature-eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  font-size: 0.75rem;
  font-weight: 800;
  text-transform: uppercase;
  letter-spacing: 0.14em;
  color: var(--primary);
  background: rgba(46,125,50,0.08);
  padding: 0.4rem 1rem;
  border-radius: 999px;
  margin-bottom: 1.25rem;
}
.feature-title {
  font-size: clamp(1.8rem, 3.5vw, 2.6rem);
  font-weight: 800;
  line-height: 1.15;
  letter-spacing: -0.025em;
  color: var(--slate-900);
  margin: 0 0 1.25rem;
}
.feature-desc {
  font-size: 1.05rem;
  line-height: 1.75;
  color: var(--slate-600);
  margin: 0 0 2rem;
}
.feature-cta {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.85rem 2rem;
  border-radius: 999px;
  background: linear-gradient(135deg, var(--primary), #059669);
  color: #fff;
  font-weight: 700;
  text-decoration: none;
  font-size: 0.9rem;
  transition: all 0.25s;
  box-shadow: 0 6px 20px rgba(46,125,50,0.3);
}
.feature-cta:hover {
  transform: translateY(-2px);
  box-shadow: 0 10px 30px rgba(46,125,50,0.4);
}
.feature-cta-alt {
  background: transparent;
  color: var(--primary);
  border: 2px solid var(--primary);
  box-shadow: none;
}
.feature-cta-alt:hover {
  background: var(--primary);
  color: #fff;
  box-shadow: 0 6px 20px rgba(46,125,50,0.3);
}

/* ── IMPACT SECTION ── */
.impact-section {
  background: linear-gradient(135deg, #064e3b 0%, #065f46 40%, #0f172a 100%);
  padding: 6rem 0;
  position: relative;
  overflow: hidden;
}
.impact-section::before {
  content: '';
  position: absolute;
  width: 600px; height: 600px;
  border-radius: 50%;
  background: rgba(110,231,183,0.06);
  top: -200px; right: -150px;
}
.impact-section::after {
  content: '';
  position: absolute;
  width: 400px; height: 400px;
  border-radius: 50%;
  background: rgba(110,231,183,0.04);
  bottom: -100px; left: -100px;
}
.impact-inner {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 1.5rem;
  position: relative;
  z-index: 1;
}
.impact-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 5rem;
  align-items: center;
}
.impact-left h2 {
  font-size: clamp(2rem, 4vw, 3rem);
  font-weight: 800;
  color: #fff;
  line-height: 1.15;
  margin: 0 0 1.25rem;
  letter-spacing: -0.025em;
}
.impact-left h2 span { color: #6ee7b7; }
.impact-left p {
  font-size: 1.05rem;
  line-height: 1.75;
  color: rgba(255,255,255,0.7);
  margin: 0 0 2.5rem;
}
.impact-metrics {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1.25rem;
}
.impact-metric {
  background: rgba(255,255,255,0.06);
  border: 1px solid rgba(255,255,255,0.1);
  border-radius: 16px;
  padding: 1.5rem;
  backdrop-filter: blur(10px);
  transition: all 0.3s;
}
.impact-metric:hover {
  background: rgba(255,255,255,0.1);
  border-color: rgba(110,231,183,0.3);
  transform: translateY(-3px);
}
.impact-metric .im-num {
  font-size: 2rem;
  font-weight: 900;
  color: #6ee7b7;
  letter-spacing: -0.02em;
}
.impact-metric .im-label {
  font-size: 0.8rem;
  font-weight: 600;
  color: rgba(255,255,255,0.55);
  text-transform: uppercase;
  letter-spacing: 0.1em;
  margin-top: 0.25rem;
}

/* Donation card on dark bg */
.donate-card {
  background: rgba(255,255,255,0.07);
  border: 1px solid rgba(255,255,255,0.12);
  border-radius: 28px;
  padding: 2.5rem;
  backdrop-filter: blur(12px);
}
.donate-card h3 {
  color: #fff;
  font-size: 1.6rem;
  font-weight: 800;
  margin: 0 0 0.5rem;
}
.donate-card > p {
  color: rgba(255,255,255,0.6);
  font-size: 0.92rem;
  margin: 0 0 2rem;
}
.progress-bar-wrap {
  background: rgba(255,255,255,0.1);
  border-radius: 999px;
  height: 8px;
  overflow: hidden;
  margin: 1rem 0;
}
.progress-bar-fill {
  height: 100%;
  background: linear-gradient(to right, #6ee7b7, #34d399);
  border-radius: 999px;
  width: 84%;
}
.progress-labels {
  display: flex;
  justify-content: space-between;
  font-size: 0.8rem;
  color: rgba(255,255,255,0.5);
  margin-bottom: 2rem;
}
.donate-input-wrap {
  position: relative;
  margin-bottom: 1rem;
}
.donate-input-wrap .currency-prefix {
  position: absolute;
  left: 1rem;
  top: 50%;
  transform: translateY(-50%);
  color: rgba(255,255,255,0.5);
  font-weight: 700;
}
.donate-input-wrap input {
  width: 100%;
  padding: 1rem 1rem 1rem 3.5rem;
  background: rgba(255,255,255,0.08);
  border: 1.5px solid rgba(255,255,255,0.15);
  border-radius: 14px;
  color: #fff;
  font-size: 1.1rem;
  font-weight: 600;
  font-family: inherit;
  transition: border-color 0.2s;
  box-sizing: border-box;
}
.donate-input-wrap input::placeholder { color: rgba(255,255,255,0.3); }
.donate-input-wrap input:focus { outline: none; border-color: #6ee7b7; }
.quick-amounts {
  display: flex;
  gap: 0.5rem;
  flex-wrap: wrap;
  margin-bottom: 1.5rem;
}
.quick-amt {
  flex: 1;
  min-width: 60px;
  padding: 0.5rem 0.75rem;
  border-radius: 999px;
  background: rgba(255,255,255,0.08);
  border: 1.5px solid rgba(255,255,255,0.15);
  color: rgba(255,255,255,0.7);
  font-size: 0.82rem;
  font-weight: 700;
  cursor: pointer;
  text-align: center;
  transition: all 0.2s;
  font-family: inherit;
}
.quick-amt:hover, .quick-amt.selected {
  background: #6ee7b7;
  border-color: #6ee7b7;
  color: #064e3b;
}
.btn-donate-full {
  width: 100%;
  padding: 1rem;
  border-radius: 14px;
  background: linear-gradient(135deg, #6ee7b7, #34d399);
  color: #064e3b;
  font-weight: 800;
  font-size: 1rem;
  border: none;
  cursor: pointer;
  transition: all 0.25s;
  font-family: inherit;
}
.btn-donate-full:hover { transform: translateY(-2px); box-shadow: 0 10px 30px rgba(110,231,183,0.4); }
.donate-notice { margin-top: 1rem; }

/* ── VIDEO SECTION ── */
.video-section {
  background: var(--slate-900);
  padding: 5rem 0;
}
.video-inner {
  max-width: 1100px;
  margin: 0 auto;
  padding: 0 1.5rem;
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 4rem;
  align-items: center;
}
.video-text h2 {
  font-size: clamp(1.8rem, 3.5vw, 2.5rem);
  font-weight: 800;
  color: #fff;
  line-height: 1.2;
  margin: 0 0 1.25rem;
}
.video-text h2 span { color: #6ee7b7; }
.video-text p {
  color: rgba(255,255,255,0.65);
  line-height: 1.75;
  margin: 0 0 2rem;
}
.video-embed {
  border-radius: 20px;
  overflow: hidden;
  box-shadow: 0 30px 80px rgba(0,0,0,0.5);
}
.video-embed video {
  display: block;
  width: 100%;
}

/* ── TAKE ACTION CARDS ── */
.action-wrap {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 1.5rem;
}
.action-grid {
  display: grid;
  grid-template-columns: repeat(3,1fr);
  gap: 1.75rem;
}
.action-card {
  border-radius: 24px;
  padding: 2.5rem;
  position: relative;
  overflow: hidden;
  transition: transform 0.3s, box-shadow 0.3s;
  text-decoration: none;
  display: block;
  color: inherit;
}
.action-card:hover { transform: translateY(-6px); box-shadow: 0 30px 70px rgba(0,0,0,0.15); }
.ac-green  { background: linear-gradient(135deg, #f0fdf4, #dcfce7); border: 1px solid #bbf7d0; }
.ac-blue   { background: linear-gradient(135deg, #eff6ff, #dbeafe); border: 1px solid #bfdbfe; }
.ac-amber  { background: linear-gradient(135deg, #fffbeb, #fef3c7); border: 1px solid #fde68a; }
.ac-icon {
  width: 60px; height: 60px;
  border-radius: 18px;
  display: flex; align-items: center; justify-content: center;
  font-size: 1.6rem;
  margin-bottom: 1.5rem;
}
.ac-green .ac-icon  { background: #dcfce7; color: #16a34a; }
.ac-blue  .ac-icon  { background: #dbeafe; color: #1d4ed8; }
.ac-amber .ac-icon  { background: #fef3c7; color: #d97706; }
.action-card h3 {
  font-size: 1.3rem;
  font-weight: 800;
  margin: 0 0 0.65rem;
  color: var(--slate-800);
}
.action-card p {
  font-size: 0.9rem;
  color: var(--slate-600);
  line-height: 1.65;
  margin: 0 0 1.5rem;
}
.ac-link {
  font-size: 0.85rem;
  font-weight: 700;
  display: flex;
  align-items: center;
  gap: 0.35rem;
  transition: gap 0.2s;
}
.ac-green .ac-link  { color: #16a34a; }
.ac-blue  .ac-link  { color: #1d4ed8; }
.ac-amber .ac-link  { color: #d97706; }
.action-card:hover .ac-link { gap: 0.65rem; }

/* Section heading utility */
.section-eyebrow {
  text-align: center;
  font-size: 0.72rem;
  font-weight: 800;
  text-transform: uppercase;
  letter-spacing: 0.18em;
  color: var(--primary);
  margin-bottom: 0.75rem;
}
.section-title {
  text-align: center;
  font-size: clamp(2rem, 4vw, 2.8rem);
  font-weight: 800;
  letter-spacing: -0.025em;
  color: var(--slate-900);
  margin: 0 0 1rem;
  line-height: 1.2;
}
.section-sub {
  text-align: center;
  color: var(--slate-500);
  font-size: 1.05rem;
  margin: 0 auto 3.5rem;
  max-width: 580px;
  line-height: 1.7;
}

/* login card */
.login-card {
  background: #fff;
  border-radius: 24px;
  padding: 2.5rem;
  box-shadow: 0 20px 60px rgba(0,0,0,0.08);
  border: 1px solid var(--slate-100);
}
.login-card h3 { margin: 0 0 0.4rem; font-size: 1.5rem; font-weight: 800; color: var(--slate-900); }
.login-card > p { color: var(--slate-500); font-size: 0.92rem; margin: 0 0 2rem; }
.form-field { margin-bottom: 1.25rem; }
.form-field label { display: block; font-size: 0.82rem; font-weight: 700; margin-bottom: 0.5rem; color: var(--slate-600); text-transform: uppercase; letter-spacing: 0.06em; }
.form-field input {
  width: 100%;
  padding: 0.85rem 1rem;
  border-radius: 12px;
  border: 1.5px solid var(--slate-200);
  font-family: inherit;
  font-size: 0.95rem;
  transition: border-color 0.2s;
  box-sizing: border-box;
  color: var(--slate-800);
}
.form-field input:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(46,125,50,0.1); }
.login-actions { display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; margin-top: 1.75rem; }
.btn-signin {
  padding: 0.9rem;
  border-radius: 12px;
  background: linear-gradient(135deg, var(--primary), #059669);
  color: #fff;
  font-weight: 700;
  font-size: 0.9rem;
  border: none;
  cursor: pointer;
  font-family: inherit;
  transition: all 0.2s;
}
.btn-signin:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(46,125,50,0.35); }
.btn-register {
  padding: 0.9rem;
  border-radius: 12px;
  background: transparent;
  border: 1.5px solid var(--slate-200);
  color: var(--slate-700);
  font-weight: 700;
  font-size: 0.9rem;
  cursor: pointer;
  font-family: inherit;
  transition: all 0.2s;
}
.btn-register:hover { border-color: var(--primary); color: var(--primary); }
.forgot-link { font-size: 0.78rem; color: var(--primary); text-decoration: none; font-weight: 600; }
.forgot-link:hover { text-decoration: underline; }

@media (max-width: 900px) {
  .stats-bar { grid-template-columns: 1fr 1fr; }
  .feature-split, .impact-grid, .video-inner { grid-template-columns: 1fr; gap: 2.5rem; }
  .feature-split.reverse { direction: ltr; }
  .action-grid { grid-template-columns: 1fr; }
}
@media (max-width: 600px) {
  .stats-bar { grid-template-columns: 1fr 1fr; border-radius: 16px; margin: -2rem 1rem 0; }
  .stat-cell { padding: 1.5rem 1rem; }
  .stat-cell h3 { font-size: 1.8rem; }
}
</style>

<!-- ═══════════════════════════════════════════════════
     SECTION 1: FULL-SCREEN HERO SLIDESHOW
═══════════════════════════════════════════════════ -->
<section class="hero-fs" id="hero">
  <!-- Background slides -->
  <div class="hs-slide active" style="background-image: url('images/ocean_cleanup.png');"></div>
  <div class="hs-slide" style="background-image: url('images/AI generated Plastic pollution from waste single use plastic professional photography 42601465 St___.jpg');"></div>
  <div class="hs-slide" style="background-image: url('images/1618549858470042.jpg');"></div>
  <div class="hs-slide" style="background-image: url('images/Drowning in plastic_ solutions for Uganda\'s environmental destruction.jpg');"></div>
  <div class="hs-slide" style="background-image: url('images/Reducing Plastics_.jpg');"></div>

  <!-- Overlay -->
  <div class="hs-overlay"></div>

  <!-- Content -->
  <div class="hs-content">
    <div style="display:inline-flex;align-items:center;gap:0.5rem;background:rgba(110,231,183,0.15);border:1px solid rgba(110,231,183,0.3);border-radius:999px;padding:0.4rem 1.1rem;font-size:0.78rem;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;color:#a7f3d0;margin-bottom:1.75rem;">
      <i class="fa-solid fa-leaf"></i> Pentecost University Initiative
    </div>
    <h1>Fighting <span>Plastic</span><br>Pollution Together</h1>
    <p>Empowering the Pentecost University community to lead the way towards a cleaner, plastic‑free future — one action at a time.</p>
    <div class="hs-cta">
      <?php if ($loggedIn): ?>
        <a href="dashboard/index.php" class="btn-hero btn-hero-primary"><i class="fa-solid fa-gauge-high"></i> My Dashboard</a>
        <a href="campaigns.php" class="btn-hero btn-hero-outline"><i class="fa-solid fa-flag"></i> View Campaigns</a>
      <?php else: ?>
        <button class="btn-hero btn-hero-primary" id="openSignupHero"><i class="fa-solid fa-user-plus"></i> Join the Movement</button>
        <a href="about-plastic.php" class="btn-hero btn-hero-outline"><i class="fa-solid fa-circle-info"></i> Learn More</a>
      <?php endif; ?>
    </div>
  </div>

  <!-- Slide dots -->
  <div class="hs-dots" id="hsDots">
    <div class="hs-dot active"></div>
    <div class="hs-dot"></div>
    <div class="hs-dot"></div>
    <div class="hs-dot"></div>
    <div class="hs-dot"></div>
  </div>

  <!-- Scroll hint -->
  <div class="scroll-hint">
    <div class="scroll-hint-line"></div>
    <span>Scroll</span>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════
     SECTION 2: IMPACT STATS (floating card)
═══════════════════════════════════════════════════ -->
<div style="padding-bottom: 5rem;">
  <div class="stats-bar">
    <div class="stat-cell">
      <div class="stat-icon" style="background:#f0fdf4; color:#16a34a;"><i class="fa-solid fa-weight-hanging"></i></div>
      <h3 class="counter" data-target="15000">0</h3>
      <p>Tons Removed</p>
    </div>
    <div class="stat-cell">
      <div class="stat-icon" style="background:#eff6ff; color:#1d4ed8;"><i class="fa-solid fa-people-group"></i></div>
      <h3 class="counter" data-target="5200">0</h3>
      <p>Active Volunteers</p>
    </div>
    <div class="stat-cell">
      <div class="stat-icon" style="background:#fffbeb; color:#d97706;"><i class="fa-solid fa-calendar-check"></i></div>
      <h3 class="counter" data-target="850">0</h3>
      <p>Community Events</p>
    </div>
    <div class="stat-cell">
      <div class="stat-icon" style="background:#fdf4ff; color:#9333ea;"><i class="fa-solid fa-handshake"></i></div>
      <h3 class="counter" data-target="120">0</h3>
      <p>Partner Groups</p>
    </div>
  </div>

  <!-- Partners marquee -->
  <div class="partners-wrap">
    <p class="partners-label">Trusted Partners &amp; Collaborators</p>
    <div class="marquee-outer">
      <div class="marquee-track" id="marqueeTrack">
        <!-- First set -->
        <div class="partner-chip"><i class="fa-solid fa-graduation-cap" style="color:var(--primary)"></i> PUC Eco-League</div>
        <div class="partner-chip"><i class="fa-solid fa-leaf" style="color:#059669"></i> Ghana EPA</div>
        <div class="partner-chip"><i class="fa-solid fa-recycle" style="color:var(--secondary)"></i> Eco-Cycle Ghana</div>
        <div class="partner-chip"><i class="fa-solid fa-water" style="color:#0284c7"></i> Clean Oceans Africa</div>
        <div class="partner-chip"><i class="fa-solid fa-seedling" style="color:#16a34a"></i> Green Campus GH</div>
        <div class="partner-chip"><i class="fa-solid fa-earth-africa" style="color:#7c3aed"></i> UNEP Africa</div>
        <div class="partner-chip"><i class="fa-solid fa-flask" style="color:#d97706"></i> PUC Research Dept.</div>
        <div class="partner-chip"><i class="fa-solid fa-industry" style="color:#dc2626"></i> BagFree Ghana</div>
        <!-- Duplicate for seamless loop -->
        <div class="partner-chip"><i class="fa-solid fa-graduation-cap" style="color:var(--primary)"></i> PUC Eco-League</div>
        <div class="partner-chip"><i class="fa-solid fa-leaf" style="color:#059669"></i> Ghana EPA</div>
        <div class="partner-chip"><i class="fa-solid fa-recycle" style="color:var(--secondary)"></i> Eco-Cycle Ghana</div>
        <div class="partner-chip"><i class="fa-solid fa-water" style="color:#0284c7"></i> Clean Oceans Africa</div>
        <div class="partner-chip"><i class="fa-solid fa-seedling" style="color:#16a34a"></i> Green Campus GH</div>
        <div class="partner-chip"><i class="fa-solid fa-earth-africa" style="color:#7c3aed"></i> UNEP Africa</div>
        <div class="partner-chip"><i class="fa-solid fa-flask" style="color:#d97706"></i> PUC Research Dept.</div>
        <div class="partner-chip"><i class="fa-solid fa-industry" style="color:#dc2626"></i> BagFree Ghana</div>
      </div>
    </div>
  </div>
</div>

<!-- ═══════════════════════════════════════════════════
     SECTION 3: FEATURE SPLIT — CRISIS + SOLUTIONS
═══════════════════════════════════════════════════ -->
<section class="hp-section" style="background:#fff;">
  <div class="feature-wrap">
    <!-- Feature A: Plastic Crisis -->
    <div class="feature-split">
      <div class="feature-img-wrap">
        <img src="images/AI generated Plastic pollution from waste single use plastic professional photography 42601465 St___.jpg" alt="Plastic Pollution Crisis">
        <div class="feature-img-badge">
          <div class="fib-icon"><i class="fa-solid fa-triangle-exclamation"></i></div>
          <div class="fib-text">
            <span>Plastic enters oceans every</span>
            <strong>8 seconds</strong>
          </div>
        </div>
      </div>
      <div class="feature-text">
        <div class="feature-eyebrow"><i class="fa-solid fa-circle-exclamation"></i> The Crisis</div>
        <h2 class="feature-title">Our Planet is<br>Drowning in Plastic</h2>
        <p class="feature-desc">Every year, over 8 million metric tons of plastic enter our oceans. In Ghana, single‑use plastics clog drainage systems, cause flooding, and break into microplastics that contaminate water supplies and enter our food chain. The crisis is local — and urgent.</p>
        <a href="about-plastic.php" class="feature-cta">
          <i class="fa-solid fa-book-open"></i> Learn About Plastic
        </a>
      </div>
    </div>

    <!-- Feature B: Solutions -->
    <div class="feature-split reverse">
      <div class="feature-img-wrap">
        <img src="images/Reduce Plastic Waste_ Eco-Friendly Alternatives Guide.jpg" alt="Eco-Friendly Alternatives">
        <div class="feature-img-badge">
          <div class="fib-icon" style="background:linear-gradient(135deg,#1976d2,#0284c7)"><i class="fa-solid fa-recycle"></i></div>
          <div class="fib-text">
            <span>Reducing waste by</span>
            <strong>Up to 80%</strong>
          </div>
        </div>
      </div>
      <div class="feature-text">
        <div class="feature-eyebrow" style="color:var(--secondary);background:rgba(25,118,210,0.08)"><i class="fa-solid fa-lightbulb"></i> The Solution</div>
        <h2 class="feature-title">Small Swaps,<br>Massive Impact</h2>
        <p class="feature-desc">Switching to reusable alternatives, sorting waste, and participating in campus cleanup drives can reduce plastic waste by up to 80%. Our guides, campaigns, and community tools make it easy to start making a difference today.</p>
        <a href="how-to-help.php" class="feature-cta" style="background:linear-gradient(135deg,var(--secondary),#0284c7);box-shadow:0 6px 20px rgba(25,118,210,0.3)">
          <i class="fa-solid fa-hand-holding-heart"></i> How to Help
        </a>
      </div>
    </div>

    <!-- Feature C: Community -->
    <div class="feature-split">
      <div class="feature-img-wrap">
        <img src="images/1618549858470042.jpg" alt="Community Cleanup">
        <div class="feature-img-badge">
          <div class="fib-icon" style="background:linear-gradient(135deg,#f57c00,#d97706)"><i class="fa-solid fa-users"></i></div>
          <div class="fib-text">
            <span>Active members</span>
            <strong>5,200+ Volunteers</strong>
          </div>
        </div>
      </div>
      <div class="feature-text">
        <div class="feature-eyebrow" style="color:#d97706;background:rgba(245,124,0,0.08)"><i class="fa-solid fa-people-arrows"></i> Community</div>
        <h2 class="feature-title">Strength in<br>Numbers</h2>
        <p class="feature-desc">From campus cleanup drives to policy advocacy, our network of over 5,200 volunteers is creating real change. Join us at our next event and be part of a movement that's transforming Pentecost University into a model for sustainable living.</p>
        <a href="campaigns.php" class="feature-cta" style="background:linear-gradient(135deg,#f57c00,#ea580c);box-shadow:0 6px 20px rgba(245,124,0,0.3)">
          <i class="fa-solid fa-flag"></i> See Our Campaigns
        </a>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════
     SECTION 4: IMPACT METRICS + DONATION (dark)
═══════════════════════════════════════════════════ -->
<section class="impact-section">
  <div class="impact-inner">
    <div class="impact-grid">
      <!-- Left: Copy + Metrics -->
      <div class="impact-left">
        <h2>Our <span>Impact</span><br>By the Numbers</h2>
        <p>Every cleanup, every pledge, every donation creates measurable change in our environment. Here's what the PlasticPollutions community has achieved together.</p>
        <div class="impact-metrics">
          <div class="impact-metric">
            <div class="im-num">1.2M+</div>
            <div class="im-label">Bottles Recycled</div>
          </div>
          <div class="impact-metric">
            <div class="im-num">50k+</div>
            <div class="im-label">Brochures Shared</div>
          </div>
          <div class="impact-metric">
            <div class="im-num">85%</div>
            <div class="im-label">Policy Approval Rate</div>
          </div>
          <div class="impact-metric">
            <div class="im-num">12</div>
            <div class="im-label">Active Bylaws</div>
          </div>
        </div>
        <?php if ($loggedIn): ?>
          <a href="dashboard/index.php" style="display:inline-flex;align-items:center;gap:0.5rem;margin-top:2rem;color:#6ee7b7;font-weight:700;text-decoration:none;font-size:0.9rem;">
            <i class="fa-solid fa-gauge-high"></i> View Your Personal Impact <i class="fa-solid fa-arrow-right" style="font-size:0.75rem"></i>
          </a>
        <?php else: ?>
          <button id="openSignupImpact" style="display:inline-flex;align-items:center;gap:0.5rem;margin-top:2rem;color:#6ee7b7;font-weight:700;background:none;border:none;cursor:pointer;font-size:0.9rem;font-family:inherit;padding:0;">
            <i class="fa-solid fa-user-plus"></i> Join and Track Your Impact <i class="fa-solid fa-arrow-right" style="font-size:0.75rem"></i>
          </button>
        <?php endif; ?>
      </div>

      <!-- Right: Donation Form -->
      <div id="donate">
        <div class="donate-card">
          <h3>Support Our Mission</h3>
          <p>Your contribution funds recycling equipment, cleanup logistics &amp; educational outreach.</p>

          <!-- Progress -->
          <div style="display:flex;justify-content:space-between;font-size:0.82rem;color:rgba(255,255,255,0.55);margin-bottom:0.5rem;">
            <span>GH₵ 8,420 raised</span>
            <span>84% of GH₵ 10,000</span>
          </div>
          <div class="progress-bar-wrap">
            <div class="progress-bar-fill"></div>
          </div>
          <div class="progress-labels">
            <span>84 donors this month</span>
            <span>Goal: GH₵ 10,000</span>
          </div>

          <!-- Quick amounts -->
          <div class="quick-amounts" id="quickAmts">
            <button class="quick-amt" data-val="10">GH₵ 10</button>
            <button class="quick-amt" data-val="25">GH₵ 25</button>
            <button class="quick-amt" data-val="50">GH₵ 50</button>
            <button class="quick-amt" data-val="100">GH₵ 100</button>
          </div>

          <!-- Amount input -->
          <div class="donate-input-wrap">
            <span class="currency-prefix">GH₵</span>
            <input id="donAmount" type="number" min="1" step="0.01" placeholder="Enter amount">
          </div>

          <button class="btn-donate-full" id="donateBtn"><i class="fa-solid fa-heart"></i> Donate to the Cause</button>
          <div id="donMsg" class="donate-notice notice"></div>

          <!-- Recent donations -->
          <div style="margin-top:2rem;padding-top:1.5rem;border-top:1px solid rgba(255,255,255,0.08);">
            <div style="font-size:0.78rem;font-weight:700;text-transform:uppercase;letter-spacing:0.1em;color:rgba(255,255,255,0.4);margin-bottom:1rem;">Recent Contributions</div>
            <table style="width:100%;border-collapse:collapse;">
              <tbody id="donRows">
                <tr><td colspan="2" style="color:rgba(255,255,255,0.35);font-size:0.85rem;padding:0.5rem 0;">Loading records…</td></tr>
              </tbody>
            </table>
            <div style="margin-top:1rem;display:flex;justify-content:space-between;align-items:center;">
              <span style="font-size:0.82rem;color:rgba(255,255,255,0.45);font-weight:600;">Total Raised</span>
              <span style="font-size:1.2rem;font-weight:900;color:#6ee7b7;">GH₵ <span id="donTotal">0.00</span></span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════
     SECTION 5: VIDEO + LOGIN SIDE BY SIDE
═══════════════════════════════════════════════════ -->
<section class="video-section">
  <div class="video-inner">
    <div class="video-text">
      <div style="display:inline-flex;align-items:center;gap:0.5rem;background:rgba(110,231,183,0.12);border:1px solid rgba(110,231,183,0.25);border-radius:999px;padding:0.4rem 1rem;font-size:0.72rem;font-weight:800;letter-spacing:0.1em;text-transform:uppercase;color:#6ee7b7;margin-bottom:1.25rem;">
        <i class="fa-solid fa-film"></i> Documentary
      </div>
      <h2>The <span>Microplastic</span><br>Crisis Explained</h2>
      <p>Watch our latest research documentary exploring how microplastics are infiltrating local water bodies, food chains, and what Pentecost University is doing about it.</p>
      <div style="display:flex;gap:1rem;margin-top:0.5rem;flex-wrap:wrap;">
        <div style="display:flex;align-items:center;gap:0.5rem;font-size:0.82rem;color:rgba(255,255,255,0.5);">
          <i class="fa-solid fa-clock" style="color:#6ee7b7;"></i> 8 min watch
        </div>
        <div style="display:flex;align-items:center;gap:0.5rem;font-size:0.82rem;color:rgba(255,255,255,0.5);">
          <i class="fa-solid fa-eye" style="color:#6ee7b7;"></i> 2.4k views
        </div>
      </div>
    </div>
    <div class="video-embed">
      <video controls width="100%" preload="metadata" poster="images/6403624466542652.jpg">
        <source src="images/education_awareness.mp4" type="video/mp4">
        Your browser does not support the video tag.
      </video>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════
     SECTION 6: TAKE ACTION CARDS + LOGIN
═══════════════════════════════════════════════════ -->
<section class="hp-section" style="background:#fff;">
  <div class="action-wrap">
    <!-- Heading -->
    <p class="section-eyebrow"><i class="fa-solid fa-bolt"></i> Take Action</p>
    <h2 class="section-title">Three Ways to Make<br>a Difference</h2>
    <p class="section-sub">Whether you have 10 minutes, 10 cedis, or 10 friends to rally — there's a way for you to contribute.</p>

    <div class="action-grid">
      <a href="how-to-help.php" class="action-card ac-green">
        <div class="ac-icon"><i class="fa-solid fa-hand-holding-heart"></i></div>
        <h3>Volunteer</h3>
        <p>Join our campus cleanup drives, awareness workshops, and community events. Every pair of hands counts.</p>
        <span class="ac-link">Get Involved <i class="fa-solid fa-arrow-right"></i></span>
      </a>
      <a href="#donate" class="action-card ac-blue">
        <div class="ac-icon"><i class="fa-solid fa-coins"></i></div>
        <h3>Donate</h3>
        <p>Fund recycling equipment, logistics, and educational campaigns. Even a small amount makes a real impact.</p>
        <span class="ac-link">Donate Now <i class="fa-solid fa-arrow-right"></i></span>
      </a>
      <a href="how-to-help.php" class="action-card ac-amber">
        <div class="ac-icon"><i class="fa-solid fa-megaphone"></i></div>
        <h3>Take the Pledge</h3>
        <p>Commit to a plastic-free lifestyle change and join thousands of fellow students making the same promise.</p>
        <span class="ac-link">Make Your Pledge <i class="fa-solid fa-arrow-right"></i></span>
      </a>
    </div>

    <!-- Login / portal section -->
    <div style="margin-top:4rem;display:grid;grid-template-columns:1fr 1fr;gap:3rem;align-items:center;">
      <!-- Left: photo -->
      <div style="position:relative;border-radius:28px;overflow:hidden;aspect-ratio:4/3;box-shadow:0 30px 70px rgba(0,0,0,0.12);">
        <img src="images/Drowning in plastic_ solutions for Uganda's environmental destruction.jpg" alt="Join the cause" style="width:100%;height:100%;object-fit:cover;display:block;">
        <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(6,78,59,0.8) 0%,transparent 60%);"></div>
        <div style="position:absolute;bottom:2rem;left:2rem;right:2rem;color:#fff;">
          <div style="font-size:0.75rem;font-weight:700;text-transform:uppercase;letter-spacing:0.12em;color:#a7f3d0;margin-bottom:0.5rem;">Community Portal</div>
          <div style="font-size:1.4rem;font-weight:800;line-height:1.2;">Track your personal<br>environmental impact</div>
        </div>
      </div>

      <!-- Right: Login form OR welcome -->
      <?php if ($loggedIn): ?>
        <div class="login-card">
          <div style="width:64px;height:64px;border-radius:20px;background:linear-gradient(135deg,var(--primary),#059669);display:flex;align-items:center;justify-content:center;font-size:1.8rem;margin-bottom:1.5rem;">👋</div>
          <h3>Welcome back,<br><?= h($userName) ?>!</h3>
          <p style="color:var(--slate-500);margin:0.75rem 0 2rem;">You're making a difference. Head to your dashboard to track impact, manage donations and pledges.</p>
          <a href="dashboard/index.php" class="btn-signin" style="display:block;text-align:center;text-decoration:none;">
            <i class="fa-solid fa-gauge-high"></i> Go to Dashboard
          </a>
        </div>
      <?php else: ?>
        <div class="login-card">
          <h3>Environmental Portal</h3>
          <p>Sign in to track your impact, make donations, and join our pledge wall.</p>
          <div id="loginMsg" class="notice"></div>
          <div class="form-field">
            <label>Email Address</label>
            <input id="loginEmail" type="email" placeholder="you@example.com">
          </div>
          <div class="form-field">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.5rem;">
              <label style="margin:0;">Password</label>
              <a href="reset-password.php" class="forgot-link">Forgot Password?</a>
            </div>
            <input id="loginPass" type="password" placeholder="••••••••">
          </div>
          <div class="login-actions">
            <button class="btn-signin" id="loginBtn"><i class="fa-solid fa-right-to-bracket"></i> Sign In</button>
            <button class="btn-register" id="openSignupHero">Create Account</button>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════
     SCRIPTS
═══════════════════════════════════════════════════ -->
<script>
const csrf = <?= json_encode($csrf) ?>;

// ── Hero Slideshow ──────────────────────────────
(function() {
  const slides = document.querySelectorAll('.hero-fs .hs-slide');
  const dots   = document.querySelectorAll('.hs-dot');
  let current = 0;

  function goTo(n) {
    slides[current].classList.remove('active');
    dots[current].classList.remove('active');
    current = (n + slides.length) % slides.length;
    slides[current].classList.add('active');
    dots[current].classList.add('active');
  }

  dots.forEach((dot, i) => dot.addEventListener('click', () => goTo(i)));
  setInterval(() => goTo(current + 1), 4500);
})();

// ── Counter Animation ───────────────────────────
(function() {
  const counters = document.querySelectorAll('.counter');
  const obs = new IntersectionObserver(entries => {
    entries.forEach(e => {
      if (!e.isIntersecting) return;
      const el = e.target;
      const target = +el.dataset.target;
      let count = 0;
      const inc = target / 90;
      const tick = () => {
        count = Math.min(count + inc, target);
        el.textContent = Math.ceil(count).toLocaleString();
        if (count < target) requestAnimationFrame(tick);
      };
      tick();
      obs.unobserve(el);
    });
  }, { threshold: 0.5 });
  counters.forEach(c => obs.observe(c));
})();

// ── Quick donation amounts ──────────────────────
document.querySelectorAll('.quick-amt').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('.quick-amt').forEach(b => b.classList.remove('selected'));
    btn.classList.add('selected');
    document.getElementById('donAmount').value = btn.dataset.val;
  });
});

// ── Login ───────────────────────────────────────
async function login() {
  const box = document.getElementById('loginMsg');
  const btn = document.getElementById('loginBtn');
  try {
    btn.disabled = true; btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Signing in…';
    await api(`${window.siteUrl || ''}/processing/login.php`, { csrf, email: loginEmail.value.trim(), password: loginPass.value });
    location.href = 'dashboard/index.php';
  } catch (e) { msg(box, e.message || 'Login failed', false); }
  finally { btn.disabled = false; btn.innerHTML = '<i class="fa-solid fa-right-to-bracket"></i> Sign In'; }
}

// ── Donate ──────────────────────────────────────
async function donate() {
  const box = document.getElementById('donMsg');
  const btn = document.getElementById('donateBtn');
  try {
    btn.disabled = true; btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Processing…';
    await api('donate', { csrf, amount: parseFloat(donAmount.value) });
    msg(box, '🎉 Donation processed. Thank you for your generosity!');
    donAmount.value = '';
    document.querySelectorAll('.quick-amt').forEach(b => b.classList.remove('selected'));
    loadDonations();
  } catch (e) { msg(box, e.message || 'Donation failed', false); }
  finally { btn.disabled = false; btn.innerHTML = '<i class="fa-solid fa-heart"></i> Donate to the Cause'; }
}

// ── Load recent donations ───────────────────────
async function loadDonations() {
  try {
    const data = await api('donation_history', {}, 'GET');
    const rows = document.getElementById('donRows');
    if (data.donations && data.donations.length) {
      rows.innerHTML = data.donations.map(d => `
        <tr>
          <td style="padding:0.4rem 0;font-size:0.82rem;color:rgba(255,255,255,0.5);">${new Date(d.created_at).toLocaleDateString()}</td>
          <td style="padding:0.4rem 0;font-size:0.82rem;font-weight:700;color:rgba(255,255,255,0.7);text-align:right;">GH₵ ${Number(d.amount).toFixed(2)}</td>
        </tr>
      `).join('');
      document.getElementById('donTotal').textContent = Number(data.total).toFixed(2);
    } else {
      rows.innerHTML = `<tr><td colspan="2" style="color:rgba(255,255,255,0.35);font-size:0.82rem;padding:0.5rem 0;">No donations yet. Be the first!</td></tr>`;
    }
  } catch (_) {}
}

// ── Init ────────────────────────────────────────
window.addEventListener('DOMContentLoaded', () => {
  // Wire up login
  const loginBtn = document.getElementById('loginBtn');
  if (loginBtn) loginBtn.addEventListener('click', login);

  // Wire up signup buttons
  document.querySelectorAll('#openSignupHero, #openSignupImpact').forEach(btn => {
    if (btn) btn.addEventListener('click', () => {
      const modal = document.getElementById('signupModal');
      if (modal) modal.style.display = 'flex';
    });
  });

  // Logout handled globally in main.js

  // Wire up donate
  const donateBtn = document.getElementById('donateBtn');
  if (donateBtn) donateBtn.addEventListener('click', donate);

  // Load data
  loadDonations();
});
</script>

<?php include __DIR__ . '/includes/templates/footer.php'; ?>
