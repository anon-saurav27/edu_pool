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

// Get user ID from URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if($id <= 0) {
    header('Location: users.php');
    exit;
}

// Fetch user details
$user_query = "SELECT * FROM users WHERE id = ?";
$stmt = $mysqli->prepare($user_query);
$stmt->bind_param("i", $id);
$stmt->execute();
$user_result = $stmt->get_result();
$user = $user_result->fetch_assoc();
$stmt->close();

if(!$user) {
    header('Location: users.php');
    exit;
}

// Handle form submission
if($_POST) {
    $name = trim($_POST['name']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $bio = trim($_POST['bio']);
    $role = $_POST['role'];
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    
    // Validation
    if(empty($name) || empty($username) || empty($email) || empty($role)) {
        $error = 'Please fill in all required fields.';
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif(strlen($username) < 3) {
        $error = 'Username must be at least 3 characters long.';
    } elseif(!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $error = 'Username can only contain letters, numbers, and underscores.';
    } elseif(!empty($password) && $password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } elseif(!empty($password) && strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long.';
    } else {
        // Check if email already exists (excluding current user)
        $check_email_query = "SELECT id FROM users WHERE email = ? AND id != ?";
        $check_email_stmt = $mysqli->prepare($check_email_query);
        $check_email_stmt->bind_param("si", $email, $id);
        $check_email_stmt->execute();
        $email_result = $check_email_stmt->get_result();
        
        // Check if username already exists (excluding current user)
        $check_username_query = "SELECT id FROM users WHERE username = ? AND id != ?";
        $check_username_stmt = $mysqli->prepare($check_username_query);
        $check_username_stmt->bind_param("si", $username, $id);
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
            
            // Update user
            if(!empty($password)) {
                // Update with new password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                if($bio_exists) {
                    $update_query = "UPDATE users SET name = ?, username = ?, email = ?, password = ?, phone = ?, bio = ?, role = ?, updated_at = NOW() WHERE id = ?";
                    $stmt = $mysqli->prepare($update_query);
                    $stmt->bind_param("sssssssi", $name, $username, $email, $hashed_password, $phone, $bio, $role, $id);
                } else {
                    $update_query = "UPDATE users SET name = ?, username = ?, email = ?, password = ?, phone = ?, role = ? WHERE id = ?";
                    $stmt = $mysqli->prepare($update_query);
                    $stmt->bind_param("ssssssi", $name, $username, $email, $hashed_password, $phone, $role, $id);
                }
            } else {
                // Update without changing password
                if($bio_exists) {
                    $update_query = "UPDATE users SET name = ?, username = ?, email = ?, phone = ?, bio = ?, role = ?, updated_at = NOW() WHERE id = ?";
                    $stmt = $mysqli->prepare($update_query);
                    $stmt->bind_param("ssssssi", $name, $username, $email, $phone, $bio, $role, $id);
                } else {
                    $update_query = "UPDATE users SET name = ?, username = ?, email = ?, phone = ?, role = ? WHERE id = ?";
                    $stmt = $mysqli->prepare($update_query);
                    $stmt->bind_param("sssssi", $name, $username, $email, $phone, $role, $id);
                }
            }
            
            if($stmt->execute()) {
                $stmt->close();
                $check_email_stmt->close();
                $check_username_stmt->close();
                
                // Clean output buffer and redirect
                ob_end_clean();
                header('Location: users.php?success=edit');
                exit;
            } else {
                $error = 'Error updating user: ' . $mysqli->error;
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
    <title>Edit User - EduPool Admin</title>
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
        .password-note {
            background: #e9ecef;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            font-size: 14px;
            color: #495057;
        }
        .user-info-card {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .user-info-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        .user-info-label {
            font-weight: 600;
            color: #495057;
        }
        .user-info-value {
            color: #6c757d;
        }
    </style>
</head>
<body>
    <?php require_once 'includes/header.php'; ?>
    
    <section class="section">
        <div class="container admin-container">
            <div class="admin-header">
                <h1>Edit User</h1>
                <a href="users.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back to List</a>
            </div>
            
            <?php if($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <!-- Current User Info -->
            <div class="user-info-card">
                <h3><i class="fas fa-info-circle"></i> Current User Information</h3>
                <div class="user-info-item">
                    <span class="user-info-label">User ID:</span>
                    <span class="user-info-value"><?php echo $user['id']; ?></span>
                </div>
                <div class="user-info-item">
                    <span class="user-info-label">Created:</span>
                    <span class="user-info-value"><?php echo date('M d, Y g:i A', strtotime($user['created_at'])); ?></span>
                </div>
                <?php if($user['updated_at']): ?>
                <div class="user-info-item">
                    <span class="user-info-label">Last Updated:</span>
                    <span class="user-info-value"><?php echo date('M d, Y g:i A', strtotime($user['updated_at'])); ?></span>
                </div>
                <?php endif; ?>
            </div>
            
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
                                <input type="text" name="name" id="name" required placeholder="Enter full name" value="<?php echo htmlspecialchars($user['name']); ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="username">Username *</label>
                                <input type="text" name="username" id="username" required placeholder="Enter username" value="<?php echo htmlspecialchars($user['username']); ?>">
                                <small class="form-text">Only letters, numbers, and underscores allowed. Minimum 3 characters.</small>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" name="email" id="email" required placeholder="Enter email address" value="<?php echo htmlspecialchars($user['email']); ?>">
                        </div>
                        
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="phone">Phone Number</label>
                                <input type="tel" name="phone" id="phone" placeholder="Enter phone number" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="role">User Role *</label>
                                <select name="role" id="role" required>
                                    <option value="">Select Role</option>
                                    <option value="user" <?php echo $user['role'] == 'user' ? 'selected' : ''; ?>>Regular User</option>
                                    <option value="admin" <?php echo $user['role'] == 'admin' ? 'selected' : ''; ?>>Administrator</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="bio">Bio/Description</label>
                            <textarea name="bio" id="bio" placeholder="Enter user bio or description..."><?php echo htmlspecialchars($user['bio'] ?? ''); ?></textarea>
                        </div>
                    </div>
                    
                    <div class="form-section">
                        <div class="section-title">
                            <i class="fas fa-lock"></i>
                            <h2>Change Password (Optional)</h2>
                        </div>
                        
                        <div class="password-note">
                            <i class="fas fa-info-circle"></i> Leave password fields empty if you don't want to change the password.
                        </div>
                        
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="password">New Password</label>
                                <div class="password-field">
                                    <input type="password" name="password" id="password" placeholder="Enter new password" minlength="6">
                                    <i class="fas fa-eye password-toggle" onclick="togglePassword('password')"></i>
                                </div>
                                <div class="password-strength" id="passwordStrength"></div>
                            </div>
                            
                            <div class="form-group">
                                <label for="confirm_password">Confirm New Password</label>
                                <div class="password-field">
                                    <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm new password" minlength="6">
                                    <i class="fas fa-eye password-toggle" onclick="togglePassword('confirm_password')"></i>
                                </div>
                                <div id="passwordMatch"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <a href="users.php" class="btn btn-secondary"><i class="fas fa-times"></i> Cancel</a>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update User</button>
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
            
            // Only validate passwords if they are not empty
            if (password.length > 0 || confirmPassword.length > 0) {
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
            }
        });
    </script>
</body>
</html>
