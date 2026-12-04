<?php
/**
 * Customer dashboard. Only customers can open it.
 * @author Franca
 */
require_once __DIR__ . '/../includes/auth.php';
requireRole('customer');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Customer Dashboard - NsaanoDwumaLink</title>
</head>
<body>
  <h1>Customer Dashboard</h1>
  <p>Welcome, <?php echo e($_SESSION['full_name']); ?> (customer)</p>
  <p><a href="<?php echo BASE_URL; ?>/logout.php">Log out</a></p>
</body>
</html>
