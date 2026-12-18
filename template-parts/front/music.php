<?php

/**
 * Front page: album and playlist.
 *
 * @var array $args {
 *   @type array $tracks    See rootshakers_get_tracks().
 *   @type array $album     Cover ID, caption.
 *   @type array $platforms Streaming links (subset of rootshakers_get_social_links()).
 * }
 *
 * @package MyTheme
 */

if (! defined('ABSPATH')) {
  exit;
}

$tracks = $args['tracks'] ?? [];
$album = $args['album'] ?? ['cover' => 0, 'caption' => ''];
$platforms = $args['platforms'] ?? [];

$platform_labels = [
  'spotify' => "L'album sur Spotify",
  'soundcloud' => 'Écouter sur SoundCloud',
  'youtube' => 'Voir les vidéos sur YouTube',
];
?>
<section id="musique" class="section section--surface" aria-labelledby="musique-title">
  <div class="container">
    <h2 class="section-title" id="musique-title">Musique</h2>

    <div class="music<?php echo $album['cover'] ? '' : ' music--no-album'; ?>">
      <?php if ($album['cover']) : ?>
        <figure class="album">
          <?php
          echo wp_get_attachment_image($album['cover'], 'large', false, [
            'class' => 'album__cover',
            'loading' => 'lazy',
            'sizes' => '(min-width: 54rem) 460px, 92vw',
          ]);
          ?>
          <?php if ($album['caption'] !== '') : ?>
            <figcaption class="album__caption"><?php echo esc_html($album['caption']); ?></figcaption>
          <?php endif; ?>
        </figure>
      <?php endif; ?>

      <div class="music__player">
        <?php if ($tracks) : ?>
          <ol class="tracks">
            <?php foreach ($tracks as $index => $track) : ?>
              <li>
                <button class="track" type="button" aria-pressed="false" data-src="<?php echo esc_url($track['url']); ?>">
                  <span class="track__no" aria-hidden="true"><?php echo (int) $index + 1; ?></span>
                  <span class="track__title"><?php echo esc_html($track['title']); ?></span>
                  <span class="track__icon" aria-hidden="true">
                    <svg class="track__play" width="12" height="12" viewBox="0 0 12 12"><path fill="currentColor" d="M3 1l8 5-8 5z"/></svg>
                    <svg class="track__pause" width="12" height="12" viewBox="0 0 12 12"><path fill="currentColor" d="M2 1h3v10H2zM7 1h3v10H7z"/></svg>
                  </span>
                </button>
              </li>
            <?php endforeach; ?>
          </ol>

          <div class="player">
            <p class="player__now" aria-live="polite">
              <span class="player__label">Choisissez un morceau</span>
              <span class="player__title"></span>
            </p>
            <audio class="player__audio" controls preload="none"></audio>
          </div>
        <?php endif; ?>

        <?php if ($platforms) : ?>
          <ul class="platforms">
            <?php foreach ($platforms as $platform) : ?>
              <li>
                <a class="text-link" href="<?php echo esc_url($platform['url']); ?>" target="_blank" rel="noopener noreferrer">
                  <?php echo esc_html($platform_labels[$platform['slug']] ?? $platform['label']); ?><span class="visually-hidden"> (nouvel onglet)</span>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
