<?php
declare(strict_types=1);
$config = require __DIR__ . '/config.php';
$secure = (bool)$config['session_secure'];
if (session_status() !== PHP_SESSION_ACTIVE) {
  session_name('jitpay_session');
  session_set_cookie_params(['lifetime'=>0,'path'=>'/','secure'=>$secure,'httponly'=>true,'samesite'=>'Strict']);
  session_start();
}
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: same-origin');
header('Cache-Control: no-store');
try {
  $pdo = new PDO('mysql:host='.$config['db_host'].';dbname='.$config['db_name'].';charset=utf8mb4', $config['db_user'], $config['db_pass'], [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
} catch (Throwable $e) { http_response_code(503); if (PHP_SAPI !== 'cli') { header('Content-Type: application/json'); echo json_encode(['error'=>'Database is not configured. Follow backend/README-SETUP.txt.']); exit; } throw $e; }
function json_in(): array { $v=json_decode(file_get_contents('php://input'),true); return is_array($v)?$v:$_POST; }
function out(array $v,int $status=200): never { http_response_code($status); header('Content-Type: application/json; charset=utf-8'); echo json_encode($v,JSON_UNESCAPED_SLASHES); exit; }
function csrf(): string { if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function require_csrf(): void { $got=$_SERVER['HTTP_X_CSRF_TOKEN']??($_POST['csrf']??''); if(!is_string($got)||!hash_equals(csrf(),$got)) out(['error'=>'Session security check failed. Refresh and try again.'],419); }
function user_required(): int { if(($_SESSION['role']??'')!=='user'||empty($_SESSION['uid'])) out(['error'=>'Please sign in first.'],401); return (int)$_SESSION['uid']; }
function admin_required(): int { if(($_SESSION['role']??'')!=='admin'||empty($_SESSION['aid'])) out(['error'=>'Admin login required.'],401); return (int)$_SESSION['aid']; }
function money(float $n): string { return number_format($n,2,'.',''); }
