<?php
require_once __DIR__ . '/includes/layout.php';
if (current_user()) {
  $u = current_user();
  header('Location: ' . url($u['role'] === 'admin' ? 'admin/dashboard.php' : ($u['role'] === 'worker' ? 'worker/dashboard.php' : 'customer/dashboard.php')));
  exit;
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  verify_csrf();
  $email = strtolower(trim($_POST['email'] ?? ''));
  $password = $_POST['password'] ?? '';
  try {
    $q = db()->prepare('SELECT id,full_name,email,password_hash,role,is_active FROM users WHERE email=? LIMIT 1');
    $q->execute([$email]);
    $u = $q->fetch();
    if ($u && $u['is_active'] && password_verify($password, $u['password_hash'])) {
      session_regenerate_id(true);
      $_SESSION['user'] = ['id' => (int)$u['id'], 'full_name' => $u['full_name'], 'email' => $u['email'], 'role' => $u['role']];
      header('Location: ' . url($u['role'] === 'admin' ? 'admin/dashboard.php' : ($u['role'] === 'worker' ? 'worker/dashboard.php' : 'customer/dashboard.php')));
      exit;
    }
    $error = 'Email or password is incorrect.';
  } catch (Throwable $e) {
    $error = 'Could not sign in. Check your database setup and try again.';
  }
}
page_header('Log in'); ?><section class="formbox"><span class="eyebrow">Welcome back</span>
  <h1>Log in</h1>
  <p class="muted">Find trusted local artisans or manage your work.</p><?php if ($error): ?><div class="alert error">
      <?= e($error) ?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf"
      value="<?= e(csrf_token()) ?>"><?php field('Email address', 'email', 'email');
                                    field('Password', 'password', 'password'); ?><button
      class="btn" type="submit">Log in</button></form>
  <p class="muted">New here? <a href="<?= e(url('register.php')) ?>">Create an account</a></p>
</section><?php page_footer(); ?>