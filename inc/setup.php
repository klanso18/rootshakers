<?php

/**
 * Theme setup: supported WordPress features.
 *
 * @package MyTheme
 */

if (! defined('ABSPATH')) {
  exit;
}

add_action('after_setup_theme', function (): void {
  add_theme_support('custom-logo', [
    'height'      => 80,
    'width'       => 200,
    'flex-height' => true,
    'flex-width'  => true,
  ]);
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');

  // Menus managed by the admin in Appearance > Menus.
  register_nav_menus([
    'primary' => 'Menu principal (barre du haut)',
    'footer' => 'Pied de page (liens légaux)',
  ]);
});
