<?php

/**
 * Admin screen tweaks for the band's administrator.
 *
 * @package MyTheme
 */

if (! defined('ABSPATH')) {
  exit;
}

/**
 * The press page is built only from ACF fields: open it in the classic editor,
 * which shows the fields without an unused block editor canvas.
 * Note: the template must be chosen (and saved) once in the block editor first.
 */
add_filter('use_block_editor_for_post', function (bool $use_block_editor, WP_Post $post): bool {
  if (get_page_template_slug($post) === 'template-presse.php') {
    return false;
  }

  return $use_block_editor;
}, 10, 2);
