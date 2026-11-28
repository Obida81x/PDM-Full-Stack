/**
 * components/Footer.jsx — logo, section links, social icons, copyright and back-to-top.
 */
import { useSettings } from '../context/SettingsContext';
import { SECTION_IDS } from '../utils/scroll';
import { useGoSection } from '../hooks/useGoSection';
import Logo from './Logo';
import Icon from './Icon';

// ───────── Footer ─────────
export default function Footer() {
  const { t, site } = useSettings();
  const socials = site.contact.socials.filter((s) => s.url);
  const go = useGoSection();
  return (
    <footer className="footer">
      <div className="container">
        {/* ───────── Top row: logo, links, socials ───────── */}
        <div className="footer-top">
          <Logo size={36} onClick={go('home')} />
          <nav className="footer-links" aria-label="Footer">
            {SECTION_IDS.map((id, i) => (
              <span key={id}>
                <a href={`#${id}`} onClick={go(id)}>{t.nav[id]}</a>
                {i < SECTION_IDS.length - 1 && <i>/</i>}
              </span>
            ))}
          </nav>
          <div className="socials">
            {socials.map((s) => (
              <a key={s.name} href={s.url} target="_blank" rel="noopener noreferrer" aria-label={s.name} className="social-plain">
                <Icon name={s.name} size={18} />
              </a>
            ))}
          </div>
        </div>
        {/* ───────── End of Top row ───────── */}

        {/* ───────── Bottom row: copyright + back to top ───────── */}
        <div className="footer-bottom">
          <span>{t.footer.rights}</span>
          <a href="#home" className="to-top" onClick={go('home')}>
            <span className="to-top-ico"><Icon name="arrowUp" size={14} /></span>
            {t.footer.top}
          </a>
        </div>
        {/* ───────── End of Bottom row ───────── */}
      </div>
    </footer>
  );
}
// ───────── End of Footer ─────────
