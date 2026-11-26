import { useEffect, useState } from 'react';
import { Link, useLocation } from 'react-router-dom';
import { nav } from '../data.js';

export default function Header({ over }) {
  const [open, setOpen] = useState(false);
  const location = useLocation();
  const bookHref = location.pathname.startsWith('/camere/') ? '#rezerva' : '/#rezerva';

  useEffect(() => {
    document.documentElement.classList.toggle('menu-open', open);
    const onKey = (e) => e.key === 'Escape' && setOpen(false);
    document.addEventListener('keydown', onKey);
    return () => document.removeEventListener('keydown', onKey);
  }, [open]);

  useEffect(() => setOpen(false), [location]);

  return (
    <>
      <header className={'site-head' + (over ? ' site-head--over' : '')}>
        <Link className="site-head__logo" to="/" aria-label="Mediterraneo, prima pagină">
          <img src="/img/logo.webp" width="638" height="185" alt="Mediterraneo, Club de Vacanță" />
        </Link>
        <nav className="site-nav" id="meniu" aria-label="Meniu principal">
          <ul>
            {nav.map(([label, href]) => (
              <li key={href}><Link className="link" to={href}>{label}</Link></li>
            ))}
          </ul>
          <a className="button button--small" href={bookHref} onClick={() => setOpen(false)}>Rezervă</a>
        </nav>
        <button className="menu-toggle" type="button" aria-expanded={open} aria-controls="meniu" onClick={() => setOpen((v) => !v)}>
          <span className="menu-toggle__open">Meniu</span><span className="menu-toggle__close">Închide</span>
        </button>
      </header>
      <a className="book-float button" href={bookHref}>Rezervă</a>
    </>
  );
}
