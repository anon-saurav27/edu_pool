<?php
require_once '../includes/auth_check.php';
require_once '../includes/db_connect.php';

$course_id = intval($_GET['id']);
$error = '';
$success = '';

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

// Handle form submission
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Delete existing syllabus
    $deleteStmt = $mysqli->prepare("DELETE FROM syllabus_new WHERE course_id = ?");
    $deleteStmt->bind_param('i', $course_id);
    $deleteStmt->execute();
    $deleteStmt->close();
    
    // Insert new syllabus
    $subjects = $_POST['subject'] ?? [];
    $course_codes = $_POST['course_code'] ?? [];
    $credits = $_POST['credits'] ?? [];
    $lecture_hours = $_POST['lecture_hours'] ?? [];
    $tutorial_hours = $_POST['tutorial_hours'] ?? [];
    $practical_hours = $_POST['practical_hours'] ?? [];
    $years = $_POST['year'] ?? [];
    $semesters = $_POST['semester'] ?? [];
    $is_core = $_POST['is_core'] ?? [];
    $is_elective = $_POST['is_elective'] ?? [];
    $elective_groups = $_POST['elective_group'] ?? [];
    
    $insertStmt = $mysqli->prepare("INSERT INTO syllabus_new 
        (course_id, year_id, semester_id, subject_code, subject_name, credits, 
        lecture_hours, tutorial_hours, practical_hours, is_core, is_elective, elective_group) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    for($i = 0; $i < count($subjects); $i++) {
        if(!empty(trim($subjects[$i]))) {
            $year_id = isset($years[$i]) ? intval($years[$i]) : 1;
            $semester_id = isset($semesters[$i]) ? intval($semesters[$i]) : 1;
            $code = trim($course_codes[$i]);
            $subject = trim($subjects[$i]);
            $credit = isset($credits[$i]) ? intval($credits[$i]) : 3;
            $lecture = isset($lecture_hours[$i]) ? intval($lecture_hours[$i]) : 3;
            $tutorial = isset($tutorial_hours[$i]) ? intval($tutorial_hours[$i]) : 1;
            $practical = isset($practical_hours[$i]) ? intval($practical_hours[$i]) : 0;
            
            $core = isset($is_core[$i]) ? 1 : 0;
            $elective = isset($is_elective[$i]) ? 1 : 0;
            $group = isset($elective_groups[$i]) ? trim($elective_groups[$i]) : null;
            
            $insertStmt->bind_param('iiissiiiiiss', 
                $course_id, $year_id, $semester_id, $code, $subject, $credit,
                $lecture, $tutorial, $practical, $core, $elective, $group
            );
            $insertStmt->execute();
        }
    }
    $insertStmt->close();
    $success = 'Syllabus updated successfully!';
}

// Fetch existing syllabus with structured data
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

// Fetch university name for display
$uniStmt = $mysqli->prepare("SELECT name FROM universities WHERE id = ?");
$uniStmt->bind_param('i', $course['university_id']);
$uniStmt->execute();
$uniResult = $uniStmt->get_result();
$university = $uniResult->fetch_assoc();
$uniStmt->close();

// Fetch years and semesters for dropdown
$yearsQuery = "SELECT * FROM years ORDER BY year_number";
$yearsResult = $mysqli->query($yearsQuery);
$years = $yearsResult->fetch_all(MYSQLI_ASSOC);

$semestersQuery = "SELECT * FROM semesters ORDER BY year_id, semester_number";
$semestersResult = $mysqli->query($semestersQuery);
$semesters = $semestersResult->fetch_all(MYSQLI_ASSOC);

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
        
        .core-course {
            background-color: #d4edda;
        }
        
        .elective-course {
            background-color: #fff3cd;
        }
        
        .form-container {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 100px 100px 1fr 80px 80px 80px 80px 100px 100px 80px 80px 100px;
            gap: 10px;
            margin-bottom: 10px;
            align-items: center;
        }
        
        .form-row input, .form-row select {
            padding: 8px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            font-size: 14px;
        }
        
        .form-row input[type="checkbox"] {
            width: auto;
            margin: 0;
        }
        
        .add-row-btn {
            background: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 10px 20px;
            margin: 10px 0;
            cursor: pointer;
            font-size: 14px;
        }
        
        .remove-row {
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 4px;
            padding: 5px 10px;
            cursor: pointer;
            font-size: 12px;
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
        
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
                gap: 5px;
            }
            
            .syllabus-table {
                font-size: 12px;
            }
            
            .syllabus-table th, .syllabus-table td {
                padding: 5px;
            }
        }
    </style>
</head>
<body>
    <?php require_once 'includes/header.php'; ?>
    
    <section class="section">
        <div class="container">
            <div class="admin-header">
                <h1>Manage Syllabus</h1>
                <a href="courses.php" class="btn">Back to Courses</a>
            </div>
            
            <?php if($success): ?>
                <div class="success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if($error): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="syllabus-container">
                <div class="syllabus-header">
                    <h2><?php echo htmlspecialchars($course['name']); ?></h2>
                    <p>University: <?php echo htmlspecialchars($university['name']); ?></p>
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
                
                <form method="POST">
                    <?php foreach($years as $year): ?>
                        <div class="year-container">
                            <div class="year-header">
                                <?php echo $year['year_name']; ?>
                            </div>
                            
                            <?php 
                            $yearSemesters = array_filter($semesters, function($s) use ($year) {
                                return $s['year_id'] == $year['id'];
                            });
                            
                            foreach($yearSemesters as $semester): 
                                $semesterKey = $year['year_name'] . ' - ' . $semester['semester_name'];
                                $semesterSubjects = $groupedSyllabus[$year['year_name']][$semester['semester_name']] ?? [];
                            ?>
                                <div class="semester-container">
                                    <div class="semester-header">
                                        <?php echo $semester['semester_name']; ?>
                                    </div>
                                    
                                    <table class="syllabus-table">
                                        <thead>
                                            <tr>
                                                <th>Course Code</th>
                                                <th>Course Title</th>
                                                <th>Credits</th>
                                                <th>Lecture</th>
                                                <th>Tutorial</th>
                                                <th>Lab</th>
                                                <th>Total</th>
                                                <th>Core</th>
                                                <th>Elective</th>
                                                <th>Group</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($semesterSubjects as $subject): ?>
                                                <tr class="<?php echo $subject['is_core'] ? 'core-course' : 'elective-course'; ?>">
                                                    <td><?php echo htmlspecialchars($subject['subject_code']); ?></td>
                                                    <td><?php echo htmlspecialchars($subject['subject_name']); ?></td>
                                                    <td><?php echo $subject['credits']; ?></td>
                                                    <td><?php echo $subject['lecture_hours']; ?></td>
                                                    <td><?php echo $subject['tutorial_hours']; ?></td>
                                                    <td><?php echo $subject['practical_hours']; ?></td>
                                                    <td><?php echo $subject['total_contact_hours']; ?></td>
                                                    <td><?php echo $subject['is_core'] ? 'Yes' : 'No'; ?></td>
                                                    <td><?php echo $subject['is_elective'] ? 'Yes' : 'No'; ?></td>
                                    <td><?php echo htmlspecialchars($subject['elective_group'] ?? ''); ?></td>
                                                    <td>
                                                        <button type="button" class="remove-row" onclick="removeSubject(this)">Remove</button>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                    
                                    <div class="semester-totals">
                                        Semester Credits: <?php echo array_sum(array_column($semesterSubjects, 'credits')); ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endforeach; ?>
                    
                    <div class="form-container">
                        <div class="flex justify-between items-center mb-4">
                            <h3>Add New Subjects</h3>
                            <button type="button" class="add-row-btn" onclick="addSubject()">
                                <i class="fas fa-plus mr-2"></i>Add Another Subject
                            </button>
                        </div>
                        
                        <div id="subject-forms">
                            <div class="form-row">
                                <select name="year[]" required>
                                    <option value="">Year</option>
                                    <?php foreach($years as $year): ?>
                                        <option value="<?php echo $year['id']; ?>"><?php echo $year['year_name']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                                
                                <select name="semester[]" required>
                                    <option value="1">Semester I</option>
                                    <option value="2">Semester II</option>
                                </select>
                                
                                 <input type="text" name="subject[]" placeholder="Subject Name" required>
                                <input type="text" name="course_code[]" placeholder="Course Code" required>
                               
                                <input type="number" name="credits[]" placeholder="Credits" min="1" max="10" >
                                <input type="number" name="lecture_hours[]" placeholder="Lecture" min="0" max="10" >
                                <input type="number" name="tutorial_hours[]" placeholder="Tutorial" min="0" max="10" >
                                <input type="number" name="practical_hours[]" placeholder="Lab" min="0" max="10" >
                                
                                <label>
                                    <input type="checkbox" name="is_core[]" value="1" checked> Core
                                </label>
                                
                                <label>
                                    <input type="checkbox" name="is_elective[]" value="1"> Elective
                                </label>
                                
                                <input type="text" name="elective_group[]" placeholder="Elective Group">
                                
                                <button type="button" class="remove-row" onclick="removeFormRow(this)" style="display: none;">Remove</button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn">Save Syllabus</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
    
    <?php require_once 'includes/footer.php'; ?>
    
    <script>
        function removeSubject(button) {
            if(confirm('Are you sure you want to remove this subject?')) {
                button.closest('tr').remove();
            }
        }
        
        function removeFormRow(button) {
            if(confirm('Are you sure you want to remove this subject?')) {
                button.closest('.form-row').remove();
                updateRemoveButtons();
            }
        }
        
        function updateRemoveButtons() {
            const formRows = document.querySelectorAll('#subject-forms .form-row');
            formRows.forEach((row, index) => {
                const removeBtn = row.querySelector('.remove-row');
                if (formRows.length > 1) {
                    removeBtn.style.display = 'inline-block';
                } else {
                    removeBtn.style.display = 'none';
                }
            });
        }
        
        // Add new subject row dynamically
        function addSubject() {
            const container = document.querySelector('#subject-forms');
            const newRow = document.createElement('div');
            newRow.className = 'form-row';
            newRow.innerHTML = `
                <select name="year[]" required>
                    <option value="">Year</option>
                    <?php foreach($years as $year): ?>
                        <option value="<?php echo $year['id']; ?>"><?php echo $year['year_name']; ?></option>
                    <?php endforeach; ?>
                </select>
                
                <select name="semester[]" required>
                    <option value="1">Semester I</option>
                    <option value="2">Semester II</option>
                </select>
                
                <input type="text" name="course_code[]" placeholder="Course Code" required>
                <input type="text" name="subject[]" placeholder="Subject Name" required>
                <input type="number" name="credits[]" placeholder="Credits" min="1" max="10" >
                <input type="number" name="lecture_hours[]" placeholder="Lecture" min="0" max="10" >
                <input type="number" name="tutorial_hours[]" placeholder="Tutorial" min="0" max="10" >
                <input type="number" name="practical_hours[]" placeholder="Lab" min="0" max="10" >
                
                <label>
                    <input type="checkbox" name="is_core[]" value="1" checked> Core
                </label>
                
                <label>
                    <input type="checkbox" name="is_elective[]" value="1"> Elective
                </label>
                
                <input type="text" name="elective_group[]" placeholder="Elective Group">
                
                <button type="button" class="remove-row" onclick="removeFormRow(this)">Remove</button>
            `;
            container.appendChild(newRow);
            updateRemoveButtons();
        }
        
        // Initialize remove buttons on page load
        document.addEventListener('DOMContentLoaded', function() {
            updateRemoveButtons();
        });
    </script>
</body>
</html>
