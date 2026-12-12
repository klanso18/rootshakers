<?php

/**
 * Front page: contact e-mail and social links.
 *
 * @var array $args {
 *   @type string $email Contact e-mail (may be empty).
 * }
 *
 * @package MyTheme
 */

if (! defined('ABSPATH')) {
  exit;
}

$email = $args['email'] ?? '';

// Hardcoded for now: they will become ACF fields (see plan, R4 bis).
$social_links = [
  [
    'url' => 'https://www.instagram.com/rootshakers/',
    'icon' => 'insta-icon.png',
    'label' => 'instagram',
  ],
  [
    'url' => 'https://www.facebook.com/p/Rootshakers-61550845088458/',
    'icon' => 'fb-icon.png',
    'label' => 'facebook',
  ],
  [
    'url' => 'https://www.youtube.com/@mattboud9744',
    'icon' => 'youtube-icon.png',
    'label' => 'youtube',
  ],
  [
    'url' => 'https://soundcloud.com/rootshakers',
    'icon' => 'logo-sound-cloud-icon.png',
    'label' => 'sound-cloud',
  ],
];
?>
<section id="contact" class="section section-dark contact-section">
  <?php if ($email && is_email($email)) : ?>
    <a
      href="<?php echo esc_url('mailto:' . antispambot($email) . '?subject=' . rawurlencode('Booking Rootshakers')); ?>"
      class="contact-email">
      <?php echo esc_html(antispambot($email)); ?>
    </a>
  <?php endif; ?>

  <div class="social-icons-container">
    <div class="social-icons">
      <?php foreach ($social_links as $social) : ?>
        <a href="<?php echo esc_url($social['url']); ?>" target="_blank" rel="noopener noreferrer">
          <img
            src="<?php echo esc_url(rootshakers_asset_url($social['icon'])); ?>"
            alt="<?php echo esc_attr($social['label']); ?>"
            class="social-icon" />
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
