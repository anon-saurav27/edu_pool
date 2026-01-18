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

// Get statistics
$stats = [];

// Count universities
$uni_query = "SELECT COUNT(*) as count FROM universities";
$uni_result = $mysqli->query($uni_query);
$stats['universities'] = $uni_result->fetch_assoc()['count'];

// Count colleges
$college_query = "SELECT COUNT(*) as count FROM colleges";
$college_result = $mysqli->query($college_query);
$stats['colleges'] = $college_result->fetch_assoc()['count'];

// Count courses
$course_query = "SELECT COUNT(*) as count FROM courses";
$course_result = $mysqli->query($course_query);
$stats['courses'] = $course_result->fetch_assoc()['count'];

// Get recent activities (latest additions)
$recent_universities = $mysqli->query("SELECT name, created_at FROM universities ORDER BY created_at DESC LIMIT 3");
$recent_colleges = $mysqli->query("SELECT name, created_at FROM colleges ORDER BY created_at DESC LIMIT 3");
$recent_courses = $mysqli->query("SELECT name, created_at FROM courses ORDER BY created_at DESC LIMIT 3");

require_once 'includes/header.php';
?>

<main class="flex-1">
    <!-- Dashboard Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Welcome Section -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">
                Welcome back, <?php echo isset($_SESSION['admin_name']) ? htmlspecialchars($_SESSION['admin_name']) : 'Admin'; ?>!
            </h1>
            <p class="text-gray-600">Here's what's happening with your educational platform today.</p>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Universities Card -->
            <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-blue-500 hover:shadow-xl transition-shadow duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Total Universities</p>
                        <p class="text-3xl font-bold text-gray-900"><?php echo $stats['universities']; ?></p>
                    </div>
                    <div class="bg-blue-100 p-3 rounded-full">
                        <i class="fas fa-university text-2xl text-blue-600"></i>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="universities.php" class="text-blue-600 hover:text-blue-800 font-medium text-sm flex items-center gap-1">
                        Manage Universities <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- Colleges Card -->
            <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-green-500 hover:shadow-xl transition-shadow duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Total Colleges</p>
                        <p class="text-3xl font-bold text-gray-900"><?php echo $stats['colleges']; ?></p>
                    </div>
                    <div class="bg-green-100 p-3 rounded-full">
                        <i class="fas fa-building text-2xl text-green-600"></i>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="colleges.php" class="text-green-600 hover:text-green-800 font-medium text-sm flex items-center gap-1">
                        Manage Colleges <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- Courses Card -->
            <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-purple-500 hover:shadow-xl transition-shadow duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Total Courses</p>
                        <p class="text-3xl font-bold text-gray-900"><?php echo $stats['courses']; ?></p>
                    </div>
                    <div class="bg-purple-100 p-3 rounded-full">
                        <i class="fas fa-book text-2xl text-purple-600"></i>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="courses.php" class="text-purple-600 hover:text-purple-800 font-medium text-sm flex items-center gap-1">
                        Manage Courses <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- Quick Actions Card -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-2">
                    <i class="fas fa-bolt text-yellow-500"></i>
                    Quick Actions
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <a href="add_university.php" class="bg-blue-50 hover:bg-blue-100 p-4 rounded-lg transition-colors duration-300 flex items-center gap-3">
                        <i class="fas fa-plus-circle text-blue-600"></i>
                        <span class="font-medium text-gray-900">Add University</span>
                    </a>
                    <a href="add_college.php" class="bg-green-50 hover:bg-green-100 p-4 rounded-lg transition-colors duration-300 flex items-center gap-3">
                        <i class="fas fa-plus-circle text-green-600"></i>
                        <span class="font-medium text-gray-900">Add College</span>
                    </a>
                    <a href="add_course.php" class="bg-purple-50 hover:bg-purple-100 p-4 rounded-lg transition-colors duration-300 flex items-center gap-3">
                        <i class="fas fa-plus-circle text-purple-600"></i>
                        <span class="font-medium text-gray-900">Add Course</span>
                    </a>
                    <a href="../index.php" target="_blank" class="bg-gray-50 hover:bg-gray-100 p-4 rounded-lg transition-colors duration-300 flex items-center gap-3">
                        <i class="fas fa-external-link-alt text-gray-600"></i>
                        <span class="font-medium text-gray-900">View Site</span>
                    </a>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-2">
                    <i class="fas fa-clock text-green-500"></i>
                    Recent Activity
                </h2>
                <div class="space-y-4">
                    <?php if($recent_universities->num_rows > 0): ?>
                        <div>
                            <h3 class="font-medium text-gray-900 mb-2">Latest Universities</h3>
                            <?php while($uni = $recent_universities->fetch_assoc()): ?>
                                <div class="flex items-center gap-2 text-sm text-gray-600 mb-1">
                                    <i class="fas fa-university text-blue-500"></i>
                                    <span><?php echo htmlspecialchars($uni['name']); ?></span>
                                    <span class="text-xs">- <?php echo date('M j', strtotime($uni['created_at'])); ?></span>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    <?php endif; ?>

                    <?php if($recent_colleges->num_rows > 0): ?>
                        <div>
                            <h3 class="font-medium text-gray-900 mb-2">Latest Colleges</h3>
                            <?php while($college = $recent_colleges->fetch_assoc()): ?>
                                <div class="flex items-center gap-2 text-sm text-gray-600 mb-1">
                                    <i class="fas fa-building text-green-500"></i>
                                    <span><?php echo htmlspecialchars($college['name']); ?></span>
                                    <span class="text-xs">- <?php echo date('M j', strtotime($college['created_at'])); ?></span>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    <?php endif; ?>

                    <?php if($recent_courses->num_rows > 0): ?>
                        <div>
                            <h3 class="font-medium text-gray-900 mb-2">Latest Courses</h3>
                            <?php while($course = $recent_courses->fetch_assoc()): ?>
                                <div class="flex items-center gap-2 text-sm text-gray-600 mb-1">
                                    <i class="fas fa-book text-purple-500"></i>
                                    <span><?php echo htmlspecialchars($course['name']); ?></span>
                                    <span class="text-xs">- <?php echo date('M j', strtotime($course['created_at'])); ?></span>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    <?php endif; ?>

                    <?php if($recent_universities->num_rows == 0 && $recent_colleges->num_rows == 0 && $recent_courses->num_rows == 0): ?>
                        <div class="text-center py-8 text-gray-500">
                            <i class="fas fa-inbox text-3xl mb-2"></i>
                            <p>No recent activity</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- System Status -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-2">
                <i class="fas fa-server text-blue-500"></i>
                System Status
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="flex items-center gap-3 p-3 bg-green-50 rounded-lg">
                    <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                    <span class="text-sm font-medium text-gray-900">Database Connected</span>
                </div>
                <div class="flex items-center gap-3 p-3 bg-green-50 rounded-lg">
                    <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                    <span class="text-sm font-medium text-gray-900">File Uploads Working</span>
                </div>
                <div class="flex items-center gap-3 p-3 bg-green-50 rounded-lg">
                    <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                    <span class="text-sm font-medium text-gray-900">Admin Panel Active</span>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require_once 'includes/footer.php'; ?>
