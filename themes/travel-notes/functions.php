<?php

if (!defined('ABSPATH')) {
  exit;
}

/**
 * Theme setup
 */
add_action('after_setup_theme', function () {
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);

  register_nav_menus([
    'primary' => __('Primary Menu', 'travel-notes'),
  ]);
});

/**
 * Enqueue assets
 */
add_action('wp_enqueue_scripts', function () {
  $theme_uri  = get_template_directory_uri();
  $theme_path = get_template_directory();

  $css_rel = '/assets/css/style.css';
  $js_rel  = '/assets/js/main.js';

  $css_ver = file_exists($theme_path . $css_rel) ? filemtime($theme_path . $css_rel) : null;
  $js_ver  = file_exists($theme_path . $js_rel)  ? filemtime($theme_path . $js_rel)  : null;

  wp_enqueue_style('travel-notes-style', $theme_uri . $css_rel, [], $css_ver);
  wp_enqueue_script('travel-notes-main', $theme_uri . $js_rel, [], $js_ver, true);
});

/**
 * Helper: placeholder images bundled with the theme.
 */
function travel_notes_placeholder_image_url(int $index = 1): string {
  $index = max(1, min(9, $index));
  return get_template_directory_uri() . '/assets/img/' . $index . '.png';
}
