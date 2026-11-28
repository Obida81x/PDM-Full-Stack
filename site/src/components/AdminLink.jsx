/**
 * components/AdminLink.jsx — small floating button in the page corner that takes the site
 * administrator to the dashboard (/admin, same domain). The dashboard itself shows the
 * username / password login screen when nobody is signed in.
 */
import { useSettings } from '../context/SettingsContext';
import Icon from './Icon';

// ───────── AdminLink ─────────
export default function AdminLink() {
  const { t } = useSettings();
  return (
    <a className="admin-link" href="/admin/" aria-label={t.ui.admin} title={t.ui.admin}>
      <Icon name="lock" size={16} />
    </a>
  );
}
// ───────── End of AdminLink ─────────
