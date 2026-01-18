<?php
require_once '../includes/auth_check.php';
require_once '../includes/db_connect.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if($id > 0) {
    // Delete the course
    $stmt = $mysqli->prepare("DELETE FROM courses WHERE id = ?");
    $stmt->bind_param('i', $id);
    
    if($stmt->execute()) {
        // Delete associated syllabus
        $deleteSyllabus = $mysqli->prepare("DELETE FROM syllabus WHERE course_id = ?");
        $deleteSyllabus->bind_param('i', $id);
        $deleteSyllabus->execute();
        $deleteSyllabus->close();
        
        header('Location: courses.php?success=delete');
        exit;
    } else {
        die('Error deleting course: ' . $stmt->error);
    }
    $stmt->close();
} else {
    header('Location: courses.php');
    exit;
}

$mysqli->close();
?>