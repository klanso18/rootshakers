<?php

/**
 * Front page (one-page site).
 *
 * Gathers the data, then delegates the markup to template-parts/front/.
 * Album and band content come from the press page, so the admin fills them once.
 *
 * @package MyTheme
 */

if (! defined('ABSPATH')) {
  exit;
}

$rootshakers_page_id = get_queried_object_id();
$rootshakers_press_page = rootshakers_get_press_page();
$rootshakers_press = $rootshakers_press_page ? rootshakers_get_press_data($rootshakers_press_page->ID) : null;

$rootshakers_album_year = $rootshakers_press['album_facts']['Sortie'] ?? '';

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
    'album' => [
      'cover' => $rootshakers_press['album_cover'] ?? 0,
      'caption' => trim('Rootshakers, album éponyme ' . $rootshakers_album_year),
    ],
    // Streaming links, album first.
    'platforms' => array_values(array_filter(array_map(
      static fn(string $slug): ?array => array_column(rootshakers_get_social_links(), null, 'slug')[$slug] ?? null,
      ['spotify', 'soundcloud', 'youtube']
    ))),
  ]);

  get_template_part('template-parts/front/band', null, [
    'intro' => $rootshakers_press['intro'] ?? '',
    'members' => $rootshakers_press['members'] ?? [],
    'press_url' => $rootshakers_press_page ? get_permalink($rootshakers_press_page) : '',
  ]);

  get_template_part('template-parts/front/gallery', null, [
    'image_ids' => rootshakers_get_gallery_ids($rootshakers_page_id),
  ]);

  // Contact and social links are in footer.php (shown on every page).
  ?>
</main>

<?php
get_footer();
