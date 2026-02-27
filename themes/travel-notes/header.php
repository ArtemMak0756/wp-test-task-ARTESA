<?php
if (!defined('ABSPATH')) {
  exit;
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="<?php echo esc_attr(get_bloginfo('description')); ?>">

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=Nunito+Sans:wght@300;400;600&display=swap" rel="stylesheet" />

  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header" role="banner">
  <div class="container header-inner">
    <a href="<?php echo esc_url(home_url('/')); ?>" class="logo" aria-label="Travel Notes — back to home">
      <span class="logo-symbol">✦</span>
      <span class="logo-text"><?php echo esc_html(get_bloginfo('name')); ?></span>
    </a>

    <nav class="main-nav" role="navigation" aria-label="Main navigation">
      <?php
      ?>
      <ul class="nav-list" id="main-nav-list">
        <li><a href="#hero"    class="nav-link">Home</a></li>
        <li><a href="#notes"   class="nav-link">Notes</a></li>
        <li><a href="#about"   class="nav-link">About</a></li>
        <li><a href="#contact" class="nav-link">Contact</a></li>
      </ul>
    </nav>

    <button class="burger" aria-label="Open menu" aria-expanded="false" aria-controls="main-nav-list">
      <span></span><span></span><span></span>
    </button>
  </div>
</header>
