import { Link } from 'react-router-dom';
import { contact, mapsUrl, nav, phoneHref } from '../data.js';

export default function Footer() {
  return (
    <footer className="site-foot">
      <div className="site-foot__cols wrap">
        <div>
          <p className="ink">Adresa</p>
          <p>{contact.address}<br />{contact.city}</p>
          <p><a className="link" href={mapsUrl} target="_blank" rel="noopener">Deschide harta</a></p>
        </div>
        <div>
          <p className="ink">Pe site</p>
          <ul>{nav.map(([label, href]) => <li key={href}><Link className="link" to={href}>{label}</Link></li>)}</ul>
        </div>
        <div>
          <p className="ink">Rezervări</p>
          <ul>
            {phoneHref && <li><a className="link" href={phoneHref}>{contact.phone}</a></li>}
            {contact.email && <li><a className="link" href={`mailto:${contact.email}`}>{contact.email}</a></li>}
            <li><Link className="link" to="/#rezerva">Formular de rezervare</Link></li>
            <li>Recepție deschisă 24/24</li>
          </ul>
        </div>
        <div>
          <p className="ink">Informații legale</p>
          <ul>
            <li><a className="link" href="https://anpc.ro/ce-este-sal/" target="_blank" rel="noopener">ANPC – Soluționarea alternativă a litigiilor</a></li>
            <li><a className="link" href="https://consumer-redress.ec.europa.eu/" target="_blank" rel="noopener">Soluționarea online a litigiilor (UE)</a></li>
          </ul>
        </div>
      </div>

      <p className="site-foot__word" aria-hidden="true">
        <svg viewBox="0 0 1000 128" preserveAspectRatio="xMidYMax meet" role="presentation">
          <text x="0" y="118" textLength="1000" lengthAdjust="spacingAndGlyphs">MEDITERRANEO</text>
        </svg>
      </p>

      <div className="site-foot__legal wrap">
        <p>© {new Date().getFullYear()} Club de Vacanță Mediterraneo. Toate drepturile rezervate.</p>
        <p>Fotografiile cu plaja și faleza nu sunt ale hotelului, ci imagini cu licență liberă, cu autorii trecuți în galerie.</p>
        <p>Site dezvoltat de <a className="link" href="https://bpestudio.netlify.app/" target="_blank" rel="noopener">BPE Studio</a></p>
      </div>
    </footer>
  );
}
