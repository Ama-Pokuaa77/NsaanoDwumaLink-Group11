<?php
require_once __DIR__ . '/../includes/auth.php';
require_role('customer');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: ' . url('customer/dashboard.php'));
  exit;
}
verify_csrf();
$u = current_user();
$action = $_POST['action'] ?? '';
$worker = (int)($_POST['worker_id'] ?? 0);
try {
  if ($action === 'favorite') {
    $s = db()->prepare('INSERT IGNORE INTO favorites(customer_id,worker_id) VALUES(?,?)');
    $s->execute([$u['id'], $worker]);
    flash('Artisan saved to your favorites.');
  } elseif ($action === 'book') {
    $when = str_replace('T', ' ', $_POST['scheduled_at'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $note = trim($_POST['customer_note'] ?? '');
    $service = (int)($_POST['service_id'] ?? 0) ?: null;
    if (!$when || !$location) {
      throw new Exception('Please provide a date, time and job location.');
    }
    if (strtotime($when) <= time()) throw new Exception('Choose a future date and time.');
    $weekday = (int)date('w', strtotime($when));
    $clock = date('H:i:s', strtotime($when));
    $av = db()->prepare('SELECT COUNT(*) FROM availability WHERE worker_id=?');
    $av->execute([$worker]);
    if ((int)$av->fetchColumn() > 0) {
      $slot = db()->prepare('SELECT COUNT(*) FROM availability WHERE worker_id=? AND weekday=? AND is_available=1 AND start_time<=? AND end_time>?');
      $slot->execute([$worker, $weekday, $clock, $clock]);
      if (!(int)$slot->fetchColumn()) throw new Exception('The artisan is not available at that time.');
    }
    $s = db()->prepare("INSERT INTO bookings(customer_id,worker_id,service_id,scheduled_at,location,customer_note) SELECT ?,wp.id,?,?,?,? FROM worker_profiles wp WHERE wp.id=? AND wp.verification_status='verified'");
    $s->execute([$u['id'], $service, $when, $location, $note, $worker]);
    if (!$s->rowCount()) throw new Exception('This artisan is not available for booking.');
    $bid = (int)db()->lastInsertId();
    $p = db()->prepare('SELECT user_id FROM worker_profiles WHERE id=?');
    $p->execute([$worker]);
    $wid = (int)$p->fetchColumn();
    db()->prepare('INSERT INTO booking_status_history(booking_id,changed_by,new_status,note) VALUES(?,?,?,?)')->execute([$bid, $u['id'], 'pending', 'Booking request created']);
    create_notification($wid, 'New booking request', 'A customer sent you a booking request.', url('worker/dashboard.php'));
    flash('Booking request sent.');
  } elseif ($action === 'cancel') {
    $bid = (int)($_POST['booking_id'] ?? 0);
    $s = db()->prepare("UPDATE bookings SET status='cancelled' WHERE id=? AND customer_id=? AND status IN ('pending','accepted')");
    $s->execute([$bid, $u['id']]);
    if ($s->rowCount()) {
      db()->prepare('INSERT INTO booking_status_history(booking_id,changed_by,new_status,note) VALUES(?,?,?,?)')->execute([$bid, $u['id'], 'cancelled', 'Cancelled by customer']);
      flash('Booking cancelled.');
    } else flash('This booking cannot be cancelled.', 'error');
  } else {
    throw new Exception('Unknown action.');
  }
} catch (Throwable $e) {
  flash($e instanceof Exception ? $e->getMessage() : 'Could not complete action.', 'error');
}
header('Location: ' . url('customer/dashboard.php'));
exit;
