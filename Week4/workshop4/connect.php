<?php
// Load the database settings.
require __DIR__ . '/config.php';

// Show errors as exceptions and return rows as associative arrays.
$options = [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

// Make one PDO connection. Every page requires this file.
try {
  $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
  // Keep the real error private and show a safe message.
  error_log($e->getMessage());
  exit('Something went wrong. Please try again.');
}
