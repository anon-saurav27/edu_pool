<?php
require_once '../includes/db_connect.php';

// Session management
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check admin authentication
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Set content type to JSON
header('Content-Type: application/json');

// Get university ID from request
$university_id = isset($_GET['university_id']) ? (int)$_GET['university_id'] : 0;

if($university_id <= 0) {
    echo json_encode(['error' => 'Invalid university ID']);
    exit;
}

try {
    // Fetch courses for the selected university
    $courses_query = "SELECT id, name FROM courses WHERE university_id = ? ORDER BY name";
    $stmt = $mysqli->prepare($courses_query);
    $stmt->bind_param("i", $university_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $courses = [];
    while($row = $result->fetch_assoc()) {
        $courses[] = [
            'id' => $row['id'],
            'name' => $row['name']
        ];
    }
    $stmt->close();
    
    echo json_encode(['courses' => $courses]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}

$mysqli->close();
?>
