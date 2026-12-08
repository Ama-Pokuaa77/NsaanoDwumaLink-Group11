<?php
require_once __DIR__ . '/includes/layout.php';
require_once __DIR__ . '/includes/password_rules.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  verify_csrf();
  $name = trim($_POST['full_name'] ?? '');
  $email = strtolower(trim($_POST['email'] ?? ''));
  $phone = trim($_POST['phone'] ?? '');
  $role = $_POST['role'] ?? 'customer';
  $pass = $_POST['password'] ?? '';
  $passwordErrors = passwordRuleErrors($pass, $email);
  if (strlen($name) < 2 || !filter_var($email, FILTER_VALIDATE_EMAIL) || $passwordErrors || !in_array($role, ['customer', 'worker'], true)) {
    $error = $passwordErrors ? implode(' ', $passwordErrors) : 'Please enter valid details.';
  } else {
    try {
      $q = db()->prepare('INSERT INTO users(full_name,email,phone,password_hash,role) VALUES(?,?,?,?,?)');
      $q->execute([$name, $email, $phone, password_hash($pass, PASSWORD_DEFAULT), $role]);
      $id = (int)db()->lastInsertId();
      if ($role === 'worker') {
        db()->prepare('INSERT INTO worker_profiles(user_id) VALUES(?)')->execute([$id]);
      }
      $_SESSION['user'] = ['id' => $id, 'full_name' => $name, 'email' => $email, 'role' => $role];
      flash('Your account has been created.');
      header('Location: ' . url($role === 'worker' ? 'worker/dashboard.php' : 'customer/dashboard.php'));
      exit;
    } catch (Throwable $e) {
      $error = 'That email may already be registered, or the database is not ready.';
    }
  }
}
page_header('Create account'); ?><section class="formbox"><span class="eyebrow">Join the community</span>
  <h1>Create account</h1><?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?><form
    method="post"><input type="hidden" name="csrf"
      value="<?= e(csrf_token()) ?>"><?php field('Full name', 'full_name');
                                      field('Email address', 'email', 'email');
                                      field('Phone number', 'phone', 'tel'); ?><label class="field"><span>I want
        to</span><select name="role">
        <option value="customer">Find and book artisans</option>
        <option value="worker">Offer artisan services</option>
      </select></label><?php field('Password (at least 8 characters)', 'password', 'password'); ?><button class="btn"
      type="submit">Create account</button></form>
  <p class="muted">Already registered? <a href="<?= e(url('login.php')) ?>">Log in</a></p>
</section><?php page_footer(); ?>