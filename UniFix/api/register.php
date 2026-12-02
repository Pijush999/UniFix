<?php
session_start();
require_once __DIR__ . '/../config/database.php';
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success'=>false,'message'=>'Method not allowed.']);
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = strtolower(trim($_POST['email'] ?? ''));
$phone = trim($_POST['phone'] ?? '');
$userCode = trim($_POST['user_code'] ?? ($_POST['id'] ?? ''));
$password = (string)($_POST['password'] ?? '');
$role = trim($_POST['role'] ?? 'student');

if (!in_array($role, ['student', 'staff'], true)) {
    echo json_encode(['success'=>false,'message'=>'Only Student and Staff accounts can be self-registered. Admin accounts are managed separately.']);
    exit;
}
if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $userCode === '' || strlen($password) < 6) {
    echo json_encode(['success'=>false,'message'=>'Enter a valid name, email, registered ID and a password of at least 6 characters.']);
    exit;
}
if ($phone !== '' && !preg_match('/^[0-9+()\-\s]{7,20}$/', $phone)) {
    echo json_encode(['success'=>false,'message'=>'Please enter a valid phone number.']);
    exit;
}

$stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? OR user_code = ? LIMIT 1');
$stmt->execute([$email, $userCode]);
if ($stmt->fetch()) {
    echo json_encode(['success'=>false,'message'=>'Email or Registered ID is already in use.']);
    exit;
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare('INSERT INTO users (name, email, phone, user_code, password, role) VALUES (?, ?, ?, ?, ?, ?)');
$stmt->execute([$name, $email, $phone !== '' ? $phone : null, $userCode, $hash, $role]);

$roleLabel = ucfirst($role);
echo json_encode(['success'=>true,'message'=>$roleLabel . ' account created successfully. You can now sign in.']);
