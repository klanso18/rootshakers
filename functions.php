<?php

/**
 * Theme bootstrap: only loads the files in inc/.
 * Each file handles one concern (setup, assets, post types, security).
 *
 * @package MyTheme
 */

if (! defined('ABSPATH')) {
  exit;
}

$rootshakers_includes = [
  'inc/setup.php',
  'inc/assets.php',
  'inc/post-types.php',
  'inc/acf.php',
  'inc/template-functions.php',
  'inc/admin.php',
  'inc/security.php',
];

foreach ($rootshakers_includes as $rootshakers_file) {
  require_once get_theme_file_path($rootshakers_file);
}

unset($rootshakers_includes, $rootshakers_file);
