<?php
require_once __DIR__ . '/includes/layout.php';
require_login();
$u = current_user();
$workerId = (int)($_GET['worker'] ?? 0);
$conversationId = (int)($_GET['conversation'] ?? 0);
$error = '';
if ($workerId && $u['role'] === 'customer') {
  $s = db()->prepare('SELECT id FROM conversations WHERE customer_id=? AND worker_id=?');
  $s->execute([$u['id'], $workerId]);
  $conversationId = (int)$s->fetchColumn();
  if (!$conversationId) {
    $s = db()->prepare('INSERT INTO conversations(customer_id,worker_id) SELECT ?,id FROM worker_profiles WHERE id=?');
    $s->execute([$u['id'], $workerId]);
    $conversationId = (int)db()->lastInsertId();
  }
}
if ($conversationId) {
  $s = db()->prepare('SELECT c.*,wp.user_id artisan_user,u.full_name artisan_name,cu.full_name customer_name FROM conversations c JOIN worker_profiles wp ON wp.id=c.worker_id JOIN users u ON u.id=wp.user_id JOIN users cu ON cu.id=c.customer_id WHERE c.id=?');
  $s->execute([$conversationId]);
  $conv = $s->fetch();
  if (!$conv || ($u['id'] != $conv['customer_id'] && $u['id'] != $conv['artisan_user'])) {
    http_response_code(403);
    exit('Conversation access denied.');
  }
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $body = trim($_POST['body'] ?? '');
    if ($body !== '') {
      db()->prepare('INSERT INTO messages(conversation_id,sender_id,body) VALUES(?,?,?)')->execute([$conversationId, $u['id'], $body]);
      $recipient = (int)($u['id'] == $conv['customer_id'] ? $conv['artisan_user'] : $conv['customer_id']);
      create_notification($recipient, 'New message', 'You received a message.', url('messages.php?conversation=' . $conversationId));
      header('Location: ' . url('messages.php?conversation=' . $conversationId));
      exit;
    }
  }
  $s = db()->prepare('SELECT m.*,u.full_name FROM messages m JOIN users u ON u.id=m.sender_id WHERE m.conversation_id=? ORDER BY m.created_at');
  $s->execute([$conversationId]);
  $msgs = $s->fetchAll();
}
page_header('Messages'); ?><h1>Messages</h1><?php if (!$conversationId || empty($conv)): ?><div class="card empty">Open
  an
  artisan profile and choose Message artisan to start a conversation.</div><?php else: ?><section class="card">
  <h2><?= e($u['id'] == $conv['customer_id'] ? $conv['artisan_name'] : $conv['customer_name']) ?></h2>
  <div style="max-height:420px;overflow:auto;margin:20px 0"><?php foreach ($msgs as $m): ?><article class="card"
      style="margin:10px 0;background:<?= $m['sender_id'] == $u['id'] ? '#edf2ee' : '#fff' ?>">
      <b><?= e($m['full_name']) ?></b>
      <p><?= nl2br(e($m['body'])) ?></p><small class="muted"><?= e($m['created_at']) ?></small>
    </article><?php endforeach; ?><?php if (!$msgs): ?><p class="muted">Start the conversation below.</p><?php endif; ?>
  </div>
  <form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><label
      class="field"><span>Message</span><textarea name="body" required maxlength="4000"></textarea></label><button
      class="btn">Send message</button></form>
</section><?php endif; ?><?php page_footer(); ?>