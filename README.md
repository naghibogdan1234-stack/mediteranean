# Mediterraneo · Club de Vacanță, Neptun-Olimp

Site de prezentare pentru Club de Vacanță Mediterraneo, în două variante:

- **Tema WordPress** (rădăcina acestui depozit): se copiază în `wp-content/themes/` și se activează.
- **Varianta React + Vite** (folderul [`react/`](react/)): site separat, fără WordPress, gata de urcat pe Netlify.

Lista completă cu ce era greșit în versiunea veche și ce s-a schimbat: **[GRESELI-SI-MODIFICARI.md](GRESELI-SI-MODIFICARI.md)**.

## Tema WordPress

```bash
npm install
npm run build   # compilează stilurile în build/tailwind.css
```

Datele de contact (telefon, WhatsApp, email pentru rezervări) se completează din **Aspect › Personalizează › Mediterraneo: contact**.

## Varianta React

```bash
cd react
npm install
cp .env.example .env
npm run dev
```

Detalii în [`react/README.md`](react/README.md).
