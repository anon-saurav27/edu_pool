<?php
// Start output buffering to prevent header issues
ob_start();

require_once '../includes/db_connect.php';

// Session management
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check admin authentication
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

$error = '';
$success = '';

// Get college ID from URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if($id <= 0) {
    header('Location: colleges.php');
    exit;
}

// Fetch college details
$college_query = "SELECT * FROM colleges WHERE id = ?";
$stmt = $mysqli->prepare($college_query);
$stmt->bind_param("i", $id);
$stmt->execute();
$college_result = $stmt->get_result();
$college = $college_result->fetch_assoc();
$stmt->close();

if(!$college) {
    header('Location: colleges.php');
    exit;
}

// Parse current programs
$current_programs = !empty($college['programs_offered']) ? explode(',', $college['programs_offered']) : [];

// Fetch universities for dropdown
$universities_query = "SELECT id, name FROM universities ORDER BY name";
$universities_result = $mysqli->query($universities_query);
$universities = [];
while($row = $universities_result->fetch_assoc()) {
    $universities[] = $row;
}

// Fetch courses for selected university
$courses = [];
$selected_courses = [];
if(!empty($college['university_id'])) {
    $courses_query = "SELECT id, name FROM courses WHERE university_id = ? ORDER BY name";
    $stmt = $mysqli->prepare($courses_query);
    $stmt->bind_param("i", $college['university_id']);
    $stmt->execute();
    $courses_result = $stmt->get_result();
    while($row = $courses_result->fetch_assoc()) {
        $courses[] = $row;
    }
    $stmt->close();
    
    // Fetch selected courses for this college
    $selected_courses_query = "SELECT course_id FROM college_courses WHERE college_id = ?";
    $stmt = $mysqli->prepare($selected_courses_query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $selected_result = $stmt->get_result();
    while($row = $selected_result->fetch_assoc()) {
        $selected_courses[] = $row['course_id'];
    }
    $stmt->close();
}

// Handle form submission
if($_POST) {
    $name = trim($_POST['name']);
    $university_id = (int)$_POST['university_id'];
    $programs = isset($_POST['programs']) ? $_POST['programs'] : [];
    $courses_selected = isset($_POST['courses']) ? $_POST['courses'] : [];
    $location_map_link = trim($_POST['location_map_link']);
    $website = trim($_POST['website']);
    $description = trim($_POST['description']);
    
    // Validation
    if(empty($name) || empty($university_id) || empty($programs) || empty($website)) {
        $error = 'Please fill in all required fields.';
    } else {
        // Handle image upload
        $image_name = $college['image']; // Keep existing image by default
        if(isset($_FILES['new_image']) && $_FILES['new_image']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $filename = $_FILES['new_image']['name'];
            $filetype = pathinfo($filename, PATHINFO_EXTENSION);
            
            if(in_array(strtolower($filetype), $allowed)) {
                $image_name = 'college_' . time() . '.' . $filetype;
                $upload_path = '../uploads/' . $image_name;
                
                if(move_uploaded_file($_FILES['new_image']['tmp_name'], $upload_path)) {
                    // Delete old image if it exists
                    if(!empty($college['image']) && file_exists('../uploads/' . $college['image'])) {
                        unlink('../uploads/' . $college['image']);
                    }
                } else {
                    $error = 'Error uploading image.';
                }
            } else {
                $error = 'Invalid image format. Please use JPG, JPEG, PNG, or GIF.';
            }
        }
        
        if(empty($error)) {
            // Check if updated_at column exists
            $check_updated_at_query = "SHOW COLUMNS FROM colleges LIKE 'updated_at'";
            $updated_at_exists = $mysqli->query($check_updated_at_query)->num_rows > 0;
            
            // Update college
            $programs_str = implode(',', $programs);
            if($updated_at_exists) {
                $update_query = "UPDATE colleges SET name = ?, university_id = ?, programs_offered = ?, location_map_link = ?, website = ?, description = ?, image = ?, updated_at = NOW() WHERE id = ?";
                $stmt = $mysqli->prepare($update_query);
                $stmt->bind_param("sisssssi", $name, $university_id, $programs_str, $location_map_link, $website, $description, $image_name, $id);
            } else {
                $update_query = "UPDATE colleges SET name = ?, university_id = ?, programs_offered = ?, location_map_link = ?, website = ?, description = ?, image = ? WHERE id = ?";
                $stmt = $mysqli->prepare($update_query);
                $stmt->bind_param("sissssi", $name, $university_id, $programs_str, $location_map_link, $website, $description, $image_name, $id);
            }
            
            if($stmt->execute()) {
                // Delete existing college-course relationships
                $delete_courses_query = "DELETE FROM college_courses WHERE college_id = ?";
                $delete_stmt = $mysqli->prepare($delete_courses_query);
                $delete_stmt->bind_param("i", $id);
                $delete_stmt->execute();
                $delete_stmt->close();
                
                // Insert new college-course relationships
                if(!empty($courses_selected)) {
                    $course_insert_query = "INSERT INTO college_courses (college_id, course_id) VALUES (?, ?)";
                    $course_stmt = $mysqli->prepare($course_insert_query);
                    
                    foreach($courses_selected as $course_id) {
                        $course_stmt->bind_param("ii", $id, $course_id);
                        $course_stmt->execute();
                    }
                    $course_stmt->close();
                }
                
                $stmt->close();
                
                // Clean output buffer and redirect
                ob_end_clean();
                header('Location: colleges.php?success=edit');
                exit;
            } else {
                $error = 'Error updating college: ' . $mysqli->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit College - EduPool Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php require_once 'includes/header.php'; ?>
    
    <section class="section">
        <div class="container admin-container">
            <div class="admin-header">
                <h1>Edit College</h1>
                <a href="colleges.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back to List</a>
            </div>
            
            <?php if($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <div class="admin-form">
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-section">
                        <div class="section-title">
                            <i class="fas fa-university"></i>
                            <h2>College Information</h2>
                        </div>
                        
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="name">College Name *</label>
                                <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($college['name']); ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="university_id">Affiliated University *</label>
                                <select name="university_id" id="university_id" required onchange="loadCourses(this.value)">
                                    <option value="">Select University</option>
                                    <?php foreach($universities as $uni): ?>
                                        <option value="<?php echo $uni['id']; ?>" 
                                            <?php echo $college['university_id'] == $uni['id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($uni['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-section">
                        <div class="section-title">
                            <i class="fas fa-graduation-cap"></i>
                            <h2>Programs & Courses</h2>
                        </div>
                        
                        <div class="form-group">
                            <label>Programs Offered *</label>
                            <div class="program-grid">
                                <div class="program-card">
                                    <input type="checkbox" name="programs[]" id="program_diploma" value="Diploma"
                                        <?php echo in_array('Diploma', $current_programs) ? 'checked' : ''; ?>>
                                    <label for="program_diploma">Diploma</label>
                                </div>
                                <div class="program-card">
                                    <input type="checkbox" name="programs[]" id="program_bachelor" value="Bachelor"
                                        <?php echo in_array('Bachelor', $current_programs) ? 'checked' : ''; ?>>
                                    <label for="program_bachelor">Bachelor</label>
                                </div>
                                <div class="program-card">
                                    <input type="checkbox" name="programs[]" id="program_master" value="Master"
                                        <?php echo in_array('Master', $current_programs) ? 'checked' : ''; ?>>
                                    <label for="program_master">Master</label>
                                </div>
                                <div class="program-card">
                                    <input type="checkbox" name="programs[]" id="program_phd" value="PhD"
                                        <?php echo in_array('PhD', $current_programs) ? 'checked' : ''; ?>>
                                    <label for="program_phd">PhD</label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Offered Courses *</label>
                            <div class="course-container" id="courseContainer">
                                <?php if(!empty($courses)): ?>
                                    <?php foreach($courses as $course): ?>
                                        <div class="course-item">
                                            <input type="checkbox" name="courses[]" 
                                                   id="course_<?php echo $course['id']; ?>" 
                                                   value="<?php echo $course['id']; ?>"
                                                   <?php echo in_array($course['id'], $selected_courses) ? 'checked' : ''; ?>>
                                            <label for="course_<?php echo $course['id']; ?>">
                                                <?php echo htmlspecialchars($course['name']); ?>
                                            </label>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle"></i> Please select a university to see available courses
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-section">
                        <div class="section-title">
                            <i class="fas fa-info-circle"></i>
                            <h2>Additional Information</h2>
                        </div>
                        
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="location_map_link">Location Map Link</label>
                                <input type="url" name="location_map_link" id="location_map_link" value="<?php echo htmlspecialchars($college['location_map_link'] ?? ''); ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="website">College Website *</label>
                                <input type="url" name="website" id="website" value="<?php echo htmlspecialchars($college['website']); ?>" required placeholder="https://college.edu">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea name="description" id="description"><?php echo htmlspecialchars($college['description'] ?? ''); ?></textarea>
                        </div>
                    </div>
                    
                    <div class="form-section">
                        <div class="section-title">
                            <i class="fas fa-image"></i>
                            <h2>College Image</h2>
                        </div>
                        
                        <div class="image-upload">
                            <div class="current-image-container">
                                <?php if($college['image']): ?>
                                    <h4>Current Image:</h4>
                                    <img src="../uploads/<?php echo $college['image']; ?>" class="college-img">
                                <?php else: ?>
                                    <p>No image uploaded</p>
                                <?php endif; ?>
                            </div>
                            
                            <div class="image-preview-container">
                                <label class="upload-label" for="new_image">
                                    <i class="fas fa-upload"></i> Upload New Image
                                </label>
                                <input type="file" name="new_image" id="new_image" accept="image/*" hidden>
                                <div class="image-preview" id="imagePreview">
                                    <img src="" alt="Preview">
                                    <p>No image selected</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <a href="colleges.php" class="btn btn-secondary"><i class="fas fa-times"></i> Cancel</a>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update College</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
    
    <?php require_once 'includes/footer.php'; ?>
    
    <script>
        // Image preview functionality
        const imageInput = document.getElementById('new_image');
        const imagePreview = document.getElementById('imagePreview');
        const previewImg = imagePreview.querySelector('img');
        const previewText = imagePreview.querySelector('p');
        
        imageInput.addEventListener('change', function() {
            const file = this.files[0];
            if(file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    previewImg.style.display = 'block';
                    previewText.style.display = 'none';
                }
                reader.readAsDataURL(file);
            } else {
                previewImg.style.display = 'none';
                previewText.style.display = 'block';
            }
        });

        // Load courses based on selected university
        function loadCourses(universityId) {
            const courseContainer = document.getElementById('courseContainer');
            
            if (!universityId) {
                courseContainer.innerHTML = '<div class="alert alert-info"><i class="fas fa-info-circle"></i> Please select a university to see available courses</div>';
                return;
            }
            
            // Show loading message
            courseContainer.innerHTML = '<div class="alert alert-info"><i class="fas fa-spinner fa-spin"></i> Loading courses...</div>';
            
            // Fetch courses via AJAX
            fetch(`get_courses.php?university_id=${universityId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        courseContainer.innerHTML = `<div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> Error: ${data.error}</div>`;
                        return;
                    }
                    
                    if (data.courses && data.courses.length > 0) {
                        let coursesHtml = '';
                        data.courses.forEach(course => {
                            coursesHtml += `
                                <div class="course-item">
                                    <input type="checkbox" name="courses[]" 
                                           id="course_${course.id}" 
                                           value="${course.id}">
                                    <label for="course_${course.id}">
                                        ${course.name}
                                    </label>
                                </div>
                            `;
                        });
                        courseContainer.innerHTML = coursesHtml;
                    } else {
                        courseContainer.innerHTML = '<div class="alert alert-info"><i class="fas fa-info-circle"></i> No courses available for the selected university</div>';
                    }
                })
                .catch(error => {
                    console.error('Error loading courses:', error);
                    courseContainer.innerHTML = '<div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> Error loading courses. Please try again.</div>';
                });
        }
    </script>
</body>
</html>
