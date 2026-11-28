/**
 * services/api.js — the dashboard's ONLY link to the backend (same domain, under /api/admin).
 *
 * Security model: the login is a server-side session kept in an HttpOnly cookie, so JavaScript never
 * sees (or stores) a token. Every request is sent with that cookie, and every change also carries the
 * CSRF token the server put in the XSRF-TOKEN cookie.
 */

const BASE = '/api/admin';

// ───────── Errors ─────────
/** Failed request. `message` is Arabic text from the server (or a built-in one) and is shown as is. */
export class ApiError extends Error {
  constructor(message, status = 0) { super(message); this.status = status; }
}
// ───────── End of Errors ─────────

// ───────── Request ─────────
/** The CSRF token from the cookie Laravel sets (it is URL-encoded in the cookie). */
const csrfToken = () => decodeURIComponent((document.cookie.match(/(?:^|; )XSRF-TOKEN=([^;]*)/) || [])[1] || '');

/** Sends one request and returns the parsed JSON (null for 204). `form` = body is FormData (file upload). */
async function http(method, path, body, form = false) {
  const headers = { Accept: 'application/json', 'X-XSRF-TOKEN': csrfToken() };
  if (body && !form) headers['Content-Type'] = 'application/json';

  let res;
  try {
    res = await fetch(`${BASE}${path}`, { method, headers, credentials: 'same-origin', body: body ? (form ? body : JSON.stringify(body)) : undefined });
  } catch {
    throw new ApiError('تعذّر الاتصال بالخادم. تأكد من الإنترنت وحاول من جديد.');
  }

  if (res.status === 401) {
    window.dispatchEvent(new Event('pdm-auth-lost')); // the session ended: AuthContext sends the user to the login page
    throw new ApiError('انتهت الجلسة، سجّل الدخول من جديد.', 401);
  }
  if (!res.ok) {
    let message = res.status === 419 ? 'انتهت صلاحية الصفحة، حدّث الصفحة وحاول من جديد.' : res.status >= 500 ? 'حدث خطأ في الخادم، حاول لاحقاً.' : `فشل الطلب (${res.status})`;
    try { message = (await res.json()).message || message; } catch { /* keep the default */ }
    throw new ApiError(message, res.status);
  }
  return res.status === 204 ? null : res.json();
}
// ───────── End of Request ─────────

// ───────── API ─────────
export const api = {
  // account
  login: async (credentials) => {
    await http('GET', '/auth/csrf'); // makes sure the session + CSRF cookies exist before posting the form
    return (await http('POST', '/auth/login', credentials)).user;
  },
  logout: () => http('POST', '/auth/logout').catch(() => {}),
  me: () => http('GET', '/auth/me'),
  changePassword: (b) => http('POST', '/auth/change-password', b),

  // site document
  getSite: () => http('GET', '/site'),
  saveSite: (s) => http('PUT', '/site', s),
  resetSite: () => http('POST', '/site/reset'),

  // projects (`__new` marks a project that does not exist on the server yet)
  getProjects: () => http('GET', '/projects'),
  saveProject: (p) => (p.id && !p.__new ? http('PUT', `/projects/${p.id}`, p) : http('POST', '/projects', p)),
  deleteProject: (id) => http('DELETE', `/projects/${id}`),
  orderProjects: (ids) => http('PUT', '/projects/order', { ids }),

  // inbox
  getMessages: () => http('GET', '/messages'),
  updateMessage: (id, patch) => http('PATCH', `/messages/${id}`, patch),
  deleteMessage: (id) => http('DELETE', `/messages/${id}`),

  // media library
  getMedia: () => http('GET', '/media'),
  uploadMedia: (file) => { const f = new FormData(); f.append('file', file); return http('POST', '/media', f, true); },
  deleteMedia: (id) => http('DELETE', `/media/${id}`),

  // accounts
  getUsers: () => http('GET', '/users'),
  saveUser: (u) => (u.id ? http('PUT', `/users/${u.id}`, u) : http('POST', '/users', u)),
  deleteUser: (id) => http('DELETE', `/users/${id}`),

  getAnalytics: (range) => http('GET', `/analytics?range=${range}`),
};
// ───────── End of API ─────────

// ───────── Backup ─────────
/** Exports all site content (site document + projects) as a JSON string. */
export async function exportBackup() {
  const [site, projects] = await Promise.all([api.getSite(), api.getProjects()]);
  return JSON.stringify({ version: 1, exportedAt: new Date().toISOString(), site, projects }, null, 2);
}

/** Restores a backup: replaces the site document and updates projects with the same slug (others are created). */
export async function importBackup(text) {
  let data;
  try { data = JSON.parse(text); } catch { throw new ApiError('الملف ليس JSON صالح.'); }
  if (!data.site || !Array.isArray(data.projects)) throw new ApiError('الملف لا يحتوي على بيانات الموقع المتوقعة.');

  await api.saveSite(data.site);
  const existing = await api.getProjects();
  for (const project of data.projects) {
    const match = existing.find((p) => p.slug === project.slug);
    await api.saveProject(match ? { ...project, id: match.id } : { ...project, __new: true });
  }
}
// ───────── End of Backup ─────────
