<?php
get_header();

$rooms  = mtr_rooms();
$place  = mtr_place_photos();
$img    = function ($file) { return get_theme_file_uri('assets/img/' . $file); };

/* Cadrele din prima secțiune: se schimbă unul după altul la derulare. */
$frames = [
    ['src' => $img('hero-olimp.webp'),  'w' => 900, 'h' => 1350, 'ground' => '#e5e1d8', 'label' => 'Plaja din Olimp, la 700 m', 'alt' => 'Plaja din Olimp văzută printre pini și flori'],
    ['src' => $img('hero-camera.webp'), 'w' => 640, 'h' => 960,  'ground' => '#d9c7bd', 'label' => 'Camera Family', 'alt' => 'Camera Family: pat dublu, colț de living și fereastră spre grădină'],
    ['src' => $img('hero-alee.webp'),   'w' => 900, 'h' => 1350, 'ground' => '#cfd3cf', 'label' => 'Faleza din Olimp', 'alt' => 'Aleea de pe faleza din Olimp, coborând spre mare'],
    ['src' => $img('hero-apus.webp'),   'w' => 900, 'h' => 1350, 'ground' => '#d6dbdc', 'label' => 'Seara, la mare', 'alt' => 'Marea Neagră la Olimp, seara'],
];

$cheapest = min(array_column($rooms, 'price'));
?>

<main id="continut">

<!-- 1. Numele, cu fotografiile care trec prin el -->
<section class="hero" data-hero style="--frames: <?php echo count($frames); ?>">
    <div class="hero__stage">
        <h1 class="hero__title" aria-label="Mediterraneo, club de vacanță în Neptun-Olimp">
            <span aria-hidden="true">Mediterraneo</span>
        </h1>

        <div class="hero__frames">
            <?php foreach ($frames as $i => $f) : ?>
                <figure class="hero__frame<?php echo $i === 0 ? ' is-active' : ''; ?>" data-ground="<?php echo esc_attr($f['ground']); ?>" data-label="<?php echo esc_attr($f['label']); ?>">
                    <img src="<?php echo esc_url($f['src']); ?>" width="<?php echo (int) $f['w']; ?>" height="<?php echo (int) $f['h']; ?>" alt="<?php echo esc_attr($f['alt']); ?>" <?php echo $i === 0 ? 'fetchpriority="high"' : 'loading="lazy"'; ?> decoding="async">
                </figure>
            <?php endforeach; ?>
        </div>

        <p class="hero__lede" data-rise style="--i:1">Camere în vile de cel mult cinci spații, o grădină de 12.400&nbsp;m² și plaja din Olimp la 700&nbsp;de metri.</p>
        <p class="hero__label" data-hero-label aria-live="polite"><?php echo esc_html($frames[0]['label']); ?></p>
        <a class="button hero__action" data-rise style="--i:2" href="#rezerva">Rezervă o cameră</a>
    </div>
</section>

<!-- 2. Despre: vile mici, grădină mare -->
<section class="intro" id="despre" aria-labelledby="despre-titlu">
    <div class="intro__text wrap">
        <h2 id="despre-titlu" class="display-2" data-reveal>Vile mici într-o<br>grădină mare</h2>
        <div class="intro__captions" data-reveal style="--i:1">
            <p>Cel mult cinci camere într-o vilă, fiecare cu climatizare și încălzire proprii, așa că sunteți primiți și în afara sezonului.</p>
            <p>12.400&nbsp;m² de verdeață, recepție non-stop și zece minute de mers pe jos până la plaja din Olimp.</p>
        </div>
    </div>
    <div class="shutter-wrap" data-reveal>
        <figure class="panorama shutter">
            <img src="<?php echo esc_url($place['alee']['src']); ?>" width="1920" height="1440" alt="<?php echo esc_attr($place['alee']['alt']); ?>" loading="lazy" decoding="async" class="drift">
        </figure>
        <p class="panorama__caption wrap">Faleza din Olimp, la capătul drumului spre plajă.</p>
    </div>
</section>

<!-- 3. Camere -->
<section class="rooms wrap" id="camere" aria-labelledby="camere-titlu">
    <div class="rooms__list">
        <h2 id="camere-titlu" class="giant-word" data-reveal>Camere</h2>

        <?php $first = true; foreach ($rooms as $key => $room) : ?>
            <details class="bar" name="camere" data-room-image="<?php echo esc_url($room['image']); ?>" data-room-alt="<?php echo esc_attr($room['name']); ?>" <?php echo $first ? 'open' : ''; ?> data-reveal style="--i:<?php echo $first ? 1 : 2; ?>">
                <summary>
                    <span class="bar__name"><?php echo esc_html($room['name']); ?></span>
                    <span class="bar__meta"><?php echo esc_html($room['surface']); ?> · de la <?php echo (int) $room['price']; ?> lei</span>
                    <span class="bar__plus" aria-hidden="true"></span>
                </summary>
                <div class="bar__panel">
                    <img class="bar__photo" src="<?php echo esc_url($room['image']); ?>" width="<?php echo (int) $room['image_w']; ?>" height="<?php echo (int) $room['image_h']; ?>" alt="<?php echo esc_attr($room['name']); ?>" loading="lazy" decoding="async">
                    <p class="bar__summary"><?php echo esc_html($room['summary']); ?></p>
                    <dl class="specs">
                        <div><dt>Suprafață</dt><dd><?php echo esc_html($room['surface']); ?></dd></div>
                        <div><dt>Oaspeți</dt><dd><?php echo esc_html($room['guests']); ?></dd></div>
                        <div><dt>Pat</dt><dd><?php echo esc_html($room['bed']); ?></dd></div>
                        <div><dt>Vedere</dt><dd><?php echo esc_html($room['view']); ?></dd></div>
                        <div><dt>Tarif</dt><dd><?php echo (int) $room['price']; ?> lei / noapte</dd></div>
                    </dl>
                    <p class="bar__links">
                        <a class="button" href="#rezerva" data-pick-room="<?php echo esc_attr($key); ?>">Rezervă camera</a>
                        <a class="link link--strong" href="<?php echo esc_url($room['url']); ?>">Toate detaliile</a>
                    </p>
                </div>
            </details>
        <?php $first = false; endforeach; ?>
    </div>

    <figure class="rooms__preview" aria-hidden="true">
        <?php $r0 = reset($rooms); ?>
        <img data-room-preview src="<?php echo esc_url($r0['image']); ?>" width="<?php echo (int) $r0['image_w']; ?>" height="<?php echo (int) $r0['image_h']; ?>" alt="" loading="lazy" decoding="async">
    </figure>
</section>

<!-- 4. Tarife și rezervare -->
<section class="pricing" id="tarife" aria-labelledby="tarife-titlu">
    <div class="wrap">
        <h2 id="tarife-titlu" class="pricing__line" data-reveal>De la <span class="price-block"><?php echo (int) $cheapest; ?>&nbsp;lei</span><br> pe noapte</h2>

        <div class="booking" id="rezerva">
            <div class="booking__intro" data-reveal style="--i:1">
                <p class="lead">Cu micul dejun inclus. Alegeți camera și datele și vedeți pe loc cât costă sejurul.</p>
                <p>Tariful include și piscina, jacuzzi, sauna și parcarea. Nu plătiți nimic online: vă contactăm noi pentru confirmare.</p>
                <?php mtr_booking_notice(); ?>
            </div>

            <form class="booking__form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" data-booking data-reveal style="--i:2">
                <?php mtr_booking_form_fields(); ?>

                <div class="field field--wide">
                    <label for="f-camera">Camera</label>
                    <select id="f-camera" name="camera" required data-room-select>
                        <?php foreach ($rooms as $key => $room) : ?>
                            <option value="<?php echo esc_attr($key); ?>" data-price="<?php echo (int) $room['price']; ?>"><?php echo esc_html($room['name']); ?> · <?php echo (int) $room['price']; ?> lei/noapte</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="f-checkin">Sosire</label>
                    <input id="f-checkin" type="date" name="checkin" required data-checkin>
                </div>
                <div class="field">
                    <label for="f-checkout">Plecare</label>
                    <input id="f-checkout" type="date" name="checkout" required data-checkout>
                </div>
                <div class="field field--wide">
                    <label for="f-oaspeti">Oaspeți</label>
                    <select id="f-oaspeti" name="oaspeti">
                        <option>2 adulți</option>
                        <option>1 adult</option>
                        <option>2 adulți și 1 copil</option>
                        <option>2 adulți și 2 copii</option>
                        <option>3 adulți</option>
                        <option>4 adulți</option>
                    </select>
                </div>

                <output class="tally field--wide" data-tally aria-live="polite">
                    <span class="tally__nights" data-nights>Alegeți datele</span>
                    <span class="tally__total" data-total>—</span>
                </output>

                <div class="field field--wide">
                    <label for="f-nume">Nume și prenume</label>
                    <input id="f-nume" type="text" name="nume" autocomplete="name" required>
                </div>
                <div class="field">
                    <label for="f-telefon">Telefon</label>
                    <input id="f-telefon" type="tel" name="telefon" autocomplete="tel" inputmode="tel" required>
                </div>
                <div class="field">
                    <label for="f-email">Email</label>
                    <input id="f-email" type="email" name="email" autocomplete="email" required>
                </div>
                <div class="field field--wide">
                    <label for="f-mesaj">Mesaj <span class="optional">(opțional)</span></label>
                    <textarea id="f-mesaj" name="mesaj" rows="3"></textarea>
                </div>
                <button class="button button--light field--wide" type="submit">Trimite cererea de rezervare</button>
            </form>
        </div>
    </div>
</section>

<!-- 5. Servicii -->
<section class="services wrap" id="servicii" aria-labelledby="servicii-titlu">
    <h2 id="servicii-titlu" class="heading" data-reveal>Ce găsiți aici</h2>
    <?php
    $groups = [
        'În vilă' => [
            'sum'   => 'Fiecare vilă are încălzirea și climatizarea ei, deci camera e caldă și în octombrie.',
            'items' => [
                'Climatizare și încălzire proprii' => 'Reglate separat în fiecare vilă, nu de la o centrală comună.',
                'Balcon sau terasă'                => 'Mobilate, cu vedere spre grădină sau spre piscină.',
                'Wi-Fi gratuit'                     => 'În camere, în grădină și la piscină.',
                'Smart TV'                          => 'Cu canale prin cablu.',
                'Minibar și seif'                   => 'În fiecare cameră.',
                'Baie cu duș walk-in'               => 'Cu halate, papuci și cosmetice.',
                'Pătuț pentru bebeluși'             => 'La cerere, fără cost.',
            ],
        ],
        'În grădină' => [
            'sum'   => 'Piscina, jacuzzi și sauna sunt incluse în tarif pentru toți oaspeții.',
            'items' => [
                'Piscină exterioară'   => 'Deschisă în sezonul cald, cu șezlonguri și umbrele.',
                'Jacuzzi'              => 'Inclus în tarif.',
                'Saună'                => 'Inclusă în tarif.',
                'Lounge și bar'        => 'Pentru o băutură după plajă.',
                'Biliard și darts'     => 'Pentru serile cu vânt.',
                '12.400 m² de verdeață'=> 'Alei, gazon și umbră între vile.',
            ],
        ],
        'La recepție' => [
            'sum'   => 'Recepția e deschisă non-stop, iar parcarea și încărcarea mașinii sunt gratuite.',
            'items' => [
                'Recepție 24/24'                    => 'Sosiți la orice oră; anunțați-ne doar ora aproximativă.',
                'Mic dejun bufet'                   => 'Servit zilnic în salonul de mic dejun.',
                'Parcare privată gratuită'          => 'Pe proprietate, lângă vile.',
                'Încărcare pentru mașini electrice' => 'Gratuită pentru oaspeți.',
            ],
        ],
    ];
    ?>
    <div class="services__cols" data-services>
        <?php $g = 0; foreach ($groups as $group => $data) : ?>
            <div class="services__col" data-reveal style="--i:<?php echo $g++; ?>">
                <h3><?php echo esc_html($group); ?></h3>
                <ul>
                    <?php foreach ($data['items'] as $item => $desc) : ?>
                        <li tabindex="0" data-desc="<?php echo esc_attr($desc); ?>"><?php echo esc_html($item); ?></li>
                    <?php endforeach; ?>
                </ul>
                <p class="services__sum"><?php echo esc_html($data['sum']); ?></p>
            </div>
        <?php endforeach; ?>
        <p class="services__desc" data-services-desc aria-live="polite">Treceți peste un serviciu ca să vedeți detaliile.</p>
    </div>
</section>

<!-- 6. Galerie -->
<?php
$gallery = [
    ['src' => $rooms['family']['image'],   'w' => 1444, 'h' => 964, 'alt' => 'Camera Family', 'caption' => 'Camera Family, Mediterraneo'],
    ['src' => $place['plaja']['src'],       'w' => 1920, 'h' => 1440, 'alt' => $place['plaja']['alt'], 'caption' => 'Plaja din Olimp, la 700 m. Foto: ' . $place['plaja']['credit']],
    ['src' => $rooms['standard']['image'], 'w' => 400, 'h' => 267, 'alt' => 'Camera Standard', 'caption' => 'Camera Standard, Mediterraneo'],
    ['src' => $place['apus']['src'],        'w' => 1920, 'h' => 1280, 'alt' => $place['apus']['alt'], 'caption' => 'Seara la Olimp. Foto: ' . $place['apus']['credit']],
    ['src' => $rooms['deluxe']['image'],   'w' => 400, 'h' => 267, 'alt' => 'Apartament Deluxe, livingul', 'caption' => 'Apartament Deluxe, livingul'],
    ['src' => $place['seara']['src'],       'w' => 1600, 'h' => 1066, 'alt' => $place['seara']['alt'], 'caption' => 'Plaja din Neptun, seara. Foto: ' . $place['seara']['credit']],
    ['src' => $place['alee']['src'],        'w' => 1920, 'h' => 1440, 'alt' => $place['alee']['alt'], 'caption' => 'Faleza din Olimp. Foto: ' . $place['alee']['credit']],
    ['src' => $place['postala']['src'],     'w' => 1600, 'h' => 1110, 'alt' => $place['postala']['alt'], 'caption' => 'Neptun pe o carte poștală veche. ' . $place['postala']['credit']],
];
?>
<section class="gallery" id="galerie" aria-labelledby="galerie-titlu">
    <h2 id="galerie-titlu" class="gallery__title wrap">Galerie <span class="soft"><?php echo count($gallery); ?> fotografii</span></h2>
    <ul class="gallery__row" data-gallery>
        <?php foreach ($gallery as $i => $photo) : ?>
            <li class="gallery__item" data-reveal style="--i:<?php echo min($i, 6); ?>">
                <button type="button" class="gallery__frame" data-full="<?php echo esc_url($photo['src']); ?>" data-caption="<?php echo esc_attr($photo['caption']); ?>" aria-label="Mărește: <?php echo esc_attr($photo['alt']); ?>">
                    <img src="<?php echo esc_url($photo['src']); ?>" width="<?php echo (int) $photo['w']; ?>" height="<?php echo (int) $photo['h']; ?>" alt="<?php echo esc_attr($photo['alt']); ?>" loading="lazy" decoding="async">
                </button>
            </li>
        <?php endforeach; ?>
    </ul>
    <p class="gallery__hint wrap soft">Trageți rândul în lateral; apăsați o fotografie ca s-o vedeți mare.</p>

    <dialog class="lightbox" data-lightbox aria-label="Fotografie mărită">
        <figure>
            <img src="" alt="" data-lightbox-img>
            <figcaption data-lightbox-caption></figcaption>
        </figure>
        <button type="button" class="lightbox__close button button--small" data-lightbox-close>Închide</button>
    </dialog>
</section>

<!-- 7. Întrebări -->
<section class="faq wrap" id="intrebari" aria-labelledby="faq-titlu">
    <?php
    $faq = [
        'Cât de departe e plaja?'                 => 'Plaja din Olimp e la aproximativ 700 de metri, cam zece minute pe jos pe aleile stațiunii.',
        'La ce oră pot face check-in?'            => 'Check-in-ul începe la ora 17:00, iar check-out-ul e până la 12:00. Recepția e deschisă non-stop, deci puteți sosi și noaptea târziu.',
        'Micul dejun e inclus în tarif?'          => 'Da. Tarifele de pe site includ micul dejun bufet, piscina, jacuzzi, sauna și parcarea.',
        'Pot veni cu animalul de companie?'       => 'Nu, din păcate animalele de companie nu sunt acceptate.',
        'Pot încărca mașina electrică?'           => 'Da, avem stație de încărcare pe proprietate, gratuită pentru oaspeți.',
        'Cum se confirmă rezervarea?'             => 'Trimiteți cererea din formular sau sunați la recepție. Vă contactăm pentru confirmare; nu plătiți nimic online.',
    ];
    ?>
    <div class="faq__row" data-reveal>
        <h2 id="faq-titlu" class="faq__q soft">Întrebări frecvente</h2>
    </div>
    <?php foreach ($faq as $q => $a) : ?>
        <div class="faq__row" data-reveal>
            <h3 class="faq__q"><?php echo esc_html($q); ?></h3>
            <p class="faq__a"><?php echo esc_html($a); ?></p>
        </div>
    <?php endforeach; ?>
</section>

<!-- 8. Contact -->
<section class="contact" id="contact" aria-labelledby="contact-titlu">
    <div class="contact__inner wrap">
        <h2 id="contact-titlu" class="contact__intro" data-reveal>Scrieți-ne datele și câți sunteți. Vă răspundem cu disponibilitatea.</h2>

        <a class="contact__address" href="<?php echo esc_url(mtr_maps_url()); ?>" target="_blank" rel="noopener" data-reveal style="--i:1">
            <?php echo esc_html(mtr_opt('address')); ?>
        </a>

        <div class="contact__foot">
            <p>
                <?php if (mtr_phone_href()) : ?>
                    <a class="link link--strong" href="<?php echo esc_attr(mtr_phone_href()); ?>"><?php echo esc_html(mtr_opt('phone')); ?></a><br>
                <?php endif; ?>
                <?php echo esc_html(mtr_opt('city')); ?>
            </p>
            <p class="contact__links">
                <?php if (is_email(mtr_opt('email'))) : ?>
                    <a class="link" href="mailto:<?php echo esc_attr(mtr_opt('email')); ?>"><?php echo esc_html(mtr_opt('email')); ?></a>
                <?php endif; ?>
                <?php if (mtr_opt('whatsapp')) : ?>
                    <a class="link" href="https://wa.me/<?php echo esc_attr(preg_replace('/\D/', '', mtr_opt('whatsapp'))); ?>?text=<?php echo rawurlencode('Bună ziua, aș dori o rezervare la Mediterraneo.'); ?>" target="_blank" rel="noopener">WhatsApp</a>
                <?php endif; ?>
                <a class="link" href="<?php echo esc_url(mtr_maps_url()); ?>" target="_blank" rel="noopener">Deschide harta</a>
            </p>
        </div>
    </div>
</section>

</main>

<?php get_footer(); ?>
