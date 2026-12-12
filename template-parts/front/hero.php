<?php

/**
 * Front page: hero (band picture, logo, SEO headings).
 *
 * @package MyTheme
 */

if (! defined('ABSPATH')) {
  exit;
}
?>
<div class="hero">
  <div class="band">
    <img src="<?php echo esc_url(rootshakers_asset_url('rs_band.png')); ?>" class="band-img" alt="Groupe Rootshakers" />
  </div>

  <div class="logo">
    <?php the_custom_logo(); ?>
  </div>

  <h1 class="visually-hidden">
    Rootshakers - Trio né en Gironde, mélange blues, folk, country et rock sous toutes ses formes.
  </h1>
  <h2 class="visually-hidden">
    Concerts, musique et galerie à venir des Rootshakers
  </h2>
</div>

<section class="intro visually-hidden">
  <p>
    Rootshakers est un groupe de musique reggae proposant des concerts live en France et à l’international. Découvrez nos dates de tournée, notre musique et nos performances live.
  </p>
</section>
