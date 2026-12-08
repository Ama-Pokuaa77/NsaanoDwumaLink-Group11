<?php require_once __DIR__ . '/../includes/auth.php';
require_role('worker');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: ' . url('worker/dashboard.php'));
  exit;
}
verify_csrf();
$u = current_user();
$q = db()->prepare('SELECT id FROM worker_profiles WHERE user_id=?');
$q->execute([$u['id']]);
$wp = (int)$q->fetchColumn();
$action = $_POST['action'] ?? '';
try {
  if ($action === 'profile') {
    $bio = trim($_POST['bio'] ?? '');
    $business = trim($_POST['business_name'] ?? '');
    $years = max(0, min(60, (int)($_POST['years_experience'] ?? 0)));
    $area = trim($_POST['service_area'] ?? '');
    $hood = (int)($_POST['neighborhood_id'] ?? 0) ?: null;
    db()->prepare('UPDATE worker_profiles SET bio=?,business_name=?,years_experience=?,service_area=?,neighborhood_id=? WHERE id=?')->execute([$bio, $business, $years, $area, $hood, $wp]);
    flash('Profile updated.');
  } elseif ($action === 'service') {
    $title = trim($_POST['title'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $price = trim($_POST['price_from'] ?? '');
    $type = $_POST['price_type'] ?? 'quote';
    if ($title === '') throw new Exception('Service title is required.');
    if (!in_array($type, ['fixed', 'hourly', 'quote'], true)) $type = 'quote';
    db()->prepare('INSERT INTO services(worker_id,title,description,price_from,price_type) VALUES(?,?,?,?,?)')->execute([$wp, $title, $desc, $price === '' ? null : $price, $type]);
    flash('Service added.');
  } elseif ($action === 'booking') {
    $bid = (int)($_POST['booking_id'] ?? 0);
    $status = $_POST['status'] ?? '';
    if (!in_array($status, ['accepted', 'rejected', 'completed'], true)) throw new Exception('Invalid booking action.');
    $q = db()->prepare('SELECT b.*,u.id customer_id FROM bookings b JOIN worker_profiles wp ON wp.id=b.worker_id JOIN users u ON u.id=b.customer_id WHERE b.id=? AND wp.id=?');
    $q->execute([$bid, $wp]);
    $b = $q->fetch();
    if (!$b) throw new Exception('Booking not found.');
    if ($status === 'accepted' && $b['status'] === 'pending') {
      $check = db()->prepare("SELECT COUNT(*) FROM bookings WHERE worker_id=? AND status='accepted' AND id<>? AND scheduled_at < DATE_ADD(?,INTERVAL ? MINUTE) AND DATE_ADD(scheduled_at,INTERVAL estimated_duration_minutes MINUTE) > ?");
      $check->execute([$wp, $bid, $b['scheduled_at'], $b['estimated_duration_minutes'], $b['scheduled_at']]);
      if ($check->fetchColumn() > 0) throw new Exception('This time overlaps another accepted booking.');
    }
    if (!(($status === 'accepted' || $status === 'rejected') && $b['status'] === 'pending') && !($status === 'completed' && $b['status'] === 'accepted')) throw new Exception('This booking status cannot be changed.');
    db()->prepare('UPDATE bookings SET status=? WHERE id=?')->execute([$status, $bid]);
    db()->prepare('INSERT INTO booking_status_history(booking_id,changed_by,old_status,new_status) VALUES(?,?,?,?)')->execute([$bid, $u['id'], $b['status'], $status]);
    create_notification((int)$b['customer_id'], 'Booking updated', 'Your booking is now ' . $status . '.', url('customer/dashboard.php'));
    flash('Booking updated.');
  } elseif ($action === 'trade') {
    $cat = (int)($_POST['category_id'] ?? 0);
    db()->prepare('INSERT IGNORE INTO worker_trades(worker_id,category_id) VALUES(?,?)')->execute([$wp, $cat]);
    flash('Trade added.');
  } elseif ($action === 'availability') {
    $days = $_POST['days'] ?? [];
    db()->beginTransaction();
    db()->prepare('DELETE FROM availability WHERE worker_id=?')->execute([$wp]);
    $ins = db()->prepare('INSERT INTO availability(worker_id,weekday,start_time,end_time,is_available) VALUES(?,?,?,?,1)');
    foreach ($days as $day => $times) {
      $day = (int)$day;
      $start = $times['start'] ?? '';
      $end = $times['end'] ?? '';
      if ($day < 0 || $day > 6 || !preg_match('/^\d{2}:\d{2}$/', $start) || !preg_match('/^\d{2}:\d{2}$/', $end) || $start >= $end) continue;
      $ins->execute([$wp, $day, $start, $end]);
    }
    db()->commit();
    flash('Availability saved.');
  } elseif ($action === 'photo') {
    if (empty($_FILES['photo']['tmp_name']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK) throw new Exception('Choose an image to upload.');
    if ($_FILES['photo']['size'] > 5 * 1024 * 1024) throw new Exception('Image must be 5 MB or smaller.');
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($_FILES['photo']['tmp_name']);
    $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime] ?? null;
    if (!$ext) throw new Exception('Use a JPG, PNG or WEBP image.');
    $dir = __DIR__ . '/../uploads/portfolio';
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $filename = 'artisan-' . $wp . '-' . bin2hex(random_bytes(8)) . '.' . $ext;
    if (!move_uploaded_file($_FILES['photo']['tmp_name'], $dir . '/' . $filename)) throw new Exception('Could not save the image.');
    $caption = trim($_POST['caption'] ?? '');
    db()->prepare('INSERT INTO worker_photos(worker_id,image_path,caption) VALUES(?,?,?)')->execute([$wp, 'uploads/portfolio/' . $filename, $caption]);
    flash('Portfolio image uploaded.');
  } else throw new Exception('Unknown action.');
} catch (Throwable $e) {
  flash($e instanceof Exception ? $e->getMessage() : 'Unable to save changes.', 'error');
}
header('Location: ' . url('worker/dashboard.php'));
exit;
