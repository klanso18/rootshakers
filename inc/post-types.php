<?php

/**
 * Custom post types.
 *
 * @package MyTheme
 */

if (! defined('ABSPATH')) {
  exit;
}

function rootshakers_register_concert_post_type(): void
{
  register_post_type('concert', [
    'labels' => [
      'name' => 'Concerts',
      'singular_name' => 'Concert',
      'add_new' => 'Ajouter un concert',
      'add_new_item' => 'Ajouter un nouveau concert',
      'edit_item' => 'Modifier le concert',
      'menu_name' => 'Concerts',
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
add_action('init', 'rootshakers_register_concert_post_type');
