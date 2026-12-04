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
        try {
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
        } catch (PDOException $ex) {
            error_log('Login error: ' . $ex->getMessage());
            $errors[] = 'Something went wrong on our side. Please try again.';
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
  <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/forms.css">
  <script src="<?php echo BASE_URL; ?>/assets/js/validate.js" defer></script>
</head>
<body style="margin:0;font-family:Arial,sans-serif">
  <?php require __DIR__ . '/includes/navbar.php'; ?>
  <main style="padding:0 16px">
    <h1>Log in</h1>

    <?php if ($errors): ?>
      <div class="form-alert" role="alert">
        <ul>
          <?php foreach ($errors as $error): ?>
            <li><?php echo e($error); ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="post" action="" data-validate data-loading-text="Logging in...">
      <p>
        <label for="email">Email</label><br>
        <input type="email" id="email" name="email" autocomplete="email"
               value="<?php echo e($email); ?>" required>
      </p>
      <p>
        <label for="password">Password</label><br>
        <input type="password" id="password" name="password"
               autocomplete="current-password" required>
      </p>
      <button type="submit">Log in</button>
    </form>

    <p>No account yet? <a href="<?php echo BASE_URL; ?>/register.php">Register</a></p>
  </main>
</body>
</html>
