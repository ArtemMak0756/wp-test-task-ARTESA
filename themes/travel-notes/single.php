<?php
if (!defined('ABSPATH')) {
  exit;
}

get_header();
?>

<main>
  <section class="notes-section" aria-labelledby="post-heading">
    <div class="container">
      <?php
      if (have_posts()) :
        while (have_posts()) :
          the_post();

          $title = get_the_title();
          $date_display = get_the_date('d.m.Y');
          $date_attr    = get_the_date('Y-m-d');
          $thumb = get_the_post_thumbnail_url(get_the_ID(), 'large');
          ?>

          <header class="section-header" style="margin-bottom: 24px;">
            <span class="section-tag">Travel note</span>
            <h1 id="post-heading" class="section-title"><?php echo esc_html($title); ?></h1>
            <p class="section-sub"><time datetime="<?php echo esc_attr($date_attr); ?>"><?php echo esc_html($date_display); ?></time></p>
          </header>

          <?php if ($thumb) : ?>
            <div class="card-image" style="margin-bottom: 24px; border-radius: 18px; overflow: hidden;">
              <img src="<?php echo esc_url($thumb); ?>" alt="" loading="lazy" decoding="async" style="width:100%; height:auto; display:block;" />
            </div>
          <?php endif; ?>

          <article class="post-content">
            <?php the_content(); ?>
          </article>

          <p style="margin-top: 32px;">
            <a class="btn-primary" href="<?php echo esc_url(home_url('/#notes')); ?>">← Back to notes</a>
          </p>

        <?php
        endwhile;
      endif;
      ?>
    </div>
  </section>
</main>

<?php
get_footer();
