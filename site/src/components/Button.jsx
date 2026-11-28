/**
 * components/Button.jsx — the site's button.
 */
import { Link } from 'react-router-dom';
import { Arrow } from './Icon';

// ───────── Button ─────────
/**
 * variant: primary | outline. size: sm | md. `arrow={false}` hides the arrow.
 * Renders a router <Link> when `to` is given, an <a> when `href` is given, otherwise a <button>.
 */
export default function Button({ children, variant = 'primary', size = 'md', arrow = true, className = '', ...rest }) {
  const Tag = rest.to ? Link : rest.href ? 'a' : 'button';
  return (
    <Tag className={`btn btn-${variant} btn-${size} ${className}`} {...(Tag === 'button' ? { type: 'button' } : {})} {...rest}>
      <span>{children}</span>
      {arrow && <Arrow size={size === 'sm' ? 14 : 16} />}
    </Tag>
  );
}
// ───────── End of Button ─────────
