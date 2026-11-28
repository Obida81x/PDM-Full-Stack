/**
 * utils/color.js — small colour helper used to derive the brand shades from the dashboard's primary colour.
 */

// ───────── lighten ─────────
/** Mixes a #RRGGBB colour with white: amount 0 = unchanged, 1 = white. */
export function lighten(hex, amount) {
  const mix = (i) => Math.round(parseInt(hex.slice(i, i + 2), 16) * (1 - amount) + 255 * amount);
  return `#${[1, 3, 5].map((i) => mix(i).toString(16).padStart(2, '0')).join('')}`;
}
// ───────── End of lighten ─────────
