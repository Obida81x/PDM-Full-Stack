/**
 * App.jsx — router + page frame.
 * Navbar / Footer / AdminLink stay on screen while the routed page in the middle changes.
 * While maintenance mode is on (dashboard setting) visitors only see the maintenance message.
 */
import { BrowserRouter, Route, Routes } from 'react-router-dom';
import Navbar from './components/Navbar';
import Footer from './components/Footer';
import AdminLink from './components/AdminLink';
import Maintenance from './components/Maintenance';
import ScrollManager from './components/ScrollManager';
import { useSettings } from './context/SettingsContext';
import { useTracking } from './hooks/useTracking';
import Home from './pages/Home';
import Story from './pages/Story';
import Project from './pages/Project';
import NotFound from './pages/NotFound';

// ───────── App ─────────
export default function App() {
  const { site } = useSettings();
  if (site.settings.maintenance.on) return <Maintenance />;

  return (
    <BrowserRouter>
      <Tracker />
      <ScrollManager />
      <Navbar />

      {/* ───────── Routes ───────── */}
      <Routes>
        <Route path="/" element={<Home />} />
        <Route path="/story" element={<Story />} />
        <Route path="/projects/:slug" element={<Project />} />
        <Route path="*" element={<NotFound />} />
      </Routes>
      {/* ───────── End of Routes ───────── */}

      <Footer />
      <AdminLink />
    </BrowserRouter>
  );
}
// ───────── End of App ─────────

// ───────── Tracker ─────────
/** Renders nothing: it only needs to live inside the router to follow page changes. */
function Tracker() {
  useTracking();
  return null;
}
// ───────── End of Tracker ─────────
