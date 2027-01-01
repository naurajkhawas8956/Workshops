# Week 5 Workshop: User Accounts and Login

**Module:** 5CS045 Full Stack Web Development
**Student:** Nauraj Khawas

## About

This is the **Padhai Ghar (Student Learning Resource Platform)** project from Weeks 1 to 4. In Week 5, I added user accounts. Only logged in users can add, edit or delete courses.

## What I added

- `session_config.php`: safe session cookies (HttpOnly, SameSite=Lax, Secure on HTTPS).
- `register.php`: saves a new user with a hashed password.
- `login.php`: checks the password and changes the session ID.
- `auth_check.php`: protects `add.php`, `edit.php` and `delete.php`.
- `logout.php`: ends the session.

## Security

- Passwords are stored with `password_hash()` and checked with `password_verify()`.
- Database queries that use user input are prepared statements.
- Printed user data uses `htmlspecialchars()`.
- `config.php` is in `.gitignore`, so the database password is not on GitHub.

## How to run

1. Run `week4_courses.sql` (only if the `Courses` table does not exist) and `week5_users.sql` in phpMyAdmin.
2. Copy `config.example.php` to `config.php` and write your database details.
3. Open the SSH tunnel:
   `ssh -p 50222 -N -L 3307:127.0.0.1:3306 <username>@fullstack.bicnepal.edu.np`
4. In a second terminal, run `php -S localhost:8000`
5. Open `http://localhost:8000` and register a user.
