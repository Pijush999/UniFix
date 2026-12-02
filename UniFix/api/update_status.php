<?php
session_start();
require_once __DIR__ . '/../config/database.php';
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['success'=>false,'message'=>'Method not allowed.']); exit; }
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'],['staff','admin'],true)) { http_response_code(401); echo json_encode(['success'=>false,'message'=>'Unauthorized access.']); exit; }

$complaintId = (int)($_POST['complaint_id'] ?? 0);
$status = trim($_POST['status'] ?? '');
$priority = trim($_POST['priority'] ?? '');
$remarks = trim($_POST['remarks'] ?? '');
$assignedStaffId = isset($_POST['assigned_staff_id']) && $_POST['assigned_staff_id'] !== '' ? (int)$_POST['assigned_staff_id'] : null;
$role = $_SESSION['user_role'];
$allowedStatus = ['Pending','Assigned','In Progress','Resolved'];
$allowedPriority = ['Low','Medium','High','Urgent'];

if ($complaintId < 1 || !in_array($status,$allowedStatus,true)) { echo json_encode(['success'=>false,'message'=>'Invalid complaint or status.']); exit; }
if ($priority !== '' && !in_array($priority,$allowedPriority,true)) { echo json_encode(['success'=>false,'message'=>'Invalid priority.']); exit; }

$check = $pdo->prepare('SELECT * FROM complaints WHERE id=? LIMIT 1');
$check->execute([$complaintId]);
$complaint = $check->fetch();
if (!$complaint) { echo json_encode(['success'=>false,'message'=>'Complaint not found.']); exit; }

if ($role === 'staff') {
    if ((int)$complaint['assigned_staff_id'] !== (int)$_SESSION['user_id']) { http_response_code(403); echo json_encode(['success'=>false,'message'=>'You can update only complaints assigned to you.']); exit; }

    // Staff can only progress an assigned task forward. A staff member may keep
    // a fresh task as Assigned while saving a remark, move it to In Progress,
    // or mark it Resolved. Staff can never move a task back to Pending/Assigned
    // once work has progressed, and a resolved task cannot be reopened.
    $currentStatus = $complaint['status'];
    $allowedStaffTransitions = [
        'Pending'     => ['Assigned','In Progress','Resolved'],
        'Assigned'    => ['Assigned','In Progress','Resolved'],
        'In Progress' => ['In Progress','Resolved'],
        'Resolved'    => ['Resolved']
    ];
    if (!in_array($status, $allowedStaffTransitions[$currentStatus] ?? [], true)) {
        echo json_encode(['success'=>false,'message'=>'Staff can only move an assigned complaint forward in the workflow.']);
        exit;
    }

    $stmt = $pdo->prepare('UPDATE complaints SET status=?, resolution_remarks=? WHERE id=?');
    $stmt->execute([$status,$remarks !== '' ? $remarks : null,$complaintId]);
    $note = 'Status updated to ' . $status . ($remarks !== '' ? '. Remark: ' . $remarks : '.');
} else {
    if ($assignedStaffId !== null) {
        $staffCheck = $pdo->prepare("SELECT id FROM users WHERE id=? AND role='staff' LIMIT 1");
        $staffCheck->execute([$assignedStaffId]);
        if (!$staffCheck->fetch()) { echo json_encode(['success'=>false,'message'=>'Selected staff member is invalid.']); exit; }
    }
    // Keep assignment and workflow state consistent.
    // If the admin actually removes an existing staff assignment, the complaint
    // must return to Pending. Do not trust the status value sent by the UI here,
    // because the drawer may still contain the previous status (for example
    // Resolved). A complaint that was already unassigned may still be resolved
    // intentionally by the admin.
    $wasAssigned = $complaint['assigned_staff_id'] !== null;
    if ($assignedStaffId === null && $wasAssigned) {
        $status = 'Pending';
    } elseif ($assignedStaffId !== null && $status === 'Pending') {
        $status = 'Assigned';
    }
    $stmt = $pdo->prepare('UPDATE complaints SET status=?, priority=COALESCE(NULLIF(?,\'\'), priority), assigned_staff_id=?, resolution_remarks=? WHERE id=?');
    $stmt->execute([$status,$priority,$assignedStaffId,$remarks !== '' ? $remarks : null,$complaintId]);
    $note = 'Admin updated complaint: status=' . $status . ($assignedStaffId !== null ? ', staff assigned=' . $assignedStaffId : ', staff unassigned') . ($remarks !== '' ? '. Remark: ' . $remarks : '.');
}

$log = $pdo->prepare('INSERT INTO complaint_logs (complaint_id,user_id,action_note) VALUES (?,?,?)');
$log->execute([$complaintId,$_SESSION['user_id'],$note]);
echo json_encode(['success'=>true,'message'=>'Complaint updated successfully.']);
