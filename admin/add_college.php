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

// Fetch universities for dropdown
$universities_query = "SELECT id, name FROM universities ORDER BY name";
$universities_result = $mysqli->query($universities_query);
$universities = [];
while($row = $universities_result->fetch_assoc()) {
    $universities[] = $row;
}

// Fetch courses for selected university
$courses = [];
if(isset($_GET['university_id']) && !empty($_GET['university_id'])) {
    $university_id = (int)$_GET['university_id'];
    $courses_query = "SELECT id, name FROM courses WHERE university_id = ? ORDER BY name";
    $stmt = $mysqli->prepare($courses_query);
    $stmt->bind_param("i", $university_id);
    $stmt->execute();
    $courses_result = $stmt->get_result();
    while($row = $courses_result->fetch_assoc()) {
        $courses[] = $row;
    }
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
        $image_name = '';
        if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $filename = $_FILES['image']['name'];
            $filetype = pathinfo($filename, PATHINFO_EXTENSION);
            
            if(in_array(strtolower($filetype), $allowed)) {
                $image_name = 'college_' . time() . '.' . $filetype;
                $upload_path = '../uploads/' . $image_name;
                
                if(!move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                    $error = 'Error uploading image.';
                }
            } else {
                $error = 'Invalid image format. Please use JPG, JPEG, PNG, or GIF.';
            }
        }
        
        if(empty($error)) {
            // Insert college
            $programs_str = implode(',', $programs);
            $insert_query = "INSERT INTO colleges (name, university_id, programs_offered, location_map_link, website, description, image, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";
            $stmt = $mysqli->prepare($insert_query);
            $stmt->bind_param("sisssss", $name, $university_id, $programs_str, $location_map_link, $website, $description, $image_name);
            
            if($stmt->execute()) {
                $college_id = $mysqli->insert_id;
                
                // Insert college-course relationships
                if(!empty($courses_selected)) {
                    $course_insert_query = "INSERT INTO college_courses (college_id, course_id) VALUES (?, ?)";
                    $course_stmt = $mysqli->prepare($course_insert_query);
                    
                    foreach($courses_selected as $course_id) {
                        $course_stmt->bind_param("ii", $college_id, $course_id);
                        $course_stmt->execute();
                    }
                }
                
                // Clean output buffer and redirect
                ob_end_clean();
                header('Location: colleges.php?success=add');
                exit;
            } else {
                $error = 'Error adding college: ' . $mysqli->error;
            }
        }
    }
}
?>

<?php 
// Include header after all processing
require_once 'includes/header.php'; 
?>
    
    <section class="section">
        <div class="container admin-container">
            <div class="admin-header">
                <h1>Add New College</h1>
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
                                <input type="text" name="name" id="name" required placeholder="Enter college name">
                            </div>
                            
                            <div class="form-group">
                                <label for="university_id">Affiliated University *</label>
                                <select name="university_id" id="university_id" required onchange="loadCourses(this.value)">
                                    <option value="">Select University</option>
                                    <?php foreach($universities as $uni): ?>
                                        <option value="<?php echo $uni['id']; ?>" 
                                            <?php echo isset($_GET['university_id']) && $_GET['university_id'] == $uni['id'] ? 'selected' : ''; ?>>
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
                                    <input type="checkbox" name="programs[]" id="program_diploma" value="Diploma">
                                    <label for="program_diploma">Diploma</label>
                                </div>
                                <div class="program-card">
                                    <input type="checkbox" name="programs[]" id="program_bachelor" value="Bachelor">
                                    <label for="program_bachelor">Bachelor</label>
                                </div>
                                <div class="program-card">
                                    <input type="checkbox" name="programs[]" id="program_master" value="Master">
                                    <label for="program_master">Master</label>
                                </div>
                                <div class="program-card">
                                    <input type="checkbox" name="programs[]" id="program_phd" value="PhD">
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
                                                   value="<?php echo $course['id']; ?>">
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
                                <input type="url" name="location_map_link" id="location_map_link" placeholder="https://maps.example.com">
                            </div>
                            
                            <div class="form-group">
                                <label for="website">College Website *</label>
                                <input type="url" name="website" id="website" required placeholder="https://college.edu">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea name="description" id="description" placeholder="Describe the college..."></textarea>
                        </div>
                    </div>
                    
                    <div class="form-section">
                        <div class="section-title">
                            <i class="fas fa-image"></i>
                            <h2>College Image</h2>
                        </div>
                        
                        <div class="image-upload">
                            <div class="image-preview-container">
                                <label class="upload-label" for="image">
                                    <i class="fas fa-upload"></i> Upload College Image
                                </label>
                                <input type="file" name="image" id="image" accept="image/*" hidden>
                                <div class="image-preview" id="imagePreview">
                                    <img src="" alt="Preview">
                                    <p>No image selected</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="reset" class="btn btn-secondary"><i class="fas fa-redo"></i> Reset Form</button>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Add College</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
    
    <?php require_once 'includes/footer.php'; ?>
    
    <script>
        // Image preview functionality
        const imageInput = document.getElementById('image');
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

        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const website = document.getElementById('website').value;
            if (!website.startsWith('http://') && !website.startsWith('https://')) {
                e.preventDefault();
                alert('Please enter a valid website URL starting with http:// or https://');
                return false;
            }
        });
    </script>
</body>
</html>