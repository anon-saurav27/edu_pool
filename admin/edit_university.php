<?php
require_once '../includes/auth_check.php';
require_once '../includes/db_connect.php';

$error = '';
$university = null;

// Get university ID from URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch university data
$stmt = $mysqli->prepare("SELECT * FROM universities WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$university = $result->fetch_assoc();
$stmt->close();

if(!$university) {
    header('Location: universities.php');
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $established_year = $_POST['established_year'];
    $image = $university['image'];
    
    // Handle image upload
    if(isset($_FILES['new_image']) && $_FILES['new_image']['error'] == UPLOAD_ERR_OK) {
        $uploadDir = '../uploads/';
        
        // Delete old image if exists
        if($image && file_exists($uploadDir . $image)) {
            unlink($uploadDir . $image);
        }
        
        // Generate unique filename
        $ext = pathinfo($_FILES['new_image']['name'], PATHINFO_EXTENSION);
        $filename = 'university_' . time() . '.' . $ext;
        $uploadFile = $uploadDir . $filename;
        
        if(move_uploaded_file($_FILES['new_image']['tmp_name'], $uploadFile)) {
            $image = $filename;
        } else {
            $error = 'Failed to upload new image.';
        }
    }
    
    if(!$error) {
        $stmt = $mysqli->prepare("UPDATE universities SET name = ?, description = ?, established_year = ?, image = ? WHERE id = ?");
        $stmt->bind_param('ssisi', $name, $description, $established_year, $image, $id);
        
        if($stmt->execute()) {
            header('Location: universities.php?success=edit');
            exit;
        } else {
            $error = 'Error updating university: ' . $stmt->error;
        }
        $stmt->close();
    }
}
$mysqli->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit University - EduPool Admin</title>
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
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #495057;
        }
        .form-group input, 
        .form-group textarea, 
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ced4da;
            border-radius: 5px;
            font-size: 16px;
        }
        .form-group textarea {
            min-height: 150px;
        }
        .form-group input:focus, 
        .form-group textarea:focus, 
        .form-group select:focus {
            border-color: #007BFF;
            outline: none;
            box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
        }
        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            margin-top: 30px;
        }
        .error {
            color: #dc3545;
            margin-bottom: 20px;
            padding: 15px;
            background: #f8d7da;
            border-radius: 5px;
        }
        .current-image {
            max-width: 200px;
            margin-top: 10px;
            border-radius: 5px;
        }
        .image-preview {
            max-width: 200px;
            margin-top: 15px;
            display: none;
        }
        .image-preview img {
            max-width: 100%;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <?php require_once 'includes/header.php'; ?>
    
    <section class="section">
        <div class="container">
            <div class="admin-header">
                <h1>Edit University</h1>
                <a href="universities.php" class="btn">Back to List</a>
            </div>
            
            <?php if($error): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="admin-form">
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="name">University Name *</label>
                        <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($university['name']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea name="description" id="description"><?php echo htmlspecialchars($university['description']); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="established_year">Established Year *</label>
                        <input type="number" name="established_year" id="established_year" min="1800" max="<?php echo date('Y'); ?>" value="<?php echo $university['established_year']; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Current Image</label>
                        <?php if($university['image']): ?>
                            <img src="../uploads/<?php echo $university['image']; ?>" alt="Current Image" class="current-image">
                        <?php else: ?>
                            <p>No image uploaded</p>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="new_image">Upload New Image</label>
                        <input type="file" name="new_image" id="new_image" accept="image/*">
                        <div class="image-preview" id="imagePreview">
                            <img src="" alt="Image Preview">
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="reset" class="btn" style="background: #6c757d;">Reset</button>
                        <button type="submit" class="btn">Update University</button>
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
        
        imageInput.addEventListener('change', function() {
            const file = this.files[0];
            if(file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.querySelector('img').src = e.target.result;
                    imagePreview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            } else {
                imagePreview.style.display = 'none';
            }
        });
    </script>
</body>
</html>