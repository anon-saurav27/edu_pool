<?php
http_response_code(404);
require_once 'includes/header.php';
?>

<!-- 404 Error Page -->
<section class="min-h-screen bg-gradient-to-br from-blue-50 to-purple-50 flex items-center justify-center py-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <!-- Error Illustration -->
        <div class="mb-12">
            <div class="relative">
                <!-- Large 404 Text -->
                <h1 class="text-9xl md:text-[12rem] font-bold text-gray-200 select-none">404</h1>
                
                <!-- Overlay Icon -->
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="w-32 h-32 bg-blue-600 rounded-full flex items-center justify-center shadow-2xl">
                        <i class="fas fa-search text-4xl text-white"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Error Message -->
        <div class="mb-12">
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                Page Not Found
            </h2>
            <p class="text-xl text-gray-600 mb-8 max-w-2xl mx-auto leading-relaxed">
                Oops! The page you're looking for seems to have wandered off. 
                Don't worry, we'll help you find your way back to discovering amazing educational opportunities.
            </p>
        </div>
        
        <!-- Helpful Actions -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
            <a href="/edu_pool/" class="bg-blue-600 hover:bg-blue-700 text-white p-6 rounded-xl transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl">
                <i class="fas fa-home text-3xl mb-3"></i>
                <h3 class="text-lg font-semibold mb-2">Go Home</h3>
                <p class="text-blue-100 text-sm">Return to homepage</p>
            </a>
            
            <a href="search.php" class="bg-green-600 hover:bg-green-700 text-white p-6 rounded-xl transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl">
                <i class="fas fa-search text-3xl mb-3"></i>
                <h3 class="text-lg font-semibold mb-2">Search</h3>
                <p class="text-green-100 text-sm">Find what you need</p>
            </a>
            
            <a href="pages/universities.php" class="bg-purple-600 hover:bg-purple-700 text-white p-6 rounded-xl transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl">
                <i class="fas fa-university text-3xl mb-3"></i>
                <h3 class="text-lg font-semibold mb-2">Universities</h3>
                <p class="text-purple-100 text-sm">Browse universities</p>
            </a>
            
            <a href="pages/courses.php" class="bg-red-600 hover:bg-red-700 text-white p-6 rounded-xl transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl">
                <i class="fas fa-graduation-cap text-3xl mb-3"></i>
                <h3 class="text-lg font-semibold mb-2">Courses</h3>
                <p class="text-red-100 text-sm">Explore courses</p>
            </a>
        </div>
        
        <!-- Search Form -->
        <div class="bg-white rounded-2xl shadow-xl p-8 mb-12">
            <h3 class="text-2xl font-bold text-gray-900 mb-6">
                <i class="fas fa-search text-blue-600 mr-2"></i>
                Search for What You Need
            </h3>
            <form action="search.php" method="GET" class="max-w-2xl mx-auto">
                <div class="flex flex-col sm:flex-row gap-4">
                    <input 
                        type="text" 
                        name="query" 
                        placeholder="Search universities, colleges, courses..." 
                        required
                        class="flex-1 px-6 py-4 text-gray-700 text-lg rounded-xl border-2 border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                    <button 
                        type="submit" 
                        class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-xl font-semibold text-lg transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl flex items-center justify-center gap-2"
                    >
                        <i class="fas fa-search"></i>
                        Search
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Popular Links -->
        <div class="bg-gray-50 rounded-2xl p-8">
            <h3 class="text-xl font-semibold text-gray-900 mb-6">Popular Pages</h3>
            <div class="flex flex-wrap justify-center gap-3">
                <a href="pages/universities.php" class="bg-white hover:bg-blue-50 text-blue-600 px-4 py-2 rounded-full border border-blue-200 transition-all duration-300 hover:border-blue-400">
                    <i class="fas fa-university mr-1"></i>
                    All Universities
                </a>
                <a href="pages/colleges.php" class="bg-white hover:bg-green-50 text-green-600 px-4 py-2 rounded-full border border-green-200 transition-all duration-300 hover:border-green-400">
                    <i class="fas fa-building mr-1"></i>
                    All Colleges
                </a>
                <a href="pages/courses.php" class="bg-white hover:bg-purple-50 text-purple-600 px-4 py-2 rounded-full border border-purple-200 transition-all duration-300 hover:border-purple-400">
                    <i class="fas fa-graduation-cap mr-1"></i>
                    All Courses
                </a>
                <a href="login.php" class="bg-white hover:bg-gray-50 text-gray-600 px-4 py-2 rounded-full border border-gray-200 transition-all duration-300 hover:border-gray-400">
                    <i class="fas fa-sign-in-alt mr-1"></i>
                    Login
                </a>
                <a href="register.php" class="bg-white hover:bg-gray-50 text-gray-600 px-4 py-2 rounded-full border border-gray-200 transition-all duration-300 hover:border-gray-400">
                    <i class="fas fa-user-plus mr-1"></i>
                    Register
                </a>
            </div>
        </div>
        
        <!-- Contact Info -->
        <div class="mt-12 text-gray-500">
            <p class="mb-2">
                <i class="fas fa-question-circle mr-2"></i>
                Still can't find what you're looking for?
            </p>
            <p>
                <i class="fas fa-envelope mr-2"></i>
                Contact us at 
                <a href="mailto:support@edupool.com" class="text-blue-600 hover:text-blue-700 font-medium">
                    support@edupool.com
                </a>
            </p>
        </div>
    </div>
</section>

<!-- Additional JavaScript for enhanced UX -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-focus on search input
    const searchInput = document.querySelector('input[name="query"]');
    if (searchInput) {
        searchInput.focus();
    }
    
    // Add some interactive animations
    const cards = document.querySelectorAll('a[class*="transform hover:scale-105"]');
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.05) translateY(-2px)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1) translateY(0)';
        });
    });
});

// Track 404 errors (optional - for analytics)
if (typeof gtag !== 'undefined') {
    gtag('event', 'page_view', {
        page_title: '404 - Page Not Found',
        page_location: window.location.href
    });
}
</script>

<?php require_once 'includes/footer.php'; ?>
