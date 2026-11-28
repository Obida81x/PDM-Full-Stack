/**
 * context/SettingsContext.jsx — everything the whole site shares:
 *   site   the site document from the backend (texts, numbers, contact, settings, story)
 *   t      all UI texts translated to the current language
 *   lang / setLang, theme / toggleTheme  (saved in localStorage, applied to <html>)
 * The app only renders once the site document has loaded; until then a small boot screen is shown.
 */
import { createContext, useCallback, useContext, useEffect, useMemo, useState } from 'react';
import { getSite } from '../services/api';
import { localize } from '../utils/i18n';
import { lighten } from '../utils/color';

const SettingsContext = createContext(null);

// ───────── Storage helper ─────────
/** Reads a saved value; falls back when storage is empty or blocked (private mode). */
const read = (key, fallback) => {
  try {
    return localStorage.getItem(key) || fallback;
  } catch {
    return fallback;
  }
};
// ───────── End of Storage helper ─────────

// ───────── SettingsProvider ─────────
/** Loads the site document, then mounts the real provider with it. */
export function SettingsProvider({ children }) {
  const [state, setState] = useState({ site: null, error: false });
  const [attempt, setAttempt] = useState(0);

  useEffect(() => {
    let alive = true;
    getSite()
      .then((site) => alive && setState({ site, error: false }))
      .catch(() => alive && setState({ site: null, error: true }));
    return () => { alive = false; };
  }, [attempt]);

  if (state.site) return <SettingsState site={state.site}>{children}</SettingsState>;

  // Boot screen: spinner while loading, retry button when the backend can't be reached
  return (
    <div className="boot" role="status">
      {state.error ? (
        <button type="button" className="btn btn-primary btn-md" onClick={() => { setState({ site: null, error: false }); setAttempt((n) => n + 1); }}>
          <span>إعادة المحاولة · Retry</span>
        </button>
      ) : <span className="spinner" aria-hidden="true" />}
    </div>
  );
}
// ───────── End of SettingsProvider ─────────

// ───────── SettingsState ─────────
function SettingsState({ site, children }) {
  const { settings } = site;
  // First visit: the defaults chosen in the dashboard; afterwards: the visitor's own choice
  const [lang, setLang] = useState(() => read('pdm-lang', settings.defaultLang));
  const [theme, setTheme] = useState(() => read('pdm-theme', settings.defaultTheme));

  // Language → <html lang dir> + persist
  useEffect(() => {
    const html = document.documentElement;
    html.lang = lang;
    html.dir = lang === 'ar' ? 'rtl' : 'ltr';
    try { localStorage.setItem('pdm-lang', lang); } catch { /* ignore */ }
  }, [lang]);

  // Theme → <html data-theme> + persist
  useEffect(() => {
    document.documentElement.dataset.theme = theme;
    try { localStorage.setItem('pdm-theme', theme); } catch { /* ignore */ }
  }, [theme]);

  // Brand colour from the dashboard: light shades are derived for the secondary and dark-theme variants
  useEffect(() => {
    const style = document.documentElement.style;
    style.setProperty('--brand', settings.primaryColor);
    style.setProperty('--brand-2', lighten(settings.primaryColor, 0.15));
    style.setProperty('--brand-dark', lighten(settings.primaryColor, 0.35));
  }, [settings.primaryColor]);

  // Favicon from the dashboard (the built-in one stays when none is set)
  useEffect(() => {
    if (!settings.favicon) return;
    document.querySelector('link[rel="icon"]')?.setAttribute('href', settings.favicon);
  }, [settings.favicon]);

  const toggleTheme = useCallback(() => setTheme((t) => (t === 'light' ? 'dark' : 'light')), []);

  // `t` = all UI texts of the current language
  const value = useMemo(
    () => ({ site, lang, setLang, theme, toggleTheme, t: localize(site.texts, lang) }),
    [site, lang, theme, toggleTheme]
  );

  return <SettingsContext.Provider value={value}>{children}</SettingsContext.Provider>;
}
// ───────── End of SettingsState ─────────

export const useSettings = () => useContext(SettingsContext);
