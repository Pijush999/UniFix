<?php
session_start();
require_once __DIR__ . '/../config/database.php';
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success'=>false,'message'=>'Method not allowed.']);
    exit;
}

$email = strtolower(trim($_POST['email'] ?? ''));
$password = (string)($_POST['password'] ?? '');
$role = trim($_POST['role'] ?? '');
$name = strtolower(trim($_POST['name'] ?? ''));
$userCode = strtolower(trim($_POST['user_code'] ?? ($_POST['id'] ?? '')));

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '' || !in_array($role, ['student','staff','admin'], true)) {
    echo json_encode(['success'=>false,'message'=>'Please provide valid login details.']);
    exit;
}

$stmt = $pdo->prepare('SELECT id, name, email, phone, user_code, password, role FROM users WHERE email = ? AND role = ? LIMIT 1');
$stmt->execute([$email, $role]);
$user = $stmt->fetch();

$valid = $user && password_verify($password, $user['password']);
if ($valid && $name !== '' && strcasecmp($user['name'], $name) !== 0) $valid = false;
if ($valid && $userCode !== '' && strcasecmp((string)$user['user_code'], $userCode) !== 0) $valid = false;

if (!$valid) {
    echo json_encode(['success'=>false,'message'=>'Invalid name, registered ID, email, password or role.']);
    exit;
}

session_regenerate_id(true);
$_SESSION['user_id'] = (int)$user['id'];
$_SESSION['user_name'] = $user['name'];
$_SESSION['user_email'] = $user['email'];
$_SESSION['user_role'] = $user['role'];
$_SESSION['user_code'] = $user['user_code'];

$redirect = $user['role'] === 'admin' ? 'admin.php' : ($user['role'] === 'staff' ? 'staff.php' : 'student.php');
echo json_encode(['success'=>true,'redirect'=>$redirect,'role'=>$user['role'],'name'=>$user['name']]);
