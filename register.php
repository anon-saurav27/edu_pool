<?php
require_once 'includes/db_connect.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';

if ($_POST) {
    $name = trim($_POST['name']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $phone = trim($_POST['phone']);
    
    // Validation
    if (empty($name) || empty($username) || empty($password) || empty($confirm_password)) {
        $error = 'Please fill in all required fields.';
    } elseif (strlen($username) < 3) {
        $error = 'Username must be at least 3 characters long.';
    } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $error = 'Username can only contain letters, numbers, and underscores.';
    } elseif (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } else {
        // Check if username already exists
        $check_query = "SELECT id FROM users WHERE username = ?";
        $stmt = $mysqli->prepare($check_query);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $error = 'This username is already taken. Please choose another.';
        } else {
            // Check if email already exists (if provided)
            if (!empty($email)) {
                $check_email_query = "SELECT id FROM users WHERE email = ?";
                $stmt = $mysqli->prepare($check_email_query);
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $email_result = $stmt->get_result();
                
                if ($email_result->num_rows > 0) {
                    $error = 'An account with this email already exists.';
                }
            }
            
            if (!$error) {
                // Create new user
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $insert_query = "INSERT INTO users (name, username, email, password, phone, created_at) VALUES (?, ?, ?, ?, ?, NOW())";
                $stmt = $mysqli->prepare($insert_query);
                $stmt->bind_param("sssss", $name, $username, $email, $hashed_password, $phone);
                
                if ($stmt->execute()) {
                    $success = 'Account created successfully! You can now log in with your username.';
                    // Optionally auto-login the user
                    // $_SESSION['user_id'] = $mysqli->insert_id;
                    // $_SESSION['user_name'] = $name;
                    // $_SESSION['user_username'] = $username;
                    // $_SESSION['user_email'] = $email;
                    // header('Location: index.php');
                    // exit;
                } else {
                    $error = 'Error creating account. Please try again.';
                }
            }
        }
    }
}

require_once 'includes/header.php';
?>

<!-- Registration Section -->
<section class="min-h-screen bg-gradient-to-br from-green-50 to-blue-100 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <!-- Header -->
        <div class="text-center">
            <div class="mx-auto h-20 w-20 bg-green-600 rounded-full flex items-center justify-center mb-6">
                <i class="fas fa-user-plus text-3xl text-white"></i>
            </div>
            <h2 class="text-3xl font-bold text-gray-900 mb-2">Create Account</h2>
            <p class="text-gray-600">Join EduPool and start your educational journey</p>
        </div>

        <!-- Registration Form -->
        <div class="bg-white rounded-2xl shadow-xl p-8">
            <?php if ($error): ?>
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6 flex items-center">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center">
                    <i class="fas fa-check-circle mr-2"></i>
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="" class="space-y-6">
                <!-- Name Field -->
                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-user mr-2 text-green-500"></i>
                        Full Name *
                    </label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        required
                        value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-300 bg-gray-50 focus:bg-white"
                        placeholder="Enter your full name"
                    >
                </div>

                <!-- Username Field -->
                <div>
                    <label for="username" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-at mr-2 text-green-500"></i>
                        Username *
                    </label>
                    <input 
                        type="text" 
                        id="username" 
                        name="username" 
                        required
                        value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-300 bg-gray-50 focus:bg-white"
                        placeholder="Choose a unique username"
                    >
                    <div id="userName-error" class="mt-1 text-xs text-red-600 hidden">
                         <i class="fas fa-exclamation-circle mr-1"></i>
                    Only letters, numbers, and underscores allowed. Minimum 3 characters.    
                    
                    </div>
                   
                </div>

                <!-- Email Field -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-envelope mr-2 text-green-500"></i>
                        Email Address
                    </label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-300 bg-gray-50 focus:bg-white"
                        placeholder="Enter your email address (optional)"
                    >
                    <div id="email-error" class="mt-1 text-xs text-red-600 hidden ">
                        <i class="fas fa-exclamation-circle mr-1"></i>
                        Please enter a valid email address
                    </div>
                    <div id="email-help" class="mt-1 text-xs text-gray-500">
                        Email is optional but recommended for account recovery
                    </div>
                </div>

                <!-- Phone Field -->
                <div>
                    <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-phone mr-2 text-green-500"></i>
                        Phone Number
                    </label>
                    <input 
                        type="tel" 
                        id="phone" 
                        name="phone"
                        value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-300 bg-gray-50 focus:bg-white"
                        placeholder="Enter your phone number"
                    >
                </div>

                <!-- Password Field -->
                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-lock mr-2 text-green-500"></i>
                        Password *
                    </label>
                    <div class="relative">
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-300 bg-gray-50 focus:bg-white pr-12"
                            placeholder="Create a password (min. 6 characters)"
                        >
                        <button 
                            type="button" 
                            onclick="togglePassword('password', 'password-icon')" 
                            class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700 transition-colors duration-300"
                        >
                            <i id="password-icon" class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div id="password-error" class="mt-1 text-xs text-red-600 hidden">
                        <i class="fas fa-exclamation-circle mr-1"></i>
                        <span id="password-error-text">Password requirements not met</span>
                    </div>
                    <div id="password-help" class="mt-1 text-xs text-gray-500">
                        Password must be at least 6 characters long
                    </div>
                </div>

                <!-- Confirm Password Field -->
                <div>
                    <label for="confirm_password" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-lock mr-2 text-green-500"></i>
                        Confirm Password *
                    </label>
                    <div class="relative">
                        <input 
                            type="password" 
                            id="confirm_password" 
                            name="confirm_password" 
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-300 bg-gray-50 focus:bg-white pr-12"
                            placeholder="Confirm your password"
                        >
                        <button 
                            type="button" 
                            onclick="togglePassword('confirm_password', 'confirm-password-icon')" 
                            class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700 transition-colors duration-300"
                        >
                            <i id="confirm-password-icon" class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div id="confirm-password-error" class="mt-1 text-xs text-red-600 hidden">
                        <i class="fas fa-exclamation-circle mr-1"></i>
                        Passwords do not match
                    </div>
                </div>

                <!-- Terms and Conditions -->
                <div class="flex items-start">
                    <input 
                        type="checkbox" 
                        id="terms" 
                        name="terms" 
                        required
                        class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded mt-1"
                    >
                    <label for="terms" class="ml-2 block text-sm text-gray-700">
                        I agree to the 
                        <a href="#" class="text-green-600 hover:text-green-700 font-medium transition-colors duration-300">Terms of Service</a> 
                        and 
                        <a href="#" class="text-green-600 hover:text-green-700 font-medium transition-colors duration-300">Privacy Policy</a>
                    </label>
                </div>

                <!-- Submit Button -->
                <button 
                    type="submit" 
                    class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-3 px-4 rounded-lg transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl flex items-center justify-center"
                >
                    <i class="fas fa-user-plus mr-2"></i>
                    Create Account
                </button>
            </form>

            <!-- Divider -->
            <div class="mt-8 pt-6 border-t border-gray-200">
                <p class="text-center text-gray-600">
                    Already have an account? 
                    <a href="./login.php" class="text-green-600 hover:text-green-700 font-semibold transition-colors duration-300">
                        Sign in here
                    </a>
                </p>
            </div>

          
        </div>

        <!-- Back to Home -->
        <div class="text-center">
            <a href="index.php" class="text-green-600 hover:text-green-700 font-medium transition-colors duration-300 flex items-center justify-center">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Home
            </a>
        </div>
    </div>
</section>

<script>
function togglePassword(fieldId, iconId) {
    const passwordField = document.getElementById(fieldId);
    const passwordIcon = document.getElementById(iconId);
    
    if (passwordField.type === 'password') {
        passwordField.type = 'text';
        passwordIcon.classList.remove('fa-eye');
        passwordIcon.classList.add('fa-eye-slash');
    } else {
        passwordField.type = 'password';
        passwordIcon.classList.remove('fa-eye-slash');
        passwordIcon.classList.add('fa-eye');
    }
}

// Email validation function
function validateEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

// Email validation function
function validateUserName(username) {
    const userNameRegex = /^[A-Za-z0-9_]{3,}$/;

    return userNameRegex.test(username);
}

// Password validation function
function validatePassword(password) {
    const errors = [];
    if (password.length < 6) {
        errors.push('Password must be at least 6 characters long');
    }
    return errors;
}

// Phno validation function
function validatePhone(phone) {
   
    const phoneRegex = /^(?:$|9[78][0-9]{8})$/;


    return phoneRegex.test(phone);
}

// Real-time email validation
document.getElementById('email').addEventListener('input', function() {
    const email = this.value.trim();
    const emailError = document.getElementById('email-error');
    const emailHelp = document.getElementById('email-help');
    
    if (email.length > 0 && !validateEmail(email)) {
        // Show error styling
        this.classList.remove('border-gray-300', 'bg-gray-50');
        this.classList.add('border-red-500', 'bg-red-50');
        emailError.classList.remove('hidden');
        emailHelp.classList.add('hidden');
    } else {
        // Remove error styling
        this.classList.remove('border-red-500', 'bg-red-50');
        this.classList.add('border-gray-300', 'bg-gray-50');
        emailError.classList.add('hidden');
        emailHelp.classList.remove('hidden');
    }
});





// Real-time password validation
document.getElementById('password').addEventListener('input', function() {
    const password = this.value;
    const confirmPassword = document.getElementById('confirm_password').value;
    const passwordError = document.getElementById('password-error');
    const passwordErrorText = document.getElementById('password-error-text');
    const passwordHelp = document.getElementById('password-help');
    
    const errors = validatePassword(password);
    
    if (errors.length > 0) {
        // Show error styling
        this.classList.remove('border-gray-300', 'bg-gray-50');
        this.classList.add('border-red-500', 'bg-red-50');
        passwordErrorText.textContent = errors[0];
        passwordError.classList.remove('hidden');
        passwordHelp.classList.add('hidden');
    } else {
        // Remove error styling
        this.classList.remove('border-red-500', 'bg-red-50');
        this.classList.add('border-gray-300', 'bg-gray-50');
        passwordError.classList.add('hidden');
        passwordHelp.classList.remove('hidden');
    }
    
    // Check password match for confirm password field
    if (confirmPassword && password !== confirmPassword) {
        const confirmPasswordError = document.getElementById('confirm-password-error');
        document.getElementById('confirm_password').classList.remove('border-gray-300', 'bg-gray-50');
        document.getElementById('confirm_password').classList.add('border-red-500', 'bg-red-50');
        confirmPasswordError.classList.remove('hidden');
    } else if (confirmPassword) {
        const confirmPasswordError = document.getElementById('confirm-password-error');
        document.getElementById('confirm_password').classList.remove('border-red-500', 'bg-red-50');
        document.getElementById('confirm_password').classList.add('border-gray-300', 'bg-gray-50');
        confirmPasswordError.classList.add('hidden');
    }
});

document.getElementById('confirm_password').addEventListener('input', function() {
    const password = document.getElementById('password').value;
    const confirmPassword = this.value;
    const confirmPasswordError = document.getElementById('confirm-password-error');
    
    if (password !== confirmPassword) {
        // Show error styling
        this.classList.remove('border-gray-300', 'bg-gray-50');
        this.classList.add('border-red-500', 'bg-red-50');
        confirmPasswordError.classList.remove('hidden');
    } else {
        // Remove error styling
        this.classList.remove('border-red-500', 'bg-red-50');
        this.classList.add('border-gray-300', 'bg-gray-50');
        confirmPasswordError.classList.add('hidden');
    }
});

// Username validation
document.getElementById('username').addEventListener('input', function() {
    const username = this.value;
    const usernameRegex = /^[a-zA-Z0-9_]+$/;
    
    if (username.length > 0 && username.length < 3) {
        this.classList.add('border-red-500');
    } else if (username.length > 0 && !usernameRegex.test(username)) {
        this.classList.add('border-red-500');
    } else {
        this.classList.remove('border-red-500');
    }
});

// Form validation
document.querySelector('form').addEventListener('submit', function(e) {
    const name = document.getElementById('name').value.trim();
    const username = document.getElementById('username').value.trim();
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm_password').value;
    const terms = document.getElementById('terms').checked;
    
    if (!name || !username || !password || !confirmPassword) {
        e.preventDefault();
        alert('Please fill in all required fields.');
        return false;
    }
    
    // Username validation
    if (username.length < 3) {
        e.preventDefault();
        alert('Username must be at least 3 characters long.');
        return false;
    }
    
    const usernameRegex = /^[a-zA-Z0-9_]+$/;
    if (!usernameRegex.test(username)) {
        e.preventDefault();
        alert('Username can only contain letters, numbers, and underscores.');
        return false;
    }
    
    // Email validation (only if provided)
    if (email && email.length > 0) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            e.preventDefault();
            alert('Please enter a valid email address.');
            return false;
        }
    }
    
    // Password validation
    if (password.length < 6) {
        e.preventDefault();
        alert('Password must be at least 6 characters long.');
        return false;
    }
    
    if (password !== confirmPassword) {
        e.preventDefault();
        alert('Passwords do not match.');
        return false;
    }
    
    if (!terms) {
        e.preventDefault();
        alert('Please accept the Terms of Service and Privacy Policy.');
        return false;
    }
});
</script>

<?php require_once 'includes/footer.php'; ?>
