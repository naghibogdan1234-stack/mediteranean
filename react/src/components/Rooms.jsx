import { useState } from 'react';
import { Link } from 'react-router-dom';
import { rooms } from '../data.js';

/** Cuvântul mare „Camere” și câte o bară pentru fiecare cameră. */
export default function Rooms({ onPick }) {
  const [openKey, setOpenKey] = useState(rooms[0].key);
  const [preview, setPreview] = useState(rooms[0]);
  const [swapping, setSwapping] = useState(false);

  const openRoom = (room) => {
    setOpenKey(room.key);
    if (room.key === preview.key) return;
    setSwapping(true);
    const next = new Image();
    next.src = room.image;
    const swap = () => { setPreview(room); requestAnimationFrame(() => setSwapping(false)); };
    next.decode ? next.decode().then(swap, swap) : (next.onload = swap);
  };

  return (
    <section className="rooms wrap" id="camere" aria-labelledby="camere-titlu">
      <div className="rooms__list">
        <h2 id="camere-titlu" className="giant-word" data-reveal>Camere</h2>
        {rooms.map((room, i) => (
          <details
            key={room.key}
            className="bar"
            open={openKey === room.key}
            onToggle={(e) => { if (e.currentTarget.open) openRoom(room); else if (openKey === room.key) setOpenKey(null); }}
            data-reveal
            style={{ '--i': i === 0 ? 1 : 2 }}
          >
            <summary>
              <span className="bar__name">{room.name}</span>
              <span className="bar__meta">{room.surface} · de la {room.price} lei</span>
              <span className="bar__plus" aria-hidden="true" />
            </summary>
            <div className="bar__panel">
              <img className="bar__photo" src={room.image} width={room.w} height={room.h} alt={room.name} loading="lazy" decoding="async" />
              <p className="bar__summary">{room.summary}</p>
              <dl className="specs">
                <div><dt>Suprafață</dt><dd>{room.surface}</dd></div>
                <div><dt>Oaspeți</dt><dd>{room.guests}</dd></div>
                <div><dt>Pat</dt><dd>{room.bed}</dd></div>
                <div><dt>Vedere</dt><dd>{room.view}</dd></div>
                <div><dt>Tarif</dt><dd>{room.price} lei / noapte</dd></div>
              </dl>
              <p className="bar__links">
                <a className="button" href="#rezerva" onClick={() => onPick(room.key)}>Rezervă camera</a>
                <Link className="link link--strong" to={`/camere/${room.slug}`}>Toate detaliile</Link>
              </p>
            </div>
          </details>
        ))}
      </div>
      <figure className="rooms__preview" aria-hidden="true">
        <img className={swapping ? 'is-swapping' : ''} src={preview.image} alt="" loading="lazy" decoding="async" />
      </figure>
    </section>
  );
}
