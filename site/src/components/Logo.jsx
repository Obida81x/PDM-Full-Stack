/**
 * components/Logo.jsx — the PDM "P" mark and the full logo (mark + word).
 */
import pMark from '../assets/p-mark.png';
import { useSettings } from '../context/SettingsContext';

// ───────── PMark ─────────
/** The P mark as an SVG-wrapped image; also reused inside the illustrations. */
export function PMark({ size = 40, className = '' }) {
  return (
    <svg className={className} width={size * 0.84} height={size} viewBox="0 0 584 694" aria-hidden="true">
      <image href={pMark} width="584" height="694" />
    </svg>
  );
}
// ───────── End of PMark ─────────

// ───────── Logo ─────────
/** Mark (or the logo uploaded in the dashboard) + site name; links to #home (pages pass an onClick that scrolls to the top section). */
export default function Logo({ size = 40, onClick }) {
  const { site, lang } = useSettings();
  const { logo, siteName } = site.settings;
  return (
    <a className="logo" href="#home" onClick={onClick} aria-label={siteName[lang]}>
      {logo ? <img src={logo} alt="" height={size} /> : <PMark size={size} />}
      <span className="logo-word">{siteName[lang]}</span>
    </a>
  );
}
// ───────── End of Logo ─────────
