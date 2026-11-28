<?php require_once 'config.php';
$active = 'programmes';
$pageTitle = 'Academic Programmes';
require 'includes/header.php'; ?>
<main id="main-content">
    <section class="page-banner">
        <div class="container">
            <p class="eyebrow">Study with us</p>
            <h1>Academic Programmes</h1>
        </div>
    </section>
    <section class="section">
        <div class="container">
            <div class="section-heading">
                <div>
                    <p class="eyebrow dark">Degrees</p>
                    <h2>Our programmes</h2>
                </div>
                <p>Our programmes provide a broad foundation in computing while developing specialist knowledge and
                    professional capabilities.</p>
            </div>
            <div class="programme-list">
                <article class="programme-card">
                    <div class="programme-code">B.Sc.</div>
                    <div>
                        <p class="programme-meta">Undergraduate • 4 or 5 years</p>
                        <h2>Software Engineering</h2>
                        <p>Study structured methods for building reliable, secure and maintainable software. Areas
                            include programming, data structures, databases, software architecture, testing,
                            human-computer interaction and project management.</p><a class="text-link"
                            href="register.php">Register interest →</a>
                    </div>
                </article>
                <article class="programme-card">
                    <div class="programme-code">B.Sc.</div>
                    <div>
                        <p class="programme-meta">Undergraduate • 4 or 5 years</p>
                        <h2>Information Systems</h2>
                        <p>Learn to align information technology with organisational goals through systems analysis,
                            databases, enterprise systems, data management, e-commerce, cybersecurity and business
                            processes.</p><a class="text-link" href="register.php">Register interest →</a>
                    </div>
                </article>
            </div>
        </div>
    </section>
    <section class="section pale">
        <div class="container">
            <p class="eyebrow dark">Curriculum themes</p>
            <h2>Areas of study</h2>
            <div class="topic-grid"><span>Programming</span><span>Data Structures &amp; Algorithms</span><span>Database
                    Systems</span><span>Computer Networks</span><span>Web Technologies</span><span>Systems
                    Analysis</span><span>Cybersecurity</span><span>Software Project Management</span></div>
        </div>
    </section>
</main>
<?php require 'includes/footer.php'; ?>
