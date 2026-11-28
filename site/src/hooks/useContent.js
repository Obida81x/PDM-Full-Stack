/**
 * hooks/useContent.js — loads content through the data service (services/api.js).
 */
import { useCallback, useEffect, useMemo, useState } from 'react';
import { useSettings } from '../context/SettingsContext';
import { localize } from '../utils/i18n';

// ───────── useContent ─────────
/**
 * Loads content through the data service and returns it already translated
 * to the current language (re-translates instantly when the language changes).
 *   const { data, loading, error, reload } = useContent(() => getProject(slug), [slug]);
 */
export function useContent(fetcher, deps = []) {
  const { lang } = useSettings();
  const [state, setState] = useState({ raw: null, error: null, loading: true });
  const [tick, setTick] = useState(0); // bumping `tick` re-runs the fetch (used by reload)

  // Fetch whenever the dependencies change; `alive` ignores answers that arrive after unmount
  useEffect(() => {
    let alive = true;
    setState((s) => ({ ...s, error: null, loading: true }));
    fetcher()
      .then((raw) => alive && setState({ raw, error: null, loading: false }))
      .catch((error) => alive && setState({ raw: null, error, loading: false }));
    return () => { alive = false; };
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [...deps, tick]);

  // Keep the raw { ar, en } data and derive the plain-string version for the current language
  const data = useMemo(() => (state.raw ? localize(state.raw, lang) : null), [state.raw, lang]);
  const reload = useCallback(() => setTick((n) => n + 1), []);
  return { data, loading: state.loading, error: state.error, reload };
}
// ───────── End of useContent ─────────
