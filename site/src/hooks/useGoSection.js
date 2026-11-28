/**
 * hooks/useGoSection.js — "go to a home-page section" click handlers (navbar, footer, buttons).
 */
import { useLocation, useNavigate } from 'react-router-dom';
import { scrollToSection } from '../utils/scroll';

// ───────── useGoSection ─────────
/**
 * Returns a click handler factory for "go to a home-page section".
 * On the home page it smooth-scrolls; from any other page it navigates home and then scrolls
 * (Home.jsx performs the scroll using the `scrollTo` navigation state).
 * `after` runs first (e.g. closing the mobile menu).
 */
export function useGoSection(after) {
  const { pathname } = useLocation();
  const navigate = useNavigate();
  return (id) => (e) => {
    e?.preventDefault();
    after?.();
    if (pathname === '/') scrollToSection(id);
    else navigate('/', { state: { scrollTo: id } });
  };
}
// ───────── End of useGoSection ─────────
