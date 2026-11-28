/**
 * hooks/useInView.js — detects when an element enters the viewport (scroll-reveal, counters).
 */
import { useEffect, useRef, useState } from 'react';

// ───────── useInView ─────────
/** Returns [ref, inView]; `inView` turns true once the element is visible and then stays true. */
export function useInView(options = { threshold: 0.15, rootMargin: '0px 0px -40px 0px' }) {
  const ref = useRef(null);
  const [inView, setInView] = useState(false);

  useEffect(() => {
    const el = ref.current;
    if (!el) return undefined;
    // Very old browsers: show the content immediately
    if (!('IntersectionObserver' in window)) {
      setInView(true);
      return undefined;
    }
    const io = new IntersectionObserver(([entry]) => {
      if (entry.isIntersecting) {
        setInView(true);
        io.disconnect(); // only needed once
      }
    }, options);
    io.observe(el);
    return () => io.disconnect();
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, []);

  return [ref, inView];
}
// ───────── End of useInView ─────────
