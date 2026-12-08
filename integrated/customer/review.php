<?php
require_once __DIR__ . '/../includes/layout.php';
require_role('customer');
$u = current_user();
$bid = (int)($_GET['booking'] ?? $_POST['booking_id'] ?? 0);
$q = db()->prepare("SELECT b.*,wp.id worker_id,u.full_name artisan FROM bookings b JOIN worker_profiles wp ON wp.id=b.worker_id JOIN users u ON u.id=wp.user_id WHERE b.id=? AND b.customer_id=? AND b.status='completed'");
$q->execute([$bid, $u['id']]);
$b = $q->fetch();
if (!$b) {
  flash('Only completed bookings can be reviewed.', 'error');
  header('Location: ' . url('customer/dashboard.php'));
  exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  verify_csrf();
  $rating = (int)($_POST['rating'] ?? 0);
  $comment = trim($_POST['comment'] ?? '');
  if ($rating < 1 || $rating > 5) {
    flash('Choose a rating from 1 to 5.', 'error');
  } else {
    try {
      $s = db()->prepare('INSERT INTO reviews(booking_id,customer_id,worker_id,rating,comment) VALUES(?,?,?,?,?)');
      $s->execute([$bid, $u['id'], $b['worker_id'], $rating, $comment]);
      flash('Thanks for sharing your review.');
      header('Location: ' . url('customer/dashboard.php'));
      exit;
    } catch (Throwable $e) {
      flash('This booking may already have a review.', 'error');
    }
  }
}
page_header('Write a review'); ?>
<section class="formbox">
  <h1>Review <?= e($b['artisan']) ?></h1>
  <form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden"
      name="booking_id" value="<?= $bid ?>"><label class="field"><span>Rating</span><select name="rating">
        <option value="">Choose rating</option><?php for ($i = 5; $i >= 1; $i--): ?><option value="<?= $i ?>"><?= $i ?>
            star<?= $i > 1 ? 's' : '' ?></option><?php endfor; ?>
      </select></label><label class="field"><span>Your feedback</span><textarea name="comment"
        placeholder="How was your experience?"></textarea></label><button class="btn">Submit review</button></form>
</section><?php page_footer(); ?>