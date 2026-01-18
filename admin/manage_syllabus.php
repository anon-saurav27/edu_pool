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
    $deleteStmt = $mysqli->prepare("DELETE FROM syllabus WHERE course_id = ?");
    $deleteStmt->bind_param('i', $course_id);
    $deleteStmt->execute();
    $deleteStmt->close();
    
    // Initialize arrays with empty values if not set
    $terms = $_POST['term'] ?? [];
    $term_names = $_POST['term_name'] ?? [];
    $subjects = $_POST['subject'] ?? [];
    $course_codes = $_POST['course_code'] ?? [];
    $credit_hours = $_POST['credit_hours'] ?? [];
    $total_marks = $_POST['total_marks'] ?? [];
    $subject_marks = $_POST['subject_marks'] ?? [];
    $is_core = $_POST['is_core'] ?? [];
    $is_elective = $_POST['is_elective'] ?? [];
    $elective_groups = $_POST['elective_group'] ?? [];
    
    $insertStmt = $mysqli->prepare("INSERT INTO syllabus 
        (course_id, term_name, semester, year, subject, course_code, credit_hours, 
        total_marks, subject_marks, is_core, is_elective, elective_group) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    for($i = 0; $i < count($subjects); $i++) {
        if(!empty(trim($subjects[$i]))) {
            $term = isset($terms[$i]) ? intval($terms[$i]) : 1;
            $term_name = isset($term_names[$i]) ? trim($term_names[$i]) : '';
            $semester = ($course['term_system'] == 'semester') ? $term : null;
            $year = ($course['term_system'] == 'year') ? $term : null;
            
            $sub = trim($subjects[$i]);
            $code = isset($course_codes[$i]) ? trim($course_codes[$i]) : '';
            $credits = isset($credit_hours[$i]) ? intval($credit_hours[$i]) : 0;
            $tmarks = isset($total_marks[$i]) ? intval($total_marks[$i]) : 0;
            $smarks = isset($subject_marks[$i]) ? intval($subject_marks[$i]) : 0;
            
            $core = in_array($i, $is_core) ? 1 : 0;
            $elective = in_array($i, $is_elective) ? 1 : 0;
            $e_group = isset($elective_groups[$i]) ? trim($elective_groups[$i]) : null;
            
            // Bind parameters with proper types
            $insertStmt->bind_param('isssssiiiiss', 
                $course_id, 
                $term_name,
                $semester,
                $year,
                $sub,
                $code,
                $credits,
                $tmarks,
                $smarks,
                $core,
                $elective,
                $e_group
            );
            $insertStmt->execute();
        }
    }
    $insertStmt->close();
    $success = 'Syllabus updated successfully!';
}

// Fetch existing syllabus
$syllabusQuery = "SELECT * FROM syllabus WHERE course_id = ? ORDER BY 
                 CASE WHEN semester IS NOT NULL THEN semester ELSE year END";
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

// Close connection
$mysqli->close();

// Calculate total credit hours and marks
$total_credit_hours = 0;
$total_marks = 0;
foreach($syllabus as $item) {
    $total_credit_hours += $item['credit_hours'];
    $total_marks += $item['total_marks'];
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
            margin-bottom: 20px;
            font-size: 18px;
            font-weight: 600;
        }
        .stat-box {
            background: #e9f7fe;
            padding: 10px 20px;
            border-radius: 8px;
            border: 1px solid #b8e2fb;
        }
        .syllabus-row {
    display: grid;
    grid-template-columns: 130px 130px 1.5fr 100px 120px auto auto 120px 90px;
    gap: 10px;
    margin-bottom: 15px;
    align-items: center;
    padding: 12px;
    background: #f8f9fa;
    border-radius: 8px;
    border: 1px solid #e0e0e0;
}

/* Inputs & Selects */
.syllabus-row input,
.syllabus-row select {
    padding: 8px 12px;
    border: 1px solid #ced4da;
    border-radius: 5px;
    font-size: 14px;
    width: 100%;
    box-sizing: border-box;
    background: #fff;
}

/* Labels with checkbox */
.core-label,
.elective-label {
    display: flex;
    align-items: center;
    gap: 5px;
    white-space: nowrap;
}

/* Checkbox styling */
.syllabus-row input[type="checkbox"] {
    width: auto;
    height: 16px;
    cursor: pointer;
}

/* Remove button styling */
.remove-row {
    background: #dc3545;
    color: #fff;
    border: none;
    padding: 8px 12px;
    border-radius: 5px;
    font-size: 14px;
    cursor: pointer;
    transition: background 0.2s;
}
.remove-row:hover {
    background: #c82333;
}

/* Responsive layout */
@media (max-width: 900px) {
    .syllabus-row {
        grid-template-columns: 1fr 1fr;
        grid-template-areas:
            "term term"
            "code subject"
            "credits total"
            "core elective"
            "group remove";
    }
}

        .term-select {
            font-weight: 600;
        }
        .remove-row {
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 8px 12px;
            cursor: pointer;
            transition: background 0.3s;
            width: 100%;
        }
        .remove-row:hover {
            background: #bd2130;
        }
        .add-row-btn {
            background: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 10px 20px;
            margin: 20px 0;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }
        .add-row-btn:hover {
            background: #218838;
        }
        .form-actions {
            display: flex;
            justify-content: center;
            margin-top: 30px;
        }
        .success {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }
        .term-header {
            grid-column: 1 / -1;
            background: #e2f0ff;
            padding: 10px;
            border-radius: 5px;
            font-weight: 600;
            margin-bottom: 10px;
        }
        .term-title {
            font-size: 18px;
            color: #0069d9;
        }
        .term-controls {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }
        .add-term-btn {
            background: #17a2b8;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 8px 15px;
            cursor: pointer;
        }
        .core-label, .elective-label {
            display: flex;
            align-items: center;
            gap: 5px;
            white-space: nowrap;
        }
        .core-label { color: #28a745; }
        .elective-label { color: #6f42c1; }
        .term-stats {
            grid-column: 1 / -1;
            display: flex;
            gap: 20px;
            padding: 10px;
            background: #f1f8e9;
            border-radius: 5px;
            margin-top: 5px;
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
                    <div class="stat-box">Total Credit Hours: <?php echo $total_credit_hours; ?></div>
                    <div class="stat-box">Total Marks: <?php echo $total_marks; ?></div>
                </div>
                
                <form method="POST">
                    <div id="syllabus-items">
                        <?php
                        // Group syllabus by term
                        $groupedSyllabus = [];
                        foreach($syllabus as $item) {
                            $term = $course['term_system'] == 'semester' ? 
                                $item['semester'] : $item['year'];
                            $groupedSyllabus[$term][] = $item;
                        }
                        
                        // Determine max terms based on duration
                        $max_terms = 0;
                        if($course['term_system'] == 'semester') {
                            $max_terms = intval($course['duration']) * 2;
                        } else {
                            $max_terms = intval($course['duration']);
                        }
                        
                        // Create terms
                        for($term = 1; $term <= $max_terms; $term++):
                            $term_name = $course['term_system'] == 'semester' ? 
                                "Semester $term" : "Year $term";
                        ?>
                            <div class="term-header">
                                <span class="term-title"><?php echo $term_name; ?></span>
                            </div>
                            
                            <?php if(isset($groupedSyllabus[$term])): ?>
                                <?php foreach($groupedSyllabus[$term] as $item): ?>
                                    <div class="syllabus-row">
                                        <input type="hidden" name="term[]" value="<?php echo $term; ?>">
                                        <input type="text" name="term_name[]" value="<?php echo $term_name; ?>" readonly>
                                        
                                        <input type="text" name="course_code[]" 
                                            value="<?php echo htmlspecialchars($item['course_code']); ?>" 
                                            placeholder="Course code" >

                                        <input type="text" name="subject[]" 
                                            value="<?php echo htmlspecialchars($item['subject']); ?>" 
                                            placeholder="Subject name" required>
                                        
                                        
                                        
                                        <input type="number" name="credit_hours[]" 
                                            value="<?php echo $item['credit_hours']; ?>" 
                                            min="1" max="10" placeholder="Credits" >
                                        
                                        <input type="number" name="total_marks[]" 
                                            value="<?php echo $item['total_marks']; ?>" 
                                            min="1" max="1000" placeholder="Total marks" >
                                        
                                        <input type="number" name="subject_marks[]" 
                                            value="<?php echo $item['subject_marks']; ?>" 
                                            min="1" max="100" placeholder="Marks" >
                                        
                                        <div class="core-label">
                                            <input type="checkbox" name="is_core[]" 
                                                value="<?php echo $term; ?>" 
                                                <?php echo $item['is_core'] ? 'checked' : ''; ?>>
                                            <label>Core</label>
                                        </div>
                                        
                                        <div class="elective-label">
                                            <input type="checkbox" name="is_elective[]" 
                                                value="<?php echo $term; ?>" 
                                                <?php echo $item['is_elective'] ? 'checked' : ''; ?>>
                                            <label>Elective</label>
                                        </div>
                                        
                                        <input type="text" name="elective_group[]" 
                                            value="<?php echo htmlspecialchars($item['elective_group']); ?>" 
                                            placeholder="Group code">
                                        
                                        <button type="button" class="remove-row">Remove</button>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="syllabus-row">
                                    <input type="hidden" name="term[]" value="<?php echo $term; ?>">
                                    <input type="text" name="term_name[]" value="<?php echo $term_name; ?>" readonly>
                                    <input type="text" name="course_code[]" placeholder="Course code" required>
                                    <input type="text" name="subject[]" placeholder="Subject name" required>
                                    
                                    
                                    
                                    <input type="number" name="credit_hours[]" min="1" max="10" placeholder="Credits" required>
                                    
                                    <input type="number" name="total_marks[]" min="1" max="1000" placeholder="Total marks" required>
                                    
                                    <input type="number" name="subject_marks[]" min="1" max="100" placeholder="Marks" required>
                                    
                                    <div class="core-label">
                                        <input type="checkbox" name="is_core[]" value="<?php echo $term; ?>" checked>
                                        <label>Core</label>
                                    </div>
                                    
                                    <div class="elective-label">
                                        <input type="checkbox" name="is_elective[]" value="<?php echo $term; ?>">
                                        <label>Elective</label>
                                    </div>
                                    
                                    <input type="text" name="elective_group[]" placeholder="Group code">
                                    
                                    <button type="button" class="remove-row">Remove</button>
                                </div>
                            <?php endif; ?>
                            
                            <div class="term-stats">
                                <div>Term Credit Hours: <span id="term-<?php echo $term; ?>-credits">0</span></div>
                                <div>Term Total Marks: <span id="term-<?php echo $term; ?>-marks">0</span></div>
                            </div>
                            
                            <button type="button" class="add-term-btn" data-term="<?php echo $term; ?>">
                                Add Subject to <?php echo $term_name; ?>
                            </button>
                        <?php endfor; ?>
                    </div>
                    
                    <button type="button" id="add-row" class="add-row-btn">Add New Term Subject</button>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn">Save Syllabus</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
    
    <?php require_once 'includes/footer.php'; ?>
    
    <script>
        // Add subject to a specific term
        document.querySelectorAll('.add-term-btn').forEach(button => {
            button.addEventListener('click', function() {
                const term = this.getAttribute('data-term');
                const termName = this.previousElementSibling.previousElementSibling.querySelector('input[name="term_name[]"]').value;
                
                const newRow = document.createElement('div');
                newRow.className = 'syllabus-row';
                newRow.innerHTML = `
                    <input type="hidden" name="term[]" value="${term}">
                    <input type="text" name="term_name[]" value="${termName}" readonly>
                    
                    <input type="text" name="subject[]" placeholder="Subject name" required>
                    
                    <input type="text" name="course_code[]" placeholder="Course code" required>
                    
                    <input type="number" name="credit_hours[]" min="1" max="10" placeholder="Credits" required>
                    
                    <input type="number" name="total_marks[]" min="1" max="1000" placeholder="Total marks" required>
                    
                    <input type="number" name="subject_marks[]" min="1" max="100" placeholder="Marks" required>
                    
                    <div class="core-label">
                        <input type="checkbox" name="is_core[]" value="${term}" checked>
                        <label>Core</label>
                    </div>
                    
                    <div class="elective-label">
                        <input type="checkbox" name="is_elective[]" value="${term}">
                        <label>Elective</label>
                    </div>
                    
                    <input type="text" name="elective_group[]" placeholder="Group code">
                    
                    <button type="button" class="remove-row">Remove</button>
                `;
                
                // Insert before the term stats
                this.parentNode.insertBefore(newRow, this.previousElementSibling.previousElementSibling);
                
                // Update term stats
                updateTermStats(term);
            });
        });

        // Remove row functionality
        document.addEventListener('click', function(e) {
            if(e.target.classList.contains('remove-row')) {
                const row = e.target.closest('.syllabus-row');
                const term = row.querySelector('input[name="term[]"]').value;
                row.remove();
                updateTermStats(term);
            }
        });

        // Update term stats
        function updateTermStats(term) {
            let totalCredits = 0;
            let totalMarks = 0;
            
            document.querySelectorAll('.syllabus-row').forEach(row => {
                if(row.querySelector('input[name="term[]"]').value == term) {
                    const credits = parseFloat(row.querySelector('input[name="credit_hours[]"]').value) || 0;
                    const marks = parseFloat(row.querySelector('input[name="total_marks[]"]').value) || 0;
                    
                    totalCredits += credits;
                    totalMarks += marks;
                }
            });
            
            document.getElementById(`term-${term}-credits`).textContent = totalCredits;
            document.getElementById(`term-${term}-marks`).textContent = totalMarks;
        }

        // Initialize term stats
        document.querySelectorAll('.add-term-btn').forEach(button => {
            const term = button.getAttribute('data-term');
            updateTermStats(term);
        });

        // Recalculate when values change
        document.addEventListener('input', function(e) {
            if(e.target.matches('input[name="credit_hours[]"], input[name="total_marks[]"]')) {
                const row = e.target.closest('.syllabus-row');
                const term = row.querySelector('input[name="term[]"]').value;
                updateTermStats(term);
            }
        });
    </script>
</body>
</html>