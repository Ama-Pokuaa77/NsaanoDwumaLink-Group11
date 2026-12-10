<?php
require_once __DIR__ . '/../includes/layout.php';
require_role('admin');
$u = current_user();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  verify_csrf();
  $wid = (int)($_POST['worker_id'] ?? 0);
  $status = $_POST['status'] ?? '';
  if (in_array($status, ['verified', 'rejected', 'pending'], true)) {
    db()->prepare('UPDATE worker_profiles SET verification_status=? WHERE id=?')->execute([$status, $wid]);
    $q = db()->prepare('SELECT user_id FROM worker_profiles WHERE id=?');
    $q->execute([$wid]);
    $uid = (int)$q->fetchColumn();
    if ($uid) create_notification($uid, 'Profile review updated', 'Your artisan profile status is ' . $status . '.', url('worker/dashboard.php'));
    flash('Artisan status updated.');
  }
  header('Location: ' . url('admin/dashboard.php'));
  exit;
}
$workers = db()->query("SELECT wp.*,u.full_name,u.email,n.name neighborhood FROM worker_profiles wp JOIN users u ON u.id=wp.user_id LEFT JOIN neighborhoods n ON n.id=wp.neighborhood_id ORDER BY wp.created_at DESC")->fetchAll();
$users = db()->query('SELECT COUNT(*) FROM users')->fetchColumn();
$bookings = db()->query('SELECT COUNT(*) FROM bookings')->fetchColumn();
page_header('Admin dashboard'); ?>
<div class="sectionhead">
  <div><span class="eyebrow">Administration</span>
    <h1>Platform overview</h1>
    <p class="muted">Review artisan profiles and keep the directory trustworthy.</p>
  </div>
</div>
<div class="statrow">
  <div class="card stat"><span class="muted">Users</span><strong><?= $users ?></strong></div>
  <div class="card stat"><span class="muted">Artisan profiles</span><strong><?= count($workers) ?></strong></div>
  <div class="card stat"><span class="muted">Bookings</span><strong><?= $bookings ?></strong></div>
  <div class="card stat"><span class="muted">Pending
      review</span><strong><?= count(array_filter($workers, fn($w) => $w['verification_status'] === 'pending')) ?></strong>
  </div>
</div>
<section class="section">
  <h2>Artisan verification</h2>
  <div class="tablewrap">
    <table>
      <thead>
        <tr>
          <th>Artisan</th>
          <th>Contact</th>
          <th>Area</th>
          <th>Status</th>
          <th>Review</th>
        </tr>
      </thead>
      <tbody><?php foreach ($workers as $w): ?><tr>
            <td><?= e($w['business_name'] ?: $w['full_name']) ?><br><span class="muted"><?= e($w['years_experience']) ?>
                years
                exp.</span></td>
            <td><?= e($w['email']) ?></td>
            <td><?= e($w['neighborhood'] ?: '—') ?></td>
            <td><?= e($w['verification_status']) ?></td>
            <td>
              <?php if ($w['verification_status'] == 'pending'): ?>
                <form class="actions" method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input
                    type="hidden" name="worker_id" value="<?= $w['id'] ?>"><button class="btn small" name="status"
                    value="verified">Verify</button><button class="btn small danger" name="status"
                    value="rejected">Reject</button></form><?php else: ?><span class="muted">No actions available</span>
              <?php endif; ?>

            </td>
          </tr><?php endforeach; ?><?php if (!$workers): ?><tr>
            <td colspan="5" class="empty">No artisan profiles registered.</td>
          </tr><?php endif; ?></tbody>
    </table>
  </div>
</section><?php page_footer(); ?>