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

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $established_year = (int)$_POST['established_year'];
    
    // Validation
    if(empty($name) || empty($established_year)) {
        $error = 'Please fill in all required fields.';
    } else {
        // Handle image upload
        $image = null;
        if(isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $filename = $_FILES['image']['name'];
            $filetype = pathinfo($filename, PATHINFO_EXTENSION);
            
            if(in_array(strtolower($filetype), $allowed)) {
                $uploadDir = '../uploads/';
                $image_name = 'university_' . time() . '.' . $filetype;
                $uploadFile = $uploadDir . $image_name;
                
                if(move_uploaded_file($_FILES['image']['tmp_name'], $uploadFile)) {
                    $image = $image_name;
                } else {
                    $error = 'Failed to upload image.';
                }
            } else {
                $error = 'Invalid image format. Please use JPG, JPEG, PNG, or GIF.';
            }
        }
        
        if(!$error) {
            $stmt = $mysqli->prepare("INSERT INTO universities (name, description, established_year, image, created_at) VALUES (?, ?, ?, ?, NOW())");
            $stmt->bind_param('ssis', $name, $description, $established_year, $image);
            
            if($stmt->execute()) {
                // Clean output buffer and redirect
                ob_end_clean();
                header('Location: universities.php?success=add');
                exit;
            } else {
                $error = 'Error saving university: ' . $stmt->error;
            }
            $stmt->close();
        }
    }
}

require_once 'includes/header.php';
?>

<main class="flex-1">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <h1 class="text-3xl font-bold text-gray-900">Add New University</h1>
                <a href="universities.php" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-300 flex items-center gap-2">
                    <i class="fas fa-arrow-left"></i>
                    Back to List
                </a>
            </div>
        </div>
        
        <!-- Error Message -->
        <?php if($error): ?>
            <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6">
                <div class="flex">
                    <i class="fas fa-exclamation-circle text-red-500 mr-3 mt-1"></i>
                    <p class="text-red-700"><?php echo htmlspecialchars($error); ?></p>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Form -->
        <div class="bg-white rounded-xl shadow-lg p-8">
            <form method="POST" enctype="multipart/form-data" class="space-y-6">
                <!-- University Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                        University Name *
                    </label>
                    <input 
                        type="text" 
                        name="name" 
                        id="name" 
                        required
                        value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-300"
                        placeholder="Enter university name"
                    >
                </div>
                
                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                        Description
                    </label>
                    <textarea 
                        name="description" 
                        id="description"
                        rows="4"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-300"
                        placeholder="Enter university description"
                    ><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
                </div>
                
                <!-- Established Year -->
                <div>
                    <label for="established_year" class="block text-sm font-medium text-gray-700 mb-2">
                        Established Year *
                    </label>
                    <input 
                        type="number" 
                        name="established_year" 
                        id="established_year" 
                        min="1800" 
                        max="<?php echo date('Y'); ?>" 
                        required
                        value="<?php echo isset($_POST['established_year']) ? htmlspecialchars($_POST['established_year']) : ''; ?>"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-300"
                        placeholder="e.g., 1950"
                    >
                </div>
                
                <!-- University Image -->
                <div>
                    <label for="image" class="block text-sm font-medium text-gray-700 mb-2">
                        University Image
                    </label>
                    <div class="flex items-center space-x-4">
                        <label for="image" class="bg-blue-50 hover:bg-blue-100 text-blue-600 px-4 py-2 rounded-lg cursor-pointer transition-colors duration-300 flex items-center gap-2">
                            <i class="fas fa-upload"></i>
                            Choose Image
                        </label>
                        <input 
                            type="file" 
                            name="image" 
                            id="image" 
                            accept="image/*"
                            class="hidden"
                        >
                        <span id="fileName" class="text-sm text-gray-500">No file chosen</span>
                    </div>
                    <div class="mt-4">
                        <div id="imagePreview" class="hidden">
                            <img src="" alt="Preview" class="max-w-xs rounded-lg shadow-md">
                        </div>
                    </div>
                </div>
                
                <!-- Form Actions -->
                <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                    <button 
                        type="reset" 
                        class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg font-medium transition-colors duration-300"
                    >
                        <i class="fas fa-redo mr-2"></i>
                        Reset
                    </button>
                    <button 
                        type="submit" 
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition-colors duration-300"
                    >
                        <i class="fas fa-plus mr-2"></i>
                        Add University
                    </button>
                </div>
            </form>
        </div>
    </div>
</main>

<?php require_once 'includes/footer.php'; ?>

<script>
    // Image preview functionality
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('imagePreview');
    const fileName = document.getElementById('fileName');
    
    imageInput.addEventListener('change', function() {
        const file = this.files[0];
        if(file) {
            fileName.textContent = file.name;
            
            const reader = new FileReader();
            reader.onload = function(e) {
                imagePreview.querySelector('img').src = e.target.result;
                imagePreview.classList.remove('hidden');
            }
            reader.readAsDataURL(file);
        } else {
            fileName.textContent = 'No file chosen';
            imagePreview.classList.add('hidden');
        }
    });
    
    // Form validation
    document.querySelector('form').addEventListener('submit', function(e) {
        const name = document.getElementById('name').value.trim();
        const year = document.getElementById('established_year').value;
        
        if(!name) {
            e.preventDefault();
            alert('Please enter university name');
            return false;
        }
        
        if(!year || year < 1800 || year > new Date().getFullYear()) {
            e.preventDefault();
            alert('Please enter a valid established year');
            return false;
        }
    });
</script>
