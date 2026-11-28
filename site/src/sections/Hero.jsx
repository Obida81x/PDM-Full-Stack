/**
 * sections/Hero.jsx — first section of the home page: headline, intro text, two actions
 * and, behind them, the dashboard slider (or the built-in artwork while the slider has no images).
 */
import { useSettings } from '../context/SettingsContext';
import { getSlider } from '../services/api';
import { useContent } from '../hooks/useContent';
import { scrollToSection } from '../utils/scroll';
import Button from '../components/Button';
import Icon from '../components/Icon';
import Reveal from '../components/Reveal';
import { SectionLabel, Title } from '../components/Typography';
import HeroSlider from '../components/HeroSlider';
import { HeroBackdrop } from '../components/Illustrations';

// ───────── Hero ─────────
export default function Hero() {
  const { t } = useSettings();
  const h = t.hero;
  const { data: slider } = useContent(getSlider, []);
  return (
    <section id="home" className="hero">
      {slider?.slides.length ? <HeroSlider config={slider} /> : <div className="hero-bg"><HeroBackdrop /></div>}
      <div className="container hero-grid">
        {/* ───────── Copy ───────── */}
        <div className="hero-copy">
          <Reveal dir="start"><SectionLabel>{h.eyebrow}</SectionLabel></Reveal>
          <Reveal delay={80}><Title as="h1" lines={h.title} hl={[1]} className="hero-title" /></Reveal>
          <Reveal delay={160}><p className="lead">{h.desc}</p></Reveal>
          <Reveal delay={240} className="hero-actions">
            <Button onClick={() => scrollToSection('contact')}>{h.cta}</Button>
            <button type="button" className="watch" onClick={() => scrollToSection('portfolio')}>
              <span className="watch-ico"><Icon name="play" size={14} stroke={0} /></span>
              <span>{h.watch}</span>
            </button>
          </Reveal>
        </div>
        {/* ───────── End of Copy ───────── */}
        {/* Spacer column: reserves room for the artwork (the P logo itself is drawn inside the backdrop) */}
        <div className="hero-art" aria-hidden="true" />
      </div>
    </section>
  );
}
// ───────── End of Hero ─────────
