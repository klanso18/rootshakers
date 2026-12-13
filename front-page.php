<?php

/**
 * Front page (one-page site).
 *
 * Gathers the data, then delegates the markup to template-parts/front/.
 *
 * @package MyTheme
 */

if (! defined('ABSPATH')) {
  exit;
}

$rootshakers_page_id = get_queried_object_id();

get_header();
?>

<main>
  <?php
  get_template_part('template-parts/front/hero');

  get_template_part('template-parts/front/tour', null, [
    'concerts' => rootshakers_get_upcoming_concerts(),
  ]);

  get_template_part('template-parts/front/music', null, [
    'tracks' => rootshakers_get_tracks($rootshakers_page_id),
  ]);

  get_template_part('template-parts/front/gallery', null, [
    'images' => get_post_gallery_images($rootshakers_page_id),
  ]);

  // Contact and social links are in footer.php (shown on every page).
  ?>
</main>

<?php
get_footer();
