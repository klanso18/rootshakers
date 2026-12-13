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
<section id="concerts" class="section section-dark">
  <div class="container">
    <h2 class="section-title">Concerts</h2>
    <div class="wrapper">
      <?php if ($concerts) : ?>
        <table class="tour-table">
          <thead>
            <tr>
              <th>Date</th>
              <th>Ville</th>
              <th>Salle</th>
              <th>Lien</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($concerts as $concert) : ?>
              <tr itemscope itemtype="https://schema.org/Event">
                <td itemprop="startDate" content="<?php echo esc_attr($concert['date'] ? $concert['date']->format('Y-m-d') : ''); ?>">
                  <?php echo esc_html($concert['date'] ? $concert['date']->format('d/m/Y') : ''); ?>
                </td>
                <td itemprop="location">
                  <?php echo esc_html($concert['city']); ?>
                </td>
                <td>
                  <?php echo esc_html($concert['venue']); ?>
                </td>
                <td>
                  <?php if ($concert['link']) : ?>
                    <a href="<?php echo esc_url($concert['link']['url']); ?>"
                      target="<?php echo esc_attr($concert['link']['target'] ?: '_self'); ?>"
                      <?php echo $concert['link']['target'] === '_blank' ? 'rel="noopener noreferrer"' : ''; ?>
                      itemprop="url">
                      <?php echo esc_html($concert['link']['title'] ?: 'Tickets'); ?>
                    </a>
                  <?php endif; ?>
                </td>
                <meta itemprop="name" content="<?php echo esc_attr($concert['title']); ?>">
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php else : ?>
        <p class="tour-empty">Pas de date prévue pour le moment.</p>
      <?php endif; ?>
    </div>
  </div>
</section>
