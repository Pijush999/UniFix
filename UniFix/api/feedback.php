<?php
session_start();
require_once __DIR__ . '/../config/database.php';
header('Content-Type: application/json; charset=utf-8');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['success'=>false,'message'=>'Method not allowed.']); exit; }
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'student') { http_response_code(401); echo json_encode(['success'=>false,'message'=>'Unauthorized.']); exit; }
$complaintId=(int)($_POST['complaint_id']??0); $rating=(int)($_POST['rating']??0); $comment=trim($_POST['comment']??'');
if($complaintId<1 || $rating<1 || $rating>5){echo json_encode(['success'=>false,'message'=>'Please provide a rating from 1 to 5.']);exit;}
$s=$pdo->prepare("SELECT id FROM complaints WHERE id=? AND user_id=? AND status='Resolved' LIMIT 1");$s->execute([$complaintId,$_SESSION['user_id']]);
if(!$s->fetch()){echo json_encode(['success'=>false,'message'=>'Feedback can be submitted only for your resolved complaints.']);exit;}
$s=$pdo->prepare('INSERT INTO feedback (complaint_id,user_id,rating,comment) VALUES (?,?,?,?) ON DUPLICATE KEY UPDATE rating=VALUES(rating), comment=VALUES(comment), updated_at=CURRENT_TIMESTAMP');
$s->execute([$complaintId,$_SESSION['user_id'],$rating,$comment!==''?$comment:null]);
$log=$pdo->prepare('INSERT INTO complaint_logs (complaint_id,user_id,action_note) VALUES (?,?,?)');$log->execute([$complaintId,$_SESSION['user_id'],'Student submitted/updated feedback.']);
echo json_encode(['success'=>true,'message'=>'Thank you. Your feedback has been recorded.']);
