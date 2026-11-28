/**
 * components/HeroSlider.jsx — the hero banner slider managed from the dashboard.
 * `config` is the answer of GET /api/slider: settings (autoplay, interval, transition, dots, arrows,
 * pause on hover) plus the final `slides` list (project images, or the custom slides).
 */
import { useEffect, useState } from 'react';

// ───────── HeroSlider ─────────
export default function HeroSlider({ config }) {
  const { slides, autoplay, interval, transition, showDots, showArrows, pauseOnHover } = config;
  const count = slides.length;
  const [index, setIndex] = useState(0);
  const [hover, setHover] = useState(false);

  // Auto-advance (paused while hovering when "pause on hover" is on)
  useEffect(() => {
    if (!autoplay || count < 2 || (pauseOnHover && hover)) return undefined;
    const timer = setInterval(() => setIndex((i) => (i + 1) % count), Math.max(2, interval) * 1000);
    return () => clearInterval(timer);
  }, [autoplay, interval, pauseOnHover, hover, count]);

  const go = (step) => setIndex((i) => (i + step + count) % count);

  return (
    <>
      {/* ───────── Slides (behind the hero text) ───────── */}
      <div className={`hero-bg hero-slider hs-t-${transition}`} aria-hidden="true">
        {slides.map((slide, k) => (
          <figure key={`${k}-${slide.image}`} className={`hs-slide ${k === index ? 'on' : ''} ${k < index ? 'before' : ''}`}>
            <img src={slide.image} alt="" loading={k === 0 ? 'eager' : 'lazy'} draggable="false" />
          </figure>
        ))}
      </div>
      {/* ───────── End of Slides ───────── */}

      {/* ───────── Controls (above the hero text) ───────── */}
      {count > 1 && (
        <div className="hs-ui" onMouseEnter={() => setHover(true)} onMouseLeave={() => setHover(false)}>
          {showArrows && (
            <>
              <button type="button" className="hs-arrow hs-prev" onClick={() => go(-1)} aria-label="Previous">‹</button>
              <button type="button" className="hs-arrow hs-next" onClick={() => go(1)} aria-label="Next">›</button>
            </>
          )}
          {showDots && (
            <div className="hs-dots">
              {slides.map((slide, k) => (
                <button key={`${k}-${slide.image}`} type="button" className={k === index ? 'on' : ''} onClick={() => setIndex(k)} aria-label={`${k + 1} / ${count}`} />
              ))}
            </div>
          )}
        </div>
      )}
      {/* ───────── End of Controls ───────── */}
    </>
  );
}
// ───────── End of HeroSlider ─────────
