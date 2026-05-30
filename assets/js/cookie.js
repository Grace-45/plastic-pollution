/**
 * PlasticPollutions — Cookie Consent System
 * Features:
 *  - 1-second fade-in delay if consent not yet given
 *  - Granular categories: essential, analytics, marketing
 *  - Saves consent cookie (cookie_consent) + preferences in localStorage
 *  - Accept button sets 365-day cookie and hides banner
 *  - Learn More navigates to /cookie-policy.php
 *  - "Cookie Preferences" footer link re-opens banner with saved state
 *  - Google Analytics placeholder fires only when analytics accepted
 */

(function () {
  'use strict';

  /* ─── Constants ──────────────────────────────────────────────── */
  const COOKIE_NAME      = 'cookie_consent';
  const PREF_KEY         = 'pp_cookie_prefs';
  const EXPIRY_DAYS      = 365;
  const BANNER_DELAY_MS  = 1000;

  /* ─── Helpers ────────────────────────────────────────────────── */
  function setCookie(name, value, days) {
    const expires = new Date();
    expires.setTime(expires.getTime() + days * 24 * 60 * 60 * 1000);
    document.cookie = name + '=' + encodeURIComponent(value) +
      '; expires=' + expires.toUTCString() +
      '; path=/; SameSite=Lax';
  }

  function getCookie(name) {
    const match = document.cookie.match(
      new RegExp('(?:^|; )' + name.replace(/[.*+?^${}()|[\]\\]/g, '\\$&') + '=([^;]*)')
    );
    return match ? decodeURIComponent(match[1]) : null;
  }

  function savePreferences(prefs) {
    try {
      localStorage.setItem(PREF_KEY, JSON.stringify(prefs));
    } catch (e) { /* private browsing may block localStorage */ }
  }

  function loadPreferences() {
    try {
      const raw = localStorage.getItem(PREF_KEY);
      return raw ? JSON.parse(raw) : null;
    } catch (e) {
      return null;
    }
  }

  function consentGiven() {
    return getCookie(COOKIE_NAME) === 'true';
  }

  /* ─── Google Analytics placeholder ──────────────────────────── */
  function initAnalytics() {
    // Replace UA-XXXXXXXX-X with your actual GA4 Measurement ID
    // Example: const GA_ID = 'G-XXXXXXXXXX';
    // window.dataLayer = window.dataLayer || [];
    // function gtag(){ dataLayer.push(arguments); }
    // gtag('js', new Date());
    // gtag('config', GA_ID);
    console.info('[PlasticPollutions] Analytics cookies accepted — GA placeholder ready.');
  }

  /* ─── Apply consent based on saved preferences ───────────────── */
  function applyConsent(prefs) {
    if (prefs && prefs.analytics) {
      initAnalytics();
    }
    // Marketing (social embeds, etc.) could be activated here
    // if (prefs && prefs.marketing) { initMarketing(); }
  }

  /* ─── Banner DOM references ──────────────────────────────────── */
  function getBanner()    { return document.getElementById('cookie-banner'); }
  function getChkAnalyt() { return document.getElementById('cookie-analytics'); }
  function getChkMktg()   { return document.getElementById('cookie-marketing'); }

  /* ─── Show banner with fade-in ───────────────────────────────── */
  function showBanner(withSavedPrefs) {
    const banner = getBanner();
    if (!banner) return;

    // Pre-fill saved checkbox state if re-opening from preferences link
    if (withSavedPrefs) {
      const prefs = loadPreferences();
      if (prefs) {
        const chkA = getChkAnalyt();
        const chkM = getChkMktg();
        if (chkA) chkA.checked = !!prefs.analytics;
        if (chkM) chkM.checked = !!prefs.marketing;
      }
    }

    banner.style.display = 'block';
    // Force reflow so the transition plays
    void banner.offsetWidth;
    banner.classList.add('show');
  }

  /* ─── Hide banner with fade-out ──────────────────────────────── */
  function hideBanner() {
    const banner = getBanner();
    if (!banner) return;
    banner.classList.remove('show');
    // Wait for CSS transition to finish before hiding
    banner.addEventListener('transitionend', function handler() {
      banner.style.display = 'none';
      banner.removeEventListener('transitionend', handler);
    });
  }

  /* ─── Accept handler ─────────────────────────────────────────── */
  function handleAccept() {
    const prefs = {
      essential: true,                             // always on
      analytics: !!(getChkAnalyt() && getChkAnalyt().checked),
      marketing: !!(getChkMktg()   && getChkMktg().checked),
      timestamp: new Date().toISOString()
    };

    setCookie(COOKIE_NAME, 'true', EXPIRY_DAYS);
    savePreferences(prefs);
    applyConsent(prefs);
    hideBanner();
  }

  /* ─── Learn More handler ─────────────────────────────────────── */
  function handleLearnMore() {
    const base = (window.siteUrl || '').replace(/\/$/, '');
    window.location.href = base + '/cookie-policy.php';
  }

  /* ─── Wire up footer "Cookie Preferences" link ───────────────── */
  function wirePreferencesLink() {
    const link = document.getElementById('open-cookie-preferences');
    if (!link) return;
    link.addEventListener('click', function (e) {
      e.preventDefault();
      showBanner(true); // re-open with saved state
    });
  }

  /* ─── Initialise on DOM ready ────────────────────────────────── */
  function init() {
    const acceptBtn    = document.getElementById('accept-cookies');
    const learnMoreBtn = document.getElementById('learn-more-cookies');

    if (acceptBtn)    acceptBtn.addEventListener('click', handleAccept);
    if (learnMoreBtn) learnMoreBtn.addEventListener('click', handleLearnMore);

    wirePreferencesLink();

    if (consentGiven()) {
      // Consent already stored — silently apply saved preferences
      applyConsent(loadPreferences());
    } else {
      // First visit — show banner after 1-second delay
      setTimeout(function () { showBanner(false); }, BANNER_DELAY_MS);
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
