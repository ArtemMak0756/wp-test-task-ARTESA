<?php
if (!defined('ABSPATH')) {
  exit;
}

get_header();
?>

<main>
  <section class="hero" id="hero" aria-labelledby="hero-heading">
    <div class="hero-bg" aria-hidden="true"></div>
    <div class="container hero-inner">
      <span class="hero-eyebrow">Personal journal</span>
      <h1 id="hero-heading" class="hero-title">
        Travel Notes:<br />
        <em>cities, routes,<br />impressions</em>
      </h1>
      <p class="hero-sub">
        Forty countries, hundreds of cities, and thousands of moments you can’t forget.
        Here I share what I see, feel, and remember while on the road.
      </p>
      <a href="#notes" class="btn-primary">Browse notes</a>
    </div>
    <div class="hero-deco hero-deco--circle" aria-hidden="true"></div>
    <div class="hero-deco hero-deco--line" aria-hidden="true"></div>
  </section>

  <section class="notes-section" id="notes" aria-labelledby="notes-heading">
    <div class="container">
      <header class="section-header">
        <span class="section-tag">Latest entries</span>
        <h2 id="notes-heading" class="section-title">Notes</h2>
        <p class="section-sub">Selected stories from different corners of the world</p>
      </header>

        <?php echo do_shortcode('[posts_range from="2026-01-01" to="2026-12-31"]'); ?>
    </div>
  </section>

  <section class="about-section" id="about" aria-labelledby="about-heading">
    <div class="container about-inner">
      <header class="section-header">
        <span class="section-tag">A bit about me</span>
        <h2 id="about-heading" class="section-title">About the blog</h2>
      </header>
      <div class="about-grid">
        <div class="about-card">
          <span class="about-icon" aria-hidden="true">◈</span>
          <h3>Honest impressions</h3>
          <p>No ads and no “perfect” trips. Only real stories — with challenges, unexpected discoveries, and the moments that change how you see the world.</p>
        </div>
        <div class="about-card">
          <span class="about-icon" aria-hidden="true">◈</span>
          <h3>Practical routes</h3>
          <p>Each note includes a detailed route, logistics tips, and honest numbers. Everything you need to repeat the trip on your own.</p>
        </div>
        <div class="about-card">
          <span class="about-icon" aria-hidden="true">◈</span>
          <h3>Slow travel</h3>
          <p>I’m against rushing and ticking boxes. One city in two weeks is better than ten in ten days. Here you’ll find routes for those who want to understand a place — not just “see it.”</p>
        </div>
      </div>
    </div>
  </section>

  <section class="contact-section" id="contact" aria-labelledby="contact-heading">
    <div class="container contact-inner">
      <header class="section-header">
        <span class="section-tag">Write to me</span>
        <h2 id="contact-heading" class="section-title">Contact</h2>
        <p class="section-sub">Questions, collaboration, or you simply want to share your story</p>
      </header>
      <div class="contact-grid">
        <form class="contact-form" novalidate aria-label="Contact form">
          <div class="form-field">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" placeholder="Your name" autocomplete="name" required />
          </div>
          <div class="form-field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="your@email.com" autocomplete="email" required />
          </div>
          <div class="form-field">
            <label for="message">Message</label>
            <textarea id="message" name="message" rows="5" placeholder="Tell me something interesting…" required></textarea>
          </div>
          <button type="submit" class="btn-primary">Send</button>
        </form>
        <div class="contact-aside">
          <p class="contact-note">I usually reply within 24 hours. Open to collaborations with brands and publications that share the value of slow travel.</p>
          <div class="socials">
            <a href="#" class="social-link" aria-label="Instagram">Instagram</a>
            <a href="#" class="social-link" aria-label="Telegram">Telegram</a>
            <a href="#" class="social-link" aria-label="YouTube">YouTube</a>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<?php
get_footer();
