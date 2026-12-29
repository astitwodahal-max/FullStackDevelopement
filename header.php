<?php $pageTitle = $pageTitle ?? 'Learning Platform'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Learning Platform - a student learning resource platform with courses, tutorials, videos and study materials.">
  <title><?= htmlspecialchars($pageTitle) ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header">
    <div class="header-inner">
      <a href="index.php" class="brand">
        <span class="brand-logo" aria-hidden="true">LP</span>
        <span class="brand-text">
          <strong>Learning Platform</strong>
          <small>Learn. Practice. Succeed.</small>
        </span>
      </a>
      <nav class="main-nav" aria-label="Main navigation">
        <ul>
          <li><a href="index.php#home">Home</a></li>
          <li><a href="index.php#categories">Categories</a></li>
          <li><a href="index.php#courses">Courses</a></li>
          <li><a href="index.php#manage">Manage Courses</a></li>
          <li><a href="add.php">Add Course</a></li>
          <li><a href="index.php#video">Video Lessons</a></li>
          <li><a href="index.php#podcast">Audio</a></li>
          <li><a href="index.php#tips">Study Tips</a></li>
          <li><a href="index.php#contact">Contact</a></li>
          <?php if (isset($_SESSION['user_id'])): ?>
            <li><a href="logout.php">Logout</a></li>
          <?php endif; ?>
        </ul>
      </nav>
    </div>
  </header>

  <div class="layout">
    <main>