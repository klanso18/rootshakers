<?php

/**
 * Front page: upcoming concerts.
 *
 * @var array $args {
 *   @type array $concerts See rootshakers_get_upcoming_concerts().
 * }
 *
 * @package MyTheme
 */

if (! defined('ABSPATH')) {
  exit;
}

$concerts = $args['concerts'] ?? [];
?>
<section id="concerts" class="section" aria-labelledby="concerts-title">
  <div class="container">
    <h2 class="section-title" id="concerts-title">Concerts</h2>

    <?php if ($concerts) : ?>
      <ul class="gigs">
        <?php foreach ($concerts as $concert) : ?>
          <li class="gig">
            <?php if ($concert['date']) : ?>
              <time class="gig__date" datetime="<?php echo esc_attr($concert['date']->format('Y-m-d')); ?>">
                <span class="gig__day"><?php echo esc_html($concert['date']->format('j')); ?></span>
                <span class="gig__month"><?php echo esc_html(rootshakers_month_abbr((int) $concert['date']->format('n'))); ?></span>
                <span class="gig__year"><?php echo esc_html($concert['date']->format('Y')); ?></span>
              </time>
            <?php endif; ?>

            <div class="gig__place">
              <p class="gig__city"><?php echo esc_html($concert['city']); ?></p>
              <?php if ($concert['venue'] !== '') : ?>
                <p class="gig__venue"><?php echo esc_html($concert['venue']); ?></p>
              <?php endif; ?>
            </div>

            <div class="gig__action">
              <?php if ($concert['link']) : ?>
                <a class="button"
                  href="<?php echo esc_url($concert['link']['url']); ?>"
                  <?php if ($concert['link']['target'] === '_blank') : ?>target="_blank" rel="noopener noreferrer"<?php endif; ?>>
                  <?php echo esc_html($concert['link']['title'] ?: 'Billets'); ?>
                  <?php if ($concert['link']['target'] === '_blank') : ?><span class="visually-hidden"> (nouvel onglet)</span><?php endif; ?>
                </a>
              <?php endif; ?>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>

      <?php // Structured data for search engines (schema.org MusicEvent). ?>
      <script type="application/ld+json"><?php echo wp_json_encode(rootshakers_concerts_schema($concerts), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG); ?></script>
    <?php else : ?>
      <div class="gigs-empty">
        <div>
          <p class="gigs-empty__title">Pas de date prévue pour le moment.</p>
          <p class="gigs-empty__text">Vous programmez une salle, un bar ou un festival ? Le groupe répond à toutes les demandes.</p>
        </div>
        <a class="button button--accent" href="#contact">Contacter le groupe</a>
      </div>
    <?php endif; ?>
  </div>
</section>
