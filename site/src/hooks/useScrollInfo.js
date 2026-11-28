/**
 * hooks/useScrollInfo.js — scroll position info for the navbar.
 */
import { useEffect, useState } from 'react';

// ───────── useScrollInfo ─────────
/** `scrolled`: the page left the top; `progress`: 0 → 1 reading progress of the whole page. */
export function useScrollInfo() {
  const [scrolled, setScrolled] = useState(false);
  const [progress, setProgress] = useState(0);

  useEffect(() => {
    const onScroll = () => {
      const max = document.documentElement.scrollHeight - window.innerHeight;
      setScrolled(window.scrollY > 12);
      setProgress(max > 0 ? Math.min(1, window.scrollY / max) : 0);
    };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
    return () => window.removeEventListener('scroll', onScroll);
  }, []);

  return { scrolled, progress };
}
// ───────── End of useScrollInfo ─────────
