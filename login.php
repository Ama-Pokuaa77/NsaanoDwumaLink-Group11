<?php
/**
 * Login page. Starts the session and sends the person to the page they
 * asked for, or to their role's dashboard.
 * @author Franca
 */
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) {
    redirect(dashboardPath(currentRole()));
}

$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $errors[] = 'Please enter your email and password.';
    } else {
        $stmt = $pdo->prepare('SELECT id, full_name, password_hash, role FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password_hash'])) {
            // New session id after login stops session fixation attacks
            session_regenerate_id(true);
            $_SESSION['user_id']   = (int)$user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role']      = $user['role'];

            setFlash('success', 'Welcome back, ' . $user['full_name'] . '.');
            $back = pullReturnTo();
            redirect($back ?? dashboardPath($user['role']));
        } else {
            // Same message for wrong email and wrong password, on purpose
            $errors[] = 'Incorrect email or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Log in - NsaanoDwumaLink</title>
</head>
<body style="margin:0;font-family:Arial,sans-serif">
  <?php require __DIR__ . '/includes/navbar.php'; ?>
  <main style="padding:0 16px">
    <h1>Log in</h1>

    <?php if ($errors): ?>
      <ul style="color:#b71c1c">
        <?php foreach ($errors as $error): ?>
          <li><?php echo e($error); ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <form method="post" action="">
      <p>
        <label>Email<br>
        <input type="email" name="email" value="<?php echo e($email); ?>" required></label>
      </p>
      <p>
        <label>Password<br>
        <input type="password" name="password" required></label>
      </p>
      <button type="submit">Log in</button>
    </form>

    <p>No account yet? <a href="<?php echo BASE_URL; ?>/register.php">Register</a></p>
  </main>
</body>
</html>
