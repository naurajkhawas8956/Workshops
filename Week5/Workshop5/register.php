<?php
require_once __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';

$error = '';
$username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';

  if ($username === '' || $password === '') {
    $error = 'Please fill in all fields.';
  } elseif (mb_strlen($username) > 50) {
    $error = 'Username must be 50 characters or fewer.';
  } else {
    // Check if the username is already taken.
    $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
    $stmt->execute([$username]);
    if ($stmt->fetch()) {
      $error = 'That username is already taken.';
    } else {
      // Store only the hash, never the plain password.
      $hash = password_hash($password, PASSWORD_DEFAULT);
      $stmt = $pdo->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
      $stmt->execute([$username, $hash]);
      header('Location: login.php');
      exit;
    }
  }
}

$pageTitle = 'Register';
require __DIR__ . '/header.php';
?>
        <h2>Register</h2>
<?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>
        <form method="post">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" placeholder="Username" value="<?= htmlspecialchars($username) ?>">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" placeholder="Password">
          <div><button type="submit">Register</button></div>
        </form>
        <p>Already have an account? <a href="login.php">Login</a></p>
<?php require __DIR__ . '/footer.php'; ?>
