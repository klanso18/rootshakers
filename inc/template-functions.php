<?php

/**
 * Data helpers used by the templates.
 *
 * Templates only display data: queries and ACF parsing live here.
 * Returned values are raw: escape them when printing (esc_html, esc_url…).
 *
 * @package MyTheme
 */

if (! defined('ABSPATH')) {
  exit;
}

/**
 * URL of a file in the theme assets/ folder.
 */
function rootshakers_asset_url(string $file): string
{
  return get_theme_file_uri('assets/' . ltrim($file, '/'));
}

/**
 * Normalize an ACF "link" field value.
 *
 * @return array{url: string, title: string, target: string}|null
 */
function rootshakers_normalize_link(mixed $link): ?array
{
  if (is_string($link) && $link !== '') {
    return ['url' => $link, 'title' => '', 'target' => ''];
  }

  if (! is_array($link) || empty($link['url'])) {
    return null;
  }

  return [
    'url' => (string) $link['url'],
    'title' => (string) ($link['title'] ?? ''),
    'target' => (string) ($link['target'] ?? ''),
  ];
}

/**
 * URL of an ACF "file" field, whatever its return format (array, ID or URL).
 */
function rootshakers_file_url(mixed $file): string
{
  if (is_array($file)) {
    return (string) ($file['url'] ?? '');
  }

  if (is_numeric($file)) {
    return (string) wp_get_attachment_url((int) $file);
  }

  return is_string($file) ? $file : '';
}

/**
 * Upcoming concerts (today included), sorted by date.
 *
 * @return list<array{
 *   title: string,
 *   date: DateTimeImmutable|null,
 *   city: string,
 *   venue: string,
 *   link: array{url: string, title: string, target: string}|null
 * }>
 */
function rootshakers_get_upcoming_concerts(): array
{
  // current_time() uses the site timezone (Settings > General), date() would use UTC.
  $today = current_time('Ymd');

  $posts = get_posts([
    'post_type' => 'concert',
    'post_status' => 'publish',
    'posts_per_page' => -1,
    'no_found_rows' => true,
    'meta_key' => 'concert_date',
    'orderby' => 'meta_value_num',
    'order' => 'ASC',
    'meta_type' => 'NUMERIC',
    'meta_query' => [
      [
        'key' => 'concert_date',
        'value' => $today,
        'compare' => '>=',
      ],
    ],
  ]);

  $concerts = [];

  foreach ($posts as $post) {
    $raw_date = (string) get_field('concert_date', $post->ID);
    $date = $raw_date !== '' ? DateTimeImmutable::createFromFormat('Ymd', $raw_date) : false;

    $concerts[] = [
      'title' => get_the_title($post),
      'date' => $date ?: null,
      'city' => (string) get_field('concert_city', $post->ID),
      'venue' => (string) get_field('concert_venue', $post->ID),
      'link' => rootshakers_normalize_link(get_field('concert_link', $post->ID)),
    ];
  }

  return $concerts;
}

/**
 * Tracks of the "Musique" field group: only those with a title AND a file.
 *
 * @return list<array{title: string, url: string}>
 */
function rootshakers_get_tracks(int $page_id, int $max = 6): array
{
  $tracks = [];

  for ($i = 1; $i <= $max; $i++) {
    $title = (string) get_field("track_{$i}_title", $page_id);
    $url = rootshakers_file_url(get_field("track_{$i}_file", $page_id));

    if ($title !== '' && $url !== '') {
      $tracks[] = ['title' => $title, 'url' => $url];
    }
  }

  return $tracks;
}

/**
 * ID of the static front page (holds the Contact and Music ACF fields).
 */
function rootshakers_front_page_id(): int
{
  return (int) get_option('page_on_front');
}

/**
 * Booking e-mail, from the "Contact" field group of the front page.
 */
function rootshakers_get_contact_email(): string
{
  $email = (string) get_field('contact_email', rootshakers_front_page_id());

  return is_email($email) ? $email : '';
}

/**
 * Social links filled in the "Contact" field group. Empty fields are skipped.
 *
 * @return list<array{slug: string, label: string, url: string}>
 */
function rootshakers_get_social_links(): array
{
  // Label and default URL (same defaults as the ACF fields). The default is used
  // when the field has never been saved or the field group is not synced yet
  // (get_field() returns null). An emptied field returns '' and hides the icon.
  $networks = [
    'instagram' => ['Instagram', 'https://www.instagram.com/rootshakers/'],
    'facebook' => ['Facebook', 'https://www.facebook.com/p/Rootshakers-61550845088458/'],
    'youtube' => ['YouTube', 'https://www.youtube.com/@mattboud9744'],
    'soundcloud' => ['SoundCloud', 'https://on.soundcloud.com/UTv1yTVALoHIjOWAud'],
    'spotify' => ['Spotify', 'https://open.spotify.com/album/5efPyXT75wCJrvSnMviAQM'],
  ];

  $links = [];

  foreach ($networks as $slug => [$label, $default]) {
    $value = get_field("social_{$slug}", rootshakers_front_page_id());
    $url = $value === null ? $default : (string) $value;

    if ($url !== '') {
      $links[] = ['slug' => $slug, 'label' => $label, 'url' => $url];
    }
  }

  return $links;
}

/**
 * Inline SVG icon (static markup, safe to print). Decorative: the link
 * around it carries the accessible name.
 */
function rootshakers_icon(string $name): string
{
  $icons = [
    'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="17.5" cy="6.5" r="1.1" fill="currentColor"/>',
    'facebook' => '<path fill="currentColor" d="M14 8h3V4h-3c-2.8 0-4.5 1.8-4.5 4.6V11H7v4h2.5v7h4v-7H17l.5-4h-4V9c0-.6.4-1 1-1z"/>',
    'youtube' => '<path fill="currentColor" d="M22 8.2c-.2-1.6-1-2.6-2.6-2.8C17 5 12 5 12 5s-5 0-7.4.4C3 5.6 2.2 6.6 2 8.2 1.8 9.5 1.8 12 1.8 12s0 2.5.2 3.8c.2 1.6 1 2.6 2.6 2.8C7 19 12 19 12 19s5 0 7.4-.4c1.6-.2 2.4-1.2 2.6-2.8.2-1.3.2-3.8.2-3.8s0-2.5-.2-3.8zM10 15V9l5.2 3L10 15z"/>',
    'soundcloud' => '<path fill="currentColor" d="M2 14.5h1v3H2zM4 13h1v4.5H4zM6 12h1v5.5H6zM8 11h1v6.5H8zM10 9h1v8.5h-1zM12 8.2c.8-.5 1.7-.7 2.7-.7 3 0 5.4 2.2 5.7 5.1a2.7 2.7 0 0 1-.4 5.4H12V8.2z"/>',
    'spotify' => '<circle cx="12" cy="12" r="9.5" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M7 9.5c3.5-1 7.3-.6 10 1M7.5 12.8c2.9-.8 5.9-.5 8.3.9M8 15.8c2.3-.6 4.5-.4 6.4.7" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>',
    'menu' => '<path d="M3 7h18M3 12h18M3 17h18" fill="none" stroke="currentColor" stroke-width="2"/>',
    'close' => '<path d="M5 5l14 14M19 5L5 19" fill="none" stroke="currentColor" stroke-width="2"/>',
  ];

  if (! isset($icons[$name])) {
    return '';
  }

  return '<svg class="icon icon--' . esc_attr($name) . '" width="22" height="22" viewBox="0 0 24 24" aria-hidden="true" focusable="false">' . $icons[$name] . '</svg>';
}

/**
 * Default primary menu, shown until the admin assigns a menu to the
 * "primary" location: anchors to the front page sections + the press page.
 */
function rootshakers_primary_menu_fallback(): void
{
  $items = [
    ['url' => home_url('/#concerts'), 'label' => 'Concerts'],
    ['url' => home_url('/#musique'), 'label' => 'Musique'],
    ['url' => home_url('/#galerie'), 'label' => 'Galerie'],
  ];

  $press = get_page_by_path('presse');
  if ($press instanceof WP_Post && $press->post_status === 'publish') {
    $items[] = ['url' => get_permalink($press), 'label' => 'Presse'];
  }

  echo '<ul class="site-nav__links">';
  foreach ($items as $item) {
    printf('<li><a href="%s">%s</a></li>', esc_url($item['url']), esc_html($item['label']));
  }
  echo '</ul>';
}

/**
 * Default footer menu: privacy policy (if published) and legal notice
 * (page with the slug "mentions-legales", if published).
 */
function rootshakers_footer_menu_fallback(): void
{
  $items = [];

  $legal = get_page_by_path('mentions-legales');
  if ($legal instanceof WP_Post && $legal->post_status === 'publish') {
    $items[] = ['url' => get_permalink($legal), 'label' => get_the_title($legal)];
  }

  $privacy_url = get_privacy_policy_url(); // Empty if the page is not published.
  if ($privacy_url !== '') {
    $items[] = ['url' => $privacy_url, 'label' => 'Confidentialité'];
  }

  if (! $items) {
    return;
  }

  echo '<ul class="site-footer__links">';
  foreach ($items as $item) {
    printf('<li><a href="%s">%s</a></li>', esc_url($item['url']), esc_html($item['label']));
  }
  echo '</ul>';
}
