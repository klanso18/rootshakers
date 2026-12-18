<?php
$rootshakers_email = rootshakers_get_contact_email();
$rootshakers_socials = rootshakers_get_social_links();
$rootshakers_press_page = rootshakers_get_press_page();
?>

<section class="contact" id="contact" aria-labelledby="contact-title">
  <div class="container contact__inner">
    <div>
      <h2 class="section-title" id="contact-title">Programmer le groupe</h2>
      <p class="contact__intro">Concerts, festivals, presse : écrivez directement au groupe.</p>
      <?php if ($rootshakers_email) : ?>
        <a class="contact__email" href="<?php echo esc_url('mailto:' . antispambot($rootshakers_email) . '?subject=' . rawurlencode('Booking Rootshakers')); ?>">
          <?php echo esc_html(antispambot($rootshakers_email)); ?>
        </a>
      <?php endif; ?>
    </div>
    <?php if ($rootshakers_press_page && get_queried_object_id() !== $rootshakers_press_page->ID) : ?>
      <a class="button" href="<?php echo esc_url(get_permalink($rootshakers_press_page)); ?>">Dossier de presse</a>
    <?php endif; ?>
  </div>
</section>

<footer class="site-footer">
  <div class="container site-footer__inner">
    <?php if ($rootshakers_socials) : ?>
      <ul class="site-footer__socials" aria-label="Rootshakers sur les réseaux">
        <?php foreach ($rootshakers_socials as $rootshakers_social) : ?>
          <li>
            <a href="<?php echo esc_url($rootshakers_social['url']); ?>" target="_blank" rel="noopener noreferrer">
              <?php echo rootshakers_icon($rootshakers_social['slug']); // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG ?>
              <span class="visually-hidden"><?php echo esc_html($rootshakers_social['label']); ?> (nouvel onglet)</span>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <nav aria-label="Liens légaux">
      <?php
      wp_nav_menu([
        'theme_location' => 'footer',
        'container' => false,
        'menu_class' => 'site-footer__links',
        'depth' => 1,
        'fallback_cb' => 'rootshakers_footer_menu_fallback',
      ]);
      ?>
    </nav>

    <p class="site-footer__copy">&copy; <?php echo esc_html(wp_date('Y')); ?> Rootshakers</p>
  </div>
</footer>

<?php if (is_front_page()) : ?>
  <div id="imageModal" class="image-modal">
    <span class="modal-close">&times;</span>
    <img class="modal-content" id="modalImage" alt="">
  </div>
<?php endif; ?>

<?php wp_footer(); ?>

</body>

</html>
