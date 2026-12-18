<?php

/**
 * Template Name: Dossier de presse
 *
 * Press kit page (EPK): content comes from the "Dossier de presse" ACF group.
 * Each section is hidden when its fields are empty.
 *
 * @package MyTheme
 */

if (! defined('ABSPATH')) {
  exit;
}

get_header();

$rootshakers_press = rootshakers_get_press_data(get_the_ID());
$rootshakers_email = rootshakers_get_contact_email();
$rootshakers_socials = rootshakers_get_social_links();

/**
 * Image helper for this template: responsive <img> (srcset) with lazy loading.
 */
$rootshakers_img = static function (int $id, string $size, string $sizes, string $alt = ''): string {
  if (! $id) {
    return '';
  }

  $attributes = ['loading' => 'lazy', 'sizes' => $sizes];
  if ($alt !== '') {
    $attributes['alt'] = $alt; // Otherwise WordPress uses the alt text from the media library.
  }

  return wp_get_attachment_image($id, $size, false, $attributes);
};
?>

<main class="press">

  <section class="press-head" aria-labelledby="press-title">
    <div class="container">
      <h1 class="press-head__title" id="press-title"><?php the_title(); ?></h1>

      <?php if ($rootshakers_press['intro'] !== '') : ?>
        <p class="press-head__intro"><?php echo esc_html($rootshakers_press['intro']); ?></p>
      <?php endif; ?>

      <p class="press-head__meta">
        Mis à jour en <?php echo esc_html(get_the_modified_date('F Y')); ?>
      </p>

      <div class="button-row">
        <?php if ($rootshakers_press['pdf']) : ?>
          <a class="button button--accent" href="<?php echo esc_url($rootshakers_press['pdf']['url']); ?>" download>
            Télécharger le dossier (PDF<?php echo $rootshakers_press['pdf']['size'] ? ', ' . esc_html($rootshakers_press['pdf']['size']) : ''; ?>)
          </a>
        <?php endif; ?>
        <?php if ($rootshakers_email) : ?>
          <a class="button" href="#contact">Contacter le groupe</a>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <?php if ($rootshakers_press['band_text'] !== '') : ?>
    <section class="press-section" aria-labelledby="press-band">
      <div class="container split">
        <div>
          <h2 class="section-title" id="press-band">Le groupe</h2>
          <div class="prose"><?php echo wp_kses_post($rootshakers_press['band_text']); ?></div>
        </div>
        <?php echo $rootshakers_img($rootshakers_press['band_photo'], 'large', '(min-width: 54rem) 50vw, 100vw', 'Les trois musiciens de Rootshakers'); // phpcs:ignore WordPress.Security.EscapeOutput -- core image markup ?>
      </div>
    </section>
  <?php endif; ?>

  <?php if ($rootshakers_press['album_text'] !== '' || $rootshakers_press['album_cover']) : ?>
    <section class="press-section press-section--surface" aria-labelledby="press-album">
      <div class="container split split--top">
        <?php echo $rootshakers_img($rootshakers_press['album_cover'], 'large', '(min-width: 54rem) 50vw, 100vw', "Pochette de l'album Rootshakers"); // phpcs:ignore WordPress.Security.EscapeOutput -- core image markup ?>
        <div>
          <h2 class="section-title" id="press-album">L'album</h2>
          <?php if ($rootshakers_press['album_text'] !== '') : ?>
            <p><?php echo esc_html($rootshakers_press['album_text']); ?></p>
          <?php endif; ?>

          <?php if ($rootshakers_press['album_facts']) : ?>
            <dl class="facts">
              <?php foreach ($rootshakers_press['album_facts'] as $rootshakers_label => $rootshakers_value) : ?>
                <div class="facts__row">
                  <dt><?php echo esc_html($rootshakers_label); ?></dt>
                  <dd><?php echo esc_html($rootshakers_value); ?></dd>
                </div>
              <?php endforeach; ?>
            </dl>
          <?php endif; ?>

          <?php if ($rootshakers_press['album_note'] !== '') : ?>
            <p class="press-note"><?php echo esc_html($rootshakers_press['album_note']); ?></p>
          <?php endif; ?>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <?php if ($rootshakers_press['members']) : ?>
    <section class="press-section" aria-labelledby="press-members">
      <div class="container">
        <h2 class="section-title" id="press-members">Les musiciens</h2>
        <div class="members">
          <?php foreach ($rootshakers_press['members'] as $rootshakers_member) : ?>
            <article class="member">
              <?php echo $rootshakers_img($rootshakers_member['photo'], 'medium_large', '(min-width: 54rem) 35vw, 100vw', $rootshakers_member['name'] . ' sur scène'); // phpcs:ignore WordPress.Security.EscapeOutput -- core image markup ?>
              <div>
                <h3 class="member__name"><?php echo esc_html($rootshakers_member['name']); ?></h3>
                <?php if ($rootshakers_member['role'] !== '') : ?>
                  <p class="member__role"><?php echo esc_html($rootshakers_member['role']); ?></p>
                <?php endif; ?>
                <?php if ($rootshakers_member['bio'] !== '') : ?>
                  <p class="member__bio"><?php echo esc_html($rootshakers_member['bio']); ?></p>
                <?php endif; ?>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <?php if ($rootshakers_press['live_title'] !== '' || $rootshakers_press['live_photo']) : ?>
    <section class="press-section press-section--surface" aria-labelledby="press-live">
      <div class="container">
        <h2 class="section-title" id="press-live">Sur scène</h2>
        <?php if ($rootshakers_press['live_photo']) : ?>
          <figure class="press-live__photo">
            <?php echo $rootshakers_img($rootshakers_press['live_photo'], 'full', '(min-width: 70rem) 1120px, 100vw', $rootshakers_press['live_title'] ? 'Rootshakers sur scène, ' . $rootshakers_press['live_title'] : ''); // phpcs:ignore WordPress.Security.EscapeOutput -- core image markup ?>
          </figure>
        <?php endif; ?>
        <div class="split split--top">
          <?php if ($rootshakers_press['live_title'] !== '') : ?>
            <h3 class="press-live__title"><?php echo esc_html($rootshakers_press['live_title']); ?></h3>
          <?php endif; ?>
          <div class="prose"><?php echo wp_kses_post($rootshakers_press['live_text']); ?></div>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <?php if ($rootshakers_socials) : ?>
    <section class="press-section" aria-labelledby="press-listen">
      <div class="container">
        <h2 class="section-title" id="press-listen">Écouter et suivre</h2>
        <ul class="facts listen">
          <?php foreach ($rootshakers_socials as $rootshakers_social) : ?>
            <li class="facts__row">
              <span><?php echo esc_html($rootshakers_social['label']); ?></span>
              <a class="text-link" href="<?php echo esc_url($rootshakers_social['url']); ?>" target="_blank" rel="noopener noreferrer">
                Ouvrir<span class="visually-hidden"> <?php echo esc_html($rootshakers_social['label']); ?> (nouvel onglet)</span>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </section>
  <?php endif; ?>

  <?php if ($rootshakers_press['downloads']) : ?>
    <section class="press-section press-section--surface" aria-labelledby="press-media">
      <div class="container">
        <h2 class="section-title" id="press-media">Médias à télécharger</h2>
        <?php if ($rootshakers_press['media_note'] !== '') : ?>
          <p class="press-note"><?php echo esc_html($rootshakers_press['media_note']); ?></p>
        <?php endif; ?>
        <ul class="downloads">
          <?php foreach ($rootshakers_press['downloads'] as $rootshakers_download) : ?>
            <li>
              <a class="download<?php echo $rootshakers_download['id'] === $rootshakers_press['logo_id'] ? ' download--contain' : ''; ?>" href="<?php echo esc_url($rootshakers_download['url']); ?>" download>
                <?php echo wp_get_attachment_image($rootshakers_download['id'], 'medium', false, ['loading' => 'lazy', 'alt' => '']); ?>
                <span class="download__name"><?php echo esc_html($rootshakers_download['label']); ?></span>
                <span class="download__meta"><?php echo esc_html($rootshakers_download['meta']); ?></span>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </section>
  <?php endif; ?>

</main>

<?php
get_footer();
