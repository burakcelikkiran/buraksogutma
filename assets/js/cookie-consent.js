(function () {
  'use strict';

  var STORAGE_KEY = 'burak_cookie_consent_v1';
  var COOKIE_NAME = 'burak_cookie_consent';
  var CONSENT_DAYS = 180;

  var banner = document.getElementById('bs-cookie-banner');
  var modal = document.getElementById('bs-cookie-modal');
  var chkAnalytics = document.getElementById('bs-cookie-analytics');
  var chkMarketing = document.getElementById('bs-cookie-marketing');

  var loadedScripts = {
    analytics: false,
    marketing: false,
  };

  function readConsent() {
    try {
      var raw = localStorage.getItem(STORAGE_KEY);
      if (raw) {
        var parsed = JSON.parse(raw);
        if (parsed && typeof parsed === 'object' && parsed.necessary === true) {
          return parsed;
        }
      }
    } catch (e) {}
    return null;
  }

  function writeConsent(consent) {
    var payload = {
      necessary: true,
      analytics: Boolean(consent.analytics),
      marketing: Boolean(consent.marketing),
      updated_at: new Date().toISOString(),
    };

    try {
      localStorage.setItem(STORAGE_KEY, JSON.stringify(payload));
    } catch (e) {}

    var expires = new Date(Date.now() + CONSENT_DAYS * 864e5).toUTCString();
    document.cookie =
      COOKIE_NAME +
      '=' +
      encodeURIComponent(JSON.stringify(payload)) +
      '; expires=' +
      expires +
      '; path=/; SameSite=Lax';

    applyConsent(payload);
    hideBanner();
    closeModal();
  }

  function injectScript(src, id) {
    if (id && document.getElementById(id)) return;
    var s = document.createElement('script');
    s.async = true;
    s.src = src;
    if (id) s.id = id;
    document.head.appendChild(s);
  }

  function applyConsent(consent) {
    var cfg = window.BURAK_INTEGRATIONS || {};

    if (consent.analytics && !loadedScripts.analytics) {
      if (cfg.ga4) {
        injectScript('https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(cfg.ga4), 'bs-ga4-script');
        window.dataLayer = window.dataLayer || [];
        window.gtag = function () { window.dataLayer.push(arguments); };
        window.gtag('js', new Date());
        window.gtag('config', cfg.ga4, { anonymize_ip: true });
        loadedScripts.analytics = true;
      }
      if (cfg.gtm) {
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({ 'gtm.start': new Date().getTime(), event: 'gtm.js' });
        injectScript('https://www.googletagmanager.com/gtm.js?id=' + encodeURIComponent(cfg.gtm), 'bs-gtm-script');
        loadedScripts.analytics = true;
      }
    }

    if (consent.marketing && !loadedScripts.marketing && cfg.ads) {
      injectScript('https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(cfg.ads), 'bs-ads-script');
      window.dataLayer = window.dataLayer || [];
      window.gtag = window.gtag || function () { window.dataLayer.push(arguments); };
      window.gtag('js', new Date());
      window.gtag('config', cfg.ads);
      loadedScripts.marketing = true;
    }

    window.dispatchEvent(new CustomEvent('burak:cookie-consent', { detail: consent }));
  }

  function showBanner() {
    if (banner) banner.classList.add('is-visible');
  }

  function hideBanner() {
    if (banner) banner.classList.remove('is-visible');
  }

  function openModal() {
    var current = readConsent() || { necessary: true, analytics: false, marketing: false };
    if (chkAnalytics) chkAnalytics.checked = Boolean(current.analytics);
    if (chkMarketing) chkMarketing.checked = Boolean(current.marketing);
    if (modal) modal.classList.add('is-open');
  }

  function closeModal() {
    if (modal) modal.classList.remove('is-open');
  }

  document.addEventListener('click', function (ev) {
    var target = ev.target.closest('[data-cookie-action]');
    if (!target) return;
    ev.preventDefault();
    var action = target.getAttribute('data-cookie-action');
    if (action === 'accept-all') {
      writeConsent({ analytics: true, marketing: true });
    } else if (action === 'necessary-only') {
      writeConsent({ analytics: false, marketing: false });
    } else if (action === 'open-settings') {
      openModal();
    } else if (action === 'close-settings') {
      closeModal();
    } else if (action === 'save-settings') {
      writeConsent({
        analytics: chkAnalytics ? chkAnalytics.checked : false,
        marketing: chkMarketing ? chkMarketing.checked : false,
      });
    }
  });

  if (modal) {
    modal.addEventListener('click', function (ev) {
      if (ev.target === modal) closeModal();
    });
  }

  var existing = readConsent();
  if (existing) {
    applyConsent(existing);
  } else {
    showBanner();
  }
})();
