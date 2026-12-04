<?php
/**
 * Shared navbar and flash message box. Include it right after <body>.
 * Links change with the role. Requires includes/auth.php to be loaded first.
 * @author Franca
 */
$navRole  = currentRole();
$navFlash = getFlash();
?>
<nav style="background:#1f3a5f;padding:10px 16px;display:flex;gap:16px;align-items:center;flex-wrap:wrap">
  <a href="<?php echo BASE_URL; ?>/index.php" style="color:#fff;font-weight:bold;text-decoration:none">NsaanoDwumaLink</a>

  <?php if (!isLoggedIn()): ?>
    <a href="<?php echo BASE_URL; ?>/login.php" style="color:#fff">Log in</a>
    <a href="<?php echo BASE_URL; ?>/register.php" style="color:#fff">Register</a>

  <?php else: ?>
    <a href="<?php echo BASE_URL . dashboardPath($navRole); ?>" style="color:#fff">
      <?php echo e(ucfirst($navRole)); ?> Dashboard
    </a>
    <span style="color:#cfd8e3;margin-left:auto">
      <?php echo e($_SESSION['full_name']); ?> (<?php echo e($navRole); ?>)
    </span>
    <a href="<?php echo BASE_URL; ?>/logout.php" style="color:#fff">Log out</a>
  <?php endif; ?>
</nav>

<?php if ($navFlash): ?>
  <?php
    $colors = [
        'error'   => 'background:#fdecea;color:#b71c1c;border:1px solid #f5c6cb',
        'success' => 'background:#e8f5e9;color:#1b5e20;border:1px solid #c8e6c9',
        'info'    => 'background:#e3f2fd;color:#0d47a1;border:1px solid #bbdefb',
    ];
    $style = $colors[$navFlash['type']] ?? $colors['info'];
  ?>
  <div style="<?php echo $style; ?>;padding:10px 16px;margin:12px 16px;border-radius:4px">
    <?php echo e($navFlash['message']); ?>
  </div>
<?php endif; ?>
