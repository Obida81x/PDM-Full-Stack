/**
 * components/Typography.jsx — the small eyebrow label and the two-tone title used by every section.
 */

// ───────── SectionLabel ─────────
/** Small uppercase label with a line next to it. */
export function SectionLabel({ children, className = '' }) {
  return (
    <span className={`label ${className}`}>
      <span className="label-text">{children}</span>
      <span className="label-line" />
    </span>
  );
}
// ───────── End of SectionLabel ─────────

// ───────── Title ─────────
/** Two-tone title: plain lines + highlighted (blue) lines. `hl` = index of highlighted line(s). */
export function Title({ lines, hl = [1], as: Tag = 'h2', className = '' }) {
  return (
    <Tag className={`title ${className}`}>
      {lines.map((l, i) => (
        <span key={i} className={hl.includes(i) ? 'hl' : ''}>
          {l}{' '}
        </span>
      ))}
    </Tag>
  );
}
// ───────── End of Title ─────────
