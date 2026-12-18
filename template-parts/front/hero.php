<?php

/**
 * Front page: hero (band cut-out, logo as the main title, tagline, actions).
 *
 * @package MyTheme
 */

if (! defined('ABSPATH')) {
  exit;
}

$rootshakers_logo_id = (int) get_theme_mod('custom_logo');
?>
<section class="hero" aria-labelledby="hero-title">
  <div class="hero__stage">
    <img
      class="hero__band"
      src="<?php echo esc_url(rootshakers_asset_url('images/band-1400.webp')); ?>"
      srcset="<?php echo esc_url(rootshakers_asset_url('images/band-800.webp')); ?> 800w, <?php echo esc_url(rootshakers_asset_url('images/band-1400.webp')); ?> 1400w"
      sizes="(min-width: 64rem) 860px, 92vw"
      width="1400"
      height="906"
      alt="Mat, Vince et Jack, les trois musiciens de Rootshakers"
      fetchpriority="high">

    <h1 class="hero__title" id="hero-title">
      <?php if ($rootshakers_logo_id) : ?>
        <?php
        echo wp_get_attachment_image($rootshakers_logo_id, 'full', false, [
          'class' => 'hero__logo',
          'alt' => 'Rootshakers',
          'loading' => 'eager',
          'sizes' => '(min-width: 48rem) 760px, 92vw',
        ]);
        ?>
      <?php else : ?>
        Rootshakers
      <?php endif; ?>
    </h1>
  </div>

  <div class="hero__text">
    <p class="hero__tagline">Trio né en Gironde. Blues, folk, country et rock sous toutes ses formes.</p>
    <div class="button-row">
      <a class="button button--accent" href="#concerts">Voir les concerts</a>
      <a class="button" href="#musique">Écouter</a>
    </div>
  </div>
</section>
