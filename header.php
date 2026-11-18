<?php // Common header: every page sets $title, then requires this file after config.php
$u = user();
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?=e($title??'')?> | <?=SITE_NAME?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,600;9..144,800&family=Karla:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
<a class="skip" href="#main">Skip to content</a>

<!-- Stage 7 Top Announcement Bar -->
<div class="stage7-top-bar">
  <span>🏛️ <strong>Web Life Cycle Stage 7 Project</strong>: Continuous Evaluation & Feedback Loop</span>
  <a href="feedback.php">View Feedback Form & Changelog →</a>
</div>

<header class="top">
  <a class="logo" href="index.php">
    <svg width="28" height="28" viewBox="0 0 32 32" aria-hidden="true">
      <rect x="4" y="5" width="7" height="22" rx="1" fill="#f0d58f"/>
      <rect x="13" y="3" width="7" height="24" rx="1" fill="#e2c277"/>
      <rect x="22" y="7" width="6" height="20" rx="1" fill="#b78a2d"/>
      <rect x="3" y="27" width="26" height="2" fill="#f3e7c9"/>
    </svg>
    <?=SITE_NAME?>
  </a>
  <nav aria-label="Main">
    <?php if ($u): ?>
      <a href="index.php" class="<?=($title??'')==='Home'?'active':''?>">Home</a>
      <a href="search.php" class="<?=($title??'')==='Search books'?'active':''?>">Search books</a>
      <a href="my.php" class="<?=($title??'')==='My reservations'?'active':''?>">My reservations</a>
      <a href="feedback.php" class="<?=($title??'')==='Feedback'?'active':''?>">Stage 7 Feedback</a>
      <a class="btn ghost" href="logout.php" style="padding: 6px 14px; font-size: 0.88rem;">Log out (<?=e($u['name'])?>)</a>
    <?php else: ?>
      <a href="login.php" class="<?=($title??'')==='Log in'?'active':''?>">Log in</a>
      <a class="btn btn-brass" href="register.php">Register</a>
    <?php endif; ?>
  </nav>
</header>

<main id="main">
<?php if (!empty($_SESSION['f'])): ?>
  <p class="flash" role="status"><?=e($_SESSION['f'])?></p>
  <?php unset($_SESSION['f']); ?>
<?php endif; ?>
