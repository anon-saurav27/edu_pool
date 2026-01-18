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

// Build the query with search and filters
$where_conditions = [];
$params = [];
$param_types = '';

if (!empty($search)) {
    $where_conditions[] = "(c.name LIKE ? OR u.name LIKE ? OR c.description LIKE ? OR c.programs_offered LIKE ? OR c.location LIKE ?)";
    $search_param = "%$search%";
    $params = array_merge($params, [$search_param, $search_param, $search_param, $search_param, $search_param]);
    $param_types .= 'sssss';
}

if ($university_filter > 0) {
    $where_conditions[] = "c.university_id = ?";
    $params[] = $university_filter;
    $param_types .= 'i';
}

$where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

// Count total records for pagination
$count_query = "SELECT COUNT(*) as total FROM colleges c LEFT JOIN universities u ON c.university_id = u.id $where_clause";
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

// Fetch colleges with pagination
$colleges_query = "SELECT c.*, u.name as university_name 
                   FROM colleges c 
                   LEFT JOIN universities u ON c.university_id = u.id 
                   $where_clause
                   ORDER BY c.name ASC LIMIT ? OFFSET ?";

if (!empty($params)) {
    $stmt = $mysqli->prepare($colleges_query);
    $params_with_limit = array_merge($params, [$records_per_page, $offset]);
    $param_types_with_limit = $param_types . 'ii';
    $stmt->bind_param($param_types_with_limit, ...$params_with_limit);
    $stmt->execute();
    $colleges_result = $stmt->get_result();
} else {
    $stmt = $mysqli->prepare($colleges_query);
    $stmt->bind_param('ii', $records_per_page, $offset);
    $stmt->execute();
    $colleges_result = $stmt->get_result();
}

// Fetch universities for filter dropdown
$universities_query = "SELECT id, name FROM universities ORDER BY name ASC";
$universities_result = $mysqli->query($universities_query);
$universities = $universities_result->fetch_all(MYSQLI_ASSOC);

// Include header after all processing
require_once '../includes/header.php';
?>

<!-- Colleges Listing Page -->
<section class="relative bg-gradient-to-r from-green-600 to-blue-600 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <nav class="flex justify-center mb-6" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="../index.php" class="text-green-200 hover:text-white transition-colors duration-300">
                            <i class="fas fa-home mr-2"></i>Home
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-green-300 mx-2"></i>
                            <span class="text-white font-medium">Colleges</span>
                        </div>
                    </li>
                </ol>
            </nav>

            <h1 class="text-4xl md:text-5xl font-bold mb-4">
                Colleges
            </h1>
            <p class="text-xl text-green-100 leading-relaxed max-w-3xl mx-auto">
                Discover quality colleges offering diverse programs and excellent educational opportunities
            </p>
            
            <!-- Statistics -->
            <div class="mt-8 inline-flex items-center bg-white/10 backdrop-blur-sm rounded-full px-6 py-3">
                <i class="fas fa-building text-yellow-300 mr-2"></i>
                <span class="font-semibold"><?php echo $colleges_result->num_rows; ?> Colleges Available</span>
            </div>
        </div>
    </div>
</section>

<!-- Colleges Grid Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <?php if ($colleges_result->num_rows > 0): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php while($college = $colleges_result->fetch_assoc()): ?>
                    <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 overflow-hidden group">
                        <!-- College Image -->
                        <div class="relative h-48 overflow-hidden">
                            <img 
                                src="<?php echo $college['image'] ? '../uploads/'.$college['image'] : 'https://via.placeholder.com/400x200?text=College'; ?>" 
                                alt="<?php echo htmlspecialchars($college['name']); ?>"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                            >
                            <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            <?php if($college['university_name']): ?>
                                <div class="absolute top-4 right-4 bg-green-600 text-white px-3 py-1 rounded-full text-sm font-medium">
                                    <?php echo htmlspecialchars(substr($college['university_name'], 0, 15)); ?>...
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Card Content -->
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-green-600 transition-colors duration-300">
                                <?php echo htmlspecialchars($college['name']); ?>
                            </h3>
                            
                            <?php if($college['university_name']): ?>
                                <p class="text-sm text-green-600 mb-3 font-medium">
                                    <i class="fas fa-university mr-1"></i>
                                    <?php echo htmlspecialchars($college['university_name']); ?>
                                </p>
                            <?php endif; ?>
                            
                            <p class="text-gray-600 mb-4 line-clamp-3">
                                <?php echo htmlspecialchars(substr($college['description'], 0, 120)); ?>...
                            </p>
                            
                            <!-- Programs Offered -->
                            <?php if($college['programs_offered']): ?>
                                <div class="mb-4">
                                    <p class="text-sm font-medium text-gray-700 mb-2">Programs:</p>
                                    <div class="flex flex-wrap gap-1">
                                        <?php 
                                        $programs = explode(',', $college['programs_offered']);
                                        foreach(array_slice($programs, 0, 3) as $program): 
                                        ?>
                                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-medium">
                                                <?php echo htmlspecialchars(trim($program)); ?>
                                            </span>
                                        <?php endforeach; ?>
                                        <?php if(count($programs) > 3): ?>
                                            <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded-full text-xs font-medium">
                                                +<?php echo count($programs) - 3; ?> more
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <!-- College Actions -->
                            <div class="flex gap-2">
                                <a 
                                    href="college.php?id=<?php echo $college['id']; ?>" 
                                    class="flex-1 bg-green-600 hover:bg-green-700 text-white text-center py-3 px-4 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 shadow-md hover:shadow-lg"
                                >
                                    <i class="fas fa-arrow-right mr-2"></i>
                                    View Details
                                </a>
                                <?php if($college['website']): ?>
                                    <a 
                                        href="<?php echo htmlspecialchars($college['website']); ?>" 
                                        target="_blank"
                                        class="bg-gray-100 hover:bg-gray-200 text-gray-700 p-3 rounded-xl transition-all duration-300 transform hover:scale-105"
                                        title="Visit Website"
                                    >
                                        <i class="fas fa-external-link-alt"></i>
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
                    <i class="fas fa-building text-3xl text-gray-400"></i>
                </div>
                <h3 class="text-2xl font-semibold text-gray-900 mb-4">No Colleges Found</h3>
                <p class="text-gray-600 mb-8">Colleges will appear here once they are added to the system.</p>
                <a href="../index.php" class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-xl font-semibold transition-all duration-300">
                    <i class="fas fa-home mr-2"></i>
                    Back to Home
                </a>
            </div>
        <?php endif; ?>
        
        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
        <div class="flex justify-center items-center mt-12 space-x-2">
            <?php if ($page > 1): ?>
                <a href="?page=1<?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?><?php echo $university_filter > 0 ? '&university=' . $university_filter : ''; ?>" 
                   class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-green-50 hover:border-green-300 transition-colors duration-300">
                    First
                </a>
                <a href="?page=<?php echo $page - 1; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?><?php echo $university_filter > 0 ? '&university=' . $university_filter : ''; ?>" 
                   class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-green-50 hover:border-green-300 transition-colors duration-300">
                    Previous
                </a>
            <?php endif; ?>
            
            <?php
            $start_page = max(1, $page - 2);
            $end_page = min($total_pages, $page + 2);
            
            for ($i = $start_page; $i <= $end_page; $i++):
            ?>
                <?php if ($i == $page): ?>
                    <span class="px-4 py-2 bg-green-600 text-white rounded-lg font-semibold">
                        <?php echo $i; ?>
                    </span>
                <?php else: ?>
                    <a href="?page=<?php echo $i; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?><?php echo $university_filter > 0 ? '&university=' . $university_filter : ''; ?>" 
                       class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-green-50 hover:border-green-300 transition-colors duration-300">
                        <?php echo $i; ?>
                    </a>
                <?php endif; ?>
            <?php endfor; ?>
            
            <?php if ($page < $total_pages): ?>
                <a href="?page=<?php echo $page + 1; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?><?php echo $university_filter > 0 ? '&university=' . $university_filter : ''; ?>" 
                   class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-green-50 hover:border-green-300 transition-colors duration-300">
                    Next
                </a>
                <a href="?page=<?php echo $total_pages; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?><?php echo $university_filter > 0 ? '&university=' . $university_filter : ''; ?>" 
                   class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-green-50 hover:border-green-300 transition-colors duration-300">
                    Last
                </a>
            <?php endif; ?>
        </div>
        
        <div class="text-center mt-4 text-gray-600">
            Showing <?php echo $offset + 1; ?> to <?php echo min($offset + $records_per_page, $total_records); ?> of <?php echo $total_records; ?> colleges
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- Search and Filter Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Find Your Perfect College</h2>
            <p class="text-xl text-gray-600 mb-8">Search and filter colleges to discover the best fit for your academic journey</p>
            
            <!-- Search Form -->
            <div class="max-w-3xl mx-auto">
                <form action="" method="GET" class="bg-white rounded-2xl shadow-lg p-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                        <div class="md:col-span-2">
                            <input 
                                type="text" 
                                name="search" 
                                placeholder="Search colleges by name, university, programs, or location..." 
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                value="<?php echo htmlspecialchars($search); ?>"
                            >
                        </div>
                        
                        <div>
                            <select name="university" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500">
                                <option value="">All Universities</option>
                                <?php foreach($universities as $university): ?>
                                    <option value="<?php echo $university['id']; ?>" <?php echo $university_filter == $university['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($university['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="flex flex-col sm:flex-row gap-3 justify-center">
                        <button 
                            type="submit" 
                            class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg"
                        >
                            <i class="fas fa-search mr-2"></i>
                            Search Colleges
                        </button>
                        
                        <?php if (!empty($search) || $university_filter > 0): ?>
                            <a 
                                href="colleges.php" 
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
<section class="py-16 bg-gradient-to-r from-green-600 to-blue-600 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-6">Explore More Educational Options</h2>
        <p class="text-xl mb-8 text-green-100 max-w-2xl mx-auto">
            Find universities and courses that match your educational goals and career aspirations
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="universities.php" class="bg-white text-green-600 hover:bg-gray-100 px-8 py-4 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg">
                <i class="fas fa-university mr-2"></i>
                View Universities
            </a>
            <a href="courses.php" class="border-2 border-white text-white hover:bg-white hover:text-green-600 px-8 py-4 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105">
                <i class="fas fa-book mr-2"></i>
                Browse Courses
            </a>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
