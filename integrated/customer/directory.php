<?php
require_once __DIR__ . '/../includes/layout.php';
page_header('Artisan directory');
$term = trim($_GET['q'] ?? '');
$cat = (int)($_GET['category'] ?? 0);
$cats = db()->query('SELECT id,name FROM trade_categories ORDER BY name')->fetchAll();
$sql = "SELECT wp.id,u.full_name,wp.business_name,wp.bio,wp.years_experience,n.name neighborhood,ROUND(AVG(r.rating),1) rating,COUNT(DISTINCT r.id) reviews,GROUP_CONCAT(DISTINCT tc.name ORDER BY tc.name SEPARATOR ', ') trades FROM worker_profiles wp JOIN users u ON u.id=wp.user_id LEFT JOIN neighborhoods n ON n.id=wp.neighborhood_id LEFT JOIN worker_trades wt ON wt.worker_id=wp.id LEFT JOIN trade_categories tc ON tc.id=wt.category_id LEFT JOIN reviews r ON r.worker_id=wp.id WHERE wp.verification_status='verified' AND u.is_active=1";
$params = [];
if ($term !== '') {
  $sql .= ' AND (u.full_name LIKE ? OR wp.business_name LIKE ? OR wp.bio LIKE ? OR tc.name LIKE ?)';
  $like = '%' . $term . '%';
  array_push($params, $like, $like, $like, $like);
}
if ($cat) {
  $sql .= ' AND EXISTS(SELECT 1 FROM worker_trades x WHERE x.worker_id=wp.id AND x.category_id=?)';
  $params[] = $cat;
}
$sql .= ' GROUP BY wp.id ORDER BY rating DESC,wp.years_experience DESC';
$q = db()->prepare($sql);
$q->execute($params);
$list = $q->fetchAll(); ?>
<div class="sectionhead">
  <div><span class="eyebrow">The directory</span>
    <h1>Find an artisan</h1>
    <p class="muted">Search verified professionals by name, trade or service.</p>
  </div>
</div>
<form class="searchbar" method="get"><input name="q" value="<?= e($term) ?>"
    placeholder="Search artisans or services"><select name="category">
    <option value="0">All trades</option><?php foreach ($cats as $c): ?><option value="<?= $c['id'] ?>"
        <?= $cat === $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?>
  </select><button class="btn" type="submit">Search</button></form>
<div class="grid"><?php foreach ($list as $w): ?><article class="card">
      <div class="person">
        <div class="avatar"><?= e(strtoupper(substr($w['full_name'], 0, 1))) ?></div>
        <div>
          <h3><?= e($w['business_name'] ?: $w['full_name']) ?></h3><span
            class="muted"><?= e($w['neighborhood'] ?: 'Ghana') ?> ·
            <?= e($w['years_experience']) ?> yrs exp.</span>
        </div>
      </div>
      <p><?= e($w['trades'] ?: 'Artisan') ?></p>
      <p class="muted"><?= e(mb_strimwidth($w['bio'] ?? '', 0, 120, '…')) ?></p>
      <p>★ <?= e($w['rating'] ?: 'New') ?> <span class="muted">(<?= e($w['reviews']) ?> reviews)</span></p><a
        class="btn light" href="<?= e(url('customer/worker-profile.php?id=' . $w['id'])) ?>">View profile</a>
    </article><?php endforeach; ?><?php if (!$list): ?><div class="card empty">No verified artisans match your search yet.
    </div><?php endif; ?></div><?php page_footer(); ?>