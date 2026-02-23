<?php
require_once 'auth.php';

$user = $auth->getCurrentUser();

if(!$user) {
    header('Location: login.php');
    exit;
}

// Cancel schedule
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_schedule'])) {
    $schedule_id = intval($_POST['cancel_schedule']);
    
    // Verify ownership
    if($user['type'] === 'student') {
        $stmt = $conn->prepare("UPDATE schedules SET status = 'cancelled' WHERE id = ? AND student_id = ?");
        $stmt->bind_param("ii", $schedule_id, $user['id']);
    } else {
        $stmt = $conn->prepare("UPDATE schedules SET status = 'cancelled' WHERE id = ? AND tutor_id = ?");
        $stmt->bind_param("ii", $schedule_id, $user['id']);
    }
    
    $stmt->execute();
    header('Location: ' . ($user['type'] === 'student' ? 'dashboard-student.php' : 'dashboard-tutor.php'));
    exit;
}

// Update schedule status
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $schedule_id = intval($_POST['update_status']);
    $status = $_POST['status'] ?? 'pending';
    
    // Only tutors can update status
    if($user['type'] === 'tutor') {
        $stmt = $conn->prepare("UPDATE schedules SET status = ? WHERE id = ? AND tutor_id = ?");
        $stmt->bind_param("sii", $status, $schedule_id, $user['id']);
        $stmt->execute();
    }
    
    header('Location: dashboard-tutor.php');
    exit;
}