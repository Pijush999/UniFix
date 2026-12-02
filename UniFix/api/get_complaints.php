<?php
session_start();
require_once __DIR__ . '/../config/database.php';
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id'])) { http_response_code(401); echo json_encode(['success'=>false,'message'=>'Unauthorized.']); exit; }
$role = $_SESSION['user_role'];
$base = "SELECT c.*, u.name AS student_name, u.user_code AS student_code, s.name AS staff_name, s.user_code AS staff_code, f.rating AS feedback_rating, f.comment AS feedback_comment FROM complaints c JOIN users u ON c.user_id=u.id LEFT JOIN users s ON c.assigned_staff_id=s.id LEFT JOIN feedback f ON f.complaint_id=c.id";
if ($role === 'student') {
    $stmt = $pdo->prepare($base . ' WHERE c.user_id=? ORDER BY c.created_at DESC');
    $stmt->execute([$_SESSION['user_id']]);
} elseif ($role === 'staff') {
    $stmt = $pdo->prepare($base . ' WHERE c.assigned_staff_id=? ORDER BY c.created_at DESC');
    $stmt->execute([$_SESSION['user_id']]);
} elseif ($role === 'admin') {
    $stmt = $pdo->query($base . ' ORDER BY c.created_at DESC');
} else { echo json_encode(['success'=>false,'message'=>'Invalid role.']); exit; }

echo json_encode(['success'=>true,'complaints'=>$stmt->fetchAll()]);
