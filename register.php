<?php
require_once 'config.php';
$active = 'register';
$pageTitle = 'Student Registration';
$errors = [];
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf'] ?? null))
        $errors[] = 'Invalid or expired form submission.';
    $data = ['matric' => trim($_POST['matric_number'] ?? ''), 'first' => trim($_POST['first_name'] ?? ''), 'last' => trim($_POST['last_name'] ?? ''), 'email' => trim($_POST['email'] ?? ''), 'phone' => trim($_POST['phone'] ?? ''), 'programme' => trim($_POST['programme'] ?? ''), 'level' => trim($_POST['level'] ?? '')];
    foreach (['matric', 'first', 'last', 'email', 'phone', 'programme', 'level'] as $key)
        if ($data[$key] === '')
            $errors[] = 'Please complete all required fields.';
    if ($data['email'] && !filter_var($data['email'], FILTER_VALIDATE_EMAIL))
        $errors[] = 'Enter a valid email address.';
    if (!$pdo)
        $errors[] = 'Database is not configured. Please import database.sql and update config.php.';
    if (!$errors) {
        try {
            $stmt = $pdo->prepare('INSERT INTO student_registrations (matric_number,first_name,last_name,email,phone,programme,level) VALUES (?,?,?,?,?,?,?)');
            $stmt->execute([$data['matric'], $data['first'], $data['last'], $data['email'], $data['phone'], $data['programme'], $data['level']]);
            $success = 'Registration submitted successfully.';
            $data = array_fill_keys(array_keys($data), '');
        } catch (PDOException $e) {
            $errors[] = (str_contains($e->getMessage(), 'Duplicate') ? 'This matriculation number or email is already registered.' : 'Unable to save registration. Please try again.');
        }
    }
}
require 'includes/header.php';
?>
<main id="main-content">
    <section class="page-banner">
        <div class="container">
            <p class="eyebrow">Student services</p>
            <h1>Student Registration</h1>
        </div>
    </section>
    <section class="section">
        <div class="container form-layout">
            <div class="form-aside">
                <p class="eyebrow dark">Register</p>
                <h2>Student information</h2>
                <p>Use this form to submit your departmental registration details. Information should correspond with
                    official university records.</p>
                <div class="info-note"><strong>Before you begin</strong>
                    <p>Have your matriculation number and active email address available.</p>
                </div>
            </div>
            <div class="form-panel">
                <?php if ($success): ?>
                <div class="alert success" role="status"><?= e($success) ?></div>
                <?php endif; ?>

                <?php if ($errors): ?>
                <div class="alert error" role="alert">
                    <ul>
                        <?php foreach (array_unique($errors) as $error): ?>
                        <li><?= e($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>
                <form method="post" class="form-grid" novalidate><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                    <label>Matriculation number<input name="matric_number" required value="<?= e($data['matric'] ?? '') ?>"
                            placeholder="e.g. 2025/1234"></label>
                    <label>First name<input name="first_name" required value="<?= e($data['first'] ?? '') ?>"></label>
                    <label>Last name<input name="last_name" required value="<?= e($data['last'] ?? '') ?>"></label>
                    <label>Email address<input type="email" name="email" required value="<?= e($data['email'] ?? '') ?>"></label>
                    <label>Phone number<input type="tel" name="phone" required value="<?= e($data['phone'] ?? '') ?>"></label>
                    <label>Programme<select name="programme" required>
                            <option value="">Select programme</option>
                            <?php foreach (['Software Engineering', 'Information Systems'] as $p): ?>
                            <option <?= ($data['programme'] ?? '') == $p ? 'selected' : '' ?>><?= $p ?></option>
                            <?php endforeach; ?>
                        </select></label>
                    <label>Level<select name="level" required>
                            <option value="">Select level</option>
                            <?php foreach (['100 Level', '200 Level', '300 Level', '400 Level', '500 Level'] as $l): ?>
                            <option <?= ($data['level'] ?? '') == $l ? 'selected' : '' ?>><?= $l ?></option>
                            <?php endforeach; ?>
                        </select></label>
                    <div class="form-submit"><button class="btn btn-primary" type="submit">Submit registration</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</main>
<?php require 'includes/footer.php'; ?>
