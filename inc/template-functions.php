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
