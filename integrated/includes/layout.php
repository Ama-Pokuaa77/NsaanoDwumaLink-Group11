<?php
require_once __DIR__ . '/auth.php';
function page_header(string $title, string $active = ''): void
{
  $u = current_user();
  $flash = take_flash(); ?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= e($title) ?> | Nsaano Dwuma Link</title>
  <link rel="stylesheet" href="<?= e(url('assets/css/app.css')) ?>">
</head>

<body>
  <header class="topbar"><a class="brand" href="<?= e(url()) ?>"><span class="brandmark">N</span><span>Nsaano <b>Dwuma
          Link</b></span></a>
    <nav>
      <a href="<?= e(url('customer/directory.php')) ?>">Find artisans</a>
      <?php if ($u): ?>
      <a
        href="<?= e(url($u['role'] === 'admin' ? 'admin/dashboard.php' : ($u['role'] === 'worker' ? 'worker/dashboard.php' : 'customer/dashboard.php'))) ?>">Dashboard</a>
      <a href="<?= e(url('notifications.php')) ?>">Notifications</a>
      <a href="<?= e(url('logout.php')) ?>">Log out</a>
      <?php else: ?><a href="<?= e(url('login.php')) ?>">Log in</a>
      <a class="navcta" href="<?= e(url('register.php')) ?>">Join</a>
      <?php endif; ?>
    </nav>
  </header>
  <main class="container">
    <?php if ($flash): ?><div class="alert <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div><?php endif; ?>
    <?php }
  function page_footer(): void
  { ?><footer class="footer">
      <span>Nsaano Dwuma Link</span><span>Connecting Ghana to trusted
        local artisans.</span>
    </footer>
  </main>
</body>

</html><?php }
        function field(string $label, string $name, string $type = 'text', string $value = '', string $attrs = ''): void
        { ?><label class="field"><span><?= e($label) ?></span><input type="<?= e($type) ?>" name="<?= e($name) ?>"
    value="<?= e($value) ?>" <?= $attrs ?>></label><?php }