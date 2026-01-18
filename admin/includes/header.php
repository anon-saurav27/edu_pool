<?php
// Only start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect to login if not authenticated
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// Get current page for active navigation
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - EduPool</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#007bff',
                        'primary-dark': '#1258a2ff',
                        'primary-light': '#54a1f2ff',
                        secondary: '#06b6d4',
                        'secondary-light': '#67e8f9',
                        accent: '#f472b6',
                        success: '#10b981',
                        danger: '#ef4444',
                        warning: '#f59e0b',
                        info: '#3b82f6',
                        light: '#fefefe',
                        dark: '#262626'
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Admin Header -->
    <header class="bg-white shadow-lg sticky top-0 z-50 border-b-4 border-primary">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex justify-between items-center py-4">
                <!-- Logo -->
                <a href="dashboard.php" class="text-2xl font-bold text-primary hover:text-primary-dark transition-colors duration-300">
                    Edu<span class="text-dark">Pool</span> 
                    <span class="text-sm font-medium text-gray-600 ml-2">Admin</span>
                </a>

                <!-- Desktop Navigation -->
                <ul class="hidden md:flex space-x-1 items-center">
                    <li>
                        <a href="dashboard.php" class="<?php echo ($current_page == 'dashboard.php') ? 'bg-primary text-white shadow-lg' : 'text-gray-700 hover:text-primary hover:bg-blue-50'; ?> px-3 py-2 rounded-lg font-medium transition-all duration-300 flex items-center gap-2">
                            <i class="fas fa-tachometer-alt"></i>
                            <span class="hidden lg:inline">Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="universities.php" class="<?php echo ($current_page == 'universities.php' || $current_page == 'add_university.php' || $current_page == 'edit_university.php') ? 'bg-primary text-white shadow-lg' : 'text-gray-700 hover:text-primary hover:bg-blue-50'; ?> px-3 py-2 rounded-lg font-medium transition-all duration-300 flex items-center gap-2">
                            <i class="fas fa-university"></i>
                            <span class="hidden lg:inline">Universities</span>
                        </a>
                    </li>
                    <li>
                        <a href="colleges.php" class="<?php echo ($current_page == 'colleges.php' || $current_page == 'add_college.php' || $current_page == 'edit_college.php') ? 'bg-primary text-white shadow-lg' : 'text-gray-700 hover:text-primary hover:bg-blue-50'; ?> px-3 py-2 rounded-lg font-medium transition-all duration-300 flex items-center gap-2">
                            <i class="fas fa-building"></i>
                            <span class="hidden lg:inline">Colleges</span>
                        </a>
                    </li>
                    <li>
                        <a href="courses.php" class="<?php echo ($current_page == 'courses.php' || $current_page == 'add_course.php' || $current_page == 'edit_course.php' || $current_page == 'manage_syllabus.php') ? 'bg-primary text-white shadow-lg' : 'text-gray-700 hover:text-primary hover:bg-blue-50'; ?> px-3 py-2 rounded-lg font-medium transition-all duration-300 flex items-center gap-2">
                            <i class="fas fa-book"></i>
                            <span class="hidden lg:inline">Courses</span>
                        </a>
                    </li>
                    <li>
                        <a href="users.php" class="<?php echo ($current_page == 'users.php' || $current_page == 'add_user.php' || $current_page == 'edit_user.php') ? 'bg-primary text-white shadow-lg' : 'text-gray-700 hover:text-primary hover:bg-blue-50'; ?> px-3 py-2 rounded-lg font-medium transition-all duration-300 flex items-center gap-2">
                            <i class="fas fa-users"></i>
                            <span class="hidden lg:inline">Users</span>
                        </a>
                    </li>
                    <li class="ml-4">
                        <div class="flex items-center gap-3">
                            <span class="text-sm text-gray-600 hidden lg:inline">
                                Welcome, <?php echo isset($_SESSION['admin_name']) ? htmlspecialchars($_SESSION['admin_name']) : 'Admin'; ?>
                            </span>
                            <a href="logout.php" class="text-red-600 hover:text-red-700 hover:bg-red-50 px-3 py-2 rounded-lg font-medium transition-all duration-300 flex items-center gap-2">
                                <i class="fas fa-sign-out-alt"></i>
                                <span class="hidden lg:inline">Logout</span>
                            </a>
                        </div>
                    </li>
                </ul>

                <!-- Mobile menu button -->
                <button id="admin-mobile-menu-button" class="md:hidden text-gray-700 hover:text-primary focus:outline-none focus:text-primary transition-colors duration-300">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </nav>

            <!-- Mobile Navigation Menu -->
            <div id="admin-mobile-menu" class="md:hidden hidden bg-white border-t border-gray-200 shadow-lg">
                <div class="px-2 pt-2 pb-3 space-y-1">
                    <div class="px-3 py-2 text-sm text-gray-600 border-b border-gray-100 mb-2">
                        Welcome, <?php echo isset($_SESSION['admin_name']) ? htmlspecialchars($_SESSION['admin_name']) : 'Admin'; ?>
                    </div>
                    <a href="dashboard.php" class="<?php echo ($current_page == 'dashboard.php') ? 'bg-primary text-white' : 'text-gray-700 hover:text-primary hover:bg-gray-50'; ?> block px-3 py-3 rounded-md font-medium transition-colors duration-300 flex items-center gap-3">
                        <i class="fas fa-tachometer-alt w-5"></i>
                        Dashboard
                    </a>
                    <a href="universities.php" class="<?php echo ($current_page == 'universities.php' || $current_page == 'add_university.php' || $current_page == 'edit_university.php') ? 'bg-primary text-white' : 'text-gray-700 hover:text-primary hover:bg-gray-50'; ?> block px-3 py-3 rounded-md font-medium transition-colors duration-300 flex items-center gap-3">
                        <i class="fas fa-university w-5"></i>
                        Universities
                    </a>
                    <a href="colleges.php" class="<?php echo ($current_page == 'colleges.php' || $current_page == 'add_college.php' || $current_page == 'edit_college.php') ? 'bg-primary text-white' : 'text-gray-700 hover:text-primary hover:bg-gray-50'; ?> block px-3 py-3 rounded-md font-medium transition-colors duration-300 flex items-center gap-3">
                        <i class="fas fa-building w-5"></i>
                        Colleges
                    </a>
                    <a href="courses.php" class="<?php echo ($current_page == 'courses.php' || $current_page == 'add_course.php' || $current_page == 'edit_course.php' || $current_page == 'manage_syllabus.php') ? 'bg-primary text-white' : 'text-gray-700 hover:text-primary hover:bg-gray-50'; ?> block px-3 py-3 rounded-md font-medium transition-colors duration-300 flex items-center gap-3">
                        <i class="fas fa-book w-5"></i>
                        Courses
                    </a>
                    <a href="users.php" class="<?php echo ($current_page == 'users.php' || $current_page == 'add_user.php' || $current_page == 'edit_user.php') ? 'bg-primary text-white' : 'text-gray-700 hover:text-primary hover:bg-gray-50'; ?> block px-3 py-3 rounded-md font-medium transition-colors duration-300 flex items-center gap-3">
                        <i class="fas fa-users w-5"></i>
                        Users
                    </a>
                    <a href="logout.php" class="text-red-600 hover:text-red-700 hover:bg-red-50 block px-3 py-3 rounded-md font-medium transition-colors duration-300 flex items-center gap-3 border-t border-gray-100 mt-2">
                        <i class="fas fa-sign-out-alt w-5"></i>
                        Logout
                    </a>
                </div>
            </div>
        </div>
    </header>

    <script>
        // Admin mobile menu toggle
        document.getElementById('admin-mobile-menu-button').addEventListener('click', function() {
            const mobileMenu = document.getElementById('admin-mobile-menu');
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
            const mobileMenu = document.getElementById('admin-mobile-menu');
            const mobileMenuButton = document.getElementById('admin-mobile-menu-button');
            
            if (!mobileMenuButton.contains(event.target) && !mobileMenu.contains(event.target)) {
                mobileMenu.classList.add('hidden');
                mobileMenuButton.querySelector('i').classList.remove('fa-times');
                mobileMenuButton.querySelector('i').classList.add('fa-bars');
            }
        });
    </script>
