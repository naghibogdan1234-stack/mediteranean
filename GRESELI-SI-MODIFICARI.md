# Mediterraneo: ce era greșit și ce s-a schimbat

Tema a fost refăcută (versiunea 2.0). Mai jos găsești, punct cu punct, fiecare problemă din versiunea veche: unde era, de ce era o problemă și cum e rezolvată acum. La final e lista cu ce trebuie completat înainte ca site-ul să intre live.

---

## 1. Greșeli care se văd pe site

| # | Unde era | Problema | Rezolvarea |
|---|---|---|---|
| 1 | `front-page.php`, prima secțiune | Titlul spunea **„Bine ați venit la Luna Residence!”** și textul **„Situat în inima Timișoarei”**. E textul altui hotel, iar Mediterraneo e la mare, în Neptun-Olimp. | Prima secțiune e acum numele **Mediterraneo**, cu fotografii care se schimbă la derulare și textul corect: vile mici, grădină de 12.400 m², plaja din Olimp la 700 m. |
| 2 | `single.php`, funcția `handleRoomBookingSubmit` | **Formularul de rezervare nu trimitea nimic.** Doar ascundea formularul și afișa „Solicitare trimisă cu succes!”. Clientul credea că a rezervat, dar hotelul nu primea nimic. | Formularul trimite acum un **email real** către hotel, prin WordPress (`mtr_handle_booking` în `functions.php`). Emailul conține camera, datele, nopțile, totalul, numele, telefonul și emailul clientului. Are protecție anti-spam (nonce și câmp-capcană pentru roboți) și validează datele. Același formular apare pe prima pagină și pe pagina fiecărei camere. |
| 3 | `front-page.php`, cardul „Rezervă o cameră” | Promitea **„Verifică în timp real disponibilitatea camerelor”**, dar avea doar un buton care ducea la #camere. Mai era și un `</form>` închis fără să fi fost deschis. | Cardul fals a fost scos. Secțiunea **Tarife** are acum calculatorul: alegi camera și datele și vezi pe loc numărul de nopți și totalul, apoi trimiți cererea. |
| 4 | `header.php`, meniul | Linkurile **Tarife, Oferte, Servicii, Galerie Foto, Contact** duceau la secțiuni care **nu existau** pe pagină. Butonul „Oferte · Vară 2026” ducea la o ofertă inexistentă. | Toate secțiunile există acum: Camere, Tarife (cu rezervare), Servicii, Galerie, Întrebări, Contact. „Oferte” a fost scos din meniu, pentru că nu există o ofertă reală. |
| 5 | `single.php` | **Telefonul era fals** (`0745000000`), la fel și WhatsApp (`40745000000`). | Telefonul, WhatsApp-ul și emailul se completează acum din **Aspect › Personalizează › Mediterraneo: contact**. Cât timp un câmp e gol, butonul lui nu apare, așa că pe site nu mai poate apărea un număr inventat. |
| 6 | `assets/img/hero-bg.jpg` | Poza mare de fundal era o **piscină tropicală cu palmieri și ocean**, nu Neptun. Un client care ajunge la hotel ar fi simțit că a fost păcălit. | Ștearsă. Acum sunt folosite fotografii reale cu plaja și faleza din Olimp și cu marea seara (licență liberă, cu autorii trecuți pe site). |
| 7 | `assets/img/statie_incarcare.png` | Stația de încărcare era un **desen animat**, care arăta neprofesionist lângă pozele reale. | Desenul a fost scos. Stația e menționată în text (Servicii și Întrebări). |
| 8 | `single.php`, galeria camerei | Fiecare cameră afișa **aceleași 4 poze**, inclusiv poza tropicală și desenul cu mașina. | Galeria ia automat **fotografiile încărcate în articolul camerei** din WordPress. Până le încarci, arată poza camerei și fotografii cu plaja, fiecare cu legendă. |
| 9 | `front-page.php`, cardurile camerelor | Butoanele „Rezervă →” duceau la `#rezerva`, **nu la pagina camerei**. | Fiecare cameră are „Rezervă camera” (care alege camera direct în formular) și „Toate detaliile” (care duce la pagina ei). Pagina camerei e găsită automat după titlul articolului. |
| 10 | `single.php`, „Alte opțiuni de cazare” | Afișa orice articole din blog, iar dacă nu aveau preț, scria **420 lei la toate**. | Arată celelalte două camere, fiecare cu prețul, suprafața și numărul de oaspeți ale ei. |
| 11 | `single.php` | **Emoji** folosite ca iconițe (🍳 🏊 🧖 ⚡ 🕒 👶 🚭). Se văd diferit pe fiecare telefon și par neprofesioniste. | Scoase. Informația e scrisă în text, în liste curate. |
| 12 | `footer.php` | Greșeală: **„Site dezolvat de BPE”**. Footerul era aproape gol: fără adresă, fără contact și fără linkurile cerute de lege. | Corectat în **„Site dezvoltat de BPE Studio”**. Footerul are acum adresa, harta, meniul, datele de rezervare, **Politica de confidențialitate, ANPC (SAL) și platforma UE de soluționare a litigiilor**, plus o notă despre fotografiile cu licență liberă. |
| 13 | Tot site-ul | Texte fără diacritice („Informatii utile”, „Rezervari”, „camera pe gustul tau”) și informații contradictorii: check-in la 15:00 pe site, dar la 17:00 pe Booking; „Hotelul” într-un loc, „Clubul” în altul. | Textele au fost rescrise cu diacritice. Orele de check-in/check-out și regula despre animale sunt luate de pe Booking (**de confirmat cu hotelul**, vezi mai jos). |
| 14 | `header.php`, meniul pe telefon | Meniul **nu se închidea** după ce apăsai un link și rămânea peste pagină. | Se închide la click pe link și la tasta Esc. Pe telefon apare și un buton „Rezervă” fix în colț. |

## 2. Greșeli tehnice (nu se văd, dar contează)

| # | Unde era | Problema | Rezolvarea |
|---|---|---|---|
| 15 | `functions.php` | Lipsea `add_theme_support('title-tag')`, așa că **paginile nu aveau `<title>`**: tab-ul din browser și Google nu afișau un titlu. Lipseau și descrierea pentru Google și favicon-ul. | Adăugate: `title-tag`, meta description pe prima pagină și favicon (litera M din logo). Favicon-ul poate fi schimbat din Personalizează › Identitatea site-ului. |
| 16 | `index.php` | Conținea doar `get_header();`. **Orice altă pagină** (Politica de confidențialitate, pagina 404, căutarea) **era albă**. | `index.php` și `page.php` afișează acum conținutul paginii sau un mesaj „Pagina nu există”. |
| 17 | Depozitul Git | **`node_modules` era urcat pe GitHub** (mii de fișiere inutile). Lipsea `.gitignore`. | Adăugat `.gitignore`. Pentru a scoate `node_modules` din Git: `git rm -r --cached node_modules` și apoi un commit. |
| 18 | `assets/img` | Pozele erau PNG (`camera_family.png` avea **2 MB**) și nu aveau încărcare întârziată, deci site-ul se încărca greu pe telefon. | Toate pozele sunt acum **WebP** (de 5–10 ori mai mici), cu `width`/`height` (pagina nu mai „sare”) și `loading="lazy"`. |
| 19 | `functions.php` | Fonturile erau încărcate de pe **Google Fonts**, adică pe serverele Google. Asta înseamnă cereri externe și o problemă de GDPR în UE. | Fontul (General Sans) e **găzduit în temă** (`assets/fonts`), fără cereri externe. |
| 20 | `front-page.php` | Structură HTML greșită: `<main>` cuprindea doar prima secțiune, iar restul paginii era în afara lui. | Un singur `<main id="continut">` cuprinde tot conținutul. Are titluri în ordine (h1 → h2 → h3), etichete la toate câmpurile din formular și link „Sari la conținut”, pentru accesibilitate. |
| 21 | `front-page.php` / `single.php` | Datele camerelor (preț, suprafață etc.) erau scrise de două ori, separat, în două fișiere. | O singură sursă: funcția `mtr_rooms()` din `functions.php`. Schimbi prețul într-un loc și se schimbă peste tot. |
| 22 | `single.php` | `onclick` scris direct în HTML și scripturi lipite la finalul paginii. | Tot JavaScript-ul e în `assets/js/site.js`, încărcat cu `defer`. |
| 23 | `single.php` | `get_parent_theme_file_uri` într-un loc și `get_theme_file_uri` în altul. | Peste tot e folosit `get_theme_file_uri`. |

## 3. Ce e nou (design „premium”)

- **Design nou**, cu o singură familie de litere, trei culori (os, ciocolată, verde) și colțuri drepte. Fără gradiente, umbre sau emoji.
- **Prima secțiune:** numele MEDITERRANEO rămâne fix, iar dedesubt se schimbă 4 fotografii la derulare (plaja, camera, faleza, marea seara). Fundalul își schimbă culoarea după fiecare poză.
- **Camere:** cuvântul mare „CAMERE” și câte o bară pentru fiecare cameră, care se deschide cu detaliile. Poza din dreapta se schimbă după camera deschisă.
- **Tarife:** „De la 420 lei pe noapte” și calculatorul de sejur cu formularul de rezervare.
- **Servicii:** pe trei coloane (În vilă / În grădină / La recepție). Când treci cu mouse-ul peste un serviciu, apare descrierea lui.
- **Galerie:** un rând care se poate trage în lateral. Apeși pe o poză și o vezi mare, cu legendă.
- **Întrebări frecvente:** toate deschise, cu răspunsul alături.
- **Contact:** adresa scrisă mare, cu link spre hartă.
- **Animații discrete:** secțiunile apar la derulare, pozele se deschid de jos în sus, butoanele reacționează la apăsare. Dacă vizitatorul a cerut în sistem mișcare redusă, animațiile sunt oprite.

---

## 4. ⚠️ De completat înainte de lansare

1. **Datele de contact:** în **Aspect › Personalizează › Mediterraneo: contact** completezi telefonul, WhatsApp-ul (doar cifre, cu 40 în față) și **emailul unde vin rezervările**. Dacă emailul rămâne gol, cererile ajung la emailul administratorului WordPress.
2. **Trimiterea emailurilor:** pe multe găzduiri, emailurile trimise de WordPress ajung în spam sau nu pleacă deloc. Instalează pluginul **WP Mail SMTP** și leagă-l de contul de email al hotelului. Apoi trimite o rezervare de test.
3. **Poze mai mari:** `camera-standard.webp` și `apartament-deluxe.webp` au doar **400 px lățime** (așa erau originalele) și pe ecrane mari se văd ușor neclare. Cere de la hotel pozele originale (minim 1600 px) și înlocuiește fișierele, păstrând același nume.
4. **Poze reale ale hotelului** (piscina, grădina, vilele, micul dejun). Acum, pentru plajă, faleză și mare sunt folosite fotografii cu licență liberă. Cele mai bune ar fi pozele hotelului.
5. **Confirmă cu hotelul:** prețurile (420 / 680 / 590 lei sunt cele din codul vechi), suprafețele camerelor, ora de check-in (17:00) și check-out (12:00), regula pentru animale (pe Booking scrie că nu sunt acceptate), dacă biliardul și darts-ul există și dacă stația de încărcare e gratuită.
6. **Articolele camerelor:** fiecare cameră e un articol WordPress cu titlul ei exact: „Camera Standard”, „Apartament Deluxe”, „Camera Family”. Poza reprezentativă a articolului devine poza mare a camerei. Pozele încărcate în articol apar în galerie. Prețul se poate schimba pe articol prin câmpul personalizat `price`.
7. **Politica de confidențialitate:** creează pagina în **Setări › Confidențialitate**. Linkul apare automat în footer.

## 5. Cum compilezi stilurile

```bash
npm install
npm run build     # o dată, înainte de urcare
npm run dev       # în timp ce lucrezi
```

Stilurile se scriu în `assets/css/mediterraneo.css`. Rezultatul ajunge în `build/tailwind.css`, fișierul încărcat de temă. Tailwind e păstrat, deci poți folosi în continuare clase Tailwind în PHP dacă vrei.

## 6. Fotografii cu licență liberă (autorii sunt trecuți și pe site, în galerie)

- Plaja din Olimp: „Olimp Romania”, Wikimedia Commons, CC BY-SA 4.0
- Faleza din Olimp: „Olimp Marea Neagra”, Wikimedia Commons, CC BY-SA 4.0
- Marea seara: „Dusk over the sea in Olimp”, Alex Panoiu, CC BY 2.0
- Plaja Neptun seara: „Plaja Neptun”, Panoramio / Wikimedia Commons, CC BY 3.0
- Carte poștală veche: „Neptun. Plaja”, CIMEC / Europeana, CC BY-SA 4.0
