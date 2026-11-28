/**
 * utils/scroll.js — smooth scrolling to a home-page section.
 */

// ───────── SECTION_IDS ─────────
/** Home-page section ids, in page order (navbar + footer links and the active-section tracker). */
export const SECTION_IDS = ['home', 'services', 'portfolio', 'about', 'contact'];
// ───────── End of SECTION_IDS ─────────

// ───────── scrollToSection ─────────
/** Scrolls to the section with this id, leaving room for the fixed navbar ("home" goes to the very top). */
export function scrollToSection(id) {
  const el = document.getElementById(id);
  if (!el) return;
  const top = id === 'home' ? 0 : el.getBoundingClientRect().top + window.scrollY - 76;
  window.scrollTo({ top, behavior: 'smooth' });
}
// ───────── End of scrollToSection ─────────
