<?php

/**
 * Front-end styles, scripts and fonts.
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
    'mytheme-main',
    get_theme_file_uri('assets/css/main.css'),
    [],
    rootshakers_asset_version('assets/css/main.css')
  );

  wp_enqueue_script(
    'mytheme-main',
    get_theme_file_uri('main.js'),
    [],
    rootshakers_asset_version('main.js'),
    ['in_footer' => true]
  );
});

/**
 * Preload the self-hosted fonts: the browser fetches them in parallel with
 * the CSS instead of discovering them only after parsing it.
 * `crossorigin` is required for fonts, even on the same domain.
 */
add_action('wp_head', function (): void {
  foreach (['oswald-latin-var.woff2', 'inter-latin-var.woff2'] as $font) {
    printf(
      '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
      esc_url(get_theme_file_uri('assets/fonts/' . $font))
    );
  }
}, 1);
