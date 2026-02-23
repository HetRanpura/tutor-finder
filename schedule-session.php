<?php
require_once 'auth.php';

$user = $auth->getCurrentUser();

if(!$user || $user['type'] !== 'student') {
    header('Location: login.php');
    exit;
}

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $user['id'];
    $tutor_id = intval($_POST['tutor_id'] ?? 0);
    $session_date = $_POST['session_date'] ?? '';
    $start_time = $_POST['start_time'] ?? '';
    $end_time = $_POST['end_time'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $notes = $_POST['notes'] ?? '';

    if($tutor_id && $session_date && $start_time && $end_time && $subject) {
        $stmt = $conn->prepare("
            INSERT INTO schedules (student_id, tutor_id, subject, scheduled_date, start_time, end_time, notes, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')
        ");
        $stmt->bind_param("iisssss", $student_id, $tutor_id, $subject, $session_date, $start_time, $end_time, $notes);
        
        if($stmt->execute()) {
            header('Location: dashboard-student.php?scheduled=1');
        } else {
            header('Location: tutors.php?error=scheduling_failed');
        }
    }
}