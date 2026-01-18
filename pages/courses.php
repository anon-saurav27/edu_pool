<?php
// Start output buffering to prevent header issues
ob_start();

require_once '../includes/db_connect.php';

// Session management
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Pagination settings
$records_per_page = 6;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $records_per_page;

// Handle search and filtering
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$university_filter = isset($_GET['university']) ? intval($_GET['university']) : 0;
$duration_filter = isset($_GET['duration']) ? trim($_GET['duration']) : '';

// Build the query with search and filters
$where_conditions = [];
$params = [];
$param_types = '';

if (!empty($search)) {
    $where_conditions[] = "(c.name LIKE ? OR u.name LIKE ? OR c.eligibility LIKE ? OR c.career_opportunities LIKE ?)";
    $search_param = "%$search%";
    $params = array_merge($params, [$search_param, $search_param, $search_param, $search_param]);
    $param_types .= 'ssss';
}

if ($university_filter > 0) {
    $where_conditions[] = "c.university_id = ?";
    $params[] = $university_filter;
    $param_types .= 'i';
}

if (!empty($duration_filter)) {
    $where_conditions[] = "c.duration LIKE ?";
    $params[] = "%$duration_filter%";
    $param_types .= 's';
}

$where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

// Count total records for pagination
$count_query = "SELECT COUNT(*) as total FROM courses c LEFT JOIN universities u ON c.university_id = u.id $where_clause";
if (!empty($params)) {
    $count_stmt = $mysqli->prepare($count_query);
    $count_stmt->bind_param($param_types, ...$params);
    $count_stmt->execute();
    $total_records = $count_stmt->get_result()->fetch_assoc()['total'];
    $count_stmt->close();
} else {
    $count_result = $mysqli->query($count_query);
    $total_records = $count_result->fetch_assoc()['total'];
}

$total_pages = ceil($total_records / $records_per_page);

// Fetch courses with pagination
$courses_query = "SELECT c.*, u.name as university_name 
                  FROM courses c 
                  LEFT JOIN universities u ON c.university_id = u.id 
                  $where_clause
                  ORDER BY c.name ASC LIMIT ? OFFSET ?";

if (!empty($params)) {
    $stmt = $mysqli->prepare($courses_query);
    $params_with_limit = array_merge($params, [$records_per_page, $offset]);
    $param_types_with_limit = $param_types . 'ii';
    $stmt->bind_param($param_types_with_limit, ...$params_with_limit);
    $stmt->execute();
    $courses_result = $stmt->get_result();
} else {
    $stmt = $mysqli->prepare($courses_query);
    $stmt->bind_param('ii', $records_per_page, $offset);
    $stmt->execute();
    $courses_result = $stmt->get_result();
}

// Fetch universities for filter dropdown
$universities_query = "SELECT id, name FROM universities ORDER BY name ASC";
$universities_result = $mysqli->query($universities_query);
$universities = $universities_result->fetch_all(MYSQLI_ASSOC);

// Get unique durations for filter
$durations_query = "SELECT DISTINCT duration FROM courses WHERE duration IS NOT NULL AND duration != '' ORDER BY duration";
$durations_result = $mysqli->query($durations_query);
$durations = $durations_result->fetch_all(MYSQLI_ASSOC);

// Include header after all processing
require_once '../includes/header.php';
?>

<!-- Courses Listing Page -->
<section class="relative bg-gradient-to-r from-purple-600 to-pink-600 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <nav class="flex justify-center mb-6" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="../index.php" class="text-purple-200 hover:text-white transition-colors duration-300">
                            <i class="fas fa-home mr-2"></i>Home
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-purple-300 mx-2"></i>
                            <span class="text-white font-medium">Courses</span>
                        </div>
                    </li>
                </ol>
            </nav>

            <h1 class="text-4xl md:text-5xl font-bold mb-4">
                Courses
            </h1>
            <p class="text-xl text-purple-100 leading-relaxed max-w-3xl mx-auto">
                Explore diverse academic programs designed to shape your future and unlock your potential
            </p>
            
            <!-- Statistics -->
            <div class="mt-8 inline-flex items-center bg-white/10 backdrop-blur-sm rounded-full px-6 py-3">
                <i class="fas fa-book text-yellow-300 mr-2"></i>
                <span class="font-semibold"><?php echo $courses_result->num_rows; ?> Courses Available</span>
            </div>
        </div>
    </div>
</section>

<!-- Courses Grid Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <?php if ($courses_result->num_rows > 0): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php while($course = $courses_result->fetch_assoc()): ?>
                    <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 overflow-hidden group border border-gray-100">
                        <!-- Course Header -->
                        <div class="bg-gradient-to-r from-purple-500 to-pink-500 p-6 text-white">
                            <div class="flex items-center justify-between mb-4">
                                <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center">
                                    <i class="fas fa-graduation-cap text-xl"></i>
                                </div>
                                <?php if($course['duration']): ?>
                                    <span class="bg-white/20 text-white px-3 py-1 rounded-full text-sm font-medium">
                                        <?php echo htmlspecialchars($course['duration']); ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            
                            <h3 class="text-xl font-bold mb-2 group-hover:text-yellow-200 transition-colors duration-300">
                                <?php echo htmlspecialchars($course['name']); ?>
                            </h3>
                            
                            <?php if($course['university_name']): ?>
                                <p class="text-purple-100 text-sm font-medium">
                                    <i class="fas fa-university mr-1"></i>
                                    <?php echo htmlspecialchars($course['university_name']); ?>
                                </p>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Course Content -->
                        <div class="p-6">
                            <!-- Course Details -->
                            <div class="space-y-4 mb-6">
                                <?php if($course['eligibility']): ?>
                                    <div>
                                        <h4 class="font-semibold text-gray-900 mb-2 flex items-center">
                                            <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                            Eligibility
                                        </h4>
                                        <p class="text-gray-600 text-sm leading-relaxed">
                                            <?php echo htmlspecialchars(substr($course['eligibility'], 0, 100)); ?>...
                                        </p>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if($course['career_opportunities']): ?>
                                    <div>
                                        <h4 class="font-semibold text-gray-900 mb-2 flex items-center">
                                            <i class="fas fa-briefcase text-blue-500 mr-2"></i>
                                            Career Opportunities
                                        </h4>
                                        <p class="text-gray-600 text-sm leading-relaxed">
                                            <?php echo htmlspecialchars(substr($course['career_opportunities'], 0, 100)); ?>...
                                        </p>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Course Meta Information -->
                            <div class="border-t border-gray-100 pt-4 mb-4">
                                <div class="grid grid-cols-2 gap-4 text-sm">
                                    <?php if($course['term_system']): ?>
                                        <div class="flex items-center text-gray-600">
                                            <i class="fas fa-calendar-alt text-purple-500 mr-2"></i>
                                            <span><?php echo htmlspecialchars($course['term_system']); ?></span>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if($course['duration']): ?>
                                        <div class="flex items-center text-gray-600">
                                            <i class="fas fa-clock text-green-500 mr-2"></i>
                                            <span><?php echo htmlspecialchars($course['duration']); ?></span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="flex gap-2">
                                <a 
                                    href="course.php?id=<?php echo $course['id']; ?>" 
                                    class="flex-1 bg-purple-600 hover:bg-purple-700 text-white text-center py-3 px-4 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 shadow-md hover:shadow-lg"
                                >
                                    <i class="fas fa-info-circle mr-2"></i>
                                    View Details
                                </a>
                                <?php if($course['university_id']): ?>
                                    <a 
                                        href="university.php?id=<?php echo $course['university_id']; ?>" 
                                        class="bg-gray-100 hover:bg-gray-200 text-gray-700 p-3 rounded-xl transition-all duration-300 transform hover:scale-105"
                                        title="View University"
                                    >
                                        <i class="fas fa-university"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-16">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-book text-3xl text-gray-400"></i>
                </div>
                <h3 class="text-2xl font-semibold text-gray-900 mb-4">No Courses Found</h3>
                <p class="text-gray-600 mb-8">Courses will appear here once they are added to the system.</p>
                <a href="../index.php" class="bg-purple-600 hover:bg-purple-700 text-white px-8 py-3 rounded-xl font-semibold transition-all duration-300">
                    <i class="fas fa-home mr-2"></i>
                    Back to Home
                </a>
            </div>
        <?php endif; ?>
        
        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
        <div class="flex justify-center items-center mt-12 space-x-2">
            <?php if ($page > 1): ?>
                <a href="?page=1<?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?><?php echo $university_filter > 0 ? '&university=' . $university_filter : ''; ?><?php echo !empty($duration_filter) ? '&duration=' . urlencode($duration_filter) : ''; ?>" 
                   class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-purple-50 hover:border-purple-300 transition-colors duration-300">
                    First
                </a>
                <a href="?page=<?php echo $page - 1; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?><?php echo $university_filter > 0 ? '&university=' . $university_filter : ''; ?><?php echo !empty($duration_filter) ? '&duration=' . urlencode($duration_filter) : ''; ?>" 
                   class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-purple-50 hover:border-purple-300 transition-colors duration-300">
                    Previous
                </a>
            <?php endif; ?>
            
            <?php
            $start_page = max(1, $page - 2);
            $end_page = min($total_pages, $page + 2);
            
            for ($i = $start_page; $i <= $end_page; $i++):
            ?>
                <?php if ($i == $page): ?>
                    <span class="px-4 py-2 bg-purple-600 text-white rounded-lg font-semibold">
                        <?php echo $i; ?>
                    </span>
                <?php else: ?>
                    <a href="?page=<?php echo $i; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?><?php echo $university_filter > 0 ? '&university=' . $university_filter : ''; ?><?php echo !empty($duration_filter) ? '&duration=' . urlencode($duration_filter) : ''; ?>" 
                       class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-purple-50 hover:border-purple-300 transition-colors duration-300">
                        <?php echo $i; ?>
                    </a>
                <?php endif; ?>
            <?php endfor; ?>
            
            <?php if ($page < $total_pages): ?>
                <a href="?page=<?php echo $page + 1; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?><?php echo $university_filter > 0 ? '&university=' . $university_filter : ''; ?><?php echo !empty($duration_filter) ? '&duration=' . urlencode($duration_filter) : ''; ?>" 
                   class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-purple-50 hover:border-purple-300 transition-colors duration-300">
                    Next
                </a>
                <a href="?page=<?php echo $total_pages; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?><?php echo $university_filter > 0 ? '&university=' . $university_filter : ''; ?><?php echo !empty($duration_filter) ? '&duration=' . urlencode($duration_filter) : ''; ?>" 
                   class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-purple-50 hover:border-purple-300 transition-colors duration-300">
                    Last
                </a>
            <?php endif; ?>
        </div>
        
        <div class="text-center mt-4 text-gray-600">
            Showing <?php echo $offset + 1; ?> to <?php echo min($offset + $records_per_page, $total_records); ?> of <?php echo $total_records; ?> courses
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- Filter and Search Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Find Your Perfect Course</h2>
            <p class="text-xl text-gray-600 mb-8">Use our search and filter options to discover courses that match your interests</p>
            
            <!-- Search Form -->
            <div class="max-w-4xl mx-auto">
                <form action="" method="GET" class="bg-white rounded-2xl shadow-lg p-6">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                        <div class="md:col-span-2">
                            <input 
                                type="text" 
                                name="search" 
                                placeholder="Search courses by name, university, or field..." 
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                                value="<?php echo htmlspecialchars($search); ?>"
                            >
                        </div>
                        
                        <div>
                            <select name="university" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                                <option value="">All Universities</option>
                                <?php foreach($universities as $university): ?>
                                    <option value="<?php echo $university['id']; ?>" <?php echo $university_filter == $university['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($university['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div>
                            <select name="duration" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                                <option value="">All Durations</option>
                                <?php foreach($durations as $duration): ?>
                                    <option value="<?php echo htmlspecialchars($duration['duration']); ?>" <?php echo $duration_filter == $duration['duration'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($duration['duration']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="flex flex-col sm:flex-row gap-3 justify-center">
                        <button 
                            type="submit" 
                            class="bg-purple-600 hover:bg-purple-700 text-white px-8 py-3 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg"
                        >
                            <i class="fas fa-search mr-2"></i>
                            Search Courses
                        </button>
                        
                        <?php if (!empty($search) || $university_filter > 0 || !empty($duration_filter)): ?>
                            <a 
                                href="courses.php" 
                                class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-8 py-3 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105"
                            >
                                <i class="fas fa-times mr-2"></i>
                                Clear Filters
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action Section -->
<section class="py-16 bg-gradient-to-r from-purple-600 to-pink-600 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-6">Ready to Begin Your Educational Journey?</h2>
        <p class="text-xl mb-8 text-purple-100 max-w-2xl mx-auto">
            Explore universities and colleges to find the perfect institution for your chosen course
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="universities.php" class="bg-white text-purple-600 hover:bg-gray-100 px-8 py-4 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg">
                <i class="fas fa-university mr-2"></i>
                View Universities
            </a>
            <a href="colleges.php" class="border-2 border-white text-white hover:bg-white hover:text-purple-600 px-8 py-4 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105">
                <i class="fas fa-building mr-2"></i>
                Explore Colleges
            </a>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
