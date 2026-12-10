<?php
require_once __DIR__ . '/../includes/layout.php';
$id = (int)($_GET['id'] ?? 0);
$q = db()->prepare("SELECT wp.*,u.full_name,u.phone,n.name neighborhood,ROUND(AVG(r.rating),1) rating,COUNT(DISTINCT r.id) reviews,GROUP_CONCAT(DISTINCT tc.name SEPARATOR ', ') trades FROM worker_profiles wp JOIN users u ON u.id=wp.user_id LEFT JOIN neighborhoods n ON n.id=wp.neighborhood_id LEFT JOIN worker_trades wt ON wt.worker_id=wp.id LEFT JOIN trade_categories tc ON tc.id=wt.category_id LEFT JOIN reviews r ON r.worker_id=wp.id WHERE wp.id=? AND wp.verification_status='verified' GROUP BY wp.id");
$q->execute([$id]);
$w = $q->fetch();
if (!$w) {
  http_response_code(404);
  page_header('Artisan not found');
  echo '<div class="card">This artisan profile is not available. <a href="' . e(url('customer/directory.php')) . '">Return to directory</a></div>';
  page_footer();
  exit;
}
$sv = db()->prepare('SELECT * FROM services WHERE worker_id=? AND is_active=1 ORDER BY title');
$sv->execute([$id]);
$services = $sv->fetchAll();
$rv = db()->prepare('SELECT r.*,u.full_name FROM reviews r JOIN users u ON u.id=r.customer_id WHERE r.worker_id=? ORDER BY r.created_at DESC');
$rv->execute([$id]);
$reviews = $rv->fetchAll();
$ph = db()->prepare('SELECT * FROM worker_photos WHERE worker_id=? ORDER BY created_at DESC');
$ph->execute([$id]);
$photos = $ph->fetchAll();
$av = db()->prepare('SELECT weekday,start_time,end_time FROM availability WHERE worker_id=? ORDER BY weekday');
$av->execute([$id]);
$hours = $av->fetchAll();
page_header($w['full_name']); ?>
<div class="split">
  <section class="card">
    <div class="person">
      <div class="avatar" style="width:68px;height:68px;font-size:28px">
        <?= e(strtoupper(substr($w['full_name'], 0, 1))) ?>
      </div>
      <div><span class="pill">Verified artisan</span>
        <h1><?= e($w['business_name'] ?: $w['full_name']) ?></h1>
        <p class="muted"><?= e($w['neighborhood'] ?: 'Ghana') ?> · <?= e($w['years_experience']) ?> years experience</p>
      </div>
    </div>
    <p><?= e($w['bio'] ?: 'This artisan is ready to share more about their work.') ?></p>
    <p><b>Trades:</b> <?= e($w['trades'] ?: 'General services') ?></p>
    <?php if (!current_user() || current_user()['role'] === 'customer'): ?><p><a class="btn light"
          href="<?= e(url(current_user() ? 'messages.php?worker=' . $id : 'login.php')) ?>">Message artisan</a></p>
    <?php endif; ?>
    <p>★ <?= e($w['rating'] ?: 'New') ?> · <?= e($w['reviews']) ?> reviews</p>
    <?php if (current_user() && current_user()['role'] === 'customer'): ?><form method="post"
        action="<?= e(url('customer/actions.php')) ?>"><input type="hidden" name="csrf"
          value="<?= e(csrf_token()) ?>"><input type="hidden" name="worker_id" value="<?= $id ?>"><button
          class="btn light" name="action" value="favorite">Save
          artisan</button></form><?php endif; ?>
  </section>
  <section class="card">
    <h2>Request a booking</h2><?php if (current_user() && current_user()['role'] === 'customer'): ?><form method="post"
        action="<?= e(url('customer/actions.php')) ?>"><input type="hidden" name="csrf"
          value="<?= e(csrf_token()) ?>"><input type="hidden" name="worker_id" value="<?= $id ?>"><label
          class="field"><span>Service</span><select name="service_id">
            <option value="">General service / quote</option><?php foreach ($services as $s): ?><option
                value="<?= $s['id'] ?>"><?= e($s['title']) ?><?= $s['price_from'] ? ' — GHS ' . e($s['price_from']) : '' ?>
              </option>
            <?php endforeach; ?>
          </select></label><?php field('Preferred date and time', 'scheduled_at', 'datetime-local');
                                field('Job location', 'location');
                                field('Details', 'customer_note', 'text'); ?>
        <button class="btn" name="action" value="book">Send booking request</button>
      </form><?php else: ?><p class="muted">Log in
        as a customer to request a booking.</p><a class="btn" href="<?= e(url('login.php')) ?>">Log in</a><?php endif; ?>
  </section>
</div>
<section class="section">
  <h2>Services</h2>
  <div class="grid"><?php foreach ($services as $s): ?><article class="card">
        <h3><?= e($s['title']) ?></h3>
        <p><?= e($s['description']) ?></p>
        <b><?= $s['price_from'] ? 'From GHS ' . e(number_format((float)$s['price_from'], 2)) : 'Request a quote' ?></b>
      </article><?php endforeach; ?><?php if (!$services): ?><div class="card empty">No services listed yet. Contact the
        artisan through a booking request.</div><?php endif; ?></div>
</section>
<section class="section">
  <h2>Portfolio</h2>
  <div class="grid"><?php foreach ($photos as $photo): ?><article class="card"><img
          src="<?= e(url($photo['image_path'])) ?>" alt="<?= e($photo['caption']) ?>"
          style="width:100%;max-height:220px;object-fit:cover;border-radius:12px">
        <p><?= e($photo['caption']) ?></p>
      </article><?php endforeach; ?><?php if (!$photos): ?><p class="muted">Portfolio photos will appear here.</p>
    <?php endif; ?></div>
</section>
<section class="section">
  <h2>Availability</h2>
  <div class="card">
    <?php $dn = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
    foreach ($hours as $h): ?><p>
        <b><?= e($dn[(int)$h['weekday']]) ?></b> — <?= e(substr($h['start_time'], 0, 5)) ?> to
        <?= e(substr($h['end_time'], 0, 5)) ?>
      </p><?php endforeach; ?><?php if (!$hours): ?><p class="muted">Availability not
        provided.</p><?php endif; ?></div>
</section>
<section class="section">
  <h2>Customer reviews</h2><?php foreach ($reviews as $r): ?><article class="card" style="margin-bottom:12px"><b>★
        <?= e($r['rating']) ?> — <?= e($r['full_name']) ?></b>
      <p><?= e($r['comment']) ?></p>
    </article><?php endforeach; ?><?php if (!$reviews): ?><p class="muted">No reviews yet.</p><?php endif; ?>
</section><?php page_footer(); ?>