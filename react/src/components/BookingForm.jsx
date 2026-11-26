import { useEffect, useMemo, useRef, useState } from 'react';
import { contact, rooms } from '../data.js';
import { addDays, iso, lei, reduceMotion } from '../hooks.js';

/**
 * Formularul de rezervare cu calculul pe loc al nopților și al totalului.
 * Trimite prin Formspree (dacă VITE_FORMSPREE_ID e completat), altfel deschide
 * emailul vizitatorului cu cererea deja scrisă.
 */
export default function BookingForm({ roomKey, onRoomChange, fixedRoom = false, aside = false }) {
  const today = useMemo(() => new Date(), []);
  const [checkin, setCheckin] = useState(iso(addDays(today, 1)));
  const [checkout, setCheckout] = useState(iso(addDays(today, 4)));
  const [status, setStatus] = useState(null); // 'sending' | 'ok' | 'mail' | 'err'
  const tallyRef = useRef(null);

  const room = rooms.find((r) => r.key === roomKey) || rooms[0];
  const nights = Math.round((new Date(checkout) - new Date(checkin)) / 86400000);
  const valid = checkin && checkout && nights > 0;

  useEffect(() => {
    const el = tallyRef.current;
    if (!el || reduceMotion()) return;
    el.classList.remove('is-bumped');
    void el.offsetWidth;
    el.classList.add('is-bumped');
  }, [nights, room.key]);

  const changeCheckin = (value) => {
    setCheckin(value);
    if (value && checkout <= value) setCheckout(iso(addDays(new Date(value), 1)));
  };

  const submit = async (e) => {
    e.preventDefault();
    const data = Object.fromEntries(new FormData(e.currentTarget));
    if (data.website) return; // robot
    const summary = {
      camera: room.name,
      sosire: checkin,
      plecare: checkout,
      nopti: nights,
      oaspeti: data.oaspeti,
      total: lei(nights * room.price),
      nume: data.nume,
      telefon: data.telefon,
      email: data.email,
      mesaj: data.mesaj || '',
    };

    if (!contact.formspree) {
      const body = Object.entries(summary).map(([k, v]) => `${k}: ${v}`).join('\n');
      const to = contact.email || '';
      window.location.href = `mailto:${to}?subject=${encodeURIComponent(`Rezervare: ${room.name}, ${checkin} → ${checkout}`)}&body=${encodeURIComponent(body)}`;
      setStatus('mail');
      return;
    }

    setStatus('sending');
    try {
      const res = await fetch(`https://formspree.io/f/${contact.formspree}`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify({ ...summary, _replyto: data.email, _subject: `Rezervare: ${room.name}, ${checkin} → ${checkout}` }),
      });
      setStatus(res.ok ? 'ok' : 'err');
      if (res.ok) e.target.reset();
    } catch {
      setStatus('err');
    }
  };

  const guestOptions = room.max > 2
    ? ['2 adulți', '1 adult', '2 adulți și 1 copil', '2 adulți și 2 copii', '3 adulți', '4 adulți']
    : ['2 adulți', '1 adult'];

  const prefix = aside ? 'r' : 'f';

  return (
    <form className={'booking__form' + (aside ? ' booking__form--aside' : '')} onSubmit={submit}>
      <div className="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabIndex={-1} autoComplete="off" /></label></div>

      {!fixedRoom && (
        <div className="field field--wide">
          <label htmlFor={`${prefix}-camera`}>Camera</label>
          <select id={`${prefix}-camera`} name="camera" value={room.key} onChange={(e) => onRoomChange(e.target.value)} required>
            {rooms.map((r) => <option key={r.key} value={r.key}>{r.name} · {r.price} lei/noapte</option>)}
          </select>
        </div>
      )}
      <div className="field">
        <label htmlFor={`${prefix}-checkin`}>Sosire</label>
        <input id={`${prefix}-checkin`} type="date" name="checkin" min={iso(today)} value={checkin} onChange={(e) => changeCheckin(e.target.value)} required />
      </div>
      <div className="field">
        <label htmlFor={`${prefix}-checkout`}>Plecare</label>
        <input id={`${prefix}-checkout`} type="date" name="checkout" min={checkin ? iso(addDays(new Date(checkin), 1)) : iso(addDays(today, 1))} value={checkout} onChange={(e) => setCheckout(e.target.value)} required />
      </div>
      <div className="field field--wide">
        <label htmlFor={`${prefix}-oaspeti`}>Oaspeți</label>
        <select id={`${prefix}-oaspeti`} name="oaspeti">{guestOptions.map((g) => <option key={g}>{g}</option>)}</select>
      </div>

      <output ref={tallyRef} className="tally field--wide" aria-live="polite">
        <span className="tally__nights">{valid ? `${nights} ${nights === 1 ? 'noapte' : 'nopți'} × ${lei(room.price)}` : 'Alegeți datele'}</span>
        <span className="tally__total">{valid ? lei(nights * room.price) : '—'}</span>
      </output>

      <div className="field field--wide">
        <label htmlFor={`${prefix}-nume`}>Nume și prenume</label>
        <input id={`${prefix}-nume`} type="text" name="nume" autoComplete="name" required />
      </div>
      <div className={aside ? 'field field--wide' : 'field'}>
        <label htmlFor={`${prefix}-telefon`}>Telefon</label>
        <input id={`${prefix}-telefon`} type="tel" name="telefon" autoComplete="tel" inputMode="tel" required />
      </div>
      <div className={aside ? 'field field--wide' : 'field'}>
        <label htmlFor={`${prefix}-email`}>Email</label>
        <input id={`${prefix}-email`} type="email" name="email" autoComplete="email" required />
      </div>
      {!aside && (
        <div className="field field--wide">
          <label htmlFor={`${prefix}-mesaj`}>Mesaj <span className="optional">(opțional)</span></label>
          <textarea id={`${prefix}-mesaj`} name="mesaj" rows="3" />
        </div>
      )}
      <button className={'button field--wide' + (aside ? '' : ' button--light')} type="submit" disabled={status === 'sending'}>
        {status === 'sending' ? 'Se trimite…' : aside ? 'Trimite cererea' : 'Trimite cererea de rezervare'}
      </button>
      {status === 'ok' && <p className="notice notice--ok field--wide" role="status">Am primit cererea. Vă contactăm cât mai curând pentru confirmare.</p>}
      {status === 'mail' && <p className="notice notice--ok field--wide" role="status">Am deschis emailul cu cererea deja scrisă. Apăsați „Trimite” în aplicația de email.</p>}
      {status === 'err' && <p className="notice notice--err field--wide" role="status">Cererea nu a putut fi trimisă. Încercați din nou sau sunați la recepție.</p>}
      {aside && <p className="room-book__note field--wide">Nu plătiți nimic online. Vă contactăm pentru confirmare.</p>}
    </form>
  );
}
