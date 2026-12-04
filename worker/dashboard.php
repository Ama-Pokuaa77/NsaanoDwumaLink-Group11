<?php
/**
 * Worker dashboard. Only workers can open it.
 * @author Franca
 */
require_once __DIR__ . '/../includes/auth.php';
requireRole('worker');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Worker Dashboard - NsaanoDwumaLink</title>
</head>
<body>
  <h1>Worker Dashboard</h1>
  <p>Welcome, <?php echo e($_SESSION['full_name']); ?> (worker)</p>
  <p><a href="<?php echo BASE_URL; ?>/logout.php">Log out</a></p>
</body>
</html>
