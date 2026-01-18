<?php
require_once 'includes/db_connect.php';
require_once 'includes/header.php';

// Fetch featured universities
$universities_query = "SELECT id, name, description, established_year, image FROM universities ORDER BY established_year DESC LIMIT 6";
$universities_result = $mysqli->query($universities_query);

// Fetch featured colleges
$colleges_query = "SELECT c.id, c.name, c.description, c.image, u.name as university_name 
                   FROM colleges c 
                   LEFT JOIN universities u ON c.university_id = u.id 
                   ORDER BY c.id DESC LIMIT 6";
$colleges_result = $mysqli->query($colleges_query);

// Fetch featured courses
$courses_query = "SELECT co.id, co.name, co.duration, co.eligibility, u.name as university_name 
                  FROM courses co 
                  LEFT JOIN universities u ON co.university_id = u.id 
                  ORDER BY co.id DESC LIMIT 6";
$courses_result = $mysqli->query($courses_query);
?>

<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-blue-600 via-blue-700 to-blue-800 text-white overflow-hidden">
    <!-- Background decorative elements -->
    <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-10 rounded-full -translate-y-32 translate-x-32"></div>
    <div class="absolute bottom-0 left-0 w-96 h-96 bg-white opacity-10 rounded-full translate-y-48 -translate-x-48"></div>
    
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-32">
        <div class="text-center max-w-4xl mx-auto">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6 leading-tight">
                Find Your Perfect 
                <span class="text-yellow-300">Education Path</span>
            </h1>
            <p class="text-xl md:text-2xl mb-10 text-blue-100 leading-relaxed">
                Discover universities, colleges, and courses that match your aspirations and unlock your potential
            </p>
            
            <!-- Search Form -->
            <form action="search.php" method="GET" class="max-w-3xl mx-auto">
                <div class="bg-white rounded-2xl p-2 shadow-2xl flex flex-col sm:flex-row gap-2">
                    <input 
                        type="text" 
                        name="query" 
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
            
            <!-- Quick Stats -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 max-w-4xl mx-auto mt-12">
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 text-center">
                    <div class="text-3xl font-bold mb-2"><?php echo $universities_result->num_rows; ?>+</div>
                    <div class="text-blue-200">Universities</div>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 text-center">
                    <div class="text-3xl font-bold mb-2"><?php echo $colleges_result->num_rows; ?>+</div>
                    <div class="text-blue-200">Colleges</div>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 text-center">
                    <div class="text-3xl font-bold mb-2"><?php echo $courses_result->num_rows; ?>+</div>
                    <div class="text-blue-200">Courses</div>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 text-center">
                    <div class="text-3xl font-bold mb-2">1000+</div>
                    <div class="text-blue-200">Students</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Universities Section -->
<section class="py-16 lg:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Header -->
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 mb-4">
                Featured Universities
            </h2>
            <div class="w-24 h-1 bg-blue-600 mx-auto mb-6"></div>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Explore top-rated universities and find the perfect match for your academic journey
            </p>
        </div>
        
        <!-- Universities Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php while($university = $universities_result->fetch_assoc()): ?>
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
            <?php endwhile; ?>
        </div>
        
        <!-- No Universities Message -->
        <?php if($universities_result->num_rows == 0): ?>
            <div class="text-center py-16">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-university text-3xl text-gray-400"></i>
                </div>
                <h3 class="text-2xl font-semibold text-gray-900 mb-4">No Universities Found</h3>
                <p class="text-gray-600 mb-8">Universities will appear here once they are added to the system.</p>
                <a href="admin/login.php" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-xl font-semibold transition-all duration-300">
                    Admin Login
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Featured Colleges Section -->
<section class="py-16 lg:py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Header -->
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 mb-4">
                Featured Colleges
            </h2>
            <div class="w-24 h-1 bg-green-600 mx-auto mb-6"></div>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Discover quality colleges offering diverse programs and opportunities
            </p>
        </div>
        
        <!-- Colleges Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php while($college = $colleges_result->fetch_assoc()): ?>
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
                        <p class="text-sm text-green-600 mb-3 font-medium">
                            <i class="fas fa-university mr-1"></i>
                            <?php echo htmlspecialchars($college['university_name']); ?>
                        </p>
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
            <?php endwhile; ?>
        </div>
        
        <!-- No Colleges Message -->
        <?php if($colleges_result->num_rows == 0): ?>
            <div class="text-center py-16">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-building text-3xl text-gray-400"></i>
                </div>
                <h3 class="text-2xl font-semibold text-gray-900 mb-4">No Colleges Found</h3>
                <p class="text-gray-600 mb-8">Colleges will appear here once they are added to the system.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Featured Courses Section -->
<section class="py-16 lg:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Header -->
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 mb-4">
                Featured Courses
            </h2>
            <div class="w-24 h-1 bg-purple-600 mx-auto mb-6"></div>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Explore diverse academic programs designed to shape your future
            </p>
        </div>
        
        <!-- Courses Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php while($course = $courses_result->fetch_assoc()): ?>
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
                        
                        <p class="text-sm text-purple-600 mb-3 font-medium">
                            <i class="fas fa-university mr-1"></i>
                            <?php echo htmlspecialchars($course['university_name']); ?>
                        </p>
                        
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
            <?php endwhile; ?>
        </div>
        
        <!-- No Courses Message -->
        <?php if($courses_result->num_rows == 0): ?>
            <div class="text-center py-16">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-book text-3xl text-gray-400"></i>
                </div>
                <h3 class="text-2xl font-semibold text-gray-900 mb-4">No Courses Found</h3>
                <p class="text-gray-600 mb-8">Courses will appear here once they are added to the system.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Call to Action Section -->
<section class="py-16 bg-gradient-to-r from-blue-600 to-purple-600 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-6">Ready to Start Your Educational Journey?</h2>
        <p class="text-xl mb-8 text-blue-100 max-w-2xl mx-auto">
            Join thousands of students who have found their perfect educational path through EduPool
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="register.php" class="bg-white text-blue-600 hover:bg-gray-100 px-8 py-4 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl">
                <i class="fas fa-user-plus mr-2"></i>
                Get Started
            </a>
            <a href="login.php" class="border-2 border-white text-white hover:bg-white hover:text-blue-600 px-8 py-4 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105">
                <i class="fas fa-sign-in-alt mr-2"></i>
                Login
            </a>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
