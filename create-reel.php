<?php
require_once 'auth.php';

$user = $auth->getCurrentUser();

if(!$user || $user['type'] !== 'tutor') {
    header('Location: login.php');
    exit;
}

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tutor_id = $user['id'];
    $title = $_POST['title'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $description = $_POST['description'] ?? '';
    $video_url = $_POST['video_url'] ?? '';
    $thumbnail_url = $_POST['thumbnail_url'] ?? '';
    $duration = intval($_POST['duration'] ?? 0);

    if($title && $subject && $video_url && $thumbnail_url && $duration > 0) {
        $stmt = $conn->prepare("
            INSERT INTO reels (tutor_id, subject, title, description, video_url, thumbnail_url, duration, views)
            VALUES (?, ?, ?, ?, ?, ?, ?, 0)
        ");
        $stmt->bind_param("isssssi", $tutor_id, $subject, $title, $description, $video_url, $thumbnail_url, $duration);
        
        if($stmt->execute()) {
            header('Location: reels.php?created=1');
        } else {
            header('Location: reels.php?error=creation_failed');
        }
    } else {
        header('Location: reels.php?error=missing_fields');
    }
}