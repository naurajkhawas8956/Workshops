<?php
require_once __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Find the user.
  $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
  $stmt->execute([trim($_POST['username'] ?? '')]);
  $account = $stmt->fetch();

  // Correct password? Then log in with a new session ID.
  if ($account && password_verify($_POST['password'] ?? '', $account['password'])) {
    session_regenerate_id(true);
    $_SESSION['user_id'] = $account['id'];
    $_SESSION['username'] = $account['username'];
    header('Location: index.php');
    exit;
  }
  $error = 'Incorrect username or password.';
}

$pageTitle = 'Login';
require __DIR__ . '/header.php';
?>
        <h2>Login</h2>
<?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>
        <form method="post">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" placeholder="Username">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" placeholder="Password">
          <div><button type="submit">Login</button></div>
        </form>
        <p>No account? <a href="register.php">Register</a></p>
<?php require __DIR__ . '/footer.php'; ?>
