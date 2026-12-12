<?php

/**
 * Fallback template (required by WordPress).
 *
 * Used when no more specific template exists: single post, search results,
 * archives… The site is a one-page, so this stays deliberately simple.
 *
 * @package MyTheme
 */

if (! defined('ABSPATH')) {
  exit;
}

get_header();
?>

<main class="site-main site-main--content">
  <div class="content-container">
    <?php if (is_search()) : ?>
      <h1 class="entry__title">
        Résultats pour « <?php echo esc_html(get_search_query()); ?> »
      </h1>
    <?php endif; ?>

    <?php if (have_posts()) : ?>
      <?php
      while (have_posts()) :
        the_post();
        get_template_part('template-parts/content/entry', null, [
          'heading' => is_singular() ? 'h1' : 'h2',
        ]);
      endwhile;

      the_posts_pagination();
      ?>
    <?php else : ?>
      <p>Aucun contenu trouvé.</p>
      <p><a href="<?php echo esc_url(home_url('/')); ?>">Retour à l'accueil</a></p>
    <?php endif; ?>
  </div>
</main>

<?php
get_footer();
