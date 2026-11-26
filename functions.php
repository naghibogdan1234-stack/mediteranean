<?php
/**
 * Mediterraneo — funcțiile temei.
 *
 * Datele de contact (telefon, WhatsApp, email) se completează din
 * Aspect › Personalizează › Mediterraneo: contact. Nu sunt scrise în cod.
 */

if (!defined('ABSPATH')) {
    exit;
}

define('MTR_VERSION', '2.0.0');

/* -------------------------------------------------------------------------
 * Suport temă
 * ---------------------------------------------------------------------- */
function mtr_setup() {
    add_theme_support('title-tag');          // <title> corect pe fiecare pagină
    add_theme_support('post-thumbnails');    // imagine reprezentativă pentru camere
    add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script']);
    add_theme_support('custom-logo');
}
add_action('after_setup_theme', 'mtr_setup');

/* -------------------------------------------------------------------------
 * Stiluri și scripturi
 * ---------------------------------------------------------------------- */
function mtr_assets() {
    $css = get_theme_file_path('build/tailwind.css');
    $js  = get_theme_file_path('assets/js/site.js');

    wp_enqueue_style('mtr-style', get_theme_file_uri('build/tailwind.css'), [], file_exists($css) ? filemtime($css) : MTR_VERSION);
    wp_enqueue_script('mtr-site', get_theme_file_uri('assets/js/site.js'), [], file_exists($js) ? filemtime($js) : MTR_VERSION, ['in_footer' => true, 'strategy' => 'defer']);
}
add_action('wp_enqueue_scripts', 'mtr_assets');

function mtr_head_extras() {
    // Ascunde animațiile de intrare doar când JavaScript chiar rulează.
    echo "<script>document.documentElement.classList.add('js')</script>\n";
    echo '<link rel="preload" href="' . esc_url(get_theme_file_uri('assets/fonts/GeneralSans-700.woff2')) . '" as="font" type="font/woff2" crossorigin>' . "\n";
    // Favicon de rezervă, dacă nu a fost setată o iconiță din Personalizează › Identitatea site-ului.
    if (!has_site_icon()) {
        echo '<link rel="icon" href="' . esc_url(get_theme_file_uri('assets/img/favicon.png')) . '">' . "\n";
    }
    if (is_front_page()) {
        echo '<meta name="description" content="' . esc_attr(mtr_meta_description()) . '">' . "\n";
    }
}
add_action('wp_head', 'mtr_head_extras', 1);

function mtr_meta_description() {
    return 'Club de Vacanță Mediterraneo, Neptun-Olimp: camere în vile cu cel mult cinci spații, grădină de 12.400 m², piscină și SPA, la 700 m de plajă.';
}

add_filter('show_admin_bar', '__return_false');

/* -------------------------------------------------------------------------
 * Date de contact (Personalizează)
 * ---------------------------------------------------------------------- */
function mtr_customize($wp_customize) {
    $wp_customize->add_section('mtr_contact', [
        'title'    => 'Mediterraneo: contact',
        'priority' => 30,
    ]);

    $fields = [
        'mtr_phone'    => ['Telefon recepție (ex: 0741 234 567)', ''],
        'mtr_whatsapp' => ['WhatsApp, doar cifre cu prefix (ex: 40741234567)', ''],
        'mtr_email'    => ['Email rezervări (aici ajung cererile din formular)', ''],
        'mtr_address'  => ['Adresa', 'Aleea Trandafirilor 41 B-C'],
        'mtr_city'     => ['Localitatea', 'Neptun-Olimp, Constanța 905500'],
    ];

    foreach ($fields as $id => [$label, $default]) {
        $wp_customize->add_setting($id, ['default' => $default, 'sanitize_callback' => 'sanitize_text_field']);
        $wp_customize->add_control($id, ['label' => $label, 'section' => 'mtr_contact', 'type' => 'text']);
    }
}
add_action('customize_register', 'mtr_customize');

/** Citește o setare de contact. */
function mtr_opt($key) {
    $defaults = [
        'phone'    => '',
        'whatsapp' => '',
        'email'    => '',
        'address'  => 'Aleea Trandafirilor 41 B-C',
        'city'     => 'Neptun-Olimp, Constanța 905500',
    ];
    $value = get_theme_mod('mtr_' . $key, $defaults[$key] ?? '');
    return is_string($value) ? trim($value) : '';
}

function mtr_phone_href() {
    $digits = preg_replace('/[^0-9+]/', '', mtr_opt('phone'));
    return $digits ? 'tel:' . $digits : '';
}

function mtr_maps_url() {
    return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode('Club de Vacanta Mediterraneo, ' . mtr_opt('address') . ', Neptun');
}

/** Adresa unde ajung cererile: emailul din Personalizează, altfel emailul administratorului. */
function mtr_booking_recipient() {
    $email = mtr_opt('email');
    return is_email($email) ? $email : get_option('admin_email');
}

/* -------------------------------------------------------------------------
 * Camere — o singură sursă de date pentru prima pagină și pagina camerei
 * ---------------------------------------------------------------------- */
function mtr_rooms() {
    $img = function ($file) {
        return get_theme_file_uri('assets/img/' . $file);
    };

    $rooms = [
        'standard' => [
            'name'     => 'Camera Standard',
            'match'    => ['standard'],
            'price'    => 420,
            'surface'  => '32 m²',
            'guests'   => '2 adulți',
            'max'      => 2,
            'bed'      => 'Pat king size 180 × 200 cm',
            'view'     => 'Spre grădină',
            'image'    => $img('camera-standard.webp'),
            'image_w'  => 400,
            'image_h'  => 267,
            'summary'  => 'Camera de bază a vilei: un pat mare, balcon și liniștea grădinii dimineața.',
            'details'  => ['Balcon mobilat', 'Mic dejun inclus', 'Wi-Fi gratuit', 'Acces la piscină și SPA'],
        ],
        'deluxe' => [
            'name'     => 'Apartament Deluxe',
            'match'    => ['deluxe', 'apartament'],
            'price'    => 680,
            'surface'  => '58 m²',
            'guests'   => '2–4 oaspeți',
            'max'      => 4,
            'bed'      => 'Pat king size și canapea extensibilă',
            'view'     => 'Spre piscină',
            'image'    => $img('apartament-deluxe.webp'),
            'image_w'  => 400,
            'image_h'  => 267,
            'summary'  => 'Living separat de dormitor și terasă proprie, pentru sejururi mai lungi.',
            'details'  => ['Living separat', 'Terasă privată', 'Cosmetice premium', 'Mic dejun inclus'],
        ],
        'family' => [
            'name'     => 'Camera Family',
            'match'    => ['family', 'familie'],
            'price'    => 590,
            'surface'  => '46 m²',
            'guests'   => '4 oaspeți',
            'max'      => 4,
            'bed'      => 'Un pat king size și două paturi single',
            'view'     => 'Spre grădină',
            'image'    => $img('camera-family.webp'),
            'image_w'  => 1444,
            'image_h'  => 964,
            'summary'  => 'Loc pentru doi adulți și doi copii, într-o vilă așezată departe de alee.',
            'details'  => ['Spațiu amplu', 'Balcon mare', 'Parcare gratuită', 'Mic dejun inclus'],
        ],
    ];

    foreach ($rooms as $key => &$room) {
        $room['key'] = $key;
        $room['url'] = mtr_room_url($room['match']);
    }

    return apply_filters('mtr_rooms', $rooms);
}

/**
 * Caută articolul WordPress al camerei după titlu (ex: „Camera Standard”).
 * Dacă nu există, linkul duce la secțiunea Camere de pe prima pagină.
 */
function mtr_room_url($keywords) {
    static $posts = null;
    if ($posts === null) {
        $posts = get_posts(['post_type' => 'post', 'numberposts' => 30, 'post_status' => 'publish']);
    }
    foreach ($posts as $post) {
        $title = mb_strtolower($post->post_title, 'UTF-8');
        foreach ((array) $keywords as $word) {
            if (strpos($title, $word) !== false) {
                return get_permalink($post);
            }
        }
    }
    return home_url('/#camere');
}

/** Ce tip de cameră e un articol, după titlul lui. */
function mtr_room_key_for_title($title) {
    $title = mb_strtolower($title, 'UTF-8');
    foreach (mtr_rooms() as $key => $room) {
        foreach ($room['match'] as $word) {
            if (strpos($title, $word) !== false) {
                return $key;
            }
        }
    }
    return 'standard';
}

/* -------------------------------------------------------------------------
 * Fotografii ale locului (surse deschise, cu autor și licență)
 * ---------------------------------------------------------------------- */
function mtr_place_photos() {
    $img = function ($file) {
        return get_theme_file_uri('assets/img/' . $file);
    };
    return [
        'plaja'   => ['src' => $img('plaja-olimp.webp'), 'w' => 1920, 'h' => 1440, 'alt' => 'Plaja din Olimp văzută de pe faleză, printre pini și flori', 'credit' => 'Olimp Romania — Wikimedia Commons, CC BY-SA 4.0', 'link' => 'https://commons.wikimedia.org/wiki/File:Olimp_Romania.jpg'],
        'alee'    => ['src' => $img('aleea-spre-mare.webp'), 'w' => 1920, 'h' => 1440, 'alt' => 'Aleea de pe faleza din Olimp care coboară spre mare', 'credit' => 'Olimp Marea Neagra — Wikimedia Commons, CC BY-SA 4.0', 'link' => 'https://commons.wikimedia.org/wiki/File:Olimp_Marea_Neagra.jpg'],
        'apus'    => ['src' => $img('apus-olimp.webp'), 'w' => 1920, 'h' => 1280, 'alt' => 'Marea Neagră la Olimp, seara, cu cer roz', 'credit' => 'Dusk over the sea in Olimp — Alex Panoiu, CC BY 2.0', 'link' => 'https://commons.wikimedia.org/wiki/File:Dusk_over_the_sea_in_Olimp,_Romania_(AP4M3156-1PSP-2)_(7982482420).jpg'],
        'seara'   => ['src' => $img('plaja-neptun-seara.webp'), 'w' => 1600, 'h' => 1066, 'alt' => 'Umbrele de stuf pe plaja din Neptun, la căderea serii', 'credit' => 'Plaja Neptun — Panoramio, Wikimedia Commons, CC BY 3.0', 'link' => 'https://commons.wikimedia.org/wiki/File:Plaja_Neptun_-_panoramio.jpg'],
        'postala' => ['src' => $img('neptun-carte-postala.webp'), 'w' => 1600, 'h' => 1110, 'alt' => 'Carte poștală veche cu plaja din Neptun', 'credit' => 'Neptun. Plaja — carte poștală, CIMEC / Europeana, CC BY-SA 4.0', 'link' => 'https://cartipostale.cimec.ro/'],
    ];
}

/* -------------------------------------------------------------------------
 * Formularul de rezervare — trimite email real
 * ---------------------------------------------------------------------- */
function mtr_booking_form_fields($room_key = '') {
    wp_nonce_field('mtr_rezervare', 'mtr_nonce');
    echo '<input type="hidden" name="action" value="mtr_rezervare">';
    $back = (is_front_page() || !is_singular()) ? home_url('/') : get_permalink();
    echo '<input type="hidden" name="redirect" value="' . esc_url($back) . '">';
    // Capcană pentru roboți: câmp invizibil pe care oamenii nu îl completează.
    echo '<div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>';
}

function mtr_handle_booking() {
    $redirect = isset($_POST['redirect']) ? esc_url_raw(wp_unslash($_POST['redirect'])) : home_url('/');
    $redirect = wp_validate_redirect($redirect, home_url('/'));
    $back = function ($status) use ($redirect) {
        wp_safe_redirect(add_query_arg('rezervare', $status, $redirect) . '#rezerva');
        exit;
    };

    if (!isset($_POST['mtr_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['mtr_nonce'])), 'mtr_rezervare')) {
        $back('eroare');
    }
    if (!empty($_POST['website'])) {      // robot
        $back('trimisa');
    }

    $field = function ($key) {
        return isset($_POST[$key]) ? sanitize_text_field(wp_unslash($_POST[$key])) : '';
    };

    $rooms    = mtr_rooms();
    $room_key = $field('camera');
    $room     = $rooms[$room_key] ?? null;
    $name     = $field('nume');
    $phone    = $field('telefon');
    $email    = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
    $checkin  = $field('checkin');
    $checkout = $field('checkout');
    $guests   = $field('oaspeti');
    $message  = isset($_POST['mesaj']) ? sanitize_textarea_field(wp_unslash($_POST['mesaj'])) : '';

    $valid_date = function ($d) {
        return (bool) preg_match('/^\d{4}-\d{2}-\d{2}$/', $d);
    };

    if (!$room || $name === '' || $phone === '' || !is_email($email) || !$valid_date($checkin) || !$valid_date($checkout) || $checkout <= $checkin) {
        $back('incompleta');
    }

    $nights = (int) round((strtotime($checkout) - strtotime($checkin)) / DAY_IN_SECONDS);
    $total  = $nights * (int) $room['price'];

    $body  = "Cerere nouă de rezervare de pe site\n\n";
    $body .= "Cameră: {$room['name']}\n";
    $body .= "Sosire: {$checkin}\nPlecare: {$checkout}\nNopți: {$nights}\n";
    $body .= "Oaspeți: {$guests}\n";
    $body .= 'Total estimat: ' . number_format($total, 0, ',', '.') . " lei (tarif de pe site: {$room['price']} lei/noapte)\n\n";
    $body .= "Nume: {$name}\nTelefon: {$phone}\nEmail: {$email}\n";
    if ($message !== '') {
        $body .= "\nMesaj:\n{$message}\n";
    }

    $sent = wp_mail(
        mtr_booking_recipient(),
        "Rezervare: {$room['name']}, {$checkin} → {$checkout} ({$name})",
        $body,
        ['Reply-To: ' . $name . ' <' . $email . '>']
    );

    $back($sent ? 'trimisa' : 'eroare');
}
add_action('admin_post_nopriv_mtr_rezervare', 'mtr_handle_booking');
add_action('admin_post_mtr_rezervare', 'mtr_handle_booking');

/** Mesajul afișat după trimiterea formularului. */
function mtr_booking_notice() {
    $status = isset($_GET['rezervare']) ? sanitize_key($_GET['rezervare']) : '';
    $messages = [
        'trimisa'    => ['ok', 'Am primit cererea. Vă contactăm cât mai curând pentru confirmare.'],
        'incompleta' => ['err', 'Lipsesc câteva date: verificați numele, telefonul, emailul și ca plecarea să fie după sosire.'],
        'eroare'     => ['err', 'Cererea nu a putut fi trimisă. Încercați din nou sau sunați la recepție.'],
    ];
    if (!isset($messages[$status])) {
        return;
    }
    [$type, $text] = $messages[$status];
    echo '<p class="notice notice--' . esc_attr($type) . '" role="status">' . esc_html($text) . '</p>';
}

/* -------------------------------------------------------------------------
 * Navigația principală
 * ---------------------------------------------------------------------- */
function mtr_nav_items() {
    $base = is_front_page() ? '' : home_url('/');
    return [
        'Camere'   => $base . '#camere',
        'Tarife'   => $base . '#tarife',
        'Servicii' => $base . '#servicii',
        'Galerie'  => $base . '#galerie',
        'Contact'  => $base . '#contact',
    ];
}

function mtr_book_href() {
    return (is_front_page() || is_single() ? '' : home_url('/')) . '#rezerva';
}
