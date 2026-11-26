import { useEffect } from 'react';
import { Outlet, useLocation } from 'react-router-dom';
import Header from './Header.jsx';
import Footer from './Footer.jsx';
import { useRevealAll } from '../hooks.js';

export default function Layout() {
  const location = useLocation();
  const isHome = location.pathname === '/';
  useRevealAll(location.pathname);

  // Linkurile cu # (ex: /#rezerva) derulează la secțiune; o pagină nouă începe de sus.
  useEffect(() => {
    if (location.hash) {
      const el = document.getElementById(location.hash.slice(1));
      if (el) { requestAnimationFrame(() => el.scrollIntoView()); return; }
    }
    window.scrollTo(0, 0);
  }, [location.pathname, location.hash]);

  // Butonul plutitor „Rezervă” se ascunde când formularul e deja pe ecran.
  useEffect(() => {
    const area = document.getElementById('rezerva');
    if (!area || !('IntersectionObserver' in window)) return undefined;
    const io = new IntersectionObserver(([entry]) => {
      document.documentElement.classList.toggle('booking-visible', entry.isIntersecting);
    });
    io.observe(area);
    return () => { io.disconnect(); document.documentElement.classList.remove('booking-visible'); };
  }, [location.pathname]);

  return (
    <>
      <a className="skip" href="#continut">Sari la conținut</a>
      <Header over={isHome} />
      <Outlet />
      <Footer />
    </>
  );
}
