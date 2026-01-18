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

// Handle form submission
if($_POST) {
    $name = trim($_POST['name']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $phone = trim($_POST['phone']);
    $bio = trim($_POST['bio']);
    $role = $_POST['role'];
    
    // Validation
    if(empty($name) || empty($username) || empty($email) || empty($password) || empty($role)) {
        $error = 'Please fill in all required fields.';
    } elseif($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } elseif(strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long.';
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif(strlen($username) < 3) {
        $error = 'Username must be at least 3 characters long.';
    } elseif(!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $error = 'Username can only contain letters, numbers, and underscores.';
    } else {
        // Check if email already exists
        $check_email_query = "SELECT id FROM users WHERE email = ?";
        $check_email_stmt = $mysqli->prepare($check_email_query);
        $check_email_stmt->bind_param("s", $email);
        $check_email_stmt->execute();
        $email_result = $check_email_stmt->get_result();
        
        // Check if username already exists
        $check_username_query = "SELECT id FROM users WHERE username = ?";
        $check_username_stmt = $mysqli->prepare($check_username_query);
        $check_username_stmt->bind_param("s", $username);
        $check_username_stmt->execute();
        $username_result = $check_username_stmt->get_result();
        
        if($email_result->num_rows > 0) {
            $error = 'Email address already exists.';
        } elseif($username_result->num_rows > 0) {
            $error = 'Username already exists.';
        } else {
            // Check if bio column exists
            $check_bio_query = "SHOW COLUMNS FROM users LIKE 'bio'";
            $bio_exists = $mysqli->query($check_bio_query)->num_rows > 0;
            
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert user
            if($bio_exists) {
                $insert_query = "INSERT INTO users (name, username, email, password, phone, bio, role, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";
                $stmt = $mysqli->prepare($insert_query);
                $stmt->bind_param("sssssss", $name, $username, $email, $hashed_password, $phone, $bio, $role);
            } else {
                $insert_query = "INSERT INTO users (name, username, email, password, phone, role, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())";
                $stmt = $mysqli->prepare($insert_query);
                $stmt->bind_param("ssssss", $name, $username, $email, $hashed_password, $phone, $role);
            }
            
            if($stmt->execute()) {
                $stmt->close();
                $check_email_stmt->close();
                $check_username_stmt->close();
                
                // Clean output buffer and redirect
                ob_end_clean();
                header('Location: users.php?success=add');
                exit;
            } else {
                $error = 'Error adding user: ' . $mysqli->error;
            }
        }
        $check_email_stmt->close();
        $check_username_stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New User - EduPool Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .password-strength {
            margin-top: 5px;
            font-size: 12px;
        }
        .strength-weak { color: #dc3545; }
        .strength-medium { color: #ffc107; }
        .strength-strong { color: #28a745; }
        .password-toggle {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6c757d;
        }
        .password-field {
            position: relative;
        }
        .password-field input {
            padding-right: 40px;
        }
    </style>
</head>
<body>
    <?php require_once 'includes/header.php'; ?>
    
    <section class="section">
        <div class="container admin-container">
            <div class="admin-header">
                <h1>Add New User</h1>
                <a href="users.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back to List</a>
            </div>
            
            <?php if($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <div class="admin-form">
                <form method="POST" id="userForm">
                    <div class="form-section">
                        <div class="section-title">
                            <i class="fas fa-user"></i>
                            <h2>User Information</h2>
                        </div>
                        
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="name">Full Name *</label>
                                <input type="text" name="name" id="name" required placeholder="Enter full name" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="username">Username *</label>
                                <input type="text" name="username" id="username" required placeholder="Enter username" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                                <small class="form-text">Only letters, numbers, and underscores allowed. Minimum 3 characters.</small>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" name="email" id="email" required placeholder="Enter email address" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                        </div>
                        
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="phone">Phone Number</label>
                                <input type="tel" name="phone" id="phone" placeholder="Enter phone number" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="role">User Role *</label>
                                <select name="role" id="role" required>
                                    <option value="">Select Role</option>
                                    <option value="user" <?php echo (isset($_POST['role']) && $_POST['role'] == 'user') ? 'selected' : ''; ?>>Regular User</option>
                                    <option value="admin" <?php echo (isset($_POST['role']) && $_POST['role'] == 'admin') ? 'selected' : ''; ?>>Administrator</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="bio">Bio/Description</label>
                            <textarea name="bio" id="bio" placeholder="Enter user bio or description..."><?php echo isset($_POST['bio']) ? htmlspecialchars($_POST['bio']) : ''; ?></textarea>
                        </div>
                    </div>
                    
                    <div class="form-section">
                        <div class="section-title">
                            <i class="fas fa-lock"></i>
                            <h2>Security</h2>
                        </div>
                        
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="password">Password *</label>
                                <div class="password-field">
                                    <input type="password" name="password" id="password" required placeholder="Enter password" minlength="6">
                                    <i class="fas fa-eye password-toggle" onclick="togglePassword('password')"></i>
                                </div>
                                <div class="password-strength" id="passwordStrength"></div>
                            </div>
                            
                            <div class="form-group">
                                <label for="confirm_password">Confirm Password *</label>
                                <div class="password-field">
                                    <input type="password" name="confirm_password" id="confirm_password" required placeholder="Confirm password" minlength="6">
                                    <i class="fas fa-eye password-toggle" onclick="togglePassword('confirm_password')"></i>
                                </div>
                                <div id="passwordMatch"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="reset" class="btn btn-secondary"><i class="fas fa-redo"></i> Reset Form</button>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Add User</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
    
    <?php require_once 'includes/footer.php'; ?>
    
    <script>
        // Password visibility toggle
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const icon = field.nextElementSibling;
            
            if (field.type === 'password') {
                field.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                field.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
        
        // Password strength checker
        function checkPasswordStrength(password) {
            let strength = 0;
            let feedback = [];
            
            if (password.length >= 8) strength++;
            else feedback.push('At least 8 characters');
            
            if (/[a-z]/.test(password)) strength++;
            else feedback.push('Lowercase letter');
            
            if (/[A-Z]/.test(password)) strength++;
            else feedback.push('Uppercase letter');
            
            if (/[0-9]/.test(password)) strength++;
            else feedback.push('Number');
            
            if (/[^A-Za-z0-9]/.test(password)) strength++;
            else feedback.push('Special character');
            
            return { strength, feedback };
        }
        
        // Password strength indicator
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const strengthDiv = document.getElementById('passwordStrength');
            
            if (password.length === 0) {
                strengthDiv.innerHTML = '';
                return;
            }
            
            const result = checkPasswordStrength(password);
            let strengthText = '';
            let strengthClass = '';
            
            if (result.strength <= 2) {
                strengthText = 'Weak';
                strengthClass = 'strength-weak';
            } else if (result.strength <= 3) {
                strengthText = 'Medium';
                strengthClass = 'strength-medium';
            } else {
                strengthText = 'Strong';
                strengthClass = 'strength-strong';
            }
            
            strengthDiv.innerHTML = `<span class="${strengthClass}">Password Strength: ${strengthText}</span>`;
            
            if (result.feedback.length > 0) {
                strengthDiv.innerHTML += `<br><small>Missing: ${result.feedback.join(', ')}</small>`;
            }
        });
        
        // Password match checker
        function checkPasswordMatch() {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            const matchDiv = document.getElementById('passwordMatch');
            
            if (confirmPassword.length === 0) {
                matchDiv.innerHTML = '';
                return;
            }
            
            if (password === confirmPassword) {
                matchDiv.innerHTML = '<small style="color: #28a745;"><i class="fas fa-check"></i> Passwords match</small>';
            } else {
                matchDiv.innerHTML = '<small style="color: #dc3545;"><i class="fas fa-times"></i> Passwords do not match</small>';
            }
        }
        
        document.getElementById('confirm_password').addEventListener('input', checkPasswordMatch);
        document.getElementById('password').addEventListener('input', checkPasswordMatch);
        
        // Form validation
        document.getElementById('userForm').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            
            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Passwords do not match!');
                return false;
            }
            
            if (password.length < 6) {
                e.preventDefault();
                alert('Password must be at least 6 characters long!');
                return false;
            }
        });
    </script>
</body>
</html>
