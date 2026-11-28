<?php require_once 'config.php';
$active = 'home';
$pageTitle = 'Home';
require 'includes/header.php'; ?>
<main id="main-content">
  <section class="hero">
    <div class="container hero-grid">
      <div class="hero-copy">]
        <p class="eyebrow">College of Computing Sciences</p>
        <h1>Building digital solutions for a changing world.</h1>
        <p>The Department of Software Engineering and Information Systems develops professionals equipped with strong
          technical, analytical and ethical foundations.</p>
        <div class="hero-actions">
          <a class="btn btn-primary" href="programmes.php">Explore programmes</a>
          <a class="btn btn-outline-light" href="about.php">Discover the department</a>
        </div>
      </div>
      <div class="hero-visual" aria-label="Technology and software illustration">
        <div class="orb orb-one"></div>
        <div class="orb orb-two"></div>
        <div class="code-card">
          <span>&lt;/&gt;</span>
          <p>
            Software<br>
            Information<br>
            Systems
          </p>
        </div>
      </div>
    </div>
  </section>
  <section class="section">
    <div class="container">
      <div class="section-heading">
        <div>
          <p class="eyebrow dark">Our department</p>
          <h2>Knowledge with purpose</h2>
        </div>
        <p>Preparing graduates to design, develop and manage dependable computing systems that respond to society's
          needs.</p>
      </div>
      <div class="feature-grid">
        <article class="feature-card">
          <span class="feature-number">01</span>
          <h3>Academic excellence</h3>
          <p>A rigorous curriculum grounded in computing science, software practice and real-world application.</p>
          <a href="programmes.php">View programmes <span>→</span></a>
        </article>
        <article class="feature-card">
          <span class="feature-number">02</span>
          <h3>Professional practice</h3>
          <p>Students build practical competence through laboratories, projects and work-based experience.</p>
          <a href="about.php">About us <span>→</span></a>
        </article>
        <article class="feature-card">
          <span class="feature-number">03</span>
          <h3>Industry relevance</h3>
          <p>Training aligned with emerging technologies, organisational needs and professional standards.</p>
          <a href="staff.php">Meet our staff <span>→</span></a>
        </article>
      </div>
    </div>
  </section>
  <section class="stats-section">
    <div class="container stats-grid">
      <div><strong>2</strong><span>Degree programmes</span></div>
      <div><strong>4</strong><span>Core study areas</span></div>
      <div><strong>FUNAAB</strong><span>Academic community</span></div>
      <div><strong>Global</strong><span>Professional outlook</span></div>
    </div>
  </section>
  <section class="section callout">
    <div class="container callout-inner">
      <div>
        <p class="eyebrow dark">Student services</p>
        <h2>Start your journey with us</h2>
      </div><a class="btn btn-primary" href="register.php">Student registration</a>
    </div>
  </section>
</main>
<?php require 'includes/footer.php'; ?>
