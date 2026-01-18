<?php
require_once 'includes/db_connect.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?redirect=profile.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Fetch user data
$user_query = "SELECT * FROM users WHERE id = ?";
$stmt = $mysqli->prepare($user_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user_result = $stmt->get_result();
$user = $user_result->fetch_assoc();

if (!$user) {
    session_destroy();
    header('Location: login.php');
    exit;
}

// Handle profile update
if ($_POST && isset($_POST['update_profile'])) {
    $name = trim($_POST['name']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $bio = trim($_POST['bio']);
    
    if (empty($name) || empty($username) || empty($email)) {
        $error = 'Name, username, and email are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($username) < 3) {
        $error = 'Username must be at least 3 characters long.';
    } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $error = 'Username can only contain letters, numbers, and underscores.';
    } else {
        // Check if email is already taken by another user
        $check_email_query = "SELECT id FROM users WHERE email = ? AND id != ?";
        $stmt = $mysqli->prepare($check_email_query);
        $stmt->bind_param("si", $email, $user_id);
        $stmt->execute();
        $email_result = $stmt->get_result();
        
        // Check if username is already taken by another user
        $check_username_query = "SELECT id FROM users WHERE username = ? AND id != ?";
        $stmt = $mysqli->prepare($check_username_query);
        $stmt->bind_param("si", $username, $user_id);
        $stmt->execute();
        $username_result = $stmt->get_result();
        
        if ($email_result->num_rows > 0) {
            $error = 'This email is already taken by another user.';
        } elseif ($username_result->num_rows > 0) {
            $error = 'This username is already taken by another user.';
        } else {
            // Update user profile
            $update_query = "UPDATE users SET name = ?, username = ?, email = ?, phone = ?, bio = ?, updated_at = NOW() WHERE id = ?";
            $stmt = $mysqli->prepare($update_query);
            $stmt->bind_param("sssssi", $name, $username, $email, $phone, $bio, $user_id);
            
            if ($stmt->execute()) {
                $success = 'Profile updated successfully!';
                $_SESSION['user_name'] = $name;
                $_SESSION['user_username'] = $username;
                $_SESSION['user_email'] = $email;
                
                // Refresh user data
                $stmt = $mysqli->prepare($user_query);
                $stmt->bind_param("i", $user_id);
                $stmt->execute();
                $user_result = $stmt->get_result();
                $user = $user_result->fetch_assoc();
            } else {
                $error = 'Error updating profile. Please try again.';
            }
        }
    }
}

// Handle password change
if ($_POST && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $error = 'Please fill in all password fields.';
    } elseif (strlen($new_password) < 6) {
        $error = 'New password must be at least 6 characters long.';
    } elseif ($new_password !== $confirm_password) {
        $error = 'New passwords do not match.';
    } elseif (!password_verify($current_password, $user['password'])) {
        $error = 'Current password is incorrect.';
    } else {
        // Update password
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $update_query = "UPDATE users SET password = ?, updated_at = NOW() WHERE id = ?";
        $stmt = $mysqli->prepare($update_query);
        $stmt->bind_param("si", $hashed_password, $user_id);
        
        if ($stmt->execute()) {
            $success = 'Password changed successfully!';
        } else {
            $error = 'Error changing password. Please try again.';
        }
    }
}

require_once 'includes/header.php';
?>

<!-- Profile Section -->
<section class="py-16 bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Page Header -->
        <div class="text-center mb-12">
            <div class="w-24 h-24 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-user text-3xl text-white"></i>
            </div>
            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">My Profile</h1>
            <p class="text-xl text-gray-600">Manage your account settings and preferences</p>
        </div>

        <!-- Alert Messages -->
        <?php if ($error): ?>
            <div class="bg-red-50 border border-red-200 text-red-700 px-6 py-4 rounded-lg mb-8 flex items-center">
                <i class="fas fa-exclamation-circle mr-3"></i>
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="bg-green-50 border border-green-200 text-green-700 px-6 py-4 rounded-lg mb-8 flex items-center">
                <i class="fas fa-check-circle mr-3"></i>
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Profile Sidebar -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-lg p-6 sticky top-8">
                    <div class="text-center mb-6">
                        <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-2xl font-bold text-white">
                                <?php echo strtoupper(substr($user['name'], 0, 2)); ?>
                            </span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900"><?php echo htmlspecialchars($user['name']); ?></h3>
                        <p class="text-gray-600"><?php echo htmlspecialchars($user['email']); ?></p>
                        <div class="mt-4 text-sm text-gray-500">
                            <p>Member since <?php echo date('F Y', strtotime($user['created_at'])); ?></p>
                        </div>
                    </div>

                    <!-- Profile Navigation -->
                    <nav class="space-y-2">
                        <a href="#profile-info" class="flex items-center px-4 py-3 text-blue-600 bg-blue-50 rounded-lg font-medium transition-colors duration-300">
                            <i class="fas fa-user mr-3"></i>
                            Profile Information
                        </a>
                        <a href="#change-password" class="flex items-center px-4 py-3 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-lg font-medium transition-colors duration-300">
                            <i class="fas fa-lock mr-3"></i>
                            Change Password
                        </a>
                        <a href="#account-settings" class="flex items-center px-4 py-3 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-lg font-medium transition-colors duration-300">
                            <i class="fas fa-cog mr-3"></i>
                            Account Settings
                        </a>
                    </nav>

                    <!-- Quick Actions -->
                    <div class="mt-8 pt-6 border-t border-gray-200">
                        <h4 class="text-sm font-semibold text-gray-900 mb-4">Quick Actions</h4>
                        <div class="space-y-2">
                            <a href="index.php" class="flex items-center px-4 py-2 text-gray-600 hover:text-blue-600 rounded-lg transition-colors duration-300">
                                <i class="fas fa-home mr-3"></i>
                                Back to Home
                            </a>
                            <a href="logout.php" class="flex items-center px-4 py-2 text-red-600 hover:text-red-700 rounded-lg transition-colors duration-300">
                                <i class="fas fa-sign-out-alt mr-3"></i>
                                Logout
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Profile Information -->
                <div id="profile-info" class="bg-white rounded-2xl shadow-lg p-8">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center mr-4">
                            <i class="fas fa-user text-xl text-white"></i>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-900">Profile Information</h2>
                    </div>

                    <form method="POST" action="" class="space-y-6">
                        <input type="hidden" name="update_profile" value="1">
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Name -->
                            <div>
                                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Full Name *
                                </label>
                                <input 
                                    type="text" 
                                    id="name" 
                                    name="name" 
                                    required
                                    value="<?php echo htmlspecialchars($user['name']); ?>"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300"
                                >
                            </div>

                            <!-- Username -->
                            <div>
                                <label for="username" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Username *
                                </label>
                                <input 
                                    type="text" 
                                    id="username" 
                                    name="username" 
                                    required
                                    value="<?php echo htmlspecialchars($user['username']); ?>"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300"
                                    placeholder="Enter your username"
                                >
                                <div class="mt-1 text-xs text-gray-500">
                                    Only letters, numbers, and underscores allowed. Minimum 3 characters.
                                </div>
                            </div>
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                                Email Address *
                            </label>
                            <input 
                                type="email" 
                                id="email" 
                                name="email" 
                                required
                                value="<?php echo htmlspecialchars($user['email']); ?>"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300"
                            >
                        </div>

                        <!-- Phone -->
                        <div>
                            <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">
                                Phone Number
                            </label>
                            <input 
                                type="tel" 
                                id="phone" 
                                name="phone"
                                value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300"
                            >
                        </div>

                        <!-- Bio -->
                        <div>
                            <label for="bio" class="block text-sm font-semibold text-gray-700 mb-2">
                                Bio
                            </label>
                            <textarea 
                                id="bio" 
                                name="bio" 
                                rows="4"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300"
                                placeholder="Tell us about yourself..."
                            ><?php echo htmlspecialchars($user['bio'] ?? ''); ?></textarea>
                        </div>

                        <button 
                            type="submit" 
                            class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl flex items-center"
                        >
                            <i class="fas fa-save mr-2"></i>
                            Update Profile
                        </button>
                    </form>
                </div>

                <!-- Change Password -->
                <div id="change-password" class="bg-white rounded-2xl shadow-lg p-8">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-green-600 rounded-full flex items-center justify-center mr-4">
                            <i class="fas fa-lock text-xl text-white"></i>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-900">Change Password</h2>
                    </div>

                    <form method="POST" action="" class="space-y-6">
                        <input type="hidden" name="change_password" value="1">
                        
                        <!-- Current Password -->
                        <div>
                            <label for="current_password" class="block text-sm font-semibold text-gray-700 mb-2">
                                Current Password *
                            </label>
                            <input 
                                type="password" 
                                id="current_password" 
                                name="current_password" 
                                required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-300"
                            >
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- New Password -->
                            <div>
                                <label for="new_password" class="block text-sm font-semibold text-gray-700 mb-2">
                                    New Password *
                                </label>
                                <input 
                                    type="password" 
                                    id="new_password" 
                                    name="new_password" 
                                    required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-300"
                                >
                                <div class="mt-1 text-xs text-gray-500">
                                    Minimum 6 characters
                                </div>
                            </div>

                            <!-- Confirm New Password -->
                            <div>
                                <label for="confirm_password" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Confirm New Password *
                                </label>
                                <input 
                                    type="password" 
                                    id="confirm_password" 
                                    name="confirm_password" 
                                    required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-300"
                                >
                            </div>
                        </div>

                        <button 
                            type="submit" 
                            class="bg-green-600 hover:bg-green-700 text-white font-semibold py-3 px-6 rounded-lg transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl flex items-center"
                        >
                            <i class="fas fa-key mr-2"></i>
                            Change Password
                        </button>
                    </form>
                </div>

                <!-- Account Settings -->
                <div id="account-settings" class="bg-white rounded-2xl shadow-lg p-8">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-purple-600 rounded-full flex items-center justify-center mr-4">
                            <i class="fas fa-cog text-xl text-white"></i>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-900">Account Settings</h2>
                    </div>

                    <div class="space-y-6">
                        <!-- Account Information -->
                        <div class="bg-gray-50 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Account Information</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                                <div>
                                    <span class="text-gray-600">Account Created:</span>
                                    <span class="font-medium text-gray-900 ml-2">
                                        <?php echo date('F j, Y', strtotime($user['created_at'])); ?>
                                    </span>
                                </div>
                                <div>
                                    <span class="text-gray-600">Last Updated:</span>
                                    <span class="font-medium text-gray-900 ml-2">
                                        <?php echo $user['updated_at'] ? date('F j, Y', strtotime($user['updated_at'])) : 'Never'; ?>
                                    </span>
                                </div>
                               
                                <div>
                                    <span class="text-gray-600">Account Status:</span>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 ml-2">
                                        Active
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Danger Zone -->
                        <div class="bg-red-50 border border-red-200 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-red-900 mb-4">Danger Zone</h3>
                            <p class="text-red-700 mb-4">
                                Once you delete your account, there is no going back. Please be certain.
                            </p>
                            <button 
                                type="button" 
                                onclick="confirmDeleteAccount()"
                                class="bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded-lg transition-all duration-300 flex items-center"
                            >
                                <i class="fas fa-trash mr-2"></i>
                                Delete Account
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Smooth scrolling for navigation links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Password confirmation validation
document.getElementById('confirm_password').addEventListener('input', function() {
    const newPassword = document.getElementById('new_password').value;
    const confirmPassword = this.value;
    
    if (newPassword !== confirmPassword) {
        this.classList.add('border-red-500');
    } else {
        this.classList.remove('border-red-500');
    }
});

// Delete account confirmation
function confirmDeleteAccount() {
    if (confirm('Are you sure you want to delete your account? This action cannot be undone.')) {
        if (confirm('This will permanently delete all your data. Are you absolutely sure?')) {
            // Here you would implement the account deletion logic
            alert('Account deletion feature will be implemented soon.');
        }
    }
}

// Form validation
document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', function(e) {
        const requiredFields = this.querySelectorAll('[required]');
        let isValid = true;
        
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                field.classList.add('border-red-500');
                isValid = false;
            } else {
                field.classList.remove('border-red-500');
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            alert('Please fill in all required fields.');
        }
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
