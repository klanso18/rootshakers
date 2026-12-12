<?php

/**
 * Advanced Custom Fields: Local JSON.
 *
 * Field groups are saved as JSON files in acf-json/ so their structure
 * is versioned with Git and deployed with the theme. Values entered by
 * the admin stay in the database.
 *
 * After a deployment that changes a field group, go to
 * ACF > Field Groups and click "Sync" on the groups marked as available.
 *
 * @link https://www.advancedcustomfields.com/resources/local-json/
 *
 * @package MyTheme
 */

if (! defined('ABSPATH')) {
  exit;
}

add_filter('acf/settings/save_json', function (): string {
  return get_theme_file_path('acf-json');
});

add_filter('acf/settings/load_json', function (array $paths): array {
  // Replace the default path (theme/acf-json) explicitly, so the location
  // does not depend on ACF defaults.
  return [get_theme_file_path('acf-json')];
});
