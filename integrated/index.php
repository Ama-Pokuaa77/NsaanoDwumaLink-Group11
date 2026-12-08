<?php
require_once __DIR__ . '/includes/layout.php';
page_header('Find skilled artisans');
$cats = db()->query('SELECT id,name FROM trade_categories ORDER BY name')->fetchAll();
$workers = db()->query("SELECT wp.id,u.full_name,wp.business_name,wp.bio,wp.years_experience,n.name neighborhood,COUNT(DISTINCT r.id) reviews,ROUND(AVG(r.rating),1) rating,GROUP_CONCAT(DISTINCT tc.name ORDER BY tc.name SEPARATOR ', ') trades FROM worker_profiles wp JOIN users u ON u.id=wp.user_id LEFT JOIN neighborhoods n ON n.id=wp.neighborhood_id LEFT JOIN worker_trades wt ON wt.worker_id=wp.id LEFT JOIN trade_categories tc ON tc.id=wt.category_id LEFT JOIN reviews r ON r.worker_id=wp.id WHERE wp.verification_status='verified' AND u.is_active=1 GROUP BY wp.id ORDER BY rating DESC LIMIT 3")->fetchAll(); ?>
<section class="hero">
  <div><span class="eyebrow">Local skills. Trusted hands.</span>
    <h1>Find the right artisan for every job.</h1>
    <p>Connect with skilled local professionals for repairs, home projects and everyday services. Discover talent in
      your neighborhood and book with confidence.</p>
    <div class="actions"><a class="btn gold" href="<?= e(url('customer/directory.php')) ?>">Explore artisans</a><a
        class="btn light" href="<?= e(url('register.php')) ?>">Join as an artisan</a></div>
  </div>
  <div class="hero-art"><span class="big">✦</span>
    <h2>Good work, close to home.</h2>
    <p>Discover local services and build trust through real bookings and reviews.</p>
  </div>
</section>
<section class="section">
  <div class="sectionhead">
    <h2>Explore trades</h2><a href="<?= e(url('customer/directory.php')) ?>">View all artisans →</a>
  </div>
  <div class="grid"><?php foreach ($cats as $c): ?><a class="card"
        href="<?= e(url('customer/directory.php?category=' . $c['id'])) ?>"><span class="pill">Trade</span>
        <h3><?= e($c['name']) ?></h3><span class="muted">Find specialists →</span>
      </a><?php endforeach; ?></div>
</section>
<section class="section">
  <div class="sectionhead">
    <h2>Featured artisans</h2><a href="<?= e(url('customer/directory.php')) ?>">Browse directory →</a>
  </div>
  <div class="grid"><?php if (!$workers): ?><div class="card">
        <h3>Meet our artisans soon</h3>
        <p class="muted">Verified artisan profiles will appear here. Create a worker account to join.</p><a class="btn"
          href="<?= e(url('register.php')) ?>">Become an artisan</a>
      </div><?php endif;
                    foreach ($workers as $w): ?><article class="card">
        <div class="person">
          <div class="avatar"><?= e(strtoupper(substr($w['full_name'], 0, 1))) ?></div>
          <div>
            <h3><?= e($w['business_name'] ?: $w['full_name']) ?></h3><span
              class="muted"><?= e($w['neighborhood'] ?: 'Local artisan') ?></span>
          </div>
        </div>
        <p><?= e($w['trades'] ?: 'Skilled artisan') ?></p>
        <p class="muted">★ <?= e($w['rating'] ?: 'New') ?> · <?= e($w['reviews']) ?> reviews</p><a class="btn light"
          href="<?= e(url('customer/worker-profile.php?id=' . $w['id'])) ?>">View profile</a>
      </article><?php endforeach; ?></div>
</section><?php page_footer(); ?>