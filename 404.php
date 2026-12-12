<?php

/**
 * Page not found.
 *
 * @package MyTheme
 */

if (! defined('ABSPATH')) {
  exit;
}

get_header();
?>

<main class="site-main site-main--content">
  <div class="content-container content-container--center">
    <h1 class="entry__title">Page introuvable</h1>
    <p>Cette page n'existe pas ou a été déplacée.</p>
    <p>
      <a class="button" href="<?php echo esc_url(home_url('/')); ?>">Retour à l'accueil</a>
    </p>
  </div>
</main>

<?php
get_footer();
