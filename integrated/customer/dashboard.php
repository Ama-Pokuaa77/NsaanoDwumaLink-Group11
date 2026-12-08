<?php
require_once __DIR__ . '/../includes/layout.php';
require_role('customer');
$u = current_user();
$q = db()->prepare("SELECT b.*,u.full_name artisan,wp.id worker_id,s.title service FROM bookings b JOIN worker_profiles wp ON wp.id=b.worker_id JOIN users u ON u.id=wp.user_id LEFT JOIN services s ON s.id=b.service_id WHERE b.customer_id=? ORDER BY b.created_at DESC");
$q->execute([$u['id']]);
$bookings = $q->fetchAll();
$f = db()->prepare('SELECT wp.id,u.full_name,wp.business_name FROM favorites f JOIN worker_profiles wp ON wp.id=f.worker_id JOIN users u ON u.id=wp.user_id WHERE f.customer_id=?');
$f->execute([$u['id']]);
$favs = $f->fetchAll();
page_header('Customer dashboard'); ?>
<div class="sectionhead">
  <div><span class="eyebrow">Your space</span>
    <h1>Welcome, <?= e($u['full_name']) ?></h1>
    <p class="muted">Keep track of your bookings and favorite artisans.</p>
  </div><a class="btn" href="<?= e(url('customer/directory.php')) ?>">Find an artisan</a>
</div>
<div class="statrow">
  <div class="card stat"><span class="muted">Bookings</span><strong><?= count($bookings) ?></strong></div>
  <div class="card stat"><span
      class="muted">Pending</span><strong><?= count(array_filter($bookings, fn($b) => $b['status'] === 'pending')) ?></strong>
  </div>
  <div class="card stat"><span class="muted">Favorites</span><strong><?= count($favs) ?></strong></div>
  <div class="card stat"><span
      class="muted">Completed</span><strong><?= count(array_filter($bookings, fn($b) => $b['status'] === 'completed')) ?></strong>
  </div>
</div>
<section class="section">
  <h2>Your bookings</h2>
  <div class="tablewrap">
    <table>
      <thead>
        <tr>
          <th>Artisan</th>
          <th>Service</th>
          <th>When</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody><?php foreach ($bookings as $b): ?><tr>
            <td><?= e($b['artisan']) ?></td>
            <td><?= e($b['service'] ?: 'General request') ?></td>
            <td><?= e(date('M j, Y g:i A', strtotime($b['scheduled_at']))) ?></td>
            <td><span class="status <?= e($b['status']) ?>"><?= e($b['status']) ?></span></td>
            <td><?php if ($b['status'] === 'pending' || $b['status'] === 'accepted'): ?><form method="post"
                  action="<?= e(url('customer/actions.php')) ?>"><input type="hidden" name="csrf"
                    value="<?= e(csrf_token()) ?>"><input type="hidden" name="booking_id" value="<?= $b['id'] ?>"><button
                    class="btn small danger" name="action" value="cancel">Cancel</button></form>
              <?php elseif ($b['status'] === 'completed'): ?><a
                  href="<?= e(url('customer/review.php?booking=' . $b['id'])) ?>">Review</a><?php endif; ?></td>
          </tr><?php endforeach; ?><?php if (!$bookings): ?><tr>
            <td colspan="5" class="empty">You have no bookings yet. <a href="<?= e(url('customer/directory.php')) ?>">Find
                an artisan</a>.</td>
          </tr><?php endif; ?></tbody>
    </table>
  </div>
</section>
<section class="section">
  <h2>Saved artisans</h2>
  <div class="grid"><?php foreach ($favs as $x): ?><article class="card">
        <h3><?= e($x['business_name'] ?: $x['full_name']) ?></h3><a
          href="<?= e(url('customer/worker-profile.php?id=' . $x['id'])) ?>">View profile →</a>
      </article><?php endforeach; ?><?php if (!$favs): ?><p class="muted">Save artisans from their profiles to find them
        here.</p><?php endif; ?></div>
</section><?php page_footer(); ?>