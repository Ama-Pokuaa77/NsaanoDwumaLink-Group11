<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
  $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
  session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'secure' => $https, 'httponly' => true, 'samesite' => 'Lax']);
  session_start();
}
require_once __DIR__ . '/db.php';
function e($v): string
{
  return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}
function url(string $path = ''): string
{
  return rtrim(BASE_URL, '/') . ($path ? '/' . ltrim($path, '/') : '');
}
function current_user(): ?array
{
  return $_SESSION['user'] ?? null;
}
function require_login(): void
{
  if (!current_user()) {
    header('Location: ' . url('login.php'));
    exit;
  }
}
function require_role(string ...$roles): void
{
  require_login();
  if (!in_array(current_user()['role'] ?? '', $roles, true)) {
    http_response_code(403);
    exit('Access denied');
  }
}
function csrf_token(): string
{
  if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
  return $_SESSION['csrf'];
}
function verify_csrf(): void
{
  if (!hash_equals(csrf_token(), $_POST['csrf'] ?? '')) {
    http_response_code(419);
    exit('Invalid form token. Refresh and try again.');
  }
}
function flash(string $msg, string $type = 'success'): void
{
  $_SESSION['flash'] = ['message' => $msg, 'type' => $type];
}
function take_flash(): ?array
{
  $f = $_SESSION['flash'] ?? null;
  unset($_SESSION['flash']);
  return $f;
}
function create_notification(int $userId, string $title, string $body, string $link = ''): void
{
  $s = db()->prepare('INSERT INTO notifications(user_id,title,body,link_url) VALUES(?,?,?,?)');
  $s->execute([$userId, $title, $body, $link]);
}
