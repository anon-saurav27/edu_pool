<?php
require_once 'includes/db_connect.php';
require_once 'includes/header.php';

// Get search query
$query = isset($_GET['query']) ? trim($_GET['query']) : '';
$search_performed = !empty($query);

// Initialize result arrays
$universities = [];
$colleges = [];
$courses = [];
$total_results = 0;

if ($search_performed) {
    // Escape the search query for SQL
    $search_term = '%' . $mysqli->real_escape_string($query) . '%';
    
    // Search Universities
    $universities_query = "SELECT id, name, description, established_year, image 
                          FROM universities 
                          WHERE name LIKE ? OR description LIKE ?
                          ORDER BY name ASC";
    
    if ($stmt = $mysqli->prepare($universities_query)) {
        $stmt->bind_param("ss", $search_term, $search_term);
        $stmt->execute();
        $universities_result = $stmt->get_result();
        $universities = $universities_result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
    }
    
    // Search Colleges
    $colleges_query = "SELECT c.id, c.name, c.description, c.image, u.name as university_name, u.id as university_id
                      FROM colleges c 
                      LEFT JOIN universities u ON c.university_id = u.id 
                      WHERE c.name LIKE ? OR c.description LIKE ? OR u.name LIKE ?
                      ORDER BY c.name ASC";
    
    if ($stmt = $mysqli->prepare($colleges_query)) {
        $stmt->bind_param("sss", $search_term, $search_term, $search_term);
        $stmt->execute();
        $colleges_result = $stmt->get_result();
        $colleges = $colleges_result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
    }
    
    // Search Courses
    $courses_query = "SELECT co.id, co.name, co.duration, co.eligibility, co.career_opportunities, u.name as university_name, u.id as university_id
                     FROM courses co 
                     LEFT JOIN universities u ON co.university_id = u.id 
                     WHERE co.name LIKE ? OR co.career_opportunities LIKE ? OR co.eligibility LIKE ? OR u.name LIKE ?
                     ORDER BY co.name ASC";
    
    if ($stmt = $mysqli->prepare($courses_query)) {
        $stmt->bind_param("ssss", $search_term, $search_term, $search_term, $search_term);
        $stmt->execute();
        $courses_result = $stmt->get_result();
        $courses = $courses_result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
    }
    
    $total_results = count($universities) + count($colleges) + count($courses);
}
?>

<!-- Search Results Header -->
<section class="bg-gradient-to-r from-blue-600 to-purple-600 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-6">
                <?php if ($search_performed): ?>
                    Search Results
                <?php else: ?>
                    Search Education
                <?php endif; ?>
            </h1>
            
            <!-- Search Form -->
            <form action="search.php" method="GET" class="max-w-3xl mx-auto mb-8">
                <div class="bg-white rounded-2xl p-2 shadow-2xl flex flex-col sm:flex-row gap-2">
                    <input 
                        type="text" 
                        name="query" 
                        value="<?php echo htmlspecialchars($query); ?>"
                        placeholder="Search universities, colleges, courses..." 
                        required
                        class="flex-1 px-6 py-4 text-gray-700 text-lg rounded-xl border-0 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                    <button 
                        type="submit" 
                        class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-xl font-semibold text-lg transition-all duration-300 transform hover:scale-105 shadow-lg flex items-center justify-center gap-2"
                    >
                        <i class="fas fa-search"></i>
                        Search
                    </button>
                </div>
            </form>
            
            <?php if ($search_performed): ?>
                <p class="text-xl text-blue-100">
                    Found <span class="font-bold"><?php echo $total_results; ?></span> results for 
                    "<span class="font-bold"><?php echo htmlspecialchars($query); ?></span>"
                </p>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php if ($search_performed): ?>
    <?php if ($total_results > 0): ?>
        <!-- Search Results Content -->
        <section class="py-16 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <!-- Universities Results -->
                <?php if (!empty($universities)): ?>
                    <div class="mb-16">
                        <h2 class="text-3xl font-bold text-gray-900 mb-8 flex items-center">
                            <i class="fas fa-university text-blue-600 mr-3"></i>
                            Universities (<?php echo count($universities); ?>)
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                            <?php foreach($universities as $university): ?>
                                <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 overflow-hidden group">
                                    <!-- University Image -->
                                    <div class="relative h-48 overflow-hidden">
                                        <img 
                                            src="<?php echo $university['image'] ? 'uploads/'.$university['image'] : 'https://via.placeholder.com/400x200?text=University'; ?>" 
                                            alt="<?php echo htmlspecialchars($university['name']); ?>"
                                            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                                        >
                                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                    </div>
                                    
                                    <!-- Card Content -->
                                    <div class="p-6">
                                        <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-blue-600 transition-colors duration-300">
                                            <?php echo htmlspecialchars($university['name']); ?>
                                        </h3>
                                        <p class="text-gray-600 mb-4 line-clamp-3">
                                            <?php echo htmlspecialchars(substr($university['description'], 0, 150)); ?>...
                                        </p>
                                        
                                        <!-- Card Meta -->
                                        <div class="flex justify-between items-center text-sm text-gray-500 mb-4 pt-4 border-t border-gray-100">
                                            <span class="flex items-center gap-1">
                                                <i class="fas fa-calendar-alt text-blue-500"></i>
                                                Est: <?php echo $university['established_year']; ?>
                                            </span>
                                            <span class="flex items-center gap-1">
                                                <i class="fas fa-graduation-cap text-green-500"></i>
                                                Programs Available
                                            </span>
                                        </div>
                                        
                                        <!-- View Details Button -->
                                        <a 
                                            href="pages/university.php?id=<?php echo $university['id']; ?>" 
                                            class="block w-full bg-blue-600 hover:bg-blue-700 text-white text-center py-3 px-4 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 shadow-md hover:shadow-lg"
                                        >
                                            <i class="fas fa-arrow-right mr-2"></i>
                                            View Details
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
                
                <!-- Colleges Results -->
                <?php if (!empty($colleges)): ?>
                    <div class="mb-16">
                        <h2 class="text-3xl font-bold text-gray-900 mb-8 flex items-center">
                            <i class="fas fa-building text-green-600 mr-3"></i>
                            Colleges (<?php echo count($colleges); ?>)
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                            <?php foreach($colleges as $college): ?>
                                <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 overflow-hidden group">
                                    <!-- College Image -->
                                    <div class="relative h-48 overflow-hidden">
                                        <img 
                                            src="<?php echo $college['image'] ? 'uploads/'.$college['image'] : 'https://via.placeholder.com/400x200?text=College'; ?>" 
                                            alt="<?php echo htmlspecialchars($college['name']); ?>"
                                            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                                        >
                                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                    </div>
                                    
                                    <!-- Card Content -->
                                    <div class="p-6">
                                        <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-green-600 transition-colors duration-300">
                                            <?php echo htmlspecialchars($college['name']); ?>
                                        </h3>
                                        <?php if (!empty($college['university_name'])): ?>
                                            <p class="text-sm text-green-600 mb-3 font-medium">
                                                <i class="fas fa-university mr-1"></i>
                                                <?php echo htmlspecialchars($college['university_name']); ?>
                                            </p>
                                        <?php endif; ?>
                                        <p class="text-gray-600 mb-4 line-clamp-3">
                                            <?php echo htmlspecialchars(substr($college['description'], 0, 120)); ?>...
                                        </p>
                                        
                                        <!-- View Details Button -->
                                        <a 
                                            href="pages/college.php?id=<?php echo $college['id']; ?>" 
                                            class="block w-full bg-green-600 hover:bg-green-700 text-white text-center py-3 px-4 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 shadow-md hover:shadow-lg"
                                        >
                                            <i class="fas fa-arrow-right mr-2"></i>
                                            View College
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
                
                <!-- Courses Results -->
                <?php if (!empty($courses)): ?>
                    <div class="mb-16">
                        <h2 class="text-3xl font-bold text-gray-900 mb-8 flex items-center">
                            <i class="fas fa-graduation-cap text-purple-600 mr-3"></i>
                            Courses (<?php echo count($courses); ?>)
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                            <?php foreach($courses as $course): ?>
                                <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 overflow-hidden group border border-gray-100">
                                    <!-- Card Content -->
                                    <div class="p-6">
                                        <div class="flex items-center justify-between mb-4">
                                            <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                                                <i class="fas fa-graduation-cap text-purple-600 text-xl"></i>
                                            </div>
                                            <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm font-medium">
                                                <?php echo htmlspecialchars($course['duration']); ?>
                                            </span>
                                        </div>
                                        
                                        <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-purple-600 transition-colors duration-300">
                                            <?php echo htmlspecialchars($course['name']); ?>
                                        </h3>
                                        
                                        <?php if (!empty($course['university_name'])): ?>
                                            <p class="text-sm text-purple-600 mb-3 font-medium">
                                                <i class="fas fa-university mr-1"></i>
                                                <?php echo htmlspecialchars($course['university_name']); ?>
                                            </p>
                                        <?php endif; ?>
                                        
                                        <p class="text-gray-600 mb-4 line-clamp-3">
                                            <?php echo htmlspecialchars(substr($course['eligibility'], 0, 120)); ?>...
                                        </p>
                                        
                                        <!-- View Details Button -->
                                        <a 
                                            href="pages/course.php?id=<?php echo $course['id']; ?>" 
                                            class="block w-full bg-purple-600 hover:bg-purple-700 text-white text-center py-3 px-4 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 shadow-md hover:shadow-lg"
                                        >
                                            <i class="fas fa-arrow-right mr-2"></i>
                                            View Course
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
                
            </div>
        </section>
    <?php else: ?>
        <!-- No Results Found -->
        <section class="py-16 bg-white">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <div class="w-32 h-32 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-8">
                    <i class="fas fa-search text-4xl text-gray-400"></i>
                </div>
                <h2 class="text-3xl font-bold text-gray-900 mb-4">No Results Found</h2>
                <p class="text-xl text-gray-600 mb-8">
                    We couldn't find any universities, colleges, or courses matching 
                    "<span class="font-semibold"><?php echo htmlspecialchars($query); ?></span>"
                </p>
                
                <!-- Search Suggestions -->
                <div class="bg-gray-50 rounded-2xl p-8 mb-8">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Try these suggestions:</h3>
                    <ul class="text-left text-gray-600 space-y-2 max-w-md mx-auto">
                        <li class="flex items-center gap-2">
                            <i class="fas fa-check text-green-500"></i>
                            Check your spelling
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fas fa-check text-green-500"></i>
                            Try different keywords
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fas fa-check text-green-500"></i>
                            Use more general terms
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fas fa-check text-green-500"></i>
                            Browse our categories below
                        </li>
                    </ul>
                </div>
                
                <!-- Quick Links -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <a href="pages/universities.php" class="bg-blue-600 hover:bg-blue-700 text-white p-6 rounded-xl transition-all duration-300 transform hover:scale-105">
                        <i class="fas fa-university text-3xl mb-3"></i>
                        <h4 class="text-lg font-semibold">Browse Universities</h4>
                    </a>
                    <a href="pages/colleges.php" class="bg-green-600 hover:bg-green-700 text-white p-6 rounded-xl transition-all duration-300 transform hover:scale-105">
                        <i class="fas fa-building text-3xl mb-3"></i>
                        <h4 class="text-lg font-semibold">Browse Colleges</h4>
                    </a>
                    <a href="pages/courses.php" class="bg-purple-600 hover:bg-purple-700 text-white p-6 rounded-xl transition-all duration-300 transform hover:scale-105">
                        <i class="fas fa-graduation-cap text-3xl mb-3"></i>
                        <h4 class="text-lg font-semibold">Browse Courses</h4>
                    </a>
                </div>
            </div>
        </section>
    <?php endif; ?>
<?php else: ?>
    <!-- Search Landing Page -->
    <section class="py-16 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="w-32 h-32 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-8">
                <i class="fas fa-search text-4xl text-blue-600"></i>
            </div>
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Discover Your Educational Path</h2>
            <p class="text-xl text-gray-600 mb-12">
                Search through our comprehensive database of universities, colleges, and courses to find the perfect match for your academic goals.
            </p>
            
            <!-- Popular Searches -->
            <div class="mb-12">
                <h3 class="text-xl font-semibold text-gray-900 mb-6">Popular Searches:</h3>
                <div class="flex flex-wrap justify-center gap-3">
                    <a href="search.php?query=Engineering" class="bg-blue-100 hover:bg-blue-200 text-blue-800 px-4 py-2 rounded-full transition-colors duration-300">Engineering</a>
                    <a href="search.php?query=Medicine" class="bg-green-100 hover:bg-green-200 text-green-800 px-4 py-2 rounded-full transition-colors duration-300">Medicine</a>
                    <a href="search.php?query=Business" class="bg-purple-100 hover:bg-purple-200 text-purple-800 px-4 py-2 rounded-full transition-colors duration-300">Business</a>
                    <a href="search.php?query=Computer Science" class="bg-red-100 hover:bg-red-200 text-red-800 px-4 py-2 rounded-full transition-colors duration-300">Computer Science</a>
                    <a href="search.php?query=Arts" class="bg-yellow-100 hover:bg-yellow-200 text-yellow-800 px-4 py-2 rounded-full transition-colors duration-300">Arts</a>
                </div>
            </div>
            
            <!-- Browse Categories -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <a href="pages/universities.php" class="bg-blue-600 hover:bg-blue-700 text-white p-8 rounded-xl transition-all duration-300 transform hover:scale-105">
                    <i class="fas fa-university text-4xl mb-4"></i>
                    <h4 class="text-xl font-semibold mb-2">Universities</h4>
                    <p class="text-blue-100">Explore top universities worldwide</p>
                </a>
                <a href="pages/colleges.php" class="bg-green-600 hover:bg-green-700 text-white p-8 rounded-xl transition-all duration-300 transform hover:scale-105">
                    <i class="fas fa-building text-4xl mb-4"></i>
                    <h4 class="text-xl font-semibold mb-2">Colleges</h4>
                    <p class="text-green-100">Find the perfect college for you</p>
                </a>
                <a href="pages/courses.php" class="bg-purple-600 hover:bg-purple-700 text-white p-8 rounded-xl transition-all duration-300 transform hover:scale-105">
                    <i class="fas fa-graduation-cap text-4xl mb-4"></i>
                    <h4 class="text-xl font-semibold mb-2">Courses</h4>
                    <p class="text-purple-100">Discover diverse academic programs</p>
                </a>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
