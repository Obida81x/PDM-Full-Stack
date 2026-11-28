/**
 * components/Maintenance.jsx — full-screen message shown instead of the site while the
 * dashboard's "maintenance mode" is on. The dashboard itself (/admin) stays reachable.
 */
import { useSettings } from '../context/SettingsContext';
import { localize } from '../utils/i18n';
import { PMark } from './Logo';

// ───────── Maintenance ─────────
export default function Maintenance() {
  const { site, lang } = useSettings();
  return (
    <main className="maintenance">
      <PMark size={72} />
      <p>{localize(site.settings.maintenance.message, lang)}</p>
    </main>
  );
}
// ───────── End of Maintenance ─────────
