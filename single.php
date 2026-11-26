<?php
/**
 * Pagina unei camere. Fiecare cameră e un articol WordPress cu titlul ei
 * (ex: „Camera Standard”, „Apartament Deluxe”, „Camera Family”).
 *
 * Câmpuri personalizate opționale (Câmpuri personalizate în editor):
 *   price, capacity, surface, bed_type, view
 * Fotografiile încărcate în articol apar automat în galeria camerei.
 */
get_header();

while (have_posts()) :
    the_post();

    $post_id  = get_the_ID();
    $title    = get_the_title();
    $rooms    = mtr_rooms();
    $room_key = mtr_room_key_for_title($title);
    $room     = $rooms[$room_key];
    $place    = mtr_place_photos();

    $meta = function ($keys, $fallback) use ($post_id) {
        foreach ((array) $keys as $k) {
            $v = get_post_meta($post_id, $k, true);
            if ($v !== '' && $v !== false) {
                return $v;
            }
        }
        return $fallback;
    };

    $price   = (int) $meta(['price', 'room_price'], $room['price']);
    $guests  = $meta(['capacity', 'room_capacity'], $room['guests']);
    $surface = $meta(['surface', 'room_surface'], $room['surface']);
    $bed     = $meta(['bed_type', 'room_bed'], $room['bed']);
    $view    = $meta(['view', 'room_view'], $room['view']);

    // Fotografia principală: imaginea reprezentativă a articolului, altfel cea din temă.
    $main = ['src' => $room['image'], 'w' => $room['image_w'], 'h' => $room['image_h']];
    if (has_post_thumbnail()) {
        $data = wp_get_attachment_image_src(get_post_thumbnail_id(), 'full');
        if ($data) {
            $main = ['src' => $data[0], 'w' => $data[1], 'h' => $data[2]];
        }
    }

    // Galeria camerei: fotografiile încărcate în articol. Dacă nu sunt, poza camerei + locul.
    $gallery = [];
    foreach (get_attached_media('image', $post_id) as $att) {
        $data = wp_get_attachment_image_src($att->ID, 'large');
        if ($data) {
            $gallery[] = ['src' => $data[0], 'w' => $data[1], 'h' => $data[2], 'alt' => get_post_meta($att->ID, '_wp_attachment_image_alt', true) ?: $title, 'caption' => $title];
        }
    }
    if (!$gallery) {
        $gallery[] = ['src' => $main['src'], 'w' => $main['w'], 'h' => $main['h'], 'alt' => $title, 'caption' => $title . ', Mediterraneo'];
        foreach (['plaja', 'apus', 'alee', 'seara'] as $k) {
            $gallery[] = ['src' => $place[$k]['src'], 'w' => $place[$k]['w'], 'h' => $place[$k]['h'], 'alt' => $place[$k]['alt'], 'caption' => $place[$k]['alt'] . '. Foto: ' . $place[$k]['credit']];
        }
    }
?>

<main id="continut" class="room">

    <!-- Antetul camerei -->
    <section class="room-head wrap">
        <div class="room-head__text">
            <h1 class="display-2" data-rise style="--i:0"><?php echo esc_html($title); ?></h1>
            <p class="lead" data-rise style="--i:1"><?php echo esc_html($room['summary']); ?></p>

            <ul class="facts" data-rise style="--i:2">
                <li><strong><?php echo esc_html($price); ?> lei</strong> pe noapte</li>
                <li><strong><?php echo esc_html($surface); ?></strong> suprafață</li>
                <?php $g = explode(' ', $guests, 2); ?>
                <li><strong><?php echo esc_html($g[0]); ?></strong> <?php echo esc_html($g[1] ?? 'oaspeți'); ?></li>
            </ul>
            <p><a class="link link--strong" href="<?php echo esc_url(home_url('/#camere')); ?>">Înapoi la toate camerele</a></p>
        </div>
        <div class="room-head__photo shutter-wrap" data-reveal>
            <figure class="shutter">
                <img src="<?php echo esc_url($main['src']); ?>" width="<?php echo (int) $main['w']; ?>" height="<?php echo (int) $main['h']; ?>" alt="<?php echo esc_attr($title); ?>" fetchpriority="high">
            </figure>
        </div>
    </section>

    <!-- Descriere + rezervare -->
    <section class="room-body wrap">
        <div class="room-body__main">
            <h2 class="heading" data-reveal>Despre cameră</h2>
            <div class="prose" data-reveal style="--i:1">
                <?php if (trim(get_the_content()) !== '') : ?>
                    <?php the_content(); ?>
                <?php else : ?>
                    <p><?php echo esc_html($title); ?> se află într-una dintre vilele clubului, fiecare cu cel mult cinci spații de cazare, așa că dimineața auziți grădina, nu holul unui hotel.</p>
                    <p><?php echo esc_html($bed); ?>, saltea ortopedică și lenjerie din bumbac. Ferestrele mari dau spre <?php echo esc_html(mb_strtolower($view, 'UTF-8') === 'spre piscină' ? 'piscină' : 'grădină'); ?>, iar balconul e mobilat pentru cafeaua de dimineață.</p>
                    <p>Baia are duș walk-in, halate, papuci și cosmetice. Vila are climatizare și încălzire proprii, deci camera e confortabilă și în afara sezonului.</p>
                <?php endif; ?>
            </div>

            <dl class="specs specs--room" data-reveal style="--i:2">
                <div><dt>Pat</dt><dd><?php echo esc_html($bed); ?></dd></div>
                <div><dt>Vedere</dt><dd><?php echo esc_html($view); ?></dd></div>
                <div><dt>Check-in</dt><dd>de la 17:00</dd></div>
                <div><dt>Check-out</dt><dd>până la 12:00</dd></div>
                <div><dt>Copii</dt><dd>pătuț pentru bebeluși la cerere</dd></div>
                <div><dt>Animale</dt><dd>nu sunt acceptate</dd></div>
                <div><dt>Fumat</dt><dd>doar pe balcon sau terasă</dd></div>
            </dl>

            <h2 class="heading heading--space" data-reveal>Ce include camera</h2>
            <div class="services__cols services__cols--room" data-services>
                <?php
                $amenities = [
                    'Somn'      => ['Saltea ortopedică', 'Lenjerie din bumbac', 'Draperii opace', 'Izolație fonică'],
                    'Baie'      => ['Duș walk-in', 'Halate și papuci', 'Cosmetice', 'Uscător de păr'],
                    'În cameră' => ['Climatizare și încălzire', 'Smart TV', 'Wi-Fi gratuit', 'Minibar și seif', 'Fierbător, ceai și cafea'],
                ];
                $i = 0;
                foreach ($amenities as $group => $items) : ?>
                    <div class="services__col" data-reveal style="--i:<?php echo $i++; ?>">
                        <h3><?php echo esc_html($group); ?></h3>
                        <ul>
                            <?php foreach ($items as $item) : ?><li><?php echo esc_html($item); ?></li><?php endforeach; ?>
                        </ul>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <aside class="room-book" id="rezerva" aria-labelledby="rezerva-titlu">
            <h2 id="rezerva-titlu" class="room-book__title">Rezervă <?php echo esc_html($title); ?></h2>
            <p class="room-book__price"><span><?php echo esc_html($price); ?> lei</span> pe noapte, cu micul dejun inclus</p>
            <?php mtr_booking_notice(); ?>

            <form class="booking__form booking__form--aside" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" data-booking>
                <?php mtr_booking_form_fields($room_key); ?>
                <input type="hidden" name="camera" value="<?php echo esc_attr($room_key); ?>" data-room-fixed data-price="<?php echo esc_attr($price); ?>">

                <div class="field">
                    <label for="r-checkin">Sosire</label>
                    <input id="r-checkin" type="date" name="checkin" required data-checkin>
                </div>
                <div class="field">
                    <label for="r-checkout">Plecare</label>
                    <input id="r-checkout" type="date" name="checkout" required data-checkout>
                </div>
                <div class="field field--wide">
                    <label for="r-oaspeti">Oaspeți</label>
                    <select id="r-oaspeti" name="oaspeti">
                        <option>2 adulți</option>
                        <option>1 adult</option>
                        <?php if ($room['max'] > 2) : ?>
                            <option>2 adulți și 1 copil</option>
                            <option>2 adulți și 2 copii</option>
                            <option>3 adulți</option>
                            <option>4 adulți</option>
                        <?php endif; ?>
                    </select>
                </div>

                <output class="tally field--wide" data-tally aria-live="polite">
                    <span class="tally__nights" data-nights>Alegeți datele</span>
                    <span class="tally__total" data-total>—</span>
                </output>

                <div class="field field--wide">
                    <label for="r-nume">Nume și prenume</label>
                    <input id="r-nume" type="text" name="nume" autocomplete="name" required>
                </div>
                <div class="field field--wide">
                    <label for="r-telefon">Telefon</label>
                    <input id="r-telefon" type="tel" name="telefon" autocomplete="tel" inputmode="tel" required>
                </div>
                <div class="field field--wide">
                    <label for="r-email">Email</label>
                    <input id="r-email" type="email" name="email" autocomplete="email" required>
                </div>
                <button class="button field--wide" type="submit">Trimite cererea</button>
                <p class="room-book__note field--wide">Nu plătiți nimic online. Vă contactăm pentru confirmare.</p>
            </form>

            <?php if (mtr_phone_href() || mtr_opt('whatsapp')) : ?>
                <p class="room-book__direct">
                    <?php if (mtr_phone_href()) : ?>
                        <a class="link link--strong" href="<?php echo esc_attr(mtr_phone_href()); ?>">Sunați la recepție</a>
                    <?php endif; ?>
                    <?php if (mtr_opt('whatsapp')) : ?>
                        <a class="link link--strong" href="https://wa.me/<?php echo esc_attr(preg_replace('/\D/', '', mtr_opt('whatsapp'))); ?>?text=<?php echo rawurlencode('Bună ziua, aș dori o rezervare pentru ' . $title . '.'); ?>" target="_blank" rel="noopener">WhatsApp</a>
                    <?php endif; ?>
                </p>
            <?php endif; ?>
        </aside>
    </section>

    <!-- Galeria camerei -->
    <section class="gallery gallery--room" aria-labelledby="galerie-titlu">
        <h2 id="galerie-titlu" class="gallery__title wrap">Fotografii <span class="soft"><?php echo count($gallery); ?></span></h2>
        <ul class="gallery__row" data-gallery>
            <?php foreach ($gallery as $i => $photo) : ?>
                <li class="gallery__item" data-reveal style="--i:<?php echo min($i, 6); ?>">
                    <button type="button" class="gallery__frame" data-full="<?php echo esc_url($photo['src']); ?>" data-caption="<?php echo esc_attr($photo['caption']); ?>" aria-label="Mărește: <?php echo esc_attr($photo['alt']); ?>">
                        <img src="<?php echo esc_url($photo['src']); ?>" width="<?php echo (int) $photo['w']; ?>" height="<?php echo (int) $photo['h']; ?>" alt="<?php echo esc_attr($photo['alt']); ?>" loading="lazy" decoding="async">
                    </button>
                </li>
            <?php endforeach; ?>
        </ul>
        <dialog class="lightbox" data-lightbox aria-label="Fotografie mărită">
            <figure>
                <img src="" alt="" data-lightbox-img>
                <figcaption data-lightbox-caption></figcaption>
            </figure>
            <button type="button" class="lightbox__close button button--small" data-lightbox-close>Închide</button>
        </dialog>
    </section>

    <!-- Celelalte camere -->
    <section class="others wrap" aria-labelledby="alte-titlu">
        <h2 id="alte-titlu" class="heading" data-reveal>Celelalte camere</h2>
        <ul class="others__list">
            <?php foreach ($rooms as $key => $other) : if ($key === $room_key) { continue; } ?>
                <li data-reveal>
                    <a class="others__item" href="<?php echo esc_url($other['url']); ?>">
                        <img src="<?php echo esc_url($other['image']); ?>" width="<?php echo (int) $other['image_w']; ?>" height="<?php echo (int) $other['image_h']; ?>" alt="" loading="lazy" decoding="async">
                        <span class="others__name"><?php echo esc_html($other['name']); ?></span>
                        <span class="others__meta"><?php echo esc_html($other['surface']); ?> · <?php echo esc_html($other['guests']); ?> · de la <?php echo (int) $other['price']; ?> lei</span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>

</main>

<?php
endwhile;
get_footer();
