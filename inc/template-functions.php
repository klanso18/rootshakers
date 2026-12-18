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
 * get_field() that falls back to the field's default value.
 *
 * ACF returns null for a field that has never been saved: its "default value"
 * only pre-fills the admin form. Here the default (from acf-json/) is used
 * until the admin saves the page. An emptied field returns '' and stays empty.
 */
function rootshakers_get_field(string $name, int $post_id): mixed
{
  $value = get_field($name, $post_id);

  if ($value === null && function_exists('acf_get_field')) {
    $field = acf_get_field($name);
    $value = $field['default_value'] ?? null;
  }

  return $value;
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
  // Default URLs live in the ACF field definitions (acf-json/).
  $networks = [
    'instagram' => 'Instagram',
    'facebook' => 'Facebook',
    'youtube' => 'YouTube',
    'soundcloud' => 'SoundCloud',
    'spotify' => 'Spotify',
  ];

  $links = [];

  foreach ($networks as $slug => $label) {
    $url = (string) rootshakers_get_field("social_{$slug}", rootshakers_front_page_id());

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

  $press = rootshakers_get_press_page();
  if ($press) {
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

/**
 * Published page using the "Dossier de presse" template, if any.
 * Looked up by template rather than by slug, so renaming the page is safe.
 */
function rootshakers_get_press_page(): ?WP_Post
{
  $pages = get_pages([
    'meta_key' => '_wp_page_template',
    'meta_value' => 'template-presse.php',
    'post_status' => 'publish',
    'number' => 1,
  ]);

  return $pages[0] ?? null;
}

/**
 * Downloadable file description for the press "media" section.
 *
 * @return array{id: int, url: string, label: string, meta: string}|null
 */
function rootshakers_press_download(int $attachment_id, string $label): ?array
{
  if (! $attachment_id || ! wp_attachment_is_image($attachment_id)) {
    return null;
  }

  // Original upload (WordPress scales images above 2560 px and keeps the original).
  $url = wp_get_original_image_url($attachment_id) ?: (string) wp_get_attachment_url($attachment_id);
  $meta = wp_get_attachment_metadata($attachment_id);
  $format = strtoupper((string) pathinfo($url, PATHINFO_EXTENSION));
  $size = ! empty($meta['width']) ? sprintf('%s, %d × %d px', $format, $meta['width'], $meta['height']) : $format;

  return ['id' => $attachment_id, 'url' => $url, 'label' => $label, 'meta' => $size];
}

/**
 * All the content of the press page, with empty values when a field is not filled.
 *
 * @return array<string, mixed>
 */
function rootshakers_get_press_data(int $page_id): array
{
  $field = static fn(string $name): mixed => rootshakers_get_field("press_{$name}", $page_id);
  $text = static fn(string $name): string => trim((string) $field($name));
  $image = static fn(string $name): int => (int) $field($name);

  $members = [];
  for ($i = 1; $i <= 3; $i++) {
    $name = $text("member_{$i}_name");
    if ($name !== '') {
      $members[] = [
        'name' => $name,
        'role' => $text("member_{$i}_role"),
        'bio' => $text("member_{$i}_bio"),
        'photo' => $image("member_{$i}_photo"),
      ];
    }
  }

  $facts = array_filter([
    'Sortie' => $text('album_year'),
    'Titres' => $text('album_tracks'),
    'Enregistrement' => $text('album_recording'),
    'Mixage et mastering' => $text('album_mixing'),
  ], static fn(string $value): bool => $value !== '');

  $pdf = $field('pdf');
  $pdf = is_array($pdf) && ! empty($pdf['url']) ? [
    'url' => (string) $pdf['url'],
    'size' => ! empty($pdf['filesize']) ? size_format((int) $pdf['filesize'], 1) : '',
  ] : null;

  $logo = $image('logo') ?: (int) get_theme_mod('custom_logo');

  $downloads = array_values(array_filter([
    rootshakers_press_download($image('band_photo'), 'Photo du groupe'),
    rootshakers_press_download($image('live_photo'), 'Photo live'),
    rootshakers_press_download($image('album_cover'), "Pochette de l'album"),
    ...array_map(
      static fn(array $member): ?array => rootshakers_press_download($member['photo'], $member['name']),
      $members
    ),
    rootshakers_press_download($logo, 'Logo'),
  ]));

  return [
    'intro' => $text('intro'),
    'pdf' => $pdf,
    'band_text' => (string) $field('band_text'),
    'band_photo' => $image('band_photo'),
    'album_cover' => $image('album_cover'),
    'album_text' => $text('album_text'),
    'album_facts' => $facts,
    'album_note' => $text('album_note'),
    'members' => $members,
    'live_title' => $text('live_title'),
    // wpautop(): the default value is plain text; a saved value is already formatted (no double <p>).
    'live_text' => wpautop((string) $field('live_text')),
    'live_photo' => $image('live_photo'),
    'media_note' => $text('media_note'),
    'downloads' => $downloads,
    'logo_id' => $logo,
  ];
}

/**
 * French abbreviated month name (the site is French only: no dependency
 * on the installed translation files).
 */
function rootshakers_month_abbr(int $month): string
{
  $months = [1 => 'janv.', 'févr.', 'mars', 'avr.', 'mai', 'juin', 'juil.', 'août', 'sept.', 'oct.', 'nov.', 'déc.'];

  return $months[$month] ?? '';
}

/**
 * schema.org MusicEvent data for the upcoming concerts (JSON-LD).
 *
 * @param array $concerts See rootshakers_get_upcoming_concerts().
 * @return array<string, mixed>
 * @link https://developers.google.com/search/docs/appearance/structured-data/event
 */
function rootshakers_concerts_schema(array $concerts): array
{
  $performer = ['@type' => 'MusicGroup', 'name' => 'Rootshakers', 'url' => home_url('/')];
  $events = [];

  foreach ($concerts as $concert) {
    if (! $concert['date'] || $concert['city'] === '') {
      continue; // startDate and location are required by Google.
    }

    $event = [
      '@type' => 'MusicEvent',
      'name' => $concert['title'] !== '' ? wp_strip_all_tags($concert['title']) : 'Rootshakers à ' . $concert['city'],
      'startDate' => $concert['date']->format('Y-m-d'),
      'eventStatus' => 'https://schema.org/EventScheduled',
      'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
      'location' => [
        '@type' => 'Place',
        'name' => $concert['venue'] !== '' ? $concert['venue'] : $concert['city'],
        'address' => [
          '@type' => 'PostalAddress',
          'addressLocality' => $concert['city'],
          'addressCountry' => 'FR',
        ],
      ],
      'performer' => $performer,
    ];

    if ($concert['link']) {
      $event['offers'] = ['@type' => 'Offer', 'url' => $concert['link']['url']];
    }

    $events[] = $event;
  }

  return ['@context' => 'https://schema.org', '@graph' => $events];
}

/**
 * Attachment IDs of the first gallery (block or shortcode) of a page.
 *
 * @return int[]
 */
function rootshakers_get_gallery_ids(int $page_id): array
{
  $gallery = get_post_gallery($page_id, false);
  $ids = is_array($gallery) && ! empty($gallery['ids']) ? explode(',', (string) $gallery['ids']) : [];

  return array_values(array_filter(array_map('intval', $ids), 'wp_attachment_is_image'));
}
