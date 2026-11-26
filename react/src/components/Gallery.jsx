import { useRef, useState } from 'react';

/** Rând de rame mici care se trage în lateral; o poză apăsată se deschide mare. */
export default function Gallery({ id, title, count, photos, hint = true, className = '' }) {
  const row = useRef(null);
  const dialog = useRef(null);
  const drag = useRef({ down: false, moved: false, x: 0, left: 0 });
  const [open, setOpen] = useState(null);
  const [dragging, setDragging] = useState(false);

  const onDown = (e) => {
    if (e.pointerType !== 'mouse') return;
    drag.current = { down: true, moved: false, x: e.clientX, left: row.current.scrollLeft };
  };
  const onMove = (e) => {
    const d = drag.current;
    if (!d.down) return;
    const dx = e.clientX - d.x;
    if (Math.abs(dx) > 4) { d.moved = true; setDragging(true); }
    row.current.scrollLeft = d.left - dx;
  };
  const onUp = () => { drag.current.down = false; setDragging(false); };

  const show = (photo) => {
    if (drag.current.moved) { drag.current.moved = false; return; }
    setOpen(photo);
    dialog.current?.showModal?.();
  };

  return (
    <section className={'gallery ' + className} id={id} aria-labelledby={`${id}-titlu`}>
      <h2 id={`${id}-titlu`} className="gallery__title wrap">{title} <span className="soft">{count}</span></h2>
      <ul
        ref={row}
        className={'gallery__row' + (dragging ? ' is-dragging' : '')}
        onPointerDown={onDown}
        onPointerMove={onMove}
        onPointerUp={onUp}
        onPointerLeave={onUp}
      >
        {photos.map((p, i) => (
          <li className="gallery__item" key={p.src + i} data-reveal style={{ '--i': Math.min(i, 6) }}>
            <button type="button" className="gallery__frame" aria-label={`Mărește: ${p.alt}`} onClick={() => show(p)}>
              <img src={p.src} width={p.w} height={p.h} alt={p.alt} loading="lazy" decoding="async" draggable="false" />
            </button>
          </li>
        ))}
      </ul>
      {hint && <p className="gallery__hint wrap soft">Trageți rândul în lateral; apăsați o fotografie ca s-o vedeți mare.</p>}

      <dialog ref={dialog} className="lightbox" aria-label="Fotografie mărită" onClick={(e) => e.target === dialog.current && dialog.current.close()} onClose={() => setOpen(null)}>
        {open && (
          <figure>
            <img src={open.src} alt={open.alt} />
            <figcaption>{open.caption}</figcaption>
          </figure>
        )}
        <button type="button" className="lightbox__close button button--small" onClick={() => dialog.current.close()}>Închide</button>
      </dialog>
    </section>
  );
}
