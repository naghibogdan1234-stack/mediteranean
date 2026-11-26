import { useEffect, useRef, useState } from 'react';
import { heroFrames } from '../data.js';

/** Numele rămâne fix, iar fotografiile se schimbă una după alta la derulare. */
export default function Hero() {
  const ref = useRef(null);
  const [active, setActive] = useState(0);
  const [label, setLabel] = useState(heroFrames[0].label);
  const [swapping, setSwapping] = useState(false);

  useEffect(() => {
    let ticking = false;
    const update = () => {
      ticking = false;
      const hero = ref.current;
      if (!hero) return;
      const travel = hero.offsetHeight - window.innerHeight;
      const progress = Math.min(1, Math.max(0, -hero.getBoundingClientRect().top / Math.max(1, travel)));
      setActive(Math.min(heroFrames.length - 1, Math.floor(progress * heroFrames.length * 0.999)));
    };
    const onScroll = () => { if (!ticking) { ticking = true; requestAnimationFrame(update); } };
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', update);
    update();
    return () => { window.removeEventListener('scroll', onScroll); window.removeEventListener('resize', update); };
  }, []);

  useEffect(() => {
    setSwapping(true);
    const t = setTimeout(() => { setLabel(heroFrames[active].label); setSwapping(false); }, 200);
    return () => clearTimeout(t);
  }, [active]);

  return (
    <section ref={ref} className="hero" style={{ '--frames': heroFrames.length, '--ground': heroFrames[active].ground }}>
      <div className="hero__stage">
        <h1 className="hero__title" aria-label="Mediterraneo, club de vacanță în Neptun-Olimp">
          <span aria-hidden="true">Mediterraneo</span>
        </h1>
        <div className="hero__frames">
          {heroFrames.map((f, i) => (
            <figure key={f.src} className={'hero__frame' + (i <= active && i > 0 ? ' is-shown' : '')}>
              <img src={f.src} width={f.w} height={f.h} alt={f.alt} fetchPriority={i === 0 ? 'high' : undefined} loading={i === 0 ? undefined : 'lazy'} decoding="async" />
            </figure>
          ))}
        </div>
        <p className="hero__lede" data-rise style={{ '--i': 1 }}>
          Camere în vile de cel mult cinci spații, o grădină de 12.400&nbsp;m² și plaja din Olimp la 700&nbsp;de metri.
        </p>
        <p className={'hero__label' + (swapping ? ' is-swapping' : '')} aria-live="polite">{label}</p>
        <a className="button hero__action" data-rise style={{ '--i': 2 }} href="#rezerva">Rezervă o cameră</a>
      </div>
    </section>
  );
}
