<?php require_once 'config.php';
$active = 'about';
$pageTitle = 'About the Department';
require 'includes/header.php'; ?>
<main id="main-content">
    <section class="page-banner">
        <div class="container">
            <p class="eyebrow">Department profile</p>
            <h1>About the Department</h1>
        </div>
    </section>
    <section class="section">
        <div class="container split-layout">
            <div>
                <p class="eyebrow dark">Who we are</p>
                <h2>Advancing software and information systems education</h2>
            </div>
            <div class="prose">
                <p>The Department of Software Engineering and Information Systems at the Federal University of
                    Agriculture, Abeokuta provides training in the systematic design, development, deployment and
                    management of software and information systems.</p>
                <p>Our academic environment combines sound theoretical knowledge with laboratory work, problem solving
                    and project-based learning. We aim to produce graduates who can contribute effectively to national
                    development and compete in a dynamic global technology industry.</p>
            </div>
        </div>
    </section>
    <section class="section pale">
        <div class="container">
            <div class="mission-grid">
                <article><span>01</span>
                    <h3>Our vision</h3>
                    <p>To be a leading department in producing competent software engineers and information systems
                        professionals for sustainable development.</p>
                </article>
                <article><span>02</span>
                    <h3>Our mission</h3>
                    <p>To deliver quality teaching, research and professional training in software engineering and
                        information systems through innovation and excellence.</p>
                </article>
                <article><span>03</span>
                    <h3>Our values</h3>
                    <p>Excellence, integrity, creativity, collaboration, lifelong learning and responsible use of
                        technology.</p>
                </article>
            </div>
        </div>
    </section>
    <section class="section">
        <div class="container">
            <p class="eyebrow dark">What we offer</p>
            <h2>Purpose-built for practice</h2>
            <div class="simple-grid">
                <article>
                    <h3>Software Development</h3>
                    <p>Requirements, architecture, implementation, testing and maintenance.</p>
                </article>
                <article>
                    <h3>Information Systems</h3>
                    <p>Data, enterprise processes, information management and decision support.</p>
                </article>
                <article>
                    <h3>Digital Innovation</h3>
                    <p>Modern technologies applied responsibly to solve practical problems.</p>
                </article>
                <article>
                    <h3>Research and Enterprise</h3>
                    <p>Critical inquiry and knowledge transfer through academic projects.</p>
                </article>
            </div>
        </div>
    </section>
</main>
<?php require 'includes/footer.php'; ?>
