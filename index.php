<?php
/**
 * Șablon de rezervă: pagini obișnuite (ex: Politica de confidențialitate), arhive, căutare.
 */
get_header();
?>

<main id="continut" class="page wrap">
    <?php if (have_posts()) : ?>
        <?php while (have_posts()) : the_post(); ?>
            <article <?php post_class('page__article'); ?>>
                <h1 class="display-2"><?php the_title(); ?></h1>
                <div class="prose">
                    <?php is_singular() ? the_content() : the_excerpt(); ?>
                </div>
                <?php if (!is_singular()) : ?>
                    <p><a class="link link--strong" href="<?php the_permalink(); ?>">Citește</a></p>
                <?php endif; ?>
            </article>
        <?php endwhile; ?>
    <?php else : ?>
        <h1 class="display-2">Pagina nu există</h1>
        <p class="lead">Linkul e greșit sau pagina a fost mutată.</p>
        <p><a class="button" href="<?php echo esc_url(home_url('/')); ?>">Înapoi la prima pagină</a></p>
    <?php endif; ?>
</main>

<?php get_footer(); ?>
