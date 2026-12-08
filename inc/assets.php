<?php

/**
 * Front-end styles and scripts.
 *
 * @package MyTheme
 */

if (! defined('ABSPATH')) {
  exit;
}

/**
 * Cache-busting version: the file modification time, so browsers
 * download a file again as soon as it changes.
 */
function rootshakers_asset_version(string $relative_path): string
{
  $path = get_theme_file_path($relative_path);

  return file_exists($path) ? (string) filemtime($path) : wp_get_theme()->get('Version');
}

add_action('wp_enqueue_scripts', function (): void {
  wp_enqueue_style(
    'google-fonts',
    'https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&family=DM+Serif+Display:ital@0;1&display=swap',
    [],
    null
  );

  wp_enqueue_style(
    'mytheme-style',
    get_theme_file_uri('style.css'),
    ['google-fonts'],
    rootshakers_asset_version('style.css')
  );

  wp_enqueue_script(
    'mytheme-main',
    get_theme_file_uri('main.js'),
    [],
    rootshakers_asset_version('main.js'),
    ['in_footer' => true]
  );
});
