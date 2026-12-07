<?php get_header(); ?>

<main>

  <div class="hero">
    <div class="band">
      <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/rs_band.png" class="band-img" alt="Groupe Rootshakers" />
    </div>

    <div class="logo">
      <?php
      if (function_exists('the_custom_logo')) {
        the_custom_logo();
      }
      ?>
    </div>

    <h1 class="visually-hidden">
      Rootshakers - Trio né en Gironde, mélange blues, folk, country et rock sous toutes ses formes.
    </h1>
    <h2 class="visually-hidden">
      Concerts, musique et galerie à venir des Rootshakers
    </h2>
  </div>

  <section class="intro visually-hidden">
    <p>
      Rootshakers est un groupe de musique reggae proposant des concerts live en France et à l’international. Découvrez nos dates de tournée, notre musique et nos performances live.
    </p>
  </section>

  <section id="tour" class="section section-dark">
    <div class="container">
      <h2>Concerts</h2>
      <div class="wrapper">
        <?php
        // current_time() uses the site timezone (Settings > General), date() would use UTC.
        $today = current_time('Ymd');

        $query = new WP_Query([
          'post_type' => 'concert',
          'posts_per_page' => -1,
          'no_found_rows' => true,
          'meta_key' => 'concert_date',
          'orderby' => 'meta_value_num',
          'order' => 'ASC',
          'meta_type' => 'NUMERIC',
          'meta_query' => [
            [
              'key' => 'concert_date',
              'value' => $today,
              'compare' => '>='
            ]
          ]
        ]);

        if ($query->have_posts()) :
        ?>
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

            <?php
              while ($query->have_posts()) : $query->the_post();

                $raw_date = get_field('concert_date');
                $city = get_field('concert_city');
                $venue = get_field('concert_venue');
                $ticket = get_field('concert_link');

                $date_obj = $raw_date ? DateTime::createFromFormat('Ymd', $raw_date) : false;
            ?>

                <tr itemscope itemtype="https://schema.org/Event">

                  <td itemprop="startDate" content="<?php echo $date_obj ? $date_obj->format('Y-m-d') : ''; ?>">
                    <?php echo $date_obj ? $date_obj->format('d/m/Y') : ''; ?>
                  </td>

                  <td itemprop="location">
                    <?php echo esc_html($city); ?>
                  </td>

                  <td>
                    <?php echo esc_html($venue); ?>
                  </td>

                  <td>
                    <?php if (is_array($ticket)) : ?>
                      <a href="<?php echo esc_url($ticket['url']); ?>"
                        target="<?php echo esc_attr($ticket['target'] ?: '_self'); ?>"
                        itemprop="url">
                        <?php echo esc_html($ticket['title'] ?: 'Tickets'); ?>
                      </a>
                    <?php endif; ?>
                  </td>

                  <meta itemprop="name" content="<?php the_title(); ?>">

                </tr>

            <?php
              endwhile;
              wp_reset_postdata();
            ?>

          </tbody>
        </table>
        <?php else : ?>
          <p class="tour-empty">Pas de date prévue pour le moment.</p>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <section id="music" class="section section-light">
    <div class="container">
      <h2>Music</h2>
      <div class="wrapper">
        <div class="flex-col">
          <ul class="playlist">
            <?php
            for ($i = 1; $i <= 6; $i++) {

              $title = get_field("track_{$i}_title");
              $file = get_field("track_{$i}_file");

              if ($file && $title) {
            ?>

                <li data-src="<?php echo esc_url($file['url']); ?>">
                  <img
                    src="<?php echo get_stylesheet_directory_uri(); ?>/assets/play-icon-blk.png"
                    class="play-icon"
                    alt="Play">
                  <?php echo esc_html($title); ?>
                </li>

            <?php
              }
            }
            ?>
          </ul>
          <audio id="audio-player" controls></audio>
        </div>
      </div>
    </div>
  </section>

  <section id="gallery" class="section section-dark">
    <div class="container">
      <h2>Gallery</h2>
      <div class="wrapper">
        <?php
        $gallery = get_post_gallery_images(get_the_ID());
        if ($gallery): ?>
          <div class="gallery-grid">
            <?php foreach ($gallery as $img_url): ?>
              <div class="gallery-card">
                <img src="<?php echo esc_url($img_url); ?>" alt="Photo du groupe Rootshakers">
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <section id="contact" class="section section-dark contact-section">
    <?php
    $email = get_field('contact_email');
    $subject = rawurlencode('Booking Rootshakers');

    if ($email):
    ?>
      <a
        href="mailto:<?php echo antispambot($email); ?>?subject=<?php echo $subject; ?>"
        class="contact-email">
        <?php echo antispambot($email); ?>
      </a>
    <?php endif; ?>


    <div class="social-icons-container">
      <div class="social-icons">
        <a href="https://www.instagram.com/rootshakers/" target="_blank" rel="noopener noreferrer">
          <img
            src="<?php echo get_stylesheet_directory_uri(); ?>/assets/insta-icon.png"
            href=""
            alt="instagram"
            class="social-icon" />
        </a>
        <a href="https://www.facebook.com/p/Rootshakers-61550845088458/" target="_blank" rel="noopener noreferrer">
          <img
            src="<?php echo get_stylesheet_directory_uri(); ?>/assets/fb-icon.png"
            alt="facebook"
            class="social-icon" />
        </a>
        <a href="https://www.youtube.com/@mattboud9744" target="_blank" rel="noopener noreferrer">
          <img
            src="<?php echo get_stylesheet_directory_uri(); ?>/assets/youtube-icon.png"
            alt="youtube"
            class="social-icon" />
        </a>
        <a href="https://soundcloud.com/rootshakers?ref=clipboard&p=i&c=1&si=435FE7D9D5F34CAEA4E199330488FB7E&utm_source=clipboard&utm_medium=text&utm_campaign=social_sharing" target="_blank" rel="noopener noreferrer">
          <img
            src="<?php echo get_stylesheet_directory_uri(); ?>/assets/logo-sound-cloud-icon.png"
            alt="sound-cloud"
            class="social-icon" />
        </a>
      </div>
    </div>
  </section>

</main>


<?php get_footer(); ?>