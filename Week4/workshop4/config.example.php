<?php
// Copy this file to config.php and write your own database details.
// config.php is in .gitignore, so the real password is never pushed to GitHub.

// Use the SSH tunnel when the site runs with "php -S" on this computer.
if (PHP_SAPI === 'cli-server') {
  $host = '127.0.0.1;port=3307';
} else {
  // Use the local database when the site runs on the server.
  $host = 'localhost';
}

// Database settings: the database is named after your username.
$db = 'your_username';
$user = 'your_username';
$pass = 'your_password';
$charset = 'utf8mb4';
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
