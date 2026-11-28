/**
 * components/Navbar.jsx — fixed top bar: logo, section links, language + theme switchers,
 * "Get started" button and the mobile burger menu.
 */
import { useEffect, useState } from 'react';
import { useLocation } from 'react-router-dom';
import { useSettings } from '../context/SettingsContext';
import { useActiveSection } from '../hooks/useActiveSection';
import { useScrollInfo } from '../hooks/useScrollInfo';
import { SECTION_IDS } from '../utils/scroll';
import { useGoSection } from '../hooks/useGoSection';
import Logo from './Logo';
import Button from './Button';
import Icon from './Icon';
import { ThemeSwitcher, LanguageSwitcher } from './Switchers';

// ───────── Navbar ─────────
export default function Navbar() {
  const { t, site } = useSettings();
  const { showLangSwitcher, showThemeSwitcher } = site.settings;
  const { pathname } = useLocation();
  const sectionActive = useActiveSection(SECTION_IDS);
  // on inner pages highlight the related nav item
  const active = pathname === '/' ? sectionActive : pathname.startsWith('/story') ? 'about' : pathname.startsWith('/projects') ? 'portfolio' : null;
  const { scrolled, progress } = useScrollInfo();
  const [open, setOpen] = useState(false); // mobile menu

  // Lock page scrolling while the mobile menu is open
  useEffect(() => {
    document.body.classList.toggle('no-scroll', open);
    return () => document.body.classList.remove('no-scroll');
  }, [open]);

  // Escape closes the mobile menu
  useEffect(() => {
    const onKey = (e) => e.key === 'Escape' && setOpen(false);
    window.addEventListener('keydown', onKey);
    return () => window.removeEventListener('keydown', onKey);
  }, []);

  const go = useGoSection(() => setOpen(false)); // section links also close the mobile menu

  return (
    <header className={`navbar ${scrolled ? 'is-scrolled' : ''} ${open ? 'is-open' : ''}`}>
      {/* ───────── Main bar ───────── */}
      <div className="container nav-inner">
        <Logo size={42} onClick={go('home')} />

        <nav className="nav-links" aria-label="Main">
          {SECTION_IDS.map((id) => (
            <a key={id} href={`#${id}`} className={active === id ? 'active' : ''} onClick={go(id)}>
              {t.nav[id]}
            </a>
          ))}
        </nav>

        <div className="nav-actions">
          {showLangSwitcher && <LanguageSwitcher />}
          {showThemeSwitcher && <ThemeSwitcher />}
          <Button variant="primary" size="sm" className="nav-cta" onClick={go('contact')}>
            {t.nav.getStarted}
          </Button>
          <button type="button" className="icon-btn burger" aria-label={open ? t.ui.close : t.ui.menu} aria-expanded={open} onClick={() => setOpen((o) => !o)}>
            <Icon name={open ? 'close' : 'menu'} size={22} />
          </button>
        </div>
      </div>
      {/* ───────── End of Main bar ───────── */}

      {/* Reading-progress bar */}
      <div className="scroll-progress" style={{ transform: `scaleX(${progress})` }} />

      {/* ───────── Mobile menu ───────── */}
      <div className={`mobile-menu ${open ? 'open' : ''}`}>
        <nav aria-label="Mobile">
          {SECTION_IDS.map((id, i) => (
            <a key={id} href={`#${id}`} className={active === id ? 'active' : ''} onClick={go(id)} style={{ transitionDelay: `${open ? 60 * i : 0}ms` }}>
              {t.nav[id]}
            </a>
          ))}
          <Button className="mobile-cta" onClick={go('contact')}>{t.nav.getStarted}</Button>
        </nav>
      </div>
      {/* ───────── End of Mobile menu ───────── */}
    </header>
  );
}
// ───────── End of Navbar ─────────
