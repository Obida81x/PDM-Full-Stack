/**
 * components/Reveal.jsx — scroll-reveal wrapper (fade + slide in when scrolled into view).
 */
import { useInView } from '../hooks/useInView';

// ───────── Reveal ─────────
/** dir: up | start | end | zoom — `delay` (ms) staggers neighbours; the animation itself lives in base.css. */
export default function Reveal({ children, delay = 0, dir = 'up', as: Tag = 'div', className = '', ...rest }) {
  const [ref, inView] = useInView();
  return (
    <Tag
      ref={ref}
      className={`reveal reveal-${dir} ${inView ? 'in' : ''} ${className}`}
      style={{ transitionDelay: `${delay}ms` }}
      {...rest}
    >
      {children}
    </Tag>
  );
}
// ───────── End of Reveal ─────────
