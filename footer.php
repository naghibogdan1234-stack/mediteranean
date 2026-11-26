<footer class="site-foot">
    <div class="site-foot__cols wrap">
        <div>
            <p class="ink">Adresa</p>
            <p><?php echo esc_html(mtr_opt('address')); ?><br><?php echo esc_html(mtr_opt('city')); ?></p>
            <p><a class="link" href="<?php echo esc_url(mtr_maps_url()); ?>" target="_blank" rel="noopener">Deschide harta</a></p>
        </div>
        <div>
            <p class="ink">Pe site</p>
            <ul>
                <?php foreach (mtr_nav_items() as $label => $href) : ?>
                    <li><a class="link" href="<?php echo esc_url($href); ?>"><?php echo esc_html($label); ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div>
            <p class="ink">Rezervări</p>
            <ul>
                <?php if (mtr_phone_href()) : ?>
                    <li><a class="link" href="<?php echo esc_attr(mtr_phone_href()); ?>"><?php echo esc_html(mtr_opt('phone')); ?></a></li>
                <?php endif; ?>
                <?php if (is_email(mtr_opt('email'))) : ?>
                    <li><a class="link" href="mailto:<?php echo esc_attr(mtr_opt('email')); ?>"><?php echo esc_html(mtr_opt('email')); ?></a></li>
                <?php endif; ?>
                <li><a class="link" href="<?php echo esc_url(mtr_book_href()); ?>">Formular de rezervare</a></li>
                <li>Recepție deschisă 24/24</li>
            </ul>
        </div>
        <div>
            <p class="ink">Informații legale</p>
            <ul>
                <?php if (get_privacy_policy_url()) : ?>
                    <li><a class="link" href="<?php echo esc_url(get_privacy_policy_url()); ?>">Politica de confidențialitate</a></li>
                <?php endif; ?>
                <li><a class="link" href="https://anpc.ro/ce-este-sal/" target="_blank" rel="noopener">ANPC – Soluționarea alternativă a litigiilor</a></li>
                <li><a class="link" href="https://consumer-redress.ec.europa.eu/" target="_blank" rel="noopener">Soluționarea online a litigiilor (UE)</a></li>
            </ul>
        </div>
    </div>

    <p class="site-foot__word" aria-hidden="true">
        <svg viewBox="0 0 1000 128" preserveAspectRatio="xMidYMax meet" role="presentation">
            <text x="0" y="118" textLength="1000" lengthAdjust="spacingAndGlyphs">MEDITERRANEO</text>
        </svg>
    </p>

    <div class="site-foot__legal wrap">
        <p>© <?php echo esc_html(date('Y')); ?> Club de Vacanță Mediterraneo. Toate drepturile rezervate.</p>
        <p>Fotografiile cu plaja și faleza nu sunt ale hotelului, ci imagini cu licență liberă, cu autorii trecuți în galerie.</p>
        <p>Site dezvoltat de <a class="link" href="https://bpestudio.netlify.app/" target="_blank" rel="noopener">BPE Studio</a></p>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
