<?php
require_once __DIR__ . '/includes/layout.php';
require_login();
$u = current_user();
$q = db()->prepare('SELECT * FROM notifications WHERE user_id=? ORDER BY created_at DESC LIMIT 100');
$q->execute([$u['id']]);
$items = $q->fetchAll();
db()->prepare('UPDATE notifications SET is_read=1 WHERE user_id=?')->execute([$u['id']]);
page_header('Notifications'); ?>
<h1>Notifications</h1><?php foreach ($items as $n): ?><article class="card" style="margin:12px 0">
    <b><?= e($n['title']) ?></b>
    <p><?= e($n['body']) ?></p><small class="muted"><?= e($n['created_at']) ?></small><?php if ($n['link_url']): ?><p><a
          href="<?= e(url(ltrim(str_replace(BASE_URL, '', $n['link_url']), '/'))) ?>">Open →</a></p><?php endif; ?>
  </article><?php endforeach; ?><?php if (!$items): ?><div class="card empty">You're all caught up.</div>
  <?php endif; ?><?php page_footer(); ?>