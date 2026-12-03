<?php

require_once get_template_directory() . '/inc/security.php';

add_action('wp_enqueue_scripts', function () {

  wp_enqueue_style(
    'parent-style',
    get_template_directory_uri() . '/style.css',
    [],
    filemtime(get_template_directory() . '/style.css')
  );

  wp_enqueue_style(
    'child-style',
    get_stylesheet_directory_uri() . '/style.css',
    ['parent-style'],
    filemtime(get_stylesheet_directory() . '/style.css')
  );

  wp_enqueue_style(
    'google-fonts',
    'https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&family=DM+Serif+Display:ital@0;1&display=swap',
    [],
    null
  );

  wp_enqueue_script(
    'mytheme-main',
    get_stylesheet_directory_uri() . '/main.js',
    [],
    filemtime(get_stylesheet_directory() . '/main.js'),
    ['in_footer' => true]
  );
});

add_action('after_setup_theme', function () {
  add_theme_support('custom-logo', [
    'height'      => 80,
    'width'       => 200,
    'flex-height' => true,
    'flex-width'  => true,
  ]);
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
});

function register_concert_cpt()
{
  register_post_type('concert', [
    'labels' => [
      'name' => 'Concerts',
      'singular_name' => 'Concert',
      'add_new' => 'Ajouter un concert',
      'add_new_item' => 'Ajouter un nouveau concert',
      'edit_item' => 'Modifier le concert',
      'menu_name' => 'Concerts'
    ],
    // Concerts are only displayed in the front page table:
    // no single pages, no archive, but still editable in the admin.
    'public' => false,
    'show_ui' => true,
    'show_in_menu' => true,
    'show_in_rest' => true, // required by the block editor
    'has_archive' => false,
    'rewrite' => false,
    'query_var' => false,
    'menu_icon' => 'dashicons-tickets-alt',
    'supports' => ['title', 'editor', 'thumbnail'],
  ]);
}
add_action('init', 'register_concert_cpt');
