/**
 * hooks/useActiveSection.js — which home-page section is currently under the fixed navbar.
 */
import { useEffect, useState } from 'react';

// ───────── useActiveSection ─────────
/** Returns the id (from `ids`) of the section being read; updates on scroll and resize. */
export function useActiveSection(ids) {
  const [active, setActive] = useState(ids[0]);

  useEffect(() => {
    const onScroll = () => {
      // A section counts as active once it passes 35% of the viewport height
      const y = window.scrollY + window.innerHeight * 0.35;
      let current = ids[0];
      ids.forEach((id) => {
        const el = document.getElementById(id);
        if (el && el.offsetTop <= y) current = id;
      });
      // bottom of page → last section
      if (window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 4) {
        current = ids[ids.length - 1];
      }
      setActive(current);
    };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll);
    return () => {
      window.removeEventListener('scroll', onScroll);
      window.removeEventListener('resize', onScroll);
    };
  }, [ids]);

  return active;
}
// ───────── End of useActiveSection ─────────
