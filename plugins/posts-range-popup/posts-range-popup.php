<?php
/**
 * Plugin Name: Posts Range Popup
 * Description: Shortcode [posts_range from="YYYY-MM-DD" to="YYYY-MM-DD"] outputs post cards with modal data.
 * Version: 1.0.0
 */

if (!defined('ABSPATH')) exit;

add_action('wp_enqueue_scripts', function () {
    $url = plugin_dir_url(__FILE__);

    // Регистрируем, но подключаем только когда шорткод реально используется
    wp_register_style('prp-style', $url . 'dist/style.css', [], '1.0.0');
    wp_register_script('prp-script', $url . 'dist/main.js', [], '1.0.0', true);
});

function prp_normalize_date($date) {
    $date = trim((string)$date);
    return preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) ? $date : '';
}

add_shortcode('posts_range', function ($atts) {
    $atts = shortcode_atts([
        'from'  => '',
        'to'    => '',
        'limit' => 9,
    ], $atts, 'posts_range');

    $from  = prp_normalize_date($atts['from']);
    $to    = prp_normalize_date($atts['to']);
    $limit = (int)$atts['limit'];
    if ($limit <= 0 || $limit > 50) $limit = 9;

    // Подключаем ассеты плагина
    wp_enqueue_style('prp-style');
    wp_enqueue_script('prp-script');

    $args = [
        'post_type'      => 'post',
        'post_status'    => 'publish',
        'posts_per_page' => $limit,
        'orderby'        => 'date',
        'order'          => 'DESC',
        'no_found_rows'  => true,
    ];

    $date_query = [];
    if ($from) $date_query[] = ['after' => $from, 'inclusive' => true];
    if ($to)   $date_query[] = ['before' => $to, 'inclusive' => true];
    if ($date_query) $args['date_query'] = $date_query;

    $q = new WP_Query($args);

    ob_start();

    if ($q->have_posts()) {
        echo '<div class="notes-grid" role="list">';

        while ($q->have_posts()) {
            $q->the_post();

            $title = get_the_title();
            $date_display = get_the_date('d.m.Y');
            $date_attr    = get_the_date('Y-m-d');
            $excerpt      = wp_strip_all_tags(get_the_excerpt());
            $link         = get_permalink();

            $thumb = get_the_post_thumbnail_url(get_the_ID(), 'large');
            if (!$thumb) {
                $thumb = ''; // если нет картинки — оставим пусто (JS/HTML покажет плейсхолдер стилем, если сделаешь)
            }

            $cats = get_the_category();
            $region = (!empty($cats) && !is_wp_error($cats)) ? $cats[0]->name : '';
            ?>
            <article class="note-card" role="listitem"
                     data-title="<?php echo esc_attr($title); ?>"
                     data-date="<?php echo esc_attr($date_display); ?>"
                     data-image="<?php echo esc_url($thumb); ?>"
                     data-excerpt="<?php echo esc_attr($excerpt); ?>"
                     data-link="<?php echo esc_url($link); ?>"
            >
                <div class="card-image">
                    <?php if ($thumb): ?>
                        <img src="<?php echo esc_url($thumb); ?>" alt="" loading="lazy" decoding="async">
                    <?php else: ?>
                        <div class="card-image__placeholder" aria-hidden="true"></div>
                    <?php endif; ?>

                    <?php if ($region) : ?>
                        <span class="card-region"><?php echo esc_html($region); ?></span>
                    <?php endif; ?>
                </div>

                <div class="card-body">
                    <time class="card-date" datetime="<?php echo esc_attr($date_attr); ?>"><?php echo esc_html($date_display); ?></time>
                    <h3 class="card-title"><?php echo esc_html($title); ?></h3>
                    <button class="card-btn" type="button" aria-label="Open note: <?php echo esc_attr($title); ?>">Read</button>
                </div>
            </article>
            <?php
        }

        echo '</div>';
        wp_reset_postdata();
    } else {
        echo '<p>No posts found for this date range.</p>';
    }

    return ob_get_clean();
});