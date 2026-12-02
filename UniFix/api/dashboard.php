<?php
session_start();
require_once __DIR__ . '/../config/database.php';
header('Content-Type: application/json; charset=utf-8');
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'],['admin','staff'],true)) { http_response_code(401); echo json_encode(['success'=>false,'message'=>'Unauthorized.']); exit; }
$where = '';
$params = [];
if ($_SESSION['user_role'] === 'staff') { $where=' WHERE assigned_staff_id=?'; $params[]=$_SESSION['user_id']; }
$queries = [
 'total'=>'SELECT COUNT(*) FROM complaints'.$where,
 'pending'=>"SELECT COUNT(*) FROM complaints".$where.(strpos($where,'WHERE')!==false?' AND':' WHERE')." status='Pending'",
 'assigned'=>"SELECT COUNT(*) FROM complaints".$where.(strpos($where,'WHERE')!==false?' AND':' WHERE')." status='Assigned'",
 'in_progress'=>"SELECT COUNT(*) FROM complaints".$where.(strpos($where,'WHERE')!==false?' AND':' WHERE')." status='In Progress'",
 'resolved'=>"SELECT COUNT(*) FROM complaints".$where.(strpos($where,'WHERE')!==false?' AND':' WHERE')." status='Resolved'"
];
$stats=[];
foreach($queries as $key=>$sql){$s=$pdo->prepare($sql);$s->execute($params);$stats[$key]=(int)$s->fetchColumn();}
$staff=[];
if($_SESSION['user_role']==='admin'){
  $s=$pdo->query("SELECT id,name,email,user_code FROM users WHERE role='staff' ORDER BY name");
  $staff=$s->fetchAll();
}
$catSql='SELECT category, COUNT(*) count FROM complaints'.($where).' GROUP BY category ORDER BY count DESC';
$s=$pdo->prepare($catSql);$s->execute($params);
$categories=$s->fetchAll();
echo json_encode(['success'=>true,'stats'=>$stats,'staff_list'=>$staff,'categories'=>$categories]);
