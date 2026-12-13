<?php

/**
 * Front page: playlist and audio player.
 *
 * @var array $args {
 *   @type array $tracks See rootshakers_get_tracks().
 * }
 *
 * @package MyTheme
 */

if (! defined('ABSPATH')) {
  exit;
}

$tracks = $args['tracks'] ?? [];
?>
<section id="musique" class="section section-light">
  <div class="container">
    <h2 class="section-title">Musique</h2>
    <div class="wrapper">
      <div class="flex-col">
        <ul class="playlist">
          <?php foreach ($tracks as $track) : ?>
            <li data-src="<?php echo esc_url($track['url']); ?>">
              <img
                src="<?php echo esc_url(rootshakers_asset_url('play-icon-blk.png')); ?>"
                class="play-icon"
                alt="Play">
              <?php echo esc_html($track['title']); ?>
            </li>
          <?php endforeach; ?>
        </ul>
        <audio id="audio-player" controls></audio>
      </div>
    </div>
  </div>
</section>
