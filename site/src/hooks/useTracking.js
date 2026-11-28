/**
 * hooks/useTracking.js — page-view tracking for the dashboard analytics (and Google Analytics when an id is saved).
 */
import { useEffect } from 'react';
import { useLocation } from 'react-router-dom';
import { useSettings } from '../context/SettingsContext';
import { track } from '../services/api';

// ───────── useTracking ─────────
/** Call once inside the router: reports every page change when tracking is enabled in the dashboard. */
export function useTracking() {
  const { pathname } = useLocation();
  const { site, lang } = useSettings();
  const { enabled, googleAnalyticsId } = site.settings.tracking;

  // Load Google Analytics once (the id was validated by the backend; the CSP allows only Google's hosts)
  useEffect(() => {
    if (!googleAnalyticsId || window.gtag) return;
    window.dataLayer = window.dataLayer || [];
    window.gtag = function gtag() { window.dataLayer.push(arguments); }; // eslint-disable-line prefer-rest-params
    window.gtag('js', new Date());
    window.gtag('config', googleAnalyticsId, { send_page_view: false });
    const script = document.createElement('script');
    script.async = true;
    script.src = `https://www.googletagmanager.com/gtag/js?id=${encodeURIComponent(googleAnalyticsId)}`;
    document.head.appendChild(script);
  }, [googleAnalyticsId]);

  // One ping per page change
  useEffect(() => {
    if (enabled) track({ path: pathname, lang, referrer: document.referrer });
    if (googleAnalyticsId && window.gtag) window.gtag('event', 'page_view', { page_path: pathname });
    // the language is only reported with the page it was active on, not re-sent when switched
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [pathname]);
}
// ───────── End of useTracking ─────────
