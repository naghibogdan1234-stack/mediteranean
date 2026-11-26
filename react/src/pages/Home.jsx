import { useState } from 'react';
import Hero from '../components/Hero.jsx';
import Rooms from '../components/Rooms.jsx';
import BookingForm from '../components/BookingForm.jsx';
import Services from '../components/Services.jsx';
import Gallery from '../components/Gallery.jsx';
import Faq from '../components/Faq.jsx';
import Contact from '../components/Contact.jsx';
import { gallery, place, rooms } from '../data.js';

export default function Home() {
  const [roomKey, setRoomKey] = useState(rooms[0].key);
  const cheapest = Math.min(...rooms.map((r) => r.price));

  return (
    <main id="continut">
      <Hero />

      <section className="intro" id="despre" aria-labelledby="despre-titlu">
        <div className="intro__text wrap">
          <h2 id="despre-titlu" className="display-2" data-reveal>Vile mici într-o<br />grădină mare</h2>
          <div className="intro__captions" data-reveal style={{ '--i': 1 }}>
            <p>Cel mult cinci camere într-o vilă, fiecare cu climatizare și încălzire proprii, așa că sunteți primiți și în afara sezonului.</p>
            <p>12.400&nbsp;m² de verdeață, recepție non-stop și zece minute de mers pe jos până la plaja din Olimp.</p>
          </div>
        </div>
        <div className="shutter-wrap" data-reveal>
          <figure className="panorama shutter">
            <img className="drift" src={place.alee.src} width="1920" height="1440" alt={place.alee.alt} loading="lazy" decoding="async" />
          </figure>
          <p className="panorama__caption wrap">Faleza din Olimp, la capătul drumului spre plajă.</p>
        </div>
      </section>

      <Rooms onPick={setRoomKey} />

      <section className="pricing" id="tarife" aria-labelledby="tarife-titlu">
        <div className="wrap">
          <h2 id="tarife-titlu" className="pricing__line" data-reveal>
            De la <span className="price-block">{cheapest}&nbsp;lei</span><br /> pe noapte
          </h2>
          <div className="booking" id="rezerva">
            <div className="booking__intro" data-reveal style={{ '--i': 1 }}>
              <p className="lead">Cu micul dejun inclus. Alegeți camera și datele și vedeți pe loc cât costă sejurul.</p>
              <p>Tariful include și piscina, jacuzzi, sauna și parcarea. Nu plătiți nimic online: vă contactăm noi pentru confirmare.</p>
            </div>
            <BookingForm roomKey={roomKey} onRoomChange={setRoomKey} />
          </div>
        </div>
      </section>

      <Services />
      <Gallery id="galerie" title="Galerie" count={`${gallery.length} fotografii`} photos={gallery} />
      <Faq />
      <Contact />
    </main>
  );
}
