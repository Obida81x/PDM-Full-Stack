/**
 * main.jsx — application entry point.
 * Mounts <App /> inside the settings provider (language + theme) and loads the global stylesheets.
 */
import React from 'react';
import ReactDOM from 'react-dom/client';
import App from './App';
import { SettingsProvider } from './context/SettingsContext';
import './styles/base.css';
import './styles/sections.css';
import './styles/pages.css';

// ───────── Mount ─────────
ReactDOM.createRoot(document.getElementById('root')).render(
  <React.StrictMode>
    <SettingsProvider>
      <App />
    </SettingsProvider>
  </React.StrictMode>
);
// ───────── End of Mount ─────────
