import { faq } from '../data.js';

export default function Faq() {
  return (
    <section className="faq wrap" id="intrebari" aria-labelledby="faq-titlu">
      <div className="faq__row" data-reveal>
        <h2 id="faq-titlu" className="faq__q soft">Întrebări frecvente</h2>
      </div>
      {faq.map(([q, a]) => (
        <div className="faq__row" key={q} data-reveal>
          <h3 className="faq__q">{q}</h3>
          <p className="faq__a">{a}</p>
        </div>
      ))}
    </section>
  );
}
