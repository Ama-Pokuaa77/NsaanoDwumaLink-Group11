<?php
/**
 * Registration page with role selection (customer or worker).
 * @author Franca
 */
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) {
    redirect(dashboardPath(currentRole()));
}

$errors = [];
$full_name = '';
$email = '';
$phone = '';
$role = 'customer';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email     = strtolower(trim($_POST['email'] ?? ''));
    $phone     = trim($_POST['phone'] ?? '');
    $role      = $_POST['role'] ?? '';
    $password  = $_POST['password'] ?? '';
    $confirm   = $_POST['confirm_password'] ?? '';

    if ($full_name === '') {
        $errors[] = 'Please enter your full name.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if ($phone !== '' && !preg_match('/^[0-9+\s-]{7,20}$/', $phone)) {
        $errors[] = 'Phone number can only contain digits, spaces, + and -.';
    }
    if (!in_array($role, ['customer', 'worker'], true)) {
        $errors[] = 'Please choose a role: customer or worker.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters.';
    }
    if ($password !== $confirm) {
        $errors[] = 'The two passwords do not match.';
    }

    if (!$errors) {
        $check = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $check->execute([$email]);
        if ($check->fetch()) {
            $errors[] = 'An account with this email already exists.';
        }
    }

    if (!$errors) {
        $insert = $pdo->prepare(
            'INSERT INTO users (full_name, email, phone, password_hash, role) VALUES (?, ?, ?, ?, ?)'
        );
        $insert->execute([
            $full_name,
            $email,
            $phone !== '' ? $phone : null,
            password_hash($password, PASSWORD_DEFAULT),
            $role,
        ]);
        setFlash('success', 'Account created. Please log in.');
        redirect('/login.php');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Register - NsaanoDwumaLink</title>
</head>
<body style="margin:0;font-family:Arial,sans-serif">
  <?php require __DIR__ . '/includes/navbar.php'; ?>
  <main style="padding:0 16px">
    <h1>Create your account</h1>

    <?php if ($errors): ?>
      <ul style="color:#b71c1c">
        <?php foreach ($errors as $error): ?>
          <li><?php echo e($error); ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <form method="post" action="">
      <p>
        <label>Full name<br>
        <input type="text" name="full_name" value="<?php echo e($full_name); ?>" required></label>
      </p>
      <p>
        <label>Email<br>
        <input type="email" name="email" value="<?php echo e($email); ?>" required></label>
      </p>
      <p>
        <label>Phone (optional)<br>
        <input type="text" name="phone" value="<?php echo e($phone); ?>"></label>
      </p>
      <p>
        <label>I am a<br>
        <select name="role" required>
          <option value="customer" <?php echo $role === 'customer' ? 'selected' : ''; ?>>Customer (I want to hire)</option>
          <option value="worker" <?php echo $role === 'worker' ? 'selected' : ''; ?>>Worker (I offer a service)</option>
        </select></label>
      </p>
      <p>
        <label>Password (at least 8 characters)<br>
        <input type="password" name="password" required></label>
      </p>
      <p>
        <label>Confirm password<br>
        <input type="password" name="confirm_password" required></label>
      </p>
      <button type="submit">Register</button>
    </form>

    <p>Already have an account? <a href="<?php echo BASE_URL; ?>/login.php">Log in</a></p>
  </main>
</body>
</html>
