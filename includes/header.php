<?php
// Only start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// $basepath='/edu_pool/';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduPool - Find Your Perfect Education Path</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo (strpos($_SERVER['PHP_SELF'], '/pages/') !== false) ? '../assets/css/style.css' : 'assets/css/style.css'; ?>">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#007BFF',
                        'primary-dark': '#0069d9',
                        secondary: '#6c757d',
                        success: '#28a745',
                        danger: '#dc3545',
                        warning: '#ffc107',
                        info: '#17a2b8',
                        light: '#f8f9fa',
                        dark: '#343a40'
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50">
    <header class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex justify-between items-center py-4">
                <!-- Logo -->
                <a href="<?php echo (strpos($_SERVER['PHP_SELF'], '/pages/') !== false) ? '../index.php' : 'index.php'; ?>" class="text-2xl font-bold text-primary hover:text-primary-dark transition-colors duration-300">
                    Edu<span class="text-dark">Pool</span>
                </a>

                <!-- Desktop Navigation -->
                <ul class="hidden md:flex space-x-6 items-center">
                    <li><a href="<?php echo (strpos($_SERVER['PHP_SELF'], '/pages/') !== false) ? '../index.php' : 'index.php'; ?>" class="text-gray-700 hover:text-primary font-medium transition-colors duration-300 px-3 py-2 rounded-lg hover:bg-blue-50">Home</a></li>
                    <li><a href="<?php echo (strpos($_SERVER['PHP_SELF'], '/pages/') !== false) ? 'universities.php' : 'pages/universities.php'; ?>" class="text-gray-700 hover:text-primary font-medium transition-colors duration-300 px-3 py-2 rounded-lg hover:bg-blue-50">Universities</a></li>
                    <li><a href="<?php echo (strpos($_SERVER['PHP_SELF'], '/pages/') !== false) ? 'colleges.php' : 'pages/colleges.php'; ?>" class="text-gray-700 hover:text-primary font-medium transition-colors duration-300 px-3 py-2 rounded-lg hover:bg-blue-50">Colleges</a></li>
                    <li><a href="<?php echo (strpos($_SERVER['PHP_SELF'], '/pages/') !== false) ? 'courses.php' : 'pages/courses.php'; ?>" class="text-gray-700 hover:text-primary font-medium transition-colors duration-300 px-3 py-2 rounded-lg hover:bg-blue-50">Courses</a></li>
                    <li><a href="<?php echo (strpos($_SERVER['PHP_SELF'], '/pages/') !== false) ? '../about.php' : 'about.php'; ?>" class="text-gray-700 hover:text-primary font-medium transition-colors duration-300 px-3 py-2 rounded-lg hover:bg-blue-50">About</a></li>
                    <li><a href="<?php echo (strpos($_SERVER['PHP_SELF'], '/pages/') !== false) ? '../search.php' : 'search.php'; ?>" class="text-gray-700 hover:text-primary font-medium transition-colors duration-300 px-3 py-2 rounded-lg hover:bg-blue-50">Search</a></li>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li><a href="<?php echo (strpos($_SERVER['PHP_SELF'], '/pages/') !== false) ? '../profile.php' : 'profile.php'; ?>" class="text-gray-700 hover:text-primary font-medium transition-colors duration-300 px-3 py-2 rounded-lg hover:bg-blue-50">Profile</a></li>
                        <li><a href="<?php echo (strpos($_SERVER['PHP_SELF'], '/pages/') !== false) ? '../logout.php' : 'logout.php'; ?>" class="text-red-600 hover:text-red-700 font-medium transition-colors duration-300 px-3 py-2 rounded-lg hover:bg-red-50">Logout</a></li>
                    <?php else: ?>
                        <li><a href="<?php echo (strpos($_SERVER['PHP_SELF'], '/pages/') !== false) ? '../login.php' : 'login.php'; ?>" class="text-gray-700 hover:text-primary font-medium transition-colors duration-300 px-3 py-2 rounded-lg hover:bg-blue-50">Login</a></li>
                        <li><a href="<?php echo (strpos($_SERVER['PHP_SELF'], '/pages/') !== false) ? '../register.php' : 'register.php'; ?>" class="bg-primary hover:bg-primary-dark text-white px-6 py-2 rounded-full font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg">Register</a></li>
                    <?php endif; ?>
                </ul>

                <!-- Mobile menu button -->
                <button id="mobile-menu-button" class="md:hidden text-gray-700 hover:text-primary focus:outline-none focus:text-primary transition-colors duration-300">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </nav>

            <!-- Mobile Navigation Menu -->
            <div id="mobile-menu" class="md:hidden hidden bg-white border-t border-gray-200">
                <div class="px-2 pt-2 pb-3 space-y-1">
                    <a href="<?php echo (strpos($_SERVER['PHP_SELF'], '/pages/') !== false) ? '../index.php' : 'index.php'; ?>" class="block px-3 py-2 text-gray-700 hover:text-primary hover:bg-gray-50 rounded-md font-medium transition-colors duration-300">Home</a>
                    <a href="<?php echo (strpos($_SERVER['PHP_SELF'], '/pages/') !== false) ? 'universities.php' : 'pages/universities.php'; ?>" class="block px-3 py-2 text-gray-700 hover:text-primary hover:bg-gray-50 rounded-md font-medium transition-colors duration-300">Universities</a>
                    <a href="<?php echo (strpos($_SERVER['PHP_SELF'], '/pages/') !== false) ? 'colleges.php' : 'pages/colleges.php'; ?>" class="block px-3 py-2 text-gray-700 hover:text-primary hover:bg-gray-50 rounded-md font-medium transition-colors duration-300">Colleges</a>
                    <a href="<?php echo (strpos($_SERVER['PHP_SELF'], '/pages/') !== false) ? 'courses.php' : 'pages/courses.php'; ?>" class="block px-3 py-2 text-gray-700 hover:text-primary hover:bg-gray-50 rounded-md font-medium transition-colors duration-300">Courses</a>
                    <a href="<?php echo (strpos($_SERVER['PHP_SELF'], '/pages/') !== false) ? '../about.php' : 'about.php'; ?>" class="block px-3 py-2 text-gray-700 hover:text-primary hover:bg-gray-50 rounded-md font-medium transition-colors duration-300">About</a>
                    <a href="<?php echo (strpos($_SERVER['PHP_SELF'], '/pages/') !== false) ? '../search.php' : 'search.php'; ?>" class="block px-3 py-2 text-gray-700 hover:text-primary hover:bg-gray-50 rounded-md font-medium transition-colors duration-300">Search</a>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <a href="<?php echo (strpos($_SERVER['PHP_SELF'], '/pages/') !== false) ? '../profile.php' : 'profile.php'; ?>" class="block px-3 py-2 text-gray-700 hover:text-primary hover:bg-gray-50 rounded-md font-medium transition-colors duration-300">Profile</a>
                        <a href="<?php echo (strpos($_SERVER['PHP_SELF'], '/pages/') !== false) ? '../logout.php' : 'logout.php'; ?>" class="block px-3 py-2 text-red-600 hover:text-red-700 hover:bg-red-50 rounded-md font-medium transition-colors duration-300">Logout</a>
                    <?php else: ?>
                        <a href="<?php echo (strpos($_SERVER['PHP_SELF'], '/pages/') !== false) ? '../login.php' : 'login.php'; ?>" class="block px-3 py-2 text-gray-700 hover:text-primary hover:bg-gray-50 rounded-md font-medium transition-colors duration-300">Login</a>
                        <a href="<?php echo (strpos($_SERVER['PHP_SELF'], '/pages/') !== false) ? '../register.php' : 'register.php'; ?>" class="block mx-3 my-2 bg-primary hover:bg-primary-dark text-white px-4 py-2 rounded-full font-semibold text-center transition-all duration-300">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>

    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            const mobileMenu = document.getElementById('mobile-menu');
            const icon = this.querySelector('i');
            
            if (mobileMenu.classList.contains('hidden')) {
                mobileMenu.classList.remove('hidden');
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times');
            } else {
                mobileMenu.classList.add('hidden');
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const mobileMenu = document.getElementById('mobile-menu');
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            
            if (!mobileMenuButton.contains(event.target) && !mobileMenu.contains(event.target)) {
                mobileMenu.classList.add('hidden');
                mobileMenuButton.querySelector('i').classList.remove('fa-times');
                mobileMenuButton.querySelector('i').classList.add('fa-bars');
            }
        });
    </script>
