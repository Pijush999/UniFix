<?php
session_start();
require_once __DIR__ . '/../config/database.php';
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['success'=>false,'message'=>'Method not allowed.']); exit; }
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'student') { http_response_code(401); echo json_encode(['success'=>false,'message'=>'Unauthorized access.']); exit; }

$title = trim($_POST['title'] ?? '');
$category = trim($_POST['category'] ?? '');
$location = trim($_POST['location'] ?? '');
$priority = trim($_POST['priority'] ?? 'Medium');
$description = trim($_POST['description'] ?? '');

$allowedCategories = ['IT & Wi-Fi','Hostel & Mess','Academic & Labs','Infrastructure & Maintenance','Library','Transport','Security'];
$allowedPriority = ['Low','Medium','High','Urgent'];
if ($title === '' || $category === '' || $location === '' || $description === '' || !in_array($category,$allowedCategories,true) || !in_array($priority,$allowedPriority,true)) {
    echo json_encode(['success'=>false,'message'=>'Please complete all complaint fields with valid values.']); exit;
}

$stmt = $pdo->prepare("INSERT INTO complaints (user_id,title,category,location,priority,description,status) VALUES (?,?,?,?,?,?, 'Pending')");
$stmt->execute([$_SESSION['user_id'],$title,$category,$location,$priority,$description]);
$id = (int)$pdo->lastInsertId();
$log = $pdo->prepare('INSERT INTO complaint_logs (complaint_id,user_id,action_note) VALUES (?,?,?)');
$log->execute([$id,$_SESSION['user_id'],'Complaint submitted.']);

echo json_encode(['success'=>true,'message'=>'Complaint submitted successfully.','complaint_id'=>$id]);
