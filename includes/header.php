<?php
if (!isset($pageTitle)) $pageTitle = 'Department of Software Engineering & Information Systems';
$active = $active ?? '';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Department of Software Engineering and Information Systems, Federal University of Agriculture, Abeokuta">
    <title><?= e($pageTitle) ?> | FUNAAB</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Libre+Baskerville:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <a class="skip-link" href="#main-content">Skip to content</a>
    <div class="topbar">
        <div class="container"><span>Federal University of Agriculture, Abeokuta</span><a href="contact.php">Department Enquiries</a></div>
    </div>
    <header class="site-header">
        <div class="container nav-wrap">
            <a class="brand" href="index.php" aria-label="Department home">
                <span class="brand-mark"><span>F</span><span>U</span><span>N</span></span>
                <span class="brand-text"><strong>Software Engineering &amp;<br>Information Systems</strong><small>College of Computing Sciences</small></span>
            </a>
            <button class="menu-toggle" aria-expanded="false" aria-controls="main-nav" aria-label="Open menu"><span></span><span></span><span></span></button>
            <nav id="main-nav" class="main-nav" aria-label="Primary navigation">
                <a class="<?= $active === 'home' ? 'active' : '' ?>" href="index.php">Home</a>
                <a class="<?= $active === 'about' ? 'active' : '' ?>" href="about.php">About</a>
                <a class="<?= $active === 'programmes' ? 'active' : '' ?>" href="programmes.php">Academic programmes</a>
                <a class="<?= $active === 'staff' ? 'active' : '' ?>" href="staff.php">Staff</a>
                <a class="<?= $active === 'register' ? 'active' : '' ?>" href="register.php">Registration</a>
                <a class="<?= $active === 'contact' ? 'active' : '' ?>" href="contact.php">Contact</a>
            </nav>
        </div>
    </header>