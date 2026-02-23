<?php
require_once 'auth.php';

$user = $auth->getCurrentUser();

if(!$user) {
    header('Location: login.php');
    exit;
}

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $bio = $_POST['bio'] ?? '';

    $result = $auth->updateProfile($user['id'], $name, $phone, $bio);
    
    if($user['type'] === 'student') {
        header('Location: dashboard-student.php?updated=1');
    } else {
        header('Location: dashboard-tutor.php?updated=1');
    }
}