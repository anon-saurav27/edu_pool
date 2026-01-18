<?php
// Start output buffering to prevent header issues
ob_start();

require_once '../includes/db_connect.php';

// Session management
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Get university ID from URL
$university_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$university_id) {
    ob_end_clean();
    header('Location: ../index.php');
    exit;
}

// Fetch university details
$university_query = "SELECT * FROM universities WHERE id = ?";
$stmt = $mysqli->prepare($university_query);
$stmt->bind_param("i", $university_id);
$stmt->execute();
$university_result = $stmt->get_result();
$university = $university_result->fetch_assoc();

if (!$university) {
    ob_end_clean();
    header('Location: ../index.php');
    exit;
}

// Fetch affiliated colleges
$colleges_query = "SELECT * FROM colleges WHERE university_id = ? ORDER BY name";
$stmt = $mysqli->prepare($colleges_query);
$stmt->bind_param("i", $university_id);
$stmt->execute();
$colleges_result = $stmt->get_result();

// Fetch courses offered by this university
$courses_query = "SELECT * FROM courses WHERE university_id = ? ORDER BY name";
$stmt = $mysqli->prepare($courses_query);
$stmt->bind_param("i", $university_id);
$stmt->execute();
$courses_result = $stmt->get_result();

// Include header after all processing
require_once '../includes/header.php';
?>

<!-- University Hero Section -->
<section class="relative bg-gradient-to-r from-blue-600 to-purple-600 text-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <!-- University Info -->
            <div>
                <nav class="flex mb-6" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-3">
                        <li class="inline-flex items-center">
                            <a href="../index.php" class="text-blue-200 hover:text-white transition-colors duration-300">
                                <i class="fas fa-home mr-2"></i>Home
                            </a>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <i class="fas fa-chevron-right text-blue-300 mx-2"></i>
                                <span class="text-blue-100">Universities</span>
                            </div>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <i class="fas fa-chevron-right text-blue-300 mx-2"></i>
                                <span class="text-white font-medium"><?php echo htmlspecialchars($university['name']); ?></span>
                            </div>
                        </li>
                    </ol>
                </nav>

                <h1 class="text-4xl md:text-5xl font-bold mb-4">
                    <?php echo htmlspecialchars($university['name']); ?>
                </h1>
                <div class="flex items-center text-blue-100 mb-6">
                    <i class="fas fa-calendar-alt mr-2"></i>
                    <span>Established: <?php echo $university['established_year']; ?></span>
                </div>
                <p class="text-xl text-blue-100 leading-relaxed">
                    <?php echo htmlspecialchars($university['description']); ?>
                </p>
            </div>

            <!-- University Image -->
            <div class="relative">
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4">
                    <img 
                        src="<?php echo $university['image'] ? '../uploads/'.$university['image'] : 'https://via.placeholder.com/600x400?text=University'; ?>" 
                        alt="<?php echo htmlspecialchars($university['name']); ?>"
                        class="w-full h-80 object-cover rounded-xl shadow-2xl"
                    >
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Statistics Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl p-8">
                <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-building text-2xl text-white"></i>
                </div>
                <h3 class="text-3xl font-bold text-gray-900 mb-2"><?php echo $colleges_result->num_rows; ?></h3>
                <p class="text-gray-600 font-medium">Affiliated Colleges</p>
            </div>
            
            <div class="text-center bg-gradient-to-br from-green-50 to-green-100 rounded-2xl p-8">
                <div class="w-16 h-16 bg-green-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-book text-2xl text-white"></i>
                </div>
                <h3 class="text-3xl font-bold text-gray-900 mb-2"><?php echo $courses_result->num_rows; ?></h3>
                <p class="text-gray-600 font-medium">Courses Offered</p>
            </div>
            
            <div class="text-center bg-gradient-to-br from-purple-50 to-purple-100 rounded-2xl p-8">
                <div class="w-16 h-16 bg-purple-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-calendar-alt text-2xl text-white"></i>
                </div>
                <h3 class="text-3xl font-bold text-gray-900 mb-2"><?php echo date('Y') - $university['established_year']; ?></h3>
                <p class="text-gray-600 font-medium">Years of Excellence</p>
            </div>
        </div>
    </div>
</section>

<!-- Affiliated Colleges Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Affiliated Colleges</h2>
            <div class="w-24 h-1 bg-blue-600 mx-auto mb-6"></div>
            <p class="text-xl text-gray-600">Explore colleges affiliated with <?php echo htmlspecialchars($university['name']); ?></p>
        </div>

        <?php if ($colleges_result->num_rows > 0): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php while($college = $colleges_result->fetch_assoc()): ?>
                    <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 overflow-hidden group">
                        <div class="relative h-48 overflow-hidden">
                            <img 
                                src="<?php echo $college['image'] ? '../uploads/'.$college['image'] : 'https://via.placeholder.com/400x200?text=College'; ?>" 
                                alt="<?php echo htmlspecialchars($college['name']); ?>"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                            >
                            <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        </div>
                        
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-blue-600 transition-colors duration-300">
                                <?php echo htmlspecialchars($college['name']); ?>
                            </h3>
                            <p class="text-gray-600 mb-4 line-clamp-3">
                                <?php echo htmlspecialchars(substr($college['description'], 0, 120)); ?>...
                            </p>
                            
                            <?php if ($college['website']): ?>
                                <div class="flex items-center text-sm text-gray-500 mb-4">
                                    <i class="fas fa-globe text-blue-500 mr-2"></i>
                                    <a href="<?php echo htmlspecialchars($college['website']); ?>" target="_blank" class="hover:text-blue-600 transition-colors duration-300">
                                        Visit Website
                                    </a>
                                </div>
                            <?php endif; ?>
                            
                            <a 
                                href="college.php?id=<?php echo $college['id']; ?>" 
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
                    <i class="fas fa-building text-3xl text-gray-400"></i>
                </div>
                <h3 class="text-2xl font-semibold text-gray-900 mb-4">No Affiliated Colleges</h3>
                <p class="text-gray-600">This university doesn't have any affiliated colleges yet.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Courses Offered Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Courses Offered</h2>
            <div class="w-24 h-1 bg-blue-600 mx-auto mb-6"></div>
            <p class="text-xl text-gray-600">Discover academic programs available at <?php echo htmlspecialchars($university['name']); ?></p>
        </div>

        <?php if ($courses_result->num_rows > 0): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <?php while($course = $courses_result->fetch_assoc()): ?>
                    <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-2xl p-8 hover:shadow-xl transition-all duration-300 border border-gray-200 hover:border-blue-300">
                        <div class="flex items-start justify-between mb-6">
                            <div class="flex-1">
                                <h3 class="text-2xl font-bold text-gray-900 mb-2">
                                    <?php echo htmlspecialchars($course['name']); ?>
                                </h3>
                                <div class="flex items-center text-gray-600 mb-4">
                                    <i class="fas fa-clock mr-2 text-blue-500"></i>
                                    <span class="font-medium"><?php echo htmlspecialchars($course['duration']); ?></span>
                                    <i class="fas fa-calendar-alt ml-4 mr-2 text-green-500"></i>
                                    <span class="font-medium"><?php echo htmlspecialchars($course['term_system']); ?></span>
                                </div>
                            </div>
                            <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center ml-4">
                                <i class="fas fa-graduation-cap text-2xl text-white"></i>
                            </div>
                        </div>
                        
                        <div class="space-y-4 mb-6">
                            <div>
                                <h4 class="font-semibold text-gray-900 mb-2 flex items-center">
                                    <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                    Eligibility
                                </h4>
                                <p class="text-gray-600 text-sm leading-relaxed">
                                    <?php echo htmlspecialchars(substr($course['eligibility'], 0, 150)); ?>...
                                </p>
                            </div>
                            
                            <div>
                                <h4 class="font-semibold text-gray-900 mb-2 flex items-center">
                                    <i class="fas fa-briefcase text-blue-500 mr-2"></i>
                                    Career Opportunities
                                </h4>
                                <p class="text-gray-600 text-sm leading-relaxed">
                                    <?php echo htmlspecialchars(substr($course['career_opportunities'], 0, 150)); ?>...
                                </p>
                            </div>
                        </div>
                        
                        <a 
                            href="course.php?id=<?php echo $course['id']; ?>" 
                            class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 shadow-md hover:shadow-lg"
                        >
                            <i class="fas fa-info-circle mr-2"></i>
                            View Course Details
                        </a>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-16">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-book text-3xl text-gray-400"></i>
                </div>
                <h3 class="text-2xl font-semibold text-gray-900 mb-4">No Courses Available</h3>
                <p class="text-gray-600">This university doesn't have any courses listed yet.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Contact Section -->
<section class="py-16 bg-gradient-to-r from-blue-600 to-purple-600 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-6">Interested in <?php echo htmlspecialchars($university['name']); ?>?</h2>
        <p class="text-xl mb-8 text-blue-100 max-w-2xl mx-auto">
            Get more information about admissions, programs, and campus life
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="#" class="bg-white text-blue-600 hover:bg-gray-100 px-8 py-4 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg">
                <i class="fas fa-phone mr-2"></i>
                Contact Admissions
            </a>
            <a href="#" class="border-2 border-white text-white hover:bg-white hover:text-blue-600 px-8 py-4 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105">
                <i class="fas fa-download mr-2"></i>
                Download Brochure
            </a>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
