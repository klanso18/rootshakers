<?php

/**
 * Front page: photo gallery (images of the Gallery block in the page content).
 *
 * @var array $args {
 *   @type string[] $images Image URLs.
 * }
 *
 * @package MyTheme
 */

if (! defined('ABSPATH')) {
  exit;
}

$images = $args['images'] ?? [];
?>
<section id="gallery" class="section section-dark">
  <div class="container">
    <h2 class="section-title">Galerie</h2>
    <div class="wrapper">
      <?php if ($images) : ?>
        <div class="gallery-grid">
          <?php foreach ($images as $img_url) : ?>
            <div class="gallery-card">
              <img src="<?php echo esc_url($img_url); ?>" alt="Photo du groupe Rootshakers">
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>
