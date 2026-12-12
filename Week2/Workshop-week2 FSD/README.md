# Week 2 Workshop: PHP Arrays and Functions

**Module:** 5CS045 Full Stack Web Development
**Student:** Nauraj Khawas

## About this workshop

In Week 2, I continued the **Padhai Ghar (Student Learning Resource Platform)** project from Week 1. I changed the static HTML page into a PHP page, so the repeated content is now stored in arrays and printed with code instead of copying HTML.

## What I did

- **Task 1:** Made a copy of the Week 1 project so the previous work is safe.
- **Task 2:** Renamed `index.html` to `index.php`. Stored the course cards in one PHP array (`$featuredCourses`). Each course has `title`, `description`, `image`, `alt` and `category`. Printed the cards with a `foreach` loop.
- **Task 3:** Used built-in array functions:
  - `array_filter` to show only the **Beginner Courses**
  - `array_map` to make the **Course at a glance** list ("Title (Length)")
  - `array_reduce` to calculate the **Total study time**
- **Task 4:** Created four reusable functions:
  - `formatDuration()` formats a number as "6 weeks" or "1 week"
  - `getCoursesByLevel()` keeps only the courses of one level
  - `getCourseSummaries()` builds the "Title (Length)" list
  - `getTotalWeeks()` adds up all the course lengths
- **Task 5:** Moved the four functions into `functions.php` and loaded it in `index.php` with `require_once`.
- **Task 6:** Uploaded the final website to the BIC student server.

## Files

| File / Folder | Purpose |
|---|---|
| `index.php` | Course data, function calls and the page HTML |
| `functions.php` | The four reusable functions (only functions, no HTML) |
| `style.css` | Styles for the page (blue and white theme) |
| `images/` | Course images, hero image and video poster |
| `video/` | Video tutorial |
| `audio/` | Study music |

## How to run on a laptop

1. Open a terminal inside this folder.
2. Run: `php -S localhost:8000`
3. Open `http://localhost:8000` in a browser.
