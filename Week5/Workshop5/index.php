<?php
// Start the safe session to know if a user is logged in.
require_once __DIR__ . '/session_config.php';

// Load the reusable functions once (the page stops if the file is missing).
require_once 'functions.php';

// Connect to the database. The connection is in $pdo.
require __DIR__ . '/connect.php';

// Read the search text, level filter and page number from the address bar.
$levels = ['Beginner', 'Intermediate', 'Advanced'];
$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
if (!in_array($filter, $levels, true)) {
  $filter = '';
}
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 3;

// Build the WHERE part from the search and filter (only safe, prepared values).
$where = [];
$params = [];
if ($search !== '') {
  $where[] = 'm.CourseTitle LIKE :search';
  $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
  $where[] = 'm.Level = :filter';
  $params['filter'] = $filter;
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM Courses m';

// Count the matching courses to know how many pages there are.
$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

// Get only the courses for the current page.
$sql = 'SELECT m.CourseID, m.CourseTitle, m.CourseDescription, m.CourseImage, m.Level, m.Length'
     . $fromSql . $whereSql
     . ' ORDER BY m.CourseID DESC LIMIT :limit OFFSET :offset';
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
  $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

// Load all courses once and keep the Week 2 array shape, so the Week 2 functions still work.
$allStmt = $pdo->prepare('SELECT CourseTitle, CourseDescription, CourseImage, Level, Length FROM Courses ORDER BY CourseID');
$allStmt->execute();
$featuredCourses = array_map(
  fn($r) => [
    "title" => $r["CourseTitle"],
    "description" => $r["CourseDescription"] ?? "",
    "image" => courseImageSrc($r["CourseImage"]),
    "alt" => $r["CourseTitle"],
    "category" => ["Level" => $r["Level"], "Length" => formatDuration((int) $r["Length"])]
  ],
  $allStmt->fetchAll()
);

// Use the functions to prepare the data for the three small features.
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Padhai Ghar | Student Learning Resource Platform</title>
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
      <li><a href="#courses">Courses</a></li>
      <li><a href="#materials">Study Materials</a></li>
      <li><a href="#video">Video</a></li>
      <li><a href="#audio">Audio</a></li>
      <li><a href="#news">Announcements</a></li>
      <li><a href="add.php">Add Course</a></li>
      <?php if (isset($_SESSION['user_id'])): ?>
      <li><a href="logout.php">Logout (<?= htmlspecialchars($_SESSION['username']) ?>)</a></li>
      <?php else: ?>
      <li><a href="login.php">Login</a></li>
      <li><a href="register.php">Register</a></li>
      <?php endif; ?>
    </ul>
  </nav>

  <!-- MAIN + SIDEBAR (CSS Grid) -->
  <div class="page">

    <main>

      <!-- Intro with figure -->
      <section class="intro">
        <figure>
          <img src="images/hero.svg" alt="An open notebook with a yellow pencil">
          <figcaption>Good notes start with a good place to study.</figcaption>
        </figure>
        <div class="intro-text">
          <h2>Welcome</h2>
          <p>Padhai Ghar helps students find courses, notes, video lessons and audio tips in one place.</p>
          <a href="#courses" class="button">Browse courses</a>
        </div>
      </section>

      <!-- Courses: search, filter, cards from the database and page links -->
      <section id="courses">
        <h2>Courses</h2>

        <form class="search-form" method="get" action="index.php#courses">
          <input type="search" name="q" placeholder="Search courses"
                 value="<?= htmlspecialchars($search) ?>">
          <select name="filter">
            <option value="">All levels</option>
            <?php foreach ($levels as $option): ?>
            <option value="<?= htmlspecialchars($option) ?>" <?= $filter === $option ? 'selected' : '' ?>><?= htmlspecialchars($option) ?></option>
            <?php endforeach; ?>
          </select>
          <button type="submit">Search</button>
          <a href="index.php#courses">Reset</a>
        </form>

        <div class="cards">

          <?php if (!$rows): ?>
          <p>No records found.</p>
          <?php endif; ?>

          <?php foreach ($rows as $row): ?>
          <article class="card">
            <img src="<?= htmlspecialchars(courseImageSrc($row["CourseImage"])) ?>" alt="<?= htmlspecialchars($row["CourseTitle"]) ?>">
            <h3><?= htmlspecialchars($row["CourseTitle"]) ?></h3>
            <p><?= htmlspecialchars($row["CourseDescription"] ?? '') ?></p>
            <span class="badge"><?= htmlspecialchars($row["Level"]) ?></span>
            <span class="badge"><?= htmlspecialchars(formatDuration((int) $row["Length"])) ?></span>
            <a href="#materials">View notes</a>
            <div class="card-actions">
              <a href="edit.php?id=<?= (int) $row['CourseID'] ?>">Edit</a>
              <a href="delete.php?id=<?= (int) $row['CourseID'] ?>">Delete</a>
            </div>
          </article>
          <?php endforeach; ?>

        </div>

        <?php if ($totalPages > 1): ?>
        <div class="pagination">
          <?php
          // Page links keep the search text and filter, so page 2 works too.
          for ($i = 1; $i <= $totalPages; $i++) {
            $linkParams = ['page' => $i];
            if ($search !== '') {
              $linkParams['q'] = $search;
            }
            if ($filter !== '') {
              $linkParams['filter'] = $filter;
            }
            $url = 'index.php?' . http_build_query($linkParams) . '#courses';
            $class = $i === $page ? ' class="current"' : '';
            echo '<a href="' . htmlspecialchars($url) . '"' . $class . '>' . $i . '</a> ';
          }
          ?>
        </div>
        <?php endif; ?>
      </section>

      <!-- Beginner Courses: only the courses filtered by getCoursesByLevel() -->
      <section id="beginner">
        <h2>Beginner Courses</h2>
        <div class="cards">

          <?php foreach ($beginnerCourses as $course): ?>
          <article class="card">
            <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
            <h3><?= htmlspecialchars($course["title"]) ?></h3>
            <p><?= htmlspecialchars($course["description"]) ?></p>
            <span class="badge"><?= htmlspecialchars($course["category"]["Level"]) ?></span>
            <span class="badge"><?= htmlspecialchars($course["category"]["Length"]) ?></span>
            <a href="#materials">View notes</a>
          </article>
          <?php endforeach; ?>

        </div>
      </section>

      <!-- Course at a glance: one line per course from getCourseSummaries(), plus the total from getTotalWeeks() -->
      <section id="glance">
        <h2>Course at a glance</h2>
        <ul>
          <?php foreach ($courseSummaries as $summary): ?>
          <li><?= htmlspecialchars($summary) ?></li>
          <?php endforeach; ?>
        </ul>
        <p><strong>Total study time: <?= formatDuration($totalWeeks) ?></strong></p>
      </section>

      <!-- Study materials -->
      <section id="materials">
        <h2>Study Materials</h2>
        <article>
          <h3>Steps to build a web page</h3>
          <ol>
            <li>Write the structure with header, nav, main, aside and footer.</li>
            <li>Add headings, paragraphs, lists and links.</li>
            <li>Add images, video and audio.</li>
            <li>Style the page with Flexbox and Grid.</li>
            <li>Test on mobile, tablet and desktop.</li>
          </ol>
        </article>
        <article>
          <h3>Useful links</h3>
          <ul>
            <li><a href="https://developer.mozilla.org/en-US/docs/Learn" target="_blank" rel="noopener">MDN Learn Web Development</a></li>
            <li><a href="https://flexboxfroggy.com" target="_blank" rel="noopener">Flexbox Froggy</a></li>
            <li><a href="https://cssgridgarden.com" target="_blank" rel="noopener">CSS Grid Garden</a></li>
          </ul>
        </article>
      </section>

      <!-- Video -->
      <section id="video">
        <h2>Video Tutorial</h2>
        <figure>
          <video controls poster="images/tutorial-poster.svg">
            <source src="video/intro.mp4" type="video/mp4">
            Your browser does not support the video tag.
          </video>
          <figcaption>Lesson 1: Layout with Flexbox and Grid.</figcaption>
        </figure>
      </section>

      <!-- Audio -->
      <section id="audio">
        <h2>Audio</h2>
        <article>
          <h3>Calm study music</h3>
          <p>Play this soft music while you read your notes or revise.</p>
          <audio controls>
            <source src="audio/study-music.mp3" type="audio/mpeg">
            Your browser does not support the audio tag.
          </audio>
        </article>
      </section>

    </main>

    <!-- SIDEBAR -->
    <aside id="news">
      <h2>Announcements</h2>
      <ul>
        <li>Week 1 workshop: upload your project to the server.</li>
        <li>Practise with Flexbox Froggy and CSS Grid Garden.</li>
        <li>Study room is open until 5 pm.</li>
      </ul>
      <h2>Quick links</h2>
      <ul>
        <li><a href="#courses">All courses</a></li>
        <li><a href="#video">Video lessons</a></li>
        <li><a href="#audio">Audio</a></li>
      </ul>
    </aside>

  </div>

  <!-- FOOTER (CSS Grid) -->
  <footer>
    <div class="footer-grid">
      <section class="footer-about">
        <h2>Padhai Ghar</h2>
        <p>Made for 5CS045 Full Stack Web Development, Week 5.</p>
      </section>
      <section>
        <h2>Explore</h2>
        <ul>
          <li><a href="#courses">Courses</a></li>
          <li><a href="#materials">Materials</a></li>
        </ul>
      </section>
      <section>
        <h2>Contact</h2>
        <p>Biratnagar, Nepal</p>
      </section>
    </div>
  </footer>

</body>
</html>
