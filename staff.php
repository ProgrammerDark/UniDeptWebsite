<?php
require_once 'config.php';
$active = 'staff';
$pageTitle = 'Staff Information';
require 'includes/header.php';
$staff = [
  ['Dr. Adewale Adeyemo', 'Head of Department', 'Software Engineering'],
  ['Prof. Olusegun Folorunso', 'Professor', 'Information Systems'],
  ['Dr. Omotayo Olusanya', 'Reader', 'Database Systems'],
  ['Dr. Funmilayo Bakare', 'Senior Lecturer', 'Software Architecture'],
  ['Mr. Ibrahim Yusuf', 'Lecturer I', 'Web Technologies'],
  ['Mrs. Toyin Adebayo', 'Lecturer II', 'Systems Analysis']
];
?>
<main id="main-content">
  <section class="page-banner">
    <div class="container">
      <p class="eyebrow">Our people</p>
      <h1>Staff Information</h1>
    </div>
  </section>
  <section class="section">
    <div class="container">
      <div class="staff-intro">
        <p class="eyebrow dark">Academic community</p>
        <h2>Teaching, research and mentorship</h2>
        <p>
          Our academic staff support teaching and research across software
          engineering and information systems.
        </p>
      </div>
      <div class="staff-grid">
        <?php foreach (
          $staff as $i =>
          $person
        ): ?>
        <article class="staff-card">
          <div class="staff-avatar" aria-hidden="true">
            <?= strtoupper(substr($person[0], 4, 1)) ?>
          </div>
          <div>
            <h3><?= e($person[0]) ?></h3>
            <p class="staff-role"><?= e($person[1]) ?></p>
            <p><?= e($person[2]) ?></p>
          </div>
        </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</main>
<?php require 'includes/footer.php'; ?>
