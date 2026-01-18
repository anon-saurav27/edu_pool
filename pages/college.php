<?php
// Start output buffering to prevent header issues
ob_start();

require_once '../includes/db_connect.php';

// Session management
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Get college ID from URL
$college_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$college_id) {
    ob_end_clean();
    header('Location: colleges.php');
    exit;
}

// Fetch college details with university information
$college_query = "SELECT c.*, u.name as university_name, u.id as university_id 
                  FROM colleges c 
                  LEFT JOIN universities u ON c.university_id = u.id 
                  WHERE c.id = ?";
$stmt = $mysqli->prepare($college_query);
$stmt->bind_param("i", $college_id);
$stmt->execute();
$college_result = $stmt->get_result();
$college = $college_result->fetch_assoc();

if (!$college) {
    ob_end_clean();
    header('Location: colleges.php');
    exit;
}

// Fetch courses offered by this college
$courses_query = "SELECT c.* FROM courses c 
                  INNER JOIN college_courses cc ON c.id = cc.course_id 
                  WHERE cc.college_id = ? 
                  ORDER BY c.name";
$stmt = $mysqli->prepare($courses_query);
$stmt->bind_param("i", $college_id);
$stmt->execute();
$courses_result = $stmt->get_result();

// Include header after all processing
require_once '../includes/header.php';
?>

<!-- College Hero Section -->
<section class="relative bg-gradient-to-r from-green-600 to-blue-600 text-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <!-- College Info -->
            <div>
                <nav class="flex mb-6" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-3">
                        <li class="inline-flex items-center">
                            <a href="../index.php" class="text-green-200 hover:text-white transition-colors duration-300">
                                <i class="fas fa-home mr-2"></i>Home
                            </a>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <i class="fas fa-chevron-right text-green-300 mx-2"></i>
                                <a href="colleges.php" class="text-green-200 hover:text-white transition-colors duration-300">Colleges</a>
                            </div>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <i class="fas fa-chevron-right text-green-300 mx-2"></i>
                                <span class="text-white font-medium"><?php echo htmlspecialchars($college['name']); ?></span>
                            </div>
                        </li>
                    </ol>
                </nav>

                <h1 class="text-4xl md:text-5xl font-bold mb-4">
                    <?php echo htmlspecialchars($college['name']); ?>
                </h1>
                
                <?php if($college['university_name']): ?>
                    <div class="flex items-center text-green-100 mb-6">
                        <i class="fas fa-university mr-2"></i>
                        <span>Affiliated with: 
                            <a href="university.php?id=<?php echo $college['university_id']; ?>" class="text-yellow-300 hover:text-yellow-200 font-medium underline">
                                <?php echo htmlspecialchars($college['university_name']); ?>
                            </a>
                        </span>
                    </div>
                <?php endif; ?>
                
                <p class="text-xl text-green-100 leading-relaxed">
                    <?php echo htmlspecialchars($college['description']); ?>
                </p>
                
                <?php if($college['website']): ?>
                    <div class="mt-6">
                        <a href="<?php echo htmlspecialchars($college['website']); ?>" target="_blank" class="inline-flex items-center bg-white text-green-600 hover:bg-gray-100 px-6 py-3 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg">
                            <i class="fas fa-external-link-alt mr-2"></i>
                            Visit College Website
                        </a>
                    </div>
                <?php endif; ?>
            </div>

            <!-- College Image -->
            <div class="relative">
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4">
                    <img 
                        src="<?php echo $college['image'] ? '../uploads/'.$college['image'] : 'https://via.placeholder.com/600x400?text=College'; ?>" 
                        alt="<?php echo htmlspecialchars($college['name']); ?>"
                        class="w-full h-80 object-cover rounded-xl shadow-2xl"
                    >
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Programs Offered Section -->
<?php if($college['programs_offered']): ?>
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Programs Offered</h2>
            <div class="w-24 h-1 bg-green-600 mx-auto mb-6"></div>
            <p class="text-xl text-gray-600">Academic programs available at <?php echo htmlspecialchars($college['name']); ?></p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php 
            $programs = explode(',', $college['programs_offered']);
            $program_icons = [
                'Diploma' => 'fas fa-certificate',
                'Bachelor' => 'fas fa-graduation-cap',
                'Master' => 'fas fa-user-graduate',
                'PhD' => 'fas fa-award'
            ];
            $program_colors = [
                'Diploma' => 'from-blue-500 to-blue-600',
                'Bachelor' => 'from-green-500 to-green-600',
                'Master' => 'from-purple-500 to-purple-600',
                'PhD' => 'from-red-500 to-red-600'
            ];
            
            foreach($programs as $program): 
                $program = trim($program);
                $icon = isset($program_icons[$program]) ? $program_icons[$program] : 'fas fa-book';
                $color = isset($program_colors[$program]) ? $program_colors[$program] : 'from-gray-500 to-gray-600';
            ?>
                <div class="bg-gradient-to-br <?php echo $color; ?> text-white rounded-2xl p-6 text-center transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-2xl">
                    <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="<?php echo $icon; ?> text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold"><?php echo htmlspecialchars($program); ?></h3>
                    <p class="text-sm opacity-90 mt-2">Program Available</p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Courses Offered Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Courses Offered</h2>
            <div class="w-24 h-1 bg-green-600 mx-auto mb-6"></div>
            <p class="text-xl text-gray-600">Academic courses available at <?php echo htmlspecialchars($college['name']); ?></p>
        </div>

        <?php if ($courses_result->num_rows > 0): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <?php while($course = $courses_result->fetch_assoc()): ?>
                    <div class="bg-white rounded-2xl p-8 hover:shadow-xl transition-all duration-300 border border-gray-200 hover:border-green-300">
                        <div class="flex items-start justify-between mb-6">
                            <div class="flex-1">
                                <h3 class="text-2xl font-bold text-gray-900 mb-2">
                                    <?php echo htmlspecialchars($course['name']); ?>
                                </h3>
                                <div class="flex items-center text-gray-600 mb-4">
                                    <i class="fas fa-clock mr-2 text-green-500"></i>
                                    <span class="font-medium"><?php echo htmlspecialchars($course['duration']); ?></span>
                                    <i class="fas fa-calendar-alt ml-4 mr-2 text-blue-500"></i>
                                    <span class="font-medium"><?php echo htmlspecialchars($course['term_system']); ?></span>
                                </div>
                            </div>
                            <div class="w-16 h-16 bg-green-600 rounded-full flex items-center justify-center ml-4">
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
                            class="inline-flex items-center bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 shadow-md hover:shadow-lg"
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
                <h3 class="text-2xl font-semibold text-gray-900 mb-4">No Courses Listed</h3>
                <p class="text-gray-600">Course information will be available soon.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Contact and Location Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Contact Information -->
            <div>
                <h2 class="text-3xl font-bold text-gray-900 mb-6">Get in Touch</h2>
                <div class="space-y-4">
                    <?php if($college['website']): ?>
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mr-4">
                                <i class="fas fa-globe text-green-600"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">Website</p>
                                <a href="<?php echo htmlspecialchars($college['website']); ?>" target="_blank" class="text-green-600 hover:text-green-700">
                                    <?php echo htmlspecialchars($college['website']); ?>
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if($college['location_map_link']): ?>
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                                <i class="fas fa-map-marker-alt text-blue-600"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">Location</p>
                                <a href="<?php echo htmlspecialchars($college['location_map_link']); ?>" target="_blank" class="text-blue-600 hover:text-blue-700">
                                    View on Map
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div>
                <h2 class="text-3xl font-bold text-gray-900 mb-6">Quick Actions</h2>
                <div class="space-y-4">
                    <a href="colleges.php" class="block bg-gray-50 hover:bg-gray-100 p-4 rounded-xl transition-colors duration-300">
                        <div class="flex items-center">
                            <i class="fas fa-building text-gray-600 mr-3"></i>
                            <span class="font-medium text-gray-900">View All Colleges</span>
                        </div>
                    </a>
                    
                    <?php if($college['university_id']): ?>
                        <a href="university.php?id=<?php echo $college['university_id']; ?>" class="block bg-blue-50 hover:bg-blue-100 p-4 rounded-xl transition-colors duration-300">
                            <div class="flex items-center">
                                <i class="fas fa-university text-blue-600 mr-3"></i>
                                <span class="font-medium text-gray-900">View <?php echo htmlspecialchars($college['university_name']); ?></span>
                            </div>
                        </a>
                    <?php endif; ?>
                    
                    <a href="courses.php" class="block bg-green-50 hover:bg-green-100 p-4 rounded-xl transition-colors duration-300">
                        <div class="flex items-center">
                            <i class="fas fa-book text-green-600 mr-3"></i>
                            <span class="font-medium text-gray-900">Browse All Courses</span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
