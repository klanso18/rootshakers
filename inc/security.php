<?php

/**
 * Security hardening.
 *
 * Prevents user enumeration: by default WordPress exposes login names
 * (user_nicename) through the REST API, author archives and oEmbed data.
 *
 * @package MyTheme
 */

if (! defined('ABSPATH')) {
  exit;
}

/**
 * Hide the users REST endpoints from visitors who are not logged in.
 * Logged-in users keep them (the block editor needs them).
 */
add_filter('rest_endpoints', function (array $endpoints): array {
  if (is_user_logged_in()) {
    return $endpoints;
  }

  foreach (array_keys($endpoints) as $route) {
    if (str_starts_with($route, '/wp/v2/users')) {
      unset($endpoints[$route]);
    }
  }

  return $endpoints;
});

/**
 * Disable author archives (/?author=N and /author/<login>/):
 * the site has no author pages, they only leak login names.
 * Priority 1 so it runs before redirect_canonical (priority 10).
 */
add_action('template_redirect', function (): void {
  if (is_author() || isset($_GET['author'])) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
    wp_safe_redirect(home_url('/'), 301);
    exit;
  }
}, 1);

/**
 * Remove author name and URL from oEmbed responses.
 */
add_filter('oembed_response_data', function (array $data): array {
  unset($data['author_name'], $data['author_url']);

  return $data;
});
