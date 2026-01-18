<?php
require_once '../includes/auth_check.php';
require_once '../includes/db_connect.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if($id > 0) {
    // First get the image path to delete the file
    $stmt = $mysqli->prepare("SELECT image FROM universities WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $university = $result->fetch_assoc();
    $stmt->close();
    
    // Delete the university
    $stmt = $mysqli->prepare("DELETE FROM universities WHERE id = ?");
    $stmt->bind_param('i', $id);
    
    if($stmt->execute()) {
        // Delete the image file if exists
        if($university['image'] && file_exists('../uploads/' . $university['image'])) {
            unlink('../uploads/' . $university['image']);
        }
        header('Location: universities.php?success=delete');
        exit;
    } else {
        die('Error deleting university: ' . $stmt->error);
    }
    $stmt->close();
} else {
    header('Location: universities.php');
    exit;
}

$mysqli->close();
?>