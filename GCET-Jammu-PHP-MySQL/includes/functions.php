<?php
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
require_once __DIR__ . '/../config/database.php';
function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function csrf_token(): string { if (empty($_SESSION['csrf_token'])) { $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); } return $_SESSION['csrf_token']; }
function verify_csrf(): void {
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) { http_response_code(419); exit('Invalid or expired form token. Please go back and try again.'); }
}
function flash(string $type, string $message): void { $_SESSION['flash'] = ['type'=>$type, 'message'=>$message]; }
function show_flash(): void { if (!empty($_SESSION['flash'])) { $f=$_SESSION['flash']; echo '<div class="form-notice '.e($f['type']).'">'.e($f['message']).'</div>'; unset($_SESSION['flash']); } }
function require_student(): void { if (empty($_SESSION['student_id'])) { flash('error','Please login to access the student portal.'); header('Location: student-login.php'); exit; } }
function require_admin(): void { if (empty($_SESSION['admin_id'])) { header('Location: admin-login.php'); exit; } }
function post_string(string $key, int $max=500): string { $v=trim((string)($_POST[$key] ?? '')); if (mb_strlen($v)>$max) { throw new RuntimeException("{$key} is too long."); } return $v; }
