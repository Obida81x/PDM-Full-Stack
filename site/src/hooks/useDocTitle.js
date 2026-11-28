/**
 * hooks/useDocTitle.js — sets the browser tab title for an inner page.
 */
import { useEffect } from 'react';
import { useSettings } from '../context/SettingsContext';

// ───────── useDocTitle ─────────
/** Sets "<title> — <site name>" while the page is mounted and restores the previous title on leave. */
export function useDocTitle(title) {
  const { site, lang } = useSettings();
  const name = site.settings.siteName[lang];
  useEffect(() => {
    const prev = document.title;
    if (title) document.title = `${title} — ${name}`;
    return () => { document.title = prev; };
  }, [title, name]);
}
// ───────── End of useDocTitle ─────────
