<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
  <?php wp_body_open(); ?>

  <a class="skip-link visually-hidden-focusable" href="#contenu">Aller au contenu</a>

  <?php // On the front page the bar starts transparent over the hero (see main.js). ?>
  <header class="site-nav<?php echo is_front_page() ? ' site-nav--overlay is-transparent' : ''; ?>" id="site-nav">
    <div class="site-nav__inner">
      <a class="site-nav__brand" href="<?php echo esc_url(home_url('/')); ?>" rel="home">
        <?php
        $rootshakers_logo_id = (int) get_theme_mod('custom_logo');
        if ($rootshakers_logo_id) {
          echo wp_get_attachment_image($rootshakers_logo_id, 'medium', false, [
            'class' => 'site-nav__logo',
            'alt' => get_bloginfo('name') . ', accueil',
            'loading' => 'eager',
          ]);
        } else {
          echo esc_html(get_bloginfo('name'));
        }
        ?>
      </a>

      <button class="site-nav__toggle" type="button" aria-expanded="false" aria-controls="site-nav-panel">
        <span class="visually-hidden">Menu</span>
        <?php echo rootshakers_icon('menu'); // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG ?>
        <?php echo rootshakers_icon('close'); // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG ?>
      </button>

      <div class="site-nav__panel" id="site-nav-panel">
        <nav aria-label="Menu principal">
          <?php
          wp_nav_menu([
            'theme_location' => 'primary',
            'container' => false,
            'menu_class' => 'site-nav__links',
            'depth' => 1,
            'fallback_cb' => 'rootshakers_primary_menu_fallback',
          ]);
          ?>
        </nav>
        <a class="button button--accent site-nav__cta" href="<?php echo esc_url(home_url('/#contact')); ?>">Booking</a>
      </div>
    </div>
  </header>

  <div id="contenu" tabindex="-1"></div>
