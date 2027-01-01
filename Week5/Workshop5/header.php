<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle ?? 'Padhai Ghar') ?> | Padhai Ghar</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- HEADER -->
  <header>
    <h1 class="brand">Padhai Ghar</h1>
    <p class="tagline">Free study resources for students</p>
  </header>

  <!-- NAVIGATION -->
  <nav>
    <ul class="nav-links">
      <li><a href="index.php#courses">Courses</a></li>
      <li><a href="index.php#materials">Study Materials</a></li>
      <li><a href="index.php#video">Video</a></li>
      <li><a href="index.php#audio">Audio</a></li>
      <li><a href="index.php#news">Announcements</a></li>
      <li><a href="add.php">Add Course</a></li>
      <?php if (isset($_SESSION['user_id'])): ?>
      <li><a href="logout.php">Logout (<?= htmlspecialchars($_SESSION['username']) ?>)</a></li>
      <?php else: ?>
      <li><a href="login.php">Login</a></li>
      <li><a href="register.php">Register</a></li>
      <?php endif; ?>
    </ul>
  </nav>

  <div class="page single">
    <main>
      <section>
