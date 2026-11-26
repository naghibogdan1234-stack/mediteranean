import { useRef, useState } from 'react';
import { services } from '../data.js';

const HINT = 'Treceți peste un serviciu ca să vedeți detaliile.';

export default function Services() {
  const [desc, setDesc] = useState(HINT);
  const [current, setCurrent] = useState(null);
  const [swapping, setSwapping] = useState(false);
  const timer = useRef();

  const show = (text, item) => {
    setCurrent(item);
    clearTimeout(timer.current);
    setSwapping(true);
    timer.current = setTimeout(() => { setDesc(text); setSwapping(false); }, 120);
  };

  return (
    <section className="services wrap" id="servicii" aria-labelledby="servicii-titlu">
      <h2 id="servicii-titlu" className="heading" data-reveal>Ce găsiți aici</h2>
      <div className="services__cols" onMouseLeave={() => show(HINT, null)}>
        {services.map((g, gi) => (
          <div className="services__col" key={g.group} data-reveal style={{ '--i': gi }}>
            <h3>{g.group}</h3>
            <ul>
              {g.items.map(([name, text]) => (
                <li
                  key={name}
                  tabIndex={0}
                  data-desc
                  className={current === name ? 'is-current' : ''}
                  onMouseEnter={() => show(`${name}: ${text}`, name)}
                  onFocus={() => show(`${name}: ${text}`, name)}
                >
                  {name}
                </li>
              ))}
            </ul>
            <p className="services__sum">{g.sum}</p>
          </div>
        ))}
        <p className={'services__desc' + (swapping ? ' is-swapping' : '')} aria-live="polite">{desc}</p>
      </div>
    </section>
  );
}
