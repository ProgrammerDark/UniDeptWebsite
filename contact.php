<?php
require_once 'config.php';
$active = 'contact';
$pageTitle = 'Contact Us';
$errors = [];
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf'] ?? null)) $errors[] = 'Invalid or expired form submission.';
    $data = ['name' => trim($_POST['full_name'] ?? ''), 'email' => trim($_POST['email'] ?? ''), 'subject' => trim($_POST['subject'] ?? ''), 'message' => trim($_POST['message'] ?? '')];
    foreach ($data as $value) if ($value === '') $errors[] = 'Please complete all fields.';
    if ($data['email'] && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if (!$pdo) $errors[] = 'Database is not configured. Please import database.sql and update config.php.';
    if (!$errors) {
        try {
            $stmt = $pdo->prepare('INSERT INTO contact_messages(full_name,email,subject,message) VALUES(?,?,?,?)');
            $stmt->execute([$data['name'], $data['email'], $data['subject'], $data['message']]);
            $success = 'Your message has been sent successfully.';
            $data = ['name' => '', 'email' => '', 'subject' => '', 'message' => ''];
        } catch (PDOException $e) {
            $errors[] = 'Unable to send your message. Please try again.';
        }
    }
}
require 'includes/header.php';
?>
<main id="main-content">
    <section class="page-banner">
        <div class="container">
            <p class="eyebrow">Get in touch</p>
            <h1>Contact Us</h1>
        </div>
    </section>
    <section class="section">
        <div class="container contact-layout">
            <div class="contact-details">
                <p class="eyebrow dark">Department office</p>
                <h2>How to reach us</h2>
                <article><span>Address</span>
                    <p>Department of Software Engineering &amp; Information Systems<br>College of Computing
                        Sciences<br>Federal University of Agriculture, Abeokuta<br>P.M.B. 2240, Abeokuta, Ogun State</p>
                </article>
                <article><span>General enquiries</span>
                    <p>Use the form and select a suitable subject.</p>
                </article>
                <article><span>Website</span>
                    <p><a href="https://funaab.edu.ng" target="_blank" rel="noopener">funaab.edu.ng</a></p>
                </article>
            </div>
            <div class="form-panel">
                <h2>Send a message</h2>
                <?php if ($success): ?>
                <div class="alert success" role="status"><?= e($success) ?></div>
                <?php endif; ?>

                <?php if ($errors): ?>
                <div class="alert error" role="alert">
                    <?php foreach (array_unique($errors) as $error): ?>
                    <p><?= e($error) ?></p>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
                <form method="post" class="form-grid single-column"><input type="hidden" name="csrf"
                        value="<?= e(csrf_token()) ?>"><label>Full name<input name="full_name" required
                            value="<?= e($data['name'] ?? '') ?>"></label><label>Email address<input type="email" name="email" required
                            value="<?= e($data['email'] ?? '') ?>"></label><label>Subject<input name="subject" required
                            value="<?= e($data['subject'] ?? '') ?>"></label><label>Message<textarea name="message" rows="6" required><?= e($data['message'] ?? '') ?></textarea></label>
                    <div class="form-submit"><button class="btn btn-primary" type="submit">Send message</button></div>
                </form>
            </div>
        </div>
    </section>
</main>
<?php require 'includes/footer.php'; ?>
