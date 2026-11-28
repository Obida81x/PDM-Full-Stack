/**
 * services/api.js — the ONLY place the website talks to the backend (same domain, under /api).
 *   GET  /api/site       texts, numbers, contact, settings, story
 *   GET  /api/slider     hero slider, ready to render
 *   GET  /api/projects   published projects        GET /api/projects/:slug   one project
 *   POST /api/contact    contact form              POST /api/track           page-view ping
 */

// ───────── Errors ─────────
/** Failed request; `status` is the HTTP code (0 = no connection) and `message` is safe to show to the visitor. */
export class ApiError extends Error {
  constructor(message, status = 0) {
    super(message);
    this.name = 'ApiError';
    this.status = status;
  }
}

/** Thrown on 404; Project.jsx turns it into the 404 page. */
export class NotFoundError extends ApiError {
  constructor() {
    super('Not found', 404);
    this.name = 'NotFoundError';
  }
}
// ───────── End of Errors ─────────

// ───────── Request ─────────
/** JSON request to /api. Returns the parsed body (null for 204). */
async function request(path, { method = 'GET', body } = {}) {
  let res;
  try {
    res = await fetch(`/api${path}`, {
      method,
      headers: { Accept: 'application/json', ...(body ? { 'Content-Type': 'application/json' } : {}) },
      body: body ? JSON.stringify(body) : undefined,
    });
  } catch {
    throw new ApiError('Network error');
  }
  if (res.status === 404) throw new NotFoundError();
  if (!res.ok) {
    const data = await res.json().catch(() => ({}));
    throw new ApiError(data.message || `Request failed (${res.status})`, res.status);
  }
  return res.status === 204 ? null : res.json();
}
// ───────── End of Request ─────────

// ───────── Public API ─────────
export const getSite = () => request('/site');
export const getSlider = () => request('/slider');
export const getProjects = () => request('/projects');
export const getProject = (slug) => request(`/projects/${encodeURIComponent(slug)}`);
export const sendContact = (form) => request('/contact', { method: 'POST', body: form });
/** Fire-and-forget page-view ping: analytics must never break the site. */
export const track = (data) => request('/track', { method: 'POST', body: data }).catch(() => {});
// ───────── End of Public API ─────────
