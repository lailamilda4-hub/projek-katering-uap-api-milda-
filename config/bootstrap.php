<?php
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
require_once __DIR__ . '/database.php';
function json_input(): array { $data=json_decode(file_get_contents('php://input'), true); return is_array($data)?$data:$_POST; }
function json_response($data, int $status=200): never { http_response_code($status); header('Content-Type: application/json; charset=utf-8'); echo json_encode($data, JSON_UNESCAPED_UNICODE); exit; }
function require_login(): void { if (empty($_SESSION['user'])) { json_response(['success'=>false,'message'=>'Silakan login terlebih dahulu.'],401); } }
function session_role(): string {
    if (isset($_SESSION['user']['role'])) return (string)$_SESSION['user']['role'];
    if (empty($_SESSION['user']['id'])) return '';
    global $pdo;
    $query=$pdo->prepare('SELECT role FROM users WHERE id=?');
    $query->execute([(int)$_SESSION['user']['id']]);
    $role=$query->fetchColumn();
    if (is_string($role)) $_SESSION['user']['role']=$role;
    return is_string($role)?$role:'';
}
function require_admin(): void { require_login(); if (session_role()!=='admin') { json_response(['success'=>false,'message'=>'Akses khusus admin.'],403); } }
function require_admin_page(string $loginUrl, string $customerUrl): void { if (empty($_SESSION['user'])) { header('Location: '.$loginUrl); exit; } if (session_role()!=='admin') { header('Location: '.$customerUrl); exit; } }
function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
