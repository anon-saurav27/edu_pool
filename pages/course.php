<?php
// Start output buffering to prevent header issues
ob_start();

require_once '../includes/db_connect.php';

// Session management
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Get course ID from URL
$course_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$course_id) {
    ob_end_clean();
    header('Location: courses.php');
    exit;
}

// Fetch course details with university information
$course_query = "SELECT c.*, u.name as university_name, u.id as university_id 
                 FROM courses c 
                 LEFT JOIN universities u ON c.university_id = u.id 
                 WHERE c.id = ?";
$stmt = $mysqli->prepare($course_query);
$stmt->bind_param("i", $course_id);
$stmt->execute();
$course_result = $stmt->get_result();
$course = $course_result->fetch_assoc();

if (!$course) {
    ob_end_clean();
    header('Location: courses.php');
    exit;
}

// Fetch structured syllabus from syllabus_new table
$structured_syllabus_query = "SELECT s.*, y.year_name, y.year_number, sem.semester_name, sem.semester_number
                             FROM syllabus_new s
                             JOIN years y ON s.year_id = y.id
                             JOIN semesters sem ON s.semester_id = sem.id
                             WHERE s.course_id = ? 
                             ORDER BY y.year_number, sem.semester_number, s.subject_name";
$stmt = $mysqli->prepare($structured_syllabus_query);
$stmt->bind_param("i", $course_id);
$stmt->execute();
$structured_syllabus_result = $stmt->get_result();
$structured_syllabus = $structured_syllabus_result->fetch_all(MYSQLI_ASSOC);

// Group structured syllabus by year and semester
$grouped_syllabus = [];
$total_credits = 0;
$total_lecture_hours = 0;
$total_tutorial_hours = 0;
$total_practical_hours = 0;

foreach($structured_syllabus as $subject) {
    $year = $subject['year_name'];
    $semester = $subject['semester_name'];
    $grouped_syllabus[$year][$semester][] = $subject;
    
    $total_credits += $subject['credits'];
    $total_lecture_hours += $subject['lecture_hours'];
    $total_tutorial_hours += $subject['tutorial_hours'];
    $total_practical_hours += $subject['practical_hours'];
}

// Fetch colleges offering this course
$colleges_query = "SELECT c.*, u.name as university_name 
                   FROM colleges c 
                   INNER JOIN college_courses cc ON c.id = cc.college_id 
                   LEFT JOIN universities u ON c.university_id = u.id 
                   WHERE cc.course_id = ? 
                   ORDER BY c.name";
$stmt = $mysqli->prepare($colleges_query);
$stmt->bind_param("i", $course_id);
$stmt->execute();
$colleges_result = $stmt->get_result();

// Include header after all processing
require_once '../includes/header.php';
?>

<!-- Course Hero Section -->
<section class="relative bg-gradient-to-r from-purple-600 to-pink-600 text-white py-20">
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
                            <a href="courses.php" class="text-purple-200 hover:text-white transition-colors duration-300">Courses</a>
                        </div>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-purple-300 mx-2"></i>
                            <span class="text-white font-medium"><?php echo htmlspecialchars($course['name']); ?></span>
                        </div>
                    </li>
                </ol>
            </nav>

            <div class="max-w-4xl mx-auto">
                <div class="w-20 h-20 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-graduation-cap text-4xl"></i>
                </div>
                
                <h1 class="text-4xl md:text-6xl font-bold mb-6">
                    <?php echo htmlspecialchars($course['name']); ?>
                </h1>
                
                <?php if($course['university_name']): ?>
                    <div class="flex items-center justify-center text-purple-100 mb-6">
                        <i class="fas fa-university mr-2"></i>
                        <span>Offered by: 
                            <a href="university.php?id=<?php echo $course['university_id']; ?>" class="text-yellow-300 hover:text-yellow-200 font-medium underline">
                                <?php echo htmlspecialchars($course['university_name']); ?>
                            </a>
                        </span>
                    </div>
                <?php endif; ?>
                
                <!-- Course Meta Information -->
                <div class="flex flex-wrap justify-center gap-6 mt-8">
                    <?php if($course['duration']): ?>
                        <div class="bg-white/10 backdrop-blur-sm rounded-full px-6 py-3">
                            <i class="fas fa-clock mr-2"></i>
                            <span class="font-semibold"><?php echo htmlspecialchars($course['duration']); ?></span>
                        </div>
                    <?php endif; ?>
                    
                    <?php if($course['term_system']): ?>
                        <div class="bg-white/10 backdrop-blur-sm rounded-full px-6 py-3">
                            <i class="fas fa-calendar-alt mr-2"></i>
                            <span class="font-semibold"><?php echo htmlspecialchars($course['term_system']); ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Course Details Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Eligibility Requirements -->
            <?php if($course['eligibility']): ?>
                <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-2xl p-8">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-green-600 rounded-full flex items-center justify-center mr-4">
                            <i class="fas fa-check-circle text-white text-xl"></i>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-900">Eligibility Requirements</h2>
                    </div>
                    <div class="prose prose-gray max-w-none">
                        <p class="text-gray-700 leading-relaxed">
                            <?php echo nl2br(htmlspecialchars($course['eligibility'])); ?>
                        </p>
                    </div>
                </div>
            <?php endif; ?>
            
            <!-- Career Opportunities -->
            <?php if($course['career_opportunities']): ?>
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl p-8">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center mr-4">
                            <i class="fas fa-briefcase text-white text-xl"></i>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-900">Career Opportunities</h2>
                    </div>
                    <div class="prose prose-gray max-w-none">
                        <p class="text-gray-700 leading-relaxed">
                            <?php echo nl2br(htmlspecialchars($course['career_opportunities'])); ?>
                        </p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Course Syllabus Section -->
<?php if(!empty($grouped_syllabus) || $course['syllabus']): ?>
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Course Syllabus</h2>
            <div class="w-24 h-1 bg-purple-600 mx-auto mb-6"></div>
            <p class="text-xl text-gray-600">Detailed curriculum and course structure</p>
        </div>
        
        <?php if(!empty($grouped_syllabus)): ?>
            <!-- Structured Syllabus Display -->
            <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
                <!-- Syllabus Statistics -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-8">
                    <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl p-6 text-center">
                        <div class="text-3xl font-bold text-purple-600 mb-2"><?php echo $total_credits; ?></div>
                        <div class="text-sm font-medium text-purple-700">Total Credits</div>
                    </div>
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-6 text-center">
                        <div class="text-3xl font-bold text-blue-600 mb-2"><?php echo $total_lecture_hours; ?></div>
                        <div class="text-sm font-medium text-blue-700">Lecture Hours</div>
                    </div>
                    <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl p-6 text-center">
                        <div class="text-3xl font-bold text-green-600 mb-2"><?php echo $total_tutorial_hours; ?></div>
                        <div class="text-sm font-medium text-green-700">Tutorial Hours</div>
                    </div>
                    <div class="bg-gradient-to-br from-orange-50 to-orange-100 rounded-xl p-6 text-center">
                        <div class="text-3xl font-bold text-orange-600 mb-2"><?php echo $total_practical_hours; ?></div>
                        <div class="text-sm font-medium text-orange-700">Practical Hours</div>
                    </div>
                </div>

                <!-- Year-wise Syllabus -->
                <?php foreach($grouped_syllabus as $year => $semesters): ?>
                    <div class="mb-8 last:mb-0">
                        <div class="bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-t-xl p-6">
                            <h3 class="text-2xl font-bold flex items-center">
                                <i class="fas fa-calendar-alt mr-3"></i>
                                <?php echo htmlspecialchars($year); ?>
                            </h3>
                        </div>
                        
                        <?php foreach($semesters as $semester => $subjects): ?>
                            <div class="border-l-4 border-r-4 border-purple-200 bg-white">
                                <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b border-gray-200">
                                    <h4 class="text-xl font-semibold text-gray-800 flex items-center">
                                        <i class="fas fa-book-open mr-3 text-purple-600"></i>
                                        <?php echo htmlspecialchars($semester); ?>
                                        <span class="ml-auto text-sm bg-purple-100 text-purple-700 px-3 py-1 rounded-full">
                                            <?php echo array_sum(array_column($subjects, 'credits')); ?> Credits
                                        </span>
                                    </h4>
                                </div>
                                
                                <div class="overflow-x-auto">
                                    <table class="w-full">
                                        <thead class="bg-gray-50">
                                            <tr>
                                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course Code</th>
                                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subject Name</th>
                                                <th class="px-6 py-4 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Credits</th>
                                                <th class="px-6 py-4 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Lecture</th>
                                                <th class="px-6 py-4 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Tutorial</th>
                                                <th class="px-6 py-4 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Practical</th>
                                                <th class="px-6 py-4 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            <?php foreach($subjects as $subject): ?>
                                                <tr class="hover:bg-gray-50 transition-colors duration-200">
                                                    <td class="px-6 py-4 whitespace-nowrap">
                                                        <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($subject['subject_code']); ?></div>
                                                    </td>
                                                    <td class="px-6 py-4">
                                                        <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($subject['subject_name']); ?></div>
                                                        <?php if($subject['elective_group']): ?>
                                                            <div class="text-xs text-purple-600 mt-1">
                                                                <i class="fas fa-tag mr-1"></i><?php echo htmlspecialchars($subject['elective_group']); ?>
                                                            </div>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td class="px-6 py-4 text-center">
                                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                            <?php echo $subject['credits']; ?>
                                                        </span>
                                                    </td>
                                                    <td class="px-6 py-4 text-center text-sm text-gray-900"><?php echo $subject['lecture_hours']; ?></td>
                                                    <td class="px-6 py-4 text-center text-sm text-gray-900"><?php echo $subject['tutorial_hours']; ?></td>
                                                    <td class="px-6 py-4 text-center text-sm text-gray-900"><?php echo $subject['practical_hours']; ?></td>
                                                    <td class="px-6 py-4 text-center">
                                                        <?php if($subject['is_core']): ?>
                                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                                <i class="fas fa-star mr-1"></i>Core
                                                            </span>
                                                        <?php else: ?>
                                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                                <i class="fas fa-circle mr-1"></i>Elective
                                                            </span>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        
                        <div class="bg-gradient-to-r from-purple-100 to-pink-100 rounded-b-xl p-4 border-l-4 border-r-4 border-b-4 border-purple-200">
                            <div class="text-center text-sm font-medium text-purple-700">
                                Year Total: <?php echo array_sum(array_map(function($sem) { return array_sum(array_column($sem, 'credits')); }, $semesters)); ?> Credits
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php elseif($course['syllabus']): ?>
            <!-- Fallback to Basic Syllabus -->
            <div class="bg-white rounded-2xl shadow-lg p-8">
                <div class="prose prose-lg max-w-none">
                    <?php echo nl2br(htmlspecialchars($course['syllabus'])); ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<!-- Colleges Offering This Course -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Colleges Offering This Course</h2>
            <div class="w-24 h-1 bg-purple-600 mx-auto mb-6"></div>
            <p class="text-xl text-gray-600">Find the right college for your <?php echo htmlspecialchars($course['name']); ?> studies</p>
        </div>

        <?php if ($colleges_result->num_rows > 0): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php while($college = $colleges_result->fetch_assoc()): ?>
                    <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 overflow-hidden group border border-gray-200">
                        <!-- College Image -->
                        <div class="relative h-48 overflow-hidden">
                            <img 
                                src="<?php echo $college['image'] ? '../uploads/'.$college['image'] : 'https://via.placeholder.com/400x200?text=College'; ?>" 
                                alt="<?php echo htmlspecialchars($college['name']); ?>"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                            >
                            <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            <?php if($college['university_name']): ?>
                                <div class="absolute top-4 right-4 bg-purple-600 text-white px-3 py-1 rounded-full text-sm font-medium">
                                    <?php echo htmlspecialchars(substr($college['university_name'], 0, 15)); ?>...
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Card Content -->
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-purple-600 transition-colors duration-300">
                                <?php echo htmlspecialchars($college['name']); ?>
                            </h3>
                            
                            <?php if($college['university_name']): ?>
                                <p class="text-sm text-purple-600 mb-3 font-medium">
                                    <i class="fas fa-university mr-1"></i>
                                    <?php echo htmlspecialchars($college['university_name']); ?>
                                </p>
                            <?php endif; ?>
                            
                            <p class="text-gray-600 mb-4 line-clamp-3">
                                <?php echo htmlspecialchars(substr($college['description'], 0, 120)); ?>...
                            </p>
                            
                            <!-- Action Buttons -->
                            <div class="flex gap-2">
                                <a 
                                    href="college.php?id=<?php echo $college['id']; ?>" 
                                    class="flex-1 bg-purple-600 hover:bg-purple-700 text-white text-center py-3 px-4 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 shadow-md hover:shadow-lg"
                                >
                                    <i class="fas fa-arrow-right mr-2"></i>
                                    View College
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
                <h3 class="text-2xl font-semibold text-gray-900 mb-4">No Colleges Listed</h3>
                <p class="text-gray-600 mb-8">Colleges offering this course will appear here once they are added to the system.</p>
                <a href="colleges.php" class="bg-purple-600 hover:bg-purple-700 text-white px-8 py-3 rounded-xl font-semibold transition-all duration-300">
                    <i class="fas fa-building mr-2"></i>
                    Browse All Colleges
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Related Information Section -->
<section class="py-16 bg-gradient-to-r from-purple-600 to-pink-600 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold mb-6">Ready to Pursue <?php echo htmlspecialchars($course['name']); ?>?</h2>
            <p class="text-xl text-purple-100 max-w-2xl mx-auto">
                Explore universities and colleges to find the perfect institution for your studies
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Quick Actions -->
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 text-center">
                <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-university text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">Explore Universities</h3>
                <p class="text-purple-100 mb-4">Find universities offering this course</p>
                <a href="universities.php" class="bg-white text-purple-600 hover:bg-gray-100 px-6 py-3 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105">
                    View Universities
                </a>
            </div>
            
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 text-center">
                <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-building text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">Find Colleges</h3>
                <p class="text-purple-100 mb-4">Discover colleges with this program</p>
                <a href="colleges.php" class="bg-white text-purple-600 hover:bg-gray-100 px-6 py-3 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105">
                    View Colleges
                </a>
            </div>
            
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 text-center">
                <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-book text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">Other Courses</h3>
                <p class="text-purple-100 mb-4">Browse related academic programs</p>
                <a href="courses.php" class="bg-white text-purple-600 hover:bg-gray-100 px-6 py-3 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105">
                    Browse Courses
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
