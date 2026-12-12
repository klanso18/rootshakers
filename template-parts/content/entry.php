<?php

/**
 * Generic entry: title + content. Used by page.php and index.php.
 *
 * @var array $args {
 *   @type string $heading Heading level for the title: 'h1' (single view) or 'h2' (lists).
 * }
 *
 * @package MyTheme
 */

if (! defined('ABSPATH')) {
  exit;
}

// Whitelisted value: safe to print without escaping below.
$heading = in_array($args['heading'] ?? 'h1', ['h1', 'h2'], true) ? $args['heading'] : 'h1';
?>
<article id="post-<?php the_ID(); ?>" <?php post_class('entry'); ?>>
  <header class="entry__header">
    <<?php echo $heading; ?> class="entry__title">
      <?php if ($heading === 'h2') : ?>
        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
      <?php else : ?>
        <?php the_title(); ?>
      <?php endif; ?>
    </<?php echo $heading; ?>>
  </header>

  <div class="entry__content">
    <?php
    if ($heading === 'h2') {
      the_excerpt();
    } else {
      the_content();
    }
    ?>
  </div>
</article>
