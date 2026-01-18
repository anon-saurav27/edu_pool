<?php
require_once '../includes/auth_check.php';
require_once '../includes/db_connect.php';

$course_id = intval($_GET['id']);

// Fetch course details
$courseQuery = "SELECT c.*, u.name as university_name 
                FROM courses c 
                LEFT JOIN universities u ON c.university_id = u.id 
                WHERE c.id = ?";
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
    <title>Course Syllabus - <?php echo htmlspecialchars($course['name']); ?></title>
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
        
        .year-container {
            margin-bottom: 40px;
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            overflow: hidden;
        }
        
        .year-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 20px;
            font-size: 20px;
            font-weight: 600;
        }
        
        .semester-container {
            margin: 0;
            border-top: 1px solid #e0e0e0;
        }
        
        .semester-header {
            background: #f8f9fa;
            padding: 12px 20px;
            font-size: 16px;
            font-weight: 600;
            color: #495057;
            border-bottom: 1px solid #e0e0e0;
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
        
        .semester-totals {
            background: #e9ecef;
            padding: 10px;
            text-align: right;
            font-weight: 600;
            color: #495057;
        }
        
        .course-totals {
            background: #d1ecf1;
            padding: 15px;
            text-align: center;
            font-weight: 600;
            color: #0c5460;
            font-size: 16px;
            border-top: 2px solid #bee5eb;
        }
        
        .specialization-section {
            margin-top: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        
        .specialization-title {
            font-size: 18px;
            font-weight: 600;
            color: #495057;
            margin-bottom: 15px;
        }
        
        .specialization-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 15px;
        }
        
        .specialization-item {
            background: white;
            padding: 15px;
            border-radius: 5px;
            border-left: 4px solid #007BFF;
        }
        
        .print-btn {
            background: #28a745;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin: 10px;
        }
        
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <?php require_once 'includes/header.php'; ?>
    
    <section class="section">
        <div class="container">
            <div class="admin-header">
                <h1>Course Syllabus</h1>
                <a href="courses.php" class="btn no-print">Back to Courses</a>
                <button onclick="window.print()" class="print-btn no-print">Print Syllabus</button>
            </div>
            
            <div class="syllabus-container">
                <div class="syllabus-header">
                    <h2><?php echo htmlspecialchars($course['name']); ?></h2>
                    <p>University: <?php echo htmlspecialchars($course['university_name']); ?></p>
                    <p>Duration: <?php echo htmlspecialchars($course['duration']); ?> 
                        (<?php echo strtoupper($course['term_system']); ?> System)</p>
                </div>
                
                <div class="syllabus-stats">
                    <div class="stat-box">
                        Total Credits: <?php echo $total_credits; ?>
                    </div>
                    <div class="stat-box">
                        Total Lecture Hours: <?php echo $total_lecture_hours; ?>
                    </div>
                    <div class="stat-box">
                        Total Tutorial Hours: <?php echo $total_tutorial_hours; ?>
                    </div>
                    <div class="stat-box">
                        Total Practical Hours: <?php echo $total_practical_hours; ?>
                    </div>
                </div>
                
                <?php foreach($groupedSyllabus as $year => $semesters): ?>
                    <div class="year-container">
                        <div class="year-header">
                            <?php echo $year; ?>
                        </div>
                        
                        <?php foreach($semesters as $semester => $subjects): ?>
                            <div class="semester-container">
                                <div class="semester-header">
                                    <?php echo $semester; ?>
                                </div>
                                
                                <table class="syllabus-table">
                                    <thead>
                                        <tr>
                                            <th>Course Code</th>
                                            <th>Course Title</th>
                                            <th>Credits</th>
                                            <th>Lecture (Hrs.)</th>
                                            <th>Tutorial (Hrs.)</th>
                                            <th>Laboratory (Hrs.)</th>
                                            <th>Total (Hrs.)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $semester_credits = 0;
                                        $semester_lecture = 0;
                                        $semester_tutorial = 0;
                                        $semester_practical = 0;
                                        
                                        foreach($subjects as $subject): 
                                            $semester_credits += $subject['credits'];
                                            $semester_lecture += $subject['lecture_hours'];
                                            $semester_tutorial += $subject['tutorial_hours'];
                                            $semester_practical += $subject['practical_hours'];
                                        ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($subject['subject_code']); ?></td>
                                                <td style="text-align: left;"><?php echo htmlspecialchars($subject['subject_name']); ?></td>
                                                <td><?php echo $subject['credits']; ?></td>
                                                <td><?php echo $subject['lecture_hours']; ?></td>
                                                <td><?php echo $subject['tutorial_hours']; ?></td>
                                                <td><?php echo $subject['practical_hours']; ?></td>
                                                <td><?php echo $subject['total_contact_hours']; ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                                
                                <div class="semester-totals">
                                    Semester Total: <?php echo $semester_credits; ?> Credits, 
                                    <?php echo $semester_lecture; ?> Lecture Hours, 
                                    <?php echo $semester_tutorial; ?> Tutorial Hours, 
                                    <?php echo $semester_practical; ?> Laboratory Hours
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
                
                <div class="course-totals">
                    Course Total: <?php echo $total_credits; ?> Credits, 
                    <?php echo $total_lecture_hours; ?> Lecture Hours, 
                    <?php echo $total_tutorial_hours; ?> Tutorial Hours, 
                    <?php echo $total_practical_hours; ?> Laboratory Hours
                </div>
                
                <div class="specialization-section">
                    <div class="specialization-title">Specialization Tracks Available</div>
                    <div class="specialization-list">
                        <div class="specialization-item">
                            <strong>A. Intelligent Systems and Business Analytics</strong>
                            <p>Focus on AI, Machine Learning, and Data Science</p>
                        </div>
                        <div class="specialization-item">
                            <strong>B. Digital Commerce and Mobile Application Development</strong>
                            <p>Focus on E-commerce, Web and Mobile Development</p>
                        </div>
                        <div class="specialization-item">
                            <strong>C. Climate Change Management</strong>
                            <p>Focus on Environmental Technology and Sustainability</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <?php require_once 'includes/footer.php'; ?>
</body>
</html>
