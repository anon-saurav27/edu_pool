<?php
require_once '../includes/auth_check.php';
require_once '../includes/db_connect.php';

$course_id = intval($_GET['id']);
$year_id = intval($_GET['year_id'] ?? 0);
$semester_id = intval($_GET['semester_id'] ?? 0);

// Fetch course details
$courseQuery = "SELECT * FROM courses WHERE id = ?";
$stmt = $mysqli->prepare($courseQuery);
$stmt->bind_param('i', $course_id);
$stmt->execute();
$course = $stmt->get_result()->fetch_assoc();
$stmt->close();

if(!$course) {
    header('Location: courses.php');
    exit;
}

// Fetch structured syllabus
$syllabusQuery = "SELECT s.*, y.year_name, sem.semester_name 
                 FROM syllabus_new s
                 JOIN years y ON s.year_id = y.id
                 JOIN semesters sem ON s.semester_id = sem.id
                 WHERE s.course_id = ? 
                 ORDER BY y.year_number, sem.semester_number";
$stmt = $mysqli->prepare($syllabusQuery);
$stmt->bind_param('i', $course_id);
$stmt->execute();
$syllabus = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Group syllabus by year and semester
$groupedSyllabus = [];
foreach($syllabus as $item) {
    $year = $item['year_name'];
    $semester = $item['semester_name'];
    $groupedSyllabus[$year][$semester][] = $item;
}

// Calculate totals
$total_credits = 0;
$total_lecture_hours = 0;
$total_tutorial_hours = 0;
$total_practical_hours = 0;
foreach($syllabus as $item) {
    $total_credits += $item['credits'];
    $total_lecture_hours += $item['lecture_hours'];
    $total_tutorial_hours += $item['tutorial_hours'];
    $total_practical_hours += $item['practical_hours'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Syllabus - EduPool Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .syllabus-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            padding: 30px;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .syllabus-header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #007BFF;
        }
        
        .syllabus-stats {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-bottom: 30px;
            font-size: 18px;
            font-weight: 600;
        }
        
        .stat-box {
            background: #e9f7fe;
            padding: 15px 25px;
            border-radius: 8px;
            border: 1px solid #b8e2fb;
            text-align: center;
        }
        
        .syllabus-table {
            width: 100%;
            border-collapse: collapse;
            margin: 0;
        }
        
        .syllabus-table th {
            background: #f8f9fa;
            padding: 12px 8px;
            text-align: center;
            font-weight: 600;
            color: #495057;
            border-bottom: 2px solid #dee2e6;
            font-size: 14px;
        }
        
        .syllabus-table td {
            padding: 10px 8px;
            text-align: center;
            border-bottom: 1px solid #dee2e6;
            font-size: 14px;
        }
        
        .syllabus-table tr:hover {
            background-color: #f8f9fa;
        }
        
        .syllabus-table th, .syllabus-table td {
            padding: 10px 8px;
            text-align: center;
            border-bottom: 1px solid #dee2e6;
            font-size: 14px;
        }
        
        .syllabus-table th, .syllabus-table td {
            padding: 10px 8px;
            text-align: center;
            border-bottom: 1px solid #dee2e6;
            font-size: 14px;
        }
        
        .syllabus-table th, .syllabus-table td {
            padding: 10px 8px;
            text-align: center;
            border-bottom: 1px solid #dee2e6;
            font-size: 14px;
        }
        
        .syllabus-table th, .syllabus-table td {
            padding: 10px 8px;
            text-align: center;
            border-bottom: 1px solid #dee2e6;
            font-size: 14px;
        }
        
        .syllabus-table th, .syllabus-table td {
            padding: 10px 8px;
            text-align: center;
            border-bottom: 1px solid #dee2e6;
            font-size: 14px;
        }
        
        .syllabus-table th, .syllabus-table td {
            padding: 10px 8px;
            text-align: center;
            border-bottom: 1px solid #dee2e6;
            font-size: 14px;
        }
        
        .syllabus-table th, .syllabus-table td {
            padding: 10px 8px;
            text-align: center;
            border-bottom: 1px solid #dee2e6;
            font-size: 14px;
        }
        
        .syllabus-table th, .syllabus-table td {
            padding: 10px 8px;
            text-align: center;
            border-bottom: 1px solid #dee2e6;
            font-size: 14px;
        }
        
        .syllabus-table th, .syllabus-table td {
            padding: 10px 8px;
            text-align: center;
            border-bottom: 1px solid #dee2e6;
            font-size: 14px;
       >
        </div>
    </section>
    
    <?php require_once 'includes/footer.php'; ?>
    
    <script>
        // Dynamic syllabus generation
        function generateSyllabus(courseId) {
            const syllabus = [];
            for (let year = 1; year <= 4; year++) {
                for (let semester = 1; semester <= 2; semester++) {
                    syllabus.push({
                        year: year,
                        semester: semester,
                        courses: [
                            {
                                code: `BIT${year}${semester}01`,
                                name: `Fundamentals of Information Technology ${year}${semester}`,
                                credits: 3,
                lecture: 3,
                tutorial: 1,
                practical: 2
                    }
                ]
            });
        }
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus;
    }
    return syllabus>
