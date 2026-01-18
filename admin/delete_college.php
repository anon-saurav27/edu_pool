<?php
require_once '../includes/auth_check.php';
require_once '../includes/db_connect.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if($id > 0) {
    // First get the image path to delete the file
    $stmt = $mysqli->prepare("SELECT image FROM colleges WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $college = $result->fetch_assoc();
    $stmt->close();
    
    // Delete the college
    $stmt = $mysqli->prepare("DELETE FROM colleges WHERE id = ?");
    $stmt->bind_param('i', $id);
    
    if($stmt->execute()) {
        // Delete the image file if exists
        if($college['image'] && file_exists('../uploads/' . $college['image'])) {
            unlink('../uploads/' . $college['image']);
        }
        
        // Delete college-course relationships
        $deleteLinks = $mysqli->prepare("DELETE FROM college_courses WHERE college_id = ?");
        $deleteLinks->bind_param('i', $id);
        $deleteLinks->execute();
        $deleteLinks->close();
        
        header('Location: colleges.php?success=delete');
        exit;
    } else {
        die('Error deleting college: ' . $stmt->error);
    }
    $stmt->close();
} else {
    header('Location: colleges.php');
    exit;
}

$mysqli->close();
?>