import { Link } from 'react-router-dom';

export default function NotFound() {
  return (
    <main id="continut" className="page wrap">
      <h1 className="display-2">Pagina nu există</h1>
      <p className="lead">Linkul e greșit sau pagina a fost mutată.</p>
      <p><Link className="button" to="/">Înapoi la prima pagină</Link></p>
    </main>
  );
}
