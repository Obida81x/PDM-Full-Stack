/**
 * context/AuthContext.jsx — who is signed in. The session lives in an HttpOnly cookie on the server,
 * so on start the dashboard simply asks the backend "who am I?" (a 401 means: show the login page).
 */
import { createContext, useCallback, useContext, useEffect, useMemo, useState } from 'react';
import { api } from '../services/api';

const AuthContext = createContext(null);

// ───────── AuthProvider ─────────
export function AuthProvider({ children }) {
  const [user, setUser] = useState(null);
  const [ready, setReady] = useState(false); // false until the first "who am I?" answer arrived

  useEffect(() => {
    let alive = true;
    api.me().then((u) => alive && setUser(u)).catch(() => {}).finally(() => alive && setReady(true));
    // the API layer fires this when any request answers 401 (session ended)
    const lost = () => setUser(null);
    window.addEventListener('pdm-auth-lost', lost);
    return () => { alive = false; window.removeEventListener('pdm-auth-lost', lost); };
  }, []);

  const login = useCallback(async (credentials) => { const u = await api.login(credentials); setUser(u); return u; }, []);
  const logout = useCallback(() => { api.logout(); setUser(null); }, []);
  const value = useMemo(() => ({ user, ready, login, logout }), [user, ready, login, logout]);
  return <AuthContext.Provider value={value}>{children}</AuthContext.Provider>;
}
// ───────── End of AuthProvider ─────────

export const useAuth = () => useContext(AuthContext);
