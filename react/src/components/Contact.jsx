import { contact, mapsUrl, phoneHref } from '../data.js';

export default function Contact() {
  return (
    <section className="contact" id="contact" aria-labelledby="contact-titlu">
      <div className="contact__inner wrap">
        <h2 id="contact-titlu" className="contact__intro" data-reveal>Scrieți-ne datele și câți sunteți. Vă răspundem cu disponibilitatea.</h2>
        <a className="contact__address" href={mapsUrl} target="_blank" rel="noopener" data-reveal style={{ '--i': 1 }}>{contact.address}</a>
        <div className="contact__foot">
          <p>
            {phoneHref && <><a className="link link--strong" href={phoneHref}>{contact.phone}</a><br /></>}
            {contact.city}
          </p>
          <p className="contact__links">
            {contact.email && <a className="link" href={`mailto:${contact.email}`}>{contact.email}</a>}
            {contact.whatsapp && <a className="link" href={`https://wa.me/${contact.whatsapp}?text=${encodeURIComponent('Bună ziua, aș dori o rezervare la Mediterraneo.')}`} target="_blank" rel="noopener">WhatsApp</a>}
            <a className="link" href={mapsUrl} target="_blank" rel="noopener">Deschide harta</a>
          </p>
        </div>
      </div>
    </section>
  );
}
