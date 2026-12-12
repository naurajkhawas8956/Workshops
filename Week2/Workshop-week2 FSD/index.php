<?php
// Load the reusable functions once (the page stops if the file is missing).
require_once 'functions.php';

// Store all course cards in one array. Each course is its own array with the same keys.
$featuredCourses = [
  [
    "title" => "Web Development Basics",
    "description" => "Learn HTML and CSS to build your first web pages.",
    "image" => "images/course-web.svg",
    "alt" => "A browser window showing HTML tags",
    "category" => ["Level" => "Beginner", "Length" => "6 weeks"]
  ],
  [
    "title" => "Databases",
    "description" => "Understand tables, keys and simple SQL queries.",
    "image" => "images/course-data.svg",
    "alt" => "A database drawn as stacked cylinders",
    "category" => ["Level" => "Beginner", "Length" => "5 weeks"]
  ],
  [
    "title" => "Programming Basics",
    "description" => "Practise variables, loops and functions.",
    "image" => "images/course-code.svg",
    "alt" => "A code editor showing a loop",
    "category" => ["Level" => "Beginner", "Length" => "4 weeks"]
  ],
  [
    "title" => "Advanced SQL Queries",
    "description" => "Write joins, grouping and subqueries with confidence.",
    "image" => "images/course-data.svg",
    "alt" => "A database drawn as stacked cylinders",
    "category" => ["Level" => "Intermediate", "Length" => "4 weeks"]
  ]
];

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

      <!-- Courses: cards are printed from the array with foreach -->
      <section id="courses">
        <h2>Courses</h2>
        <div class="cards">

          <?php foreach ($featuredCourses as $course): ?>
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
        <p>Made for 5CS045 Full Stack Web Development, Week 2.</p>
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
