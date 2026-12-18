<?php

/**
 * Front page: photo gallery (images of the Gallery block in the page content).
 *
 * @var array $args {
 *   @type int[] $image_ids Attachment IDs, in the gallery order.
 * }
 *
 * @package MyTheme
 */

if (! defined('ABSPATH')) {
  exit;
}

$image_ids = $args['image_ids'] ?? [];

if (! $image_ids) {
  return;
}
?>
<section id="galerie" class="section" aria-labelledby="galerie-title">
  <div class="container">
    <h2 class="section-title" id="galerie-title">Galerie</h2>

    <ul class="gallery">
      <?php foreach ($image_ids as $index => $image_id) : ?>
        <?php
        $full = wp_get_attachment_image_url($image_id, 'full');
        $alt = trim((string) get_post_meta($image_id, '_wp_attachment_image_alt', true)) ?: 'Photo de Rootshakers';
        ?>
        <li class="gallery__item">
          <a class="gallery__link" href="<?php echo esc_url($full); ?>" data-index="<?php echo (int) $index; ?>">
            <?php
            echo wp_get_attachment_image($image_id, $index === 0 ? 'large' : 'medium_large', false, [
              'class' => 'gallery__img',
              'alt' => $alt,
              'loading' => 'lazy',
              'sizes' => $index === 0 ? '(min-width: 54rem) 740px, 92vw' : '(min-width: 54rem) 370px, 46vw',
            ]);
            ?>
            <span class="visually-hidden">Agrandir la photo</span>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>

  <?php // Native <dialog>: focus trap, Escape key and inert background are handled by the browser. ?>
  <dialog class="lightbox" aria-label="Photo agrandie">
    <div class="lightbox__inner">
      <button class="lightbox__nav lightbox__prev" type="button" aria-label="Photo précédente">
        <svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7" fill="none" stroke="currentColor" stroke-width="2"/></svg>
      </button>
      <img class="lightbox__img" src="" alt="" hidden>
      <button class="lightbox__nav lightbox__next" type="button" aria-label="Photo suivante">
        <svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7" fill="none" stroke="currentColor" stroke-width="2"/></svg>
      </button>
    </div>
    <button class="lightbox__close" type="button" aria-label="Fermer">
      <?php echo rootshakers_icon('close'); // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG ?>
    </button>
    <p class="lightbox__count" aria-live="polite"></p>
  </dialog>
</section>
