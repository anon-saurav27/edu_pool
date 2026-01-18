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
$established_filter = isset($_GET['established']) ? trim($_GET['established']) : '';

// Build the query with search and filters
$where_conditions = [];
$params = [];
$param_types = '';

if (!empty($search)) {
    $where_conditions[] = "(name LIKE ? OR description LIKE ?)";
    $search_param = "%$search%";
    $params = array_merge($params, [$search_param, $search_param]);
    $param_types .= 'ss';
}

if (!empty($established_filter)) {
    if ($established_filter == 'before_1950') {
        $where_conditions[] = "established_year < 1950";
    } elseif ($established_filter == '1950_1980') {
        $where_conditions[] = "established_year BETWEEN 1950 AND 1980";
    } elseif ($established_filter == '1980_2000') {
        $where_conditions[] = "established_year BETWEEN 1980 AND 2000";
    } elseif ($established_filter == 'after_2000') {
        $where_conditions[] = "established_year > 2000";
    }
}

$where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

// Count total records for pagination
$count_query = "SELECT COUNT(*) as total FROM universities $where_clause";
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

// Fetch universities with pagination
$universities_query = "SELECT * FROM universities $where_clause ORDER BY name ASC LIMIT ? OFFSET ?";

if (!empty($params)) {
    $stmt = $mysqli->prepare($universities_query);
    $params_with_limit = array_merge($params, [$records_per_page, $offset]);
    $param_types_with_limit = $param_types . 'ii';
    $stmt->bind_param($param_types_with_limit, ...$params_with_limit);
    $stmt->execute();
    $universities_result = $stmt->get_result();
} else {
    $stmt = $mysqli->prepare($universities_query);
    $stmt->bind_param('ii', $records_per_page, $offset);
    $stmt->execute();
    $universities_result = $stmt->get_result();
}

// Include header after all processing
require_once '../includes/header.php';
?>

<!-- Universities Listing Page -->
<section class="relative bg-gradient-to-r from-blue-600 to-purple-600 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <nav class="flex justify-center mb-6" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="../index.php" class="text-blue-200 hover:text-white transition-colors duration-300">
                            <i class="fas fa-home mr-2"></i>Home
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-blue-300 mx-2"></i>
                            <span class="text-white font-medium">Universities</span>
                        </div>
                    </li>
                </ol>
            </nav>

            <h1 class="text-4xl md:text-5xl font-bold mb-4">
                Universities
            </h1>
            <p class="text-xl text-blue-100 leading-relaxed max-w-3xl mx-auto">
                Explore top universities and find the perfect institution for your higher education journey
            </p>
            
            <!-- Statistics -->
            <div class="mt-8 inline-flex items-center bg-white/10 backdrop-blur-sm rounded-full px-6 py-3">
                <i class="fas fa-university text-yellow-300 mr-2"></i>
                <span class="font-semibold"><?php echo $universities_result->num_rows; ?> Universities Available</span>
            </div>
        </div>
    </div>
</section>

<!-- Universities Grid Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <?php if ($universities_result->num_rows > 0): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php while($university = $universities_result->fetch_assoc()): ?>
                    <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 overflow-hidden group">
                        <!-- University Image -->
                        <div class="relative h-48 overflow-hidden">
                            <img 
                                src="<?php echo $university['image'] ? '../uploads/'.$university['image'] : 'https://via.placeholder.com/400x200?text=University'; ?>" 
                                alt="<?php echo htmlspecialchars($university['name']); ?>"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                            >
                            <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            <div class="absolute top-4 right-4 bg-blue-600 text-white px-3 py-1 rounded-full text-sm font-medium">
                                Est. <?php echo $university['established_year']; ?>
                            </div>
                        </div>
                        
                        <!-- Card Content -->
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-blue-600 transition-colors duration-300">
                                <?php echo htmlspecialchars($university['name']); ?>
                            </h3>
                            <p class="text-gray-600 mb-4 line-clamp-3">
                                <?php echo htmlspecialchars(substr($university['description'], 0, 150)); ?>...
                            </p>
                            
                            <!-- University Stats -->
                            <div class="flex items-center justify-between text-sm text-gray-500 mb-4 pt-4 border-t border-gray-100">
                                <span class="flex items-center gap-1">
                                    <i class="fas fa-calendar-alt text-blue-500"></i>
                                    <?php echo date('Y') - $university['established_year']; ?> Years
                                </span>
                                <span class="flex items-center gap-1">
                                    <i class="fas fa-graduation-cap text-green-500"></i>
                                    Programs Available
                                </span>
                            </div>
                            
                            <!-- View Details Button -->
                            <a 
                                href="university.php?id=<?php echo $university['id']; ?>" 
                                class="block w-full bg-blue-600 hover:bg-blue-700 text-white text-center py-3 px-4 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 shadow-md hover:shadow-lg"
                            >
                                <i class="fas fa-arrow-right mr-2"></i>
                                View Details
                            </a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-16">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-university text-3xl text-gray-400"></i>
                </div>
                <h3 class="text-2xl font-semibold text-gray-900 mb-4">No Universities Found</h3>
                <p class="text-gray-600 mb-8">Universities will appear here once they are added to the system.</p>
                <a href="../index.php" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-xl font-semibold transition-all duration-300">
                    <i class="fas fa-home mr-2"></i>
                    Back to Home
                </a>
            </div>
        <?php endif; ?>
        
        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
        <div class="flex justify-center items-center mt-12 space-x-2">
            <?php if ($page > 1): ?>
                <a href="?page=1<?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?><?php echo !empty($established_filter) ? '&established=' . urlencode($established_filter) : ''; ?>" 
                   class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-blue-50 hover:border-blue-300 transition-colors duration-300">
                    First
                </a>
                <a href="?page=<?php echo $page - 1; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?><?php echo !empty($established_filter) ? '&established=' . urlencode($established_filter) : ''; ?>" 
                   class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-blue-50 hover:border-blue-300 transition-colors duration-300">
                    Previous
                </a>
            <?php endif; ?>
            
            <?php
            $start_page = max(1, $page - 2);
            $end_page = min($total_pages, $page + 2);
            
            for ($i = $start_page; $i <= $end_page; $i++):
            ?>
                <?php if ($i == $page): ?>
                    <span class="px-4 py-2 bg-blue-600 text-white rounded-lg font-semibold">
                        <?php echo $i; ?>
                    </span>
                <?php else: ?>
                    <a href="?page=<?php echo $i; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?><?php echo !empty($established_filter) ? '&established=' . urlencode($established_filter) : ''; ?>" 
                       class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-blue-50 hover:border-blue-300 transition-colors duration-300">
                        <?php echo $i; ?>
                    </a>
                <?php endif; ?>
            <?php endfor; ?>
            
            <?php if ($page < $total_pages): ?>
                <a href="?page=<?php echo $page + 1; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?><?php echo !empty($established_filter) ? '&established=' . urlencode($established_filter) : ''; ?>" 
                   class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-blue-50 hover:border-blue-300 transition-colors duration-300">
                    Next
                </a>
                <a href="?page=<?php echo $total_pages; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?><?php echo !empty($established_filter) ? '&established=' . urlencode($established_filter) : ''; ?>" 
                   class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-blue-50 hover:border-blue-300 transition-colors duration-300">
                    Last
                </a>
            <?php endif; ?>
        </div>
        
        <div class="text-center mt-4 text-gray-600">
            Showing <?php echo $offset + 1; ?> to <?php echo min($offset + $records_per_page, $total_records); ?> of <?php echo $total_records; ?> universities
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- Search and Filter Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Find Your Ideal University</h2>
            <p class="text-xl text-gray-600 mb-8">Search and filter universities to find the perfect match for your educational goals</p>
            
            <!-- Search Form -->
            <div class="max-w-3xl mx-auto">
                <form action="" method="GET" class="bg-white rounded-2xl shadow-lg p-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                        <div class="md:col-span-2">
                            <input 
                                type="text" 
                                name="search" 
                                placeholder="Search universities by name or description..." 
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                value="<?php echo htmlspecialchars($search); ?>"
                            >
                        </div>
                        
                        <div>
                            <select name="established" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="">All Periods</option>
                                <option value="before_1950" <?php echo $established_filter == 'before_1950' ? 'selected' : ''; ?>>Before 1950</option>
                                <option value="1950_1980" <?php echo $established_filter == '1950_1980' ? 'selected' : ''; ?>>1950 - 1980</option>
                                <option value="1980_2000" <?php echo $established_filter == '1980_2000' ? 'selected' : ''; ?>>1980 - 2000</option>
                                <option value="after_2000" <?php echo $established_filter == 'after_2000' ? 'selected' : ''; ?>>After 2000</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="flex flex-col sm:flex-row gap-3 justify-center">
                        <button 
                            type="submit" 
                            class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg"
                        >
                            <i class="fas fa-search mr-2"></i>
                            Search Universities
                        </button>
                        
                        <?php if (!empty($search) || !empty($established_filter)): ?>
                            <a 
                                href="universities.php" 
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
<section class="py-16 bg-gradient-to-r from-blue-600 to-purple-600 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-6">Ready to Start Your Journey?</h2>
        <p class="text-xl mb-8 text-blue-100 max-w-2xl mx-auto">
            Explore colleges and courses offered by these universities to find your perfect educational path
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="colleges.php" class="bg-white text-blue-600 hover:bg-gray-100 px-8 py-4 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg">
                <i class="fas fa-building mr-2"></i>
                Explore Colleges
            </a>
            <a href="courses.php" class="border-2 border-white text-white hover:bg-white hover:text-blue-600 px-8 py-4 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105">
                <i class="fas fa-book mr-2"></i>
                Browse Courses
            </a>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
