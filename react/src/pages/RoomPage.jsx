import { Link, useParams } from 'react-router-dom';
import BookingForm from '../components/BookingForm.jsx';
import Gallery from '../components/Gallery.jsx';
import { amenities, contact, phoneHref, place, rooms } from '../data.js';
import NotFound from './NotFound.jsx';

export default function RoomPage() {
  const { slug } = useParams();
  const room = rooms.find((r) => r.slug === slug);
  if (!room) return <NotFound />;

  const [num, ...rest] = room.guests.split(' ');
  const photos = [
    { src: room.image, w: room.w, h: room.h, alt: room.name, caption: `${room.name}, Mediterraneo` },
    ...['plaja', 'apus', 'alee', 'seara'].map((k) => ({ ...place[k], caption: `${place[k].alt}. Foto: ${place[k].credit}` })),
  ];

  return (
    <main id="continut" className="room" key={room.key}>
      <section className="room-head wrap">
        <div className="room-head__text">
          <h1 className="display-2" data-rise style={{ '--i': 0 }}>{room.name}</h1>
          <p className="lead" data-rise style={{ '--i': 1 }}>{room.summary}</p>
          <ul className="facts" data-rise style={{ '--i': 2 }}>
            <li><strong>{room.price} lei</strong> pe noapte</li>
            <li><strong>{room.surface}</strong> suprafață</li>
            <li><strong>{num}</strong> {rest.join(' ') || 'oaspeți'}</li>
          </ul>
          <p><Link className="link link--strong" to="/#camere">Înapoi la toate camerele</Link></p>
        </div>
        <div className="room-head__photo shutter-wrap" data-reveal>
          <figure className="shutter">
            <img src={room.image} width={room.w} height={room.h} alt={room.name} fetchPriority="high" />
          </figure>
        </div>
      </section>

      <section className="room-body wrap">
        <div className="room-body__main">
          <h2 className="heading" data-reveal>Despre cameră</h2>
          <div className="prose" data-reveal style={{ '--i': 1 }}>
            <p>{room.name} se află într-una dintre vilele clubului, fiecare cu cel mult cinci spații de cazare, așa că dimineața auziți grădina, nu holul unui hotel.</p>
            <p>{room.bed}, saltea ortopedică și lenjerie din bumbac. Ferestrele mari dau {room.view.toLowerCase()}, iar balconul e mobilat pentru cafeaua de dimineață.</p>
            <p>Baia are duș walk-in, halate, papuci și cosmetice. Vila are climatizare și încălzire proprii, deci camera e confortabilă și în afara sezonului.</p>
          </div>
          <dl className="specs specs--room" data-reveal style={{ '--i': 2 }}>
            <div><dt>Pat</dt><dd>{room.bed}</dd></div>
            <div><dt>Vedere</dt><dd>{room.view}</dd></div>
            <div><dt>Check-in</dt><dd>de la 17:00</dd></div>
            <div><dt>Check-out</dt><dd>până la 12:00</dd></div>
            <div><dt>Copii</dt><dd>pătuț pentru bebeluși la cerere</dd></div>
            <div><dt>Animale</dt><dd>nu sunt acceptate</dd></div>
            <div><dt>Fumat</dt><dd>doar pe balcon sau terasă</dd></div>
          </dl>

          <h2 className="heading heading--space" data-reveal>Ce include camera</h2>
          <div className="services__cols services__cols--room">
            {Object.entries(amenities).map(([group, items], i) => (
              <div className="services__col" key={group} data-reveal style={{ '--i': i }}>
                <h3>{group}</h3>
                <ul>{items.map((it) => <li key={it}>{it}</li>)}</ul>
              </div>
            ))}
          </div>
        </div>

        <aside className="room-book" id="rezerva" aria-labelledby="rezerva-titlu">
          <h2 id="rezerva-titlu" className="room-book__title">Rezervă {room.name}</h2>
          <p className="room-book__price"><span>{room.price} lei</span> pe noapte, cu micul dejun inclus</p>
          <BookingForm roomKey={room.key} fixedRoom aside />
          {(phoneHref || contact.whatsapp) && (
            <p className="room-book__direct">
              {phoneHref && <a className="link link--strong" href={phoneHref}>Sunați la recepție</a>}
              {contact.whatsapp && <a className="link link--strong" href={`https://wa.me/${contact.whatsapp}?text=${encodeURIComponent(`Bună ziua, aș dori o rezervare pentru ${room.name}.`)}`} target="_blank" rel="noopener">WhatsApp</a>}
            </p>
          )}
        </aside>
      </section>

      <Gallery id="galerie-camera" title="Fotografii" count={photos.length} photos={photos} hint={false} className="gallery--room" />

      <section className="others wrap" aria-labelledby="alte-titlu">
        <h2 id="alte-titlu" className="heading" data-reveal>Celelalte camere</h2>
        <ul className="others__list">
          {rooms.filter((r) => r.key !== room.key).map((r) => (
            <li key={r.key} data-reveal>
              <Link className="others__item" to={`/camere/${r.slug}`}>
                <img src={r.image} width={r.w} height={r.h} alt="" loading="lazy" decoding="async" />
                <span className="others__name">{r.name}</span>
                <span className="others__meta">{r.surface} · {r.guests} · de la {r.price} lei</span>
              </Link>
            </li>
          ))}
        </ul>
      </section>
    </main>
  );
}
