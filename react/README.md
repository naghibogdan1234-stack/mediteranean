# Mediterraneo: site în React

Același design ca tema WordPress, făcut ca site separat în **React + Vite**. Nu are nevoie de WordPress, de PHP sau de bază de date.

## Pornire

```bash
npm install
cp .env.example .env    # apoi completezi datele reale în .env
npm run dev             # site-ul pe http://localhost:5173
npm run build           # versiunea finală, în folderul dist/
```

## Ce completezi în `.env`

| Variabilă | Ce pui acolo |
|---|---|
| `VITE_PHONE` | Telefonul recepției, ex: `0741 234 567` |
| `VITE_WHATSAPP` | WhatsApp, doar cifre cu 40 în față, ex: `40741234567` |
| `VITE_EMAIL` | Emailul de rezervări |
| `VITE_FORMSPREE_ID` | Codul formularului de pe [formspree.io](https://formspree.io) (cont gratuit, 50 de mesaje pe lună). Cu el, rezervările ajung direct pe email. Dacă îl lași gol, butonul deschide aplicația de email a vizitatorului, cu cererea deja scrisă. |

Câmpurile goale nu apar pe site: nu va apărea niciodată un număr inventat.

## Urcare pe internet (Netlify)

1. `npm run build`
2. Pe [app.netlify.com/drop](https://app.netlify.com/drop) tragi folderul `dist/`. Fișierul `public/_redirects` e deja pus, așa că paginile camerelor (`/camere/...`) funcționează și la reîncărcare.
3. Pe Netlify, variabilele din `.env` se pun și în **Site settings › Environment variables**, dacă faci build acolo.

## Structura

```
src/
  data.js              toate textele, camerele, prețurile, serviciile, întrebările
  styles.css           tot designul (aceleași stiluri ca tema WordPress)
  hooks.js             animațiile de apariție, calculul datelor
  components/
    Header, Footer, Hero (numele cu pozele care se schimbă la derulare),
    Rooms (barele cu camerele), BookingForm (calculatorul și formularul),
    Services, Gallery (cu poza mărită), Faq, Contact, Layout
  pages/
    Home.jsx           prima pagină
    RoomPage.jsx       pagina fiecărei camere: /camere/camera-standard etc.
    NotFound.jsx       pagina 404
public/
  img/  fonts/         pozele (WebP) și fontul General Sans, găzduite local
```

**Prețurile și textele** se schimbă dintr-un singur loc: `src/data.js`.

## De verificat înainte de lansare

Lista e aceeași ca la tema WordPress (vezi `GRESELI-SI-MODIFICARI.md` din temă, secțiunea 4): prețurile, orele de check-in/check-out, regula pentru animale, pozele mari ale camerelor Standard și Deluxe (acum au doar 400 px) și pozele reale ale hotelului.
