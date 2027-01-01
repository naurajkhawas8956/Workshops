<?php
// Stop logged out users on write pages.
require_once __DIR__ . '/session_config.php';
if (!isset($_SESSION['user_id'])) {
  header('Location: login.php');
  exit;
}
