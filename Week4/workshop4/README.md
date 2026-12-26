# Week 4 Workshop: Database, CRUD, Image Upload and Search

**Module:** 5CS045 Full Stack Web Development
**Student:** Nauraj Khawas

## About this workshop

In Week 4, I continued the **Padhai Ghar (Student Learning Resource Platform)** project from Week 2. The course data is no longer stored in a PHP array. It now comes from a MySQL database, and I can add, edit and delete courses from the website. I also added image upload, search, a level filter and pagination.

## What I did

- **Task 1:** Made a copy of the Week 2 project so the previous work is safe. Created `.gitignore` before the first commit so `config.php` (database password) and uploaded images are not pushed to GitHub.
- **Task 2 (Connect with PDO):** Created `config.php` (database settings) and `connect.php` (one PDO connection). The real error is written to the log and the page only shows a safe message.
- **Task 3 (Read):** Created a `Courses` table in phpMyAdmin. `index.php` now loads the courses with a prepared `SELECT` instead of a hard-coded array. If there are no courses, the page shows "No records found." The Week 2 functions still work: the Beginner Courses, Course at a glance and Total study time sections use the data from the database.
- **Task 4 (Create):** `add.php` has a form with server-side validation. It keeps the typed values when there is an error and saves the course with a prepared `INSERT`.
- **Task 5 (Update):** `edit.php` loads one course, fills the form and saves the changes with a prepared `UPDATE`.
- **Task 6 (Delete):** `delete.php` asks "Are you sure?" and deletes only after a POST request.
- **Task 7 (Secure image upload):** `add.php` and `edit.php` accept JPG, PNG and WEBP images up to 2 MB. The file type is checked with `finfo`, and the file is saved with a random name in `uploads/`. The old image file is removed when a course is edited or deleted.
- **Task 8 (Search, filter and pagination):** Search by course title, filter by level, and 3 courses per page. The page links keep the search text and the filter.
- **Task 9:** Uploaded the final website to the BIC student server.

## Security

- All database queries use prepared statements.
- All printed values use `htmlspecialchars()`.
- `config.php` is in `.gitignore`, so the database password is not on GitHub.

## Files

| File / Folder | Purpose |
|---|---|
| `index.php` | Course list from the database, search, filter, pagination and the page HTML |
| `add.php` | Create a course (with image upload) |
| `edit.php` | Update a course (with image upload) |
| `delete.php` | Delete a course after confirmation |
| `config.example.php` | Template for the database settings (no password) |
| `config.php` | Your real database settings. You make it from `config.example.php`. It is in `.gitignore`, so it is not on GitHub |
| `connect.php` | PDO connection used by every page |
| `functions.php` | Reusable functions (Week 2 functions and `courseImageSrc()`) |
| `header.php`, `footer.php` | Shared header, navigation and footer for the add, edit and delete pages |
| `course_form.php` | The form used by `add.php` and `edit.php` |
| `style.css` | Styles for the page (blue and white theme) |
| `week4_courses.sql` | SQL to create the `Courses` table with sample data |
| `images/`, `video/`, `audio/` | Course images, hero image, video and study music |
| `uploads/` | Images uploaded from the website |

## How to run

1. In phpMyAdmin, import `week4_courses.sql` into your database.
2. Copy `config.example.php` to `config.php`, then write your own username, database name and password in `config.php`.
3. Upload the folder to the BIC student server, or run it on a laptop through the SSH tunnel:
   - Tunnel: `ssh -p 50222 -N -L 3307:127.0.0.1:3306 <username>@fullstack.bicnepal.edu.np`
   - Website: `php -S localhost:8000`
4. Open `http://localhost:8000` in a browser.
