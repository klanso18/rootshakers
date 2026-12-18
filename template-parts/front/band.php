<?php

/**
 * Front page: the band (short bio + members), from the press page fields,
 * so the admin edits this content in one place only.
 *
 * @var array $args {
 *   @type string  $intro     Short bio.
 *   @type array   $members   See rootshakers_get_press_data().
 *   @type string  $press_url Press page URL.
 * }
 *
 * @package MyTheme
 */

if (! defined('ABSPATH')) {
  exit;
}

$members = $args['members'] ?? [];

if (! $members) {
  return;
}
?>
<section id="groupe" class="section" aria-labelledby="groupe-title">
  <div class="container">
    <div class="band__intro">
      <h2 class="section-title" id="groupe-title">Le groupe</h2>
      <?php if (($args['intro'] ?? '') !== '') : ?>
        <p class="band__lead"><?php echo esc_html($args['intro']); ?></p>
      <?php endif; ?>
    </div>

    <ul class="band__members">
      <?php foreach ($members as $member) : ?>
        <li class="band-member">
          <?php
          if ($member['photo']) {
            echo wp_get_attachment_image($member['photo'], 'medium_large', false, [
              'class' => 'band-member__photo',
              'loading' => 'lazy',
              'sizes' => '(min-width: 54rem) 360px, 120px',
            ]);
          }
          ?>
          <div>
            <h3 class="band-member__name"><?php echo esc_html($member['name']); ?></h3>
            <?php if ($member['role'] !== '') : ?>
              <p class="band-member__role"><?php echo esc_html($member['role']); ?></p>
            <?php endif; ?>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>

    <?php if (! empty($args['press_url'])) : ?>
      <p class="band__more">
        <a class="text-link" href="<?php echo esc_url($args['press_url']); ?>">Lire le dossier de presse</a>
      </p>
    <?php endif; ?>
  </div>
</section>
