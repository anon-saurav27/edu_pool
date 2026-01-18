<?php
require_once '../includes/auth_check.php';
require_once '../includes/db_connect.php';

$error = '';
$universities = [];

// Fetch universities for dropdown
$uniQuery = "SELECT id, name FROM universities";
$uniResult = $mysqli->query($uniQuery);
while($row = $uniResult->fetch_assoc()) {
    $universities[] = $row;
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $duration = $_POST['duration'];
    $eligibility = $_POST['eligibility'];
    $career_opportunities = $_POST['career_opportunities'];
    $required_documents = $_POST['required_documents'];
    $term_system = $_POST['term_system'];
    $university_id = intval($_POST['university_id']);
    
    $stmt = $mysqli->prepare("INSERT INTO courses 
        (name, duration, eligibility, career_opportunities, required_documents, university_id, term_system) 
        VALUES (?, ?, ?, ?, ?, ?, ?)");
    
    $stmt->bind_param('sssssis', $name, $duration, $eligibility, 
                     $career_opportunities, $required_documents, $university_id, $term_system);
    
    if($stmt->execute()) {
        header('Location: courses.php?success=add');
        exit;
    } else {
        $error = 'Error saving course: ' . $stmt->error;
    }
    $stmt->close();
}
$mysqli->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Course - EduPool Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .admin-form {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            padding: 30px;
            max-width: 800px;
            margin: 0 auto;
        }
        .form-group {
            margin-bottom: 25px;
            position: relative;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #495057;
            font-size: 16px;
        }
        .form-group input, 
        .form-group textarea, 
        .form-group select {
            width: 100%;
            padding: 14px 18px;
            border: 1px solid #ced4da;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        .form-group textarea {
            min-height: 150px;
            resize: vertical;
        }
        .form-group input:focus, 
        .form-group textarea:focus, 
        .form-group select:focus {
            border-color: #007BFF;
            outline: none;
            box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
            background-color: #f8fbff;
        }
        .form-row {
            display: flex;
            gap: 20px;
            margin-bottom: 25px;
        }
        .form-col {
            flex: 1;
        }
        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e9ecef;
        }
        .error {
            color: #dc3545;
            margin-bottom: 25px;
            padding: 18px;
            background: #fef2f2;
            border-radius: 8px;
            border-left: 4px solid #dc3545;
            font-size: 15px;
        }
        .form-header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #007BFF;
        }
        .form-header h2 {
            color: #2c3e50;
            font-size: 28px;
            margin-bottom: 10px;
        }
        .form-note {
            color: #6c757d;
            font-size: 15px;
            margin-top: 8px;
            font-style: italic;
        }
        .input-icon {
            position: relative;
        }
        .input-icon i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
            font-size: 18px;
        }
        .input-icon input, 
        .input-icon select {
            padding-left: 45px;
        }
        .card {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 25px;
            border-left: 4px solid #007BFF;
        }
        .card-title {
            font-size: 18px;
            color: #2c3e50;
            margin-bottom: 20px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .card-title i {
            color: #007BFF;
            font-size: 20px;
        }
    </style>
</head>
<body>
    <?php require_once 'includes/header.php'; ?>
    
    <section class="section">
        <div class="container">
            <div class="admin-header">
                <h1>Add New Course</h1>
                <a href="courses.php" class="btn">Back to List</a>
            </div>
            
            <?php if($error): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="admin-form">
                <div class="form-header">
                    <h2>Create New Course</h2>
                    <p>Fill in all required fields to add a new course to the system</p>
                </div>
                
                <form method="POST">
                    <div class="card">
                        <div class="card-title">
                            <i class="fas fa-book"></i> Basic Information
                        </div>
                        
                        <div class="form-row">
                            <div class="form-col">
                                <div class="form-group input-icon">
                                    <i class="fas fa-graduation-cap"></i>
                                    <label for="name">Course Name *</label>
                                    <input type="text" name="name" id="name" required placeholder="Enter course name">
                                </div>
                            </div>
                            
                            <div class="form-col">
                                <div class="form-group input-icon">
                                    <i class="fas fa-clock"></i>
                                    <label for="duration">Duration *</label>
                                    <input type="text" name="duration" id="duration" required placeholder="e.g., 4 years">
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-col">
                                <div class="form-group input-icon">
                                    <i class="fas fa-university"></i>
                                    <label for="university_id">University *</label>
                                    <select name="university_id" id="university_id" required>
                                        <option value="">Select University</option>
                                        <?php foreach($universities as $uni): ?>
                                            <option value="<?php echo $uni['id']; ?>"><?php echo htmlspecialchars($uni['name']); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="form-col">
                                <div class="form-group input-icon">
                                    <i class="fas fa-calendar-alt"></i>
                                    <label for="term_system">Term System *</label>
                                    <select name="term_system" id="term_system" required>
                                        <option value="semester">Semester System</option>
                                        <option value="year">Year System</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-title">
                            <i class="fas fa-file-alt"></i> Course Details
                        </div>
                        
                        <div class="form-group">
                            <label for="eligibility">Eligibility Criteria *</label>
                            <textarea name="eligibility" id="eligibility" required placeholder="List the eligibility requirements"></textarea>
                            <p class="form-note">Separate requirements with commas or bullet points</p>
                        </div>
                        
                        <div class="form-group">
                            <label for="career_opportunities">Career Opportunities *</label>
                            <textarea name="career_opportunities" id="career_opportunities" required placeholder="List potential career paths"></textarea>
                            <p class="form-note">Separate opportunities with commas or bullet points</p>
                        </div>
                        
                        <div class="form-group">
                            <label for="required_documents">Required Documents *</label>
                            <textarea name="required_documents" id="required_documents" required placeholder="List required documents for application"></textarea>
                            <p class="form-note">Separate documents with commas or bullet points</p>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="reset" class="btn" style="background: #6c757d;">Reset Form</button>
                        <button type="submit" class="btn">Add Course</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
    
    <?php require_once 'includes/footer.php'; ?>
    
    <!-- Font Awesome for icons -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</body>
</html>