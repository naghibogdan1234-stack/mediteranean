// Toate textele și datele site-ului, într-un singur loc.

// Datele de contact se pun în fișierul .env (vezi .env.example). Cât timp sunt goale, butoanele lor nu apar.
export const contact = {
  phone: import.meta.env.VITE_PHONE || '',
  whatsapp: (import.meta.env.VITE_WHATSAPP || '').replace(/\D/g, ''),
  email: import.meta.env.VITE_EMAIL || '',
  formspree: import.meta.env.VITE_FORMSPREE_ID || '',
  address: 'Aleea Trandafirilor 41 B-C',
  city: 'Neptun-Olimp, Constanța 905500',
};

export const mapsUrl =
  'https://www.google.com/maps/search/?api=1&query=' +
  encodeURIComponent(`Club de Vacanta Mediterraneo, ${contact.address}, Neptun`);

export const phoneHref = contact.phone ? 'tel:' + contact.phone.replace(/[^0-9+]/g, '') : '';

const img = (file) => `/img/${file}`;

export const rooms = [
  {
    key: 'standard',
    slug: 'camera-standard',
    name: 'Camera Standard',
    price: 420,
    surface: '32 m²',
    guests: '2 adulți',
    max: 2,
    bed: 'Pat king size 180 × 200 cm',
    view: 'Spre grădină',
    image: img('camera-standard.webp'),
    w: 400,
    h: 267,
    summary: 'Camera de bază a vilei: un pat mare, balcon și liniștea grădinii dimineața.',
  },
  {
    key: 'deluxe',
    slug: 'apartament-deluxe',
    name: 'Apartament Deluxe',
    price: 680,
    surface: '58 m²',
    guests: '2–4 oaspeți',
    max: 4,
    bed: 'Pat king size și canapea extensibilă',
    view: 'Spre piscină',
    image: img('apartament-deluxe.webp'),
    w: 400,
    h: 267,
    summary: 'Living separat de dormitor și terasă proprie, pentru sejururi mai lungi.',
  },
  {
    key: 'family',
    slug: 'camera-family',
    name: 'Camera Family',
    price: 590,
    surface: '46 m²',
    guests: '4 oaspeți',
    max: 4,
    bed: 'Un pat king size și două paturi single',
    view: 'Spre grădină',
    image: img('camera-family.webp'),
    w: 1444,
    h: 964,
    summary: 'Loc pentru doi adulți și doi copii, într-o vilă așezată departe de alee.',
  },
];

export const place = {
  plaja: { src: img('plaja-olimp.webp'), w: 1920, h: 1440, alt: 'Plaja din Olimp văzută de pe faleză, printre pini și flori', credit: 'Olimp Romania — Wikimedia Commons, CC BY-SA 4.0' },
  alee: { src: img('aleea-spre-mare.webp'), w: 1920, h: 1440, alt: 'Aleea de pe faleza din Olimp care coboară spre mare', credit: 'Olimp Marea Neagra — Wikimedia Commons, CC BY-SA 4.0' },
  apus: { src: img('apus-olimp.webp'), w: 1920, h: 1280, alt: 'Marea Neagră la Olimp, seara, cu cer roz', credit: 'Dusk over the sea in Olimp — Alex Panoiu, CC BY 2.0' },
  seara: { src: img('plaja-neptun-seara.webp'), w: 1600, h: 1066, alt: 'Umbrele de stuf pe plaja din Neptun, la căderea serii', credit: 'Plaja Neptun — Panoramio, Wikimedia Commons, CC BY 3.0' },
  postala: { src: img('neptun-carte-postala.webp'), w: 1600, h: 1110, alt: 'Carte poștală veche cu plaja din Neptun', credit: 'Neptun. Plaja — carte poștală, CIMEC / Europeana, CC BY-SA 4.0' },
};

export const heroFrames = [
  { src: img('hero-olimp.webp'), w: 900, h: 1350, ground: '#e5e1d8', label: 'Plaja din Olimp, la 700 m', alt: 'Plaja din Olimp văzută printre pini și flori' },
  { src: img('hero-camera.webp'), w: 640, h: 960, ground: '#d9c7bd', label: 'Camera Family', alt: 'Camera Family: pat dublu, colț de living și fereastră spre grădină' },
  { src: img('hero-alee.webp'), w: 900, h: 1350, ground: '#cfd3cf', label: 'Faleza din Olimp', alt: 'Aleea de pe faleza din Olimp, coborând spre mare' },
  { src: img('hero-apus.webp'), w: 900, h: 1350, ground: '#d6dbdc', label: 'Seara, la mare', alt: 'Marea Neagră la Olimp, seara' },
];

const roomBy = (key) => rooms.find((r) => r.key === key);

export const gallery = [
  { src: roomBy('family').image, w: 1444, h: 964, alt: 'Camera Family', caption: 'Camera Family, Mediterraneo' },
  { ...place.plaja, caption: `Plaja din Olimp, la 700 m. Foto: ${place.plaja.credit}` },
  { src: roomBy('standard').image, w: 400, h: 267, alt: 'Camera Standard', caption: 'Camera Standard, Mediterraneo' },
  { ...place.apus, caption: `Seara la Olimp. Foto: ${place.apus.credit}` },
  { src: roomBy('deluxe').image, w: 400, h: 267, alt: 'Apartament Deluxe, livingul', caption: 'Apartament Deluxe, livingul' },
  { ...place.seara, caption: `Plaja din Neptun, seara. Foto: ${place.seara.credit}` },
  { ...place.alee, caption: `Faleza din Olimp. Foto: ${place.alee.credit}` },
  { ...place.postala, caption: `Neptun pe o carte poștală veche. ${place.postala.credit}` },
];

export const services = [
  {
    group: 'În vilă',
    sum: 'Fiecare vilă are încălzirea și climatizarea ei, deci camera e caldă și în octombrie.',
    items: [
      ['Climatizare și încălzire proprii', 'Reglate separat în fiecare vilă, nu de la o centrală comună.'],
      ['Balcon sau terasă', 'Mobilate, cu vedere spre grădină sau spre piscină.'],
      ['Wi-Fi gratuit', 'În camere, în grădină și la piscină.'],
      ['Smart TV', 'Cu canale prin cablu.'],
      ['Minibar și seif', 'În fiecare cameră.'],
      ['Baie cu duș walk-in', 'Cu halate, papuci și cosmetice.'],
      ['Pătuț pentru bebeluși', 'La cerere, fără cost.'],
    ],
  },
  {
    group: 'În grădină',
    sum: 'Piscina, jacuzzi și sauna sunt incluse în tarif pentru toți oaspeții.',
    items: [
      ['Piscină exterioară', 'Deschisă în sezonul cald, cu șezlonguri și umbrele.'],
      ['Jacuzzi', 'Inclus în tarif.'],
      ['Saună', 'Inclusă în tarif.'],
      ['Lounge și bar', 'Pentru o băutură după plajă.'],
      ['Biliard și darts', 'Pentru serile cu vânt.'],
      ['12.400 m² de verdeață', 'Alei, gazon și umbră între vile.'],
    ],
  },
  {
    group: 'La recepție',
    sum: 'Recepția e deschisă non-stop, iar parcarea și încărcarea mașinii sunt gratuite.',
    items: [
      ['Recepție 24/24', 'Sosiți la orice oră; anunțați-ne doar ora aproximativă.'],
      ['Mic dejun bufet', 'Servit zilnic în salonul de mic dejun.'],
      ['Parcare privată gratuită', 'Pe proprietate, lângă vile.'],
      ['Încărcare pentru mașini electrice', 'Gratuită pentru oaspeți.'],
    ],
  },
];

export const faq = [
  ['Cât de departe e plaja?', 'Plaja din Olimp e la aproximativ 700 de metri, cam zece minute pe jos pe aleile stațiunii.'],
  ['La ce oră pot face check-in?', 'Check-in-ul începe la ora 17:00, iar check-out-ul e până la 12:00. Recepția e deschisă non-stop, deci puteți sosi și noaptea târziu.'],
  ['Micul dejun e inclus în tarif?', 'Da. Tarifele de pe site includ micul dejun bufet, piscina, jacuzzi, sauna și parcarea.'],
  ['Pot veni cu animalul de companie?', 'Nu, din păcate animalele de companie nu sunt acceptate.'],
  ['Pot încărca mașina electrică?', 'Da, avem stație de încărcare pe proprietate, gratuită pentru oaspeți.'],
  ['Cum se confirmă rezervarea?', 'Trimiteți cererea din formular sau sunați la recepție. Vă contactăm pentru confirmare; nu plătiți nimic online.'],
];

export const amenities = {
  Somn: ['Saltea ortopedică', 'Lenjerie din bumbac', 'Draperii opace', 'Izolație fonică'],
  Baie: ['Duș walk-in', 'Halate și papuci', 'Cosmetice', 'Uscător de păr'],
  'În cameră': ['Climatizare și încălzire', 'Smart TV', 'Wi-Fi gratuit', 'Minibar și seif', 'Fierbător, ceai și cafea'],
};

export const nav = [
  ['Camere', '/#camere'],
  ['Tarife', '/#tarife'],
  ['Servicii', '/#servicii'],
  ['Galerie', '/#galerie'],
  ['Contact', '/#contact'],
];
