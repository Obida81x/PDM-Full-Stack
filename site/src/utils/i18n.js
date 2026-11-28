/**
 * utils/i18n.js — language helpers for content coming from the CMS / backend.
 * Every editable text is stored as { ar, en }; `localize` turns any value (object / array / string)
 * into plain strings for the current language, so pages never deal with both languages.
 */

// ───────── isLocalized ─────────
/** True when the value is exactly a { ar, en } text object. */
const isLocalized = (v) => v && typeof v === 'object' && !Array.isArray(v) && ('ar' in v || 'en' in v) && Object.keys(v).every((k) => k === 'ar' || k === 'en');
// ───────── End of isLocalized ─────────

// ───────── localize ─────────
/** Walks arrays and objects recursively and replaces every { ar, en } with the text of `lang` (falls back to en, then ar). */
export function localize(value, lang) {
  if (Array.isArray(value)) return value.map((v) => localize(v, lang));
  if (isLocalized(value)) return value[lang] ?? value.en ?? value.ar ?? '';
  if (value && typeof value === 'object') {
    return Object.fromEntries(Object.entries(value).map(([k, v]) => [k, localize(v, lang)]));
  }
  return value;
}
// ───────── End of localize ─────────
