<?php
if (!defined('ABSPATH')) {
  exit;
}
?>

<footer class="site-footer" role="contentinfo">
  <div class="container footer-inner">
    <a href="<?php echo esc_url(home_url('/')); ?>" class="logo logo--footer" aria-label="Travel Notes">
      <span class="logo-symbol">✦</span>
      <span class="logo-text"><?php echo esc_html(get_bloginfo('name')); ?></span>
    </a>
    <p class="footer-copy">&copy; <?php echo esc_html(date('Y')); ?> <?php echo esc_html(get_bloginfo('name')); ?>. All rights reserved.</p>
    <a href="#hero" class="back-top" aria-label="Back to top">↑ Top</a>
  </div>
</footer>

<div class="modal-overlay" id="modal-overlay" role="presentation" aria-hidden="true">
  <div
    class="modal"
    id="modal"
    role="dialog"
    aria-modal="true"
    aria-labelledby="modal-title"
    aria-describedby="modal-excerpt"
    tabindex="-1"
  >
    <button class="modal-close" id="modal-close" aria-label="Close">✕</button>
    <div class="modal-image" id="modal-image" aria-hidden="true">
      <span class="modal-region" id="modal-region"></span>
    </div>
    <div class="modal-content">
      <time class="modal-date" id="modal-date"></time>
      <h2 class="modal-title" id="modal-title"></h2>
      <p class="modal-excerpt" id="modal-excerpt"></p>
      <a class="modal-link btn-primary" id="modal-link" href="#">Read full story</a>
    </div>
  </div>
</div>

<?php wp_footer(); ?>
</body>
</html>
