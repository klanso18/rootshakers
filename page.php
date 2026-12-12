<?php

/**
 * Single page (privacy policy, legal notice…).
 *
 * @package MyTheme
 */

if (! defined('ABSPATH')) {
  exit;
}

get_header();
?>

<main class="site-main site-main--content">
  <div class="content-container">
    <?php
    while (have_posts()) :
      the_post();
      get_template_part('template-parts/content/entry', null, ['heading' => 'h1']);
    endwhile;
    ?>
  </div>
</main>

<?php
get_footer();
