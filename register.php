<?php
/**
 * Registration page with role selection (customer or worker).
 * @author Franca
 */
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/password_rules.php';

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
    foreach (passwordRuleErrors($password, $email) as $ruleError) {
        $errors[] = $ruleError;
    }
    if ($password !== $confirm) {
        $errors[] = 'The two passwords do not match.';
    }

    if (!$errors) {
        try {
            $check = $pdo->prepare('SELECT id FROM users WHERE email = ?');
            $check->execute([$email]);
            if ($check->fetch()) {
                $errors[] = 'An account with this email already exists.';
            } else {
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
        } catch (PDOException $ex) {
            if ($ex->getCode() === '23000') {
                // Two people registered the same email at the same moment
                $errors[] = 'An account with this email already exists.';
            } else {
                error_log('Register error: ' . $ex->getMessage());
                $errors[] = 'Something went wrong on our side. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Register - NsaanoDwumaLink</title>
  <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/forms.css">
  <script src="<?php echo BASE_URL; ?>/assets/js/validate.js" defer></script>
</head>
<body style="margin:0;font-family:Arial,sans-serif">
  <?php require __DIR__ . '/includes/navbar.php'; ?>
  <main style="padding:0 16px">
    <h1>Create your account</h1>

    <?php if ($errors): ?>
      <div class="form-alert" role="alert">
        <ul>
          <?php foreach ($errors as $error): ?>
            <li><?php echo e($error); ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="post" action="" data-validate data-loading-text="Creating account...">
      <p>
        <label for="full_name">Full name</label><br>
        <input type="text" id="full_name" name="full_name" autocomplete="name"
               value="<?php echo e($full_name); ?>" required>
      </p>
      <p>
        <label for="email">Email</label><br>
        <input type="email" id="email" name="email" autocomplete="email"
               value="<?php echo e($email); ?>" required>
      </p>
      <p>
        <label for="phone">Phone (optional)</label><br>
        <input type="text" id="phone" name="phone" autocomplete="tel"
               pattern="[0-9+ \-]{7,20}"
               data-pattern-message="Use 7 to 20 digits, spaces, + or -."
               value="<?php echo e($phone); ?>">
      </p>
      <p>
        <label for="role">I am a</label><br>
        <select id="role" name="role" required>
          <option value="customer" <?php echo $role === 'customer' ? 'selected' : ''; ?>>Customer (I want to hire)</option>
          <option value="worker" <?php echo $role === 'worker' ? 'selected' : ''; ?>>Worker (I offer a service)</option>
        </select>
      </p>
      <p>
        <label for="password">Password (8 to 72 characters, with a letter and a number)</label><br>
        <input type="password" id="password" name="password" minlength="8" maxlength="72"
               pattern="(?=.*[A-Za-z])(?=.*[0-9]).{8,72}"
               data-pattern-message="Use 8 to 72 characters with at least one letter and one number."
               autocomplete="new-password" required>
      </p>
      <p>
        <label for="confirm_password">Confirm password</label><br>
        <input type="password" id="confirm_password" name="confirm_password"
               data-match="password" autocomplete="new-password" required>
      </p>
      <button type="submit">Register</button>
    </form>

    <p>Already have an account? <a href="<?php echo BASE_URL; ?>/login.php">Log in</a></p>
  </main>
</body>
</html>
