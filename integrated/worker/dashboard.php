<?php
require_once __DIR__ . '/../includes/layout.php';
require_role('worker');
$u = current_user();
$q = db()->prepare('SELECT * FROM worker_profiles WHERE user_id=?');
$q->execute([$u['id']]);
$wp = $q->fetch();
$id = (int)$wp['id'];
$cats = db()->query('SELECT id,name FROM trade_categories ORDER BY name')->fetchAll();
$hoods = db()->query('SELECT id,name FROM neighborhoods ORDER BY name')->fetchAll();
$t = db()->prepare('SELECT category_id FROM worker_trades WHERE worker_id=?');
$t->execute([$id]);
$mycats = array_column($t->fetchAll(), 'category_id');
$sv = db()->prepare('SELECT * FROM services WHERE worker_id=? ORDER BY created_at DESC');
$sv->execute([$id]);
$services = $sv->fetchAll();
$bq = db()->prepare('SELECT b.*,u.full_name customer,s.title service FROM bookings b JOIN users u ON u.id=b.customer_id LEFT JOIN services s ON s.id=b.service_id WHERE b.worker_id=? ORDER BY b.created_at DESC');
$bq->execute([$id]);
$bookings = $bq->fetchAll();
page_header('Artisan dashboard'); ?>
<div class="sectionhead">
  <div><span class="eyebrow">Artisan workspace</span>
    <h1>Welcome, <?= e($u['full_name']) ?></h1>
    <p class="muted">Manage your profile, services and customer requests.</p><span class="pill">Verification:
      <?= e($wp['verification_status']) ?></span>
  </div>
</div>
<div class="statrow">
  <div class="card stat"><span class="muted">Bookings</span><strong><?= count($bookings) ?></strong></div>
  <div class="card stat"><span class="muted">Pending
      requests</span><strong><?= count(array_filter($bookings, fn($b) => $b['status'] === 'pending')) ?></strong></div>
  <div class="card stat"><span class="muted">Services</span><strong><?= count($services) ?></strong></div>
  <div class="card stat"><span
      class="muted">Profile</span><strong><?= e($wp['verification_status'] === 'verified' ? 'Live' : 'Review') ?></strong>
  </div>
</div>
<div class="split section">
  <section class="card">
    <h2>Profile details</h2>
    <form method="post" action="<?= e(url('worker/actions.php')) ?>"><input type="hidden" name="csrf"
        value="<?= e(csrf_token()) ?>"><input type="hidden" name="action"
        value="profile"><?php field('Business name', 'business_name', 'text', $wp['business_name'] ?? '');
                        field('Years of experience', 'years_experience', 'number', $wp['years_experience'], 'min="0" max="60"');
                        field('Service area', 'service_area', 'text', $wp['service_area'] ?? ''); ?><label
        class="field"><span>Neighborhood</span><select name="neighborhood_id">
          <option value="">Choose</option><?php foreach ($hoods as $h): ?><option value="<?= $h['id'] ?>"
              <?= $wp['neighborhood_id'] == $h['id'] ? 'selected' : '' ?>><?= e($h['name']) ?></option>
          <?php endforeach; ?>
        </select></label><label class="field"><span>About your work</span><textarea
          name="bio"><?= e($wp['bio'] ?? '') ?></textarea></label><button class="btn">Save profile</button></form>
  </section>
  <section class="card">
    <h2>Trades</h2>
    <p class="muted">Choose the categories your services belong to.</p><?php foreach ($cats as $c): ?><form
        class="actions" style="margin:8px 0" method="post" action="<?= e(url('worker/actions.php')) ?>"><input
          type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="trade"><input
          type="hidden" name="category_id"
          value="<?= $c['id'] ?>"><span><?= e($c['name']) ?></span><?php if (in_array($c['id'], $mycats)): ?><span
            class="pill">Added</span><?php else: ?><button class="btn small light">Add</button><?php endif; ?></form>
    <?php endforeach; ?>
  </section>
</div>
<div class="split section">
  <section class="card">
    <h2>Add a service</h2>
    <form method="post" action="<?= e(url('worker/actions.php')) ?>"><input type="hidden" name="csrf"
        value="<?= e(csrf_token()) ?>"><input type="hidden" name="action"
        value="service"><?php field('Service title', 'title');
                        field('Starting price (GHS)', 'price_from', 'number', '', 'step="0.01" min="0"'); ?><label
        class="field"><span>Price type</span><select name="price_type">
          <option value="quote">Quote</option>
          <option value="fixed">Fixed</option>
          <option value="hourly">Hourly</option>
        </select></label><label class="field"><span>Description</span><textarea
          name="description"></textarea></label><button class="btn">Add service</button></form>
  </section>
  <section class="card">
    <h2>Your services</h2><?php foreach ($services as $s): ?><p><b><?= e($s['title']) ?></b><br><span
          class="muted"><?= e($s['price_from'] ? 'GHS ' . $s['price_from'] : 'Quote') ?></span></p>
      <?php endforeach; ?><?php if (!$services): ?><p class="muted">No services listed yet.</p><?php endif; ?>
  </section>
</div>
<div class="split section">
  <section class="card">
    <h2>Weekly availability</h2>
    <p class="muted">Set the hours customers can request. Leave a day unchecked if unavailable.</p>
    <?php $avq = db()->prepare('SELECT weekday,start_time,end_time FROM availability WHERE worker_id=?');
    $avq->execute([$id]);
    $avmap = [];
    foreach ($avq->fetchAll() as $a) $avmap[(int)$a['weekday']] = $a;
    $daynames = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday']; ?>
    <form method="post" action="<?= e(url('worker/actions.php')) ?>"><input type="hidden" name="csrf"
        value="<?= e(csrf_token()) ?>"><input type="hidden" name="action"
        value="availability"><?php foreach ($daynames as $day => $label): $a = $avmap[$day] ?? null; ?><div
          style="display:grid;grid-template-columns:90px 24px 1fr 1fr;gap:8px;align-items:center;margin:9px 0">
          <span><?= e($label) ?></span><input type="checkbox" name="days[<?= $day ?>][on]" value="1"
            <?= $a ? 'checked' : '' ?>><input aria-label="Start time" type="time" name="days[<?= $day ?>][start]"
            value="<?= $a ? substr($a['start_time'], 0, 5) : '09:00' ?>"><input aria-label="End time" type="time"
            name="days[<?= $day ?>][end]" value="<?= $a ? substr($a['end_time'], 0, 5) : '17:00' ?>">
        </div>
      <?php endforeach; ?><button class="btn">Save availability</button></form>
  </section>
  <section class="card">
    <h2>Portfolio photos</h2>
    <form method="post" enctype="multipart/form-data" action="<?= e(url('worker/actions.php')) ?>"><input type="hidden"
        name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="photo"><label
        class="field"><span>Image (JPG, PNG, WEBP; max 5 MB)</span><input type="file" name="photo"
          accept="image/jpeg,image/png,image/webp" required></label><?php field('Caption', 'caption'); ?><button
        class="btn">Upload photo</button></form>
    <?php $ph = db()->prepare('SELECT * FROM worker_photos WHERE worker_id=? ORDER BY created_at DESC');
    $ph->execute([$id]);
    foreach ($ph->fetchAll() as $photo): ?>
      <p><a href="<?= e(url($photo['image_path'])) ?>"
          target="_blank"><?= e($photo['caption'] ?: basename($photo['image_path'])) ?></a></p><?php endforeach; ?>
  </section>
</div>
<section class="section">
  <h2>Booking requests</h2>
  <div class="tablewrap">
    <table>
      <thead>
        <tr>
          <th>Customer</th>
          <th>Service</th>
          <th>Scheduled</th>
          <th>Location / note</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody><?php foreach ($bookings as $b): ?><tr>
            <td><?= e($b['customer']) ?></td>
            <td><?= e($b['service'] ?: 'General') ?></td>
            <td><?= e(date('M j, Y g:i A', strtotime($b['scheduled_at']))) ?></td>
            <td><?= e($b['location']) ?><br><span class="muted"><?= e($b['customer_note']) ?></span></td>
            <td><span class="status <?= e($b['status']) ?>"><?= e($b['status']) ?></span></td>
            <td>
              <div class="actions">
                <?php foreach (($b['status'] === 'pending' ? ['accepted' => 'Accept', 'rejected' => 'Reject'] : ($b['status'] === 'accepted' ? ['completed' => 'Complete'] : [])) as $st => $label): ?>
                  <form method="post" action="<?= e(url('worker/actions.php')) ?>"><input type="hidden" name="csrf"
                      value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="booking"><input type="hidden"
                      name="booking_id" value="<?= $b['id'] ?>"><input type="hidden" name="status"
                      value="<?= e($st) ?>"><button
                      class="btn small <?= $st === 'rejected' ? 'danger' : 'light' ?>"><?= e($label) ?></button></form>
                <?php endforeach; ?>
              </div>
            </td>
          </tr><?php endforeach; ?><?php if (!$bookings): ?><tr>
            <td colspan="6" class="empty">No booking requests yet.</td>
          </tr><?php endif; ?></tbody>
    </table>
  </div>
</section><?php page_footer(); ?>