<?php
http_response_code(500);
require_once 'includes/header.php';
?>

<!-- 500 Server Error Page -->
<section class="min-h-screen bg-gradient-to-br from-red-50 to-orange-50 flex items-center justify-center py-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <!-- Error Illustration -->
        <div class="mb-12">
            <div class="relative">
                <!-- Large 500 Text -->
                <h1 class="text-9xl md:text-[12rem] font-bold text-gray-200 select-none">500</h1>
                
                <!-- Overlay Icon -->
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="w-32 h-32 bg-red-600 rounded-full flex items-center justify-center shadow-2xl">
                        <i class="fas fa-exclamation-triangle text-4xl text-white"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Error Message -->
        <div class="mb-12">
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                Server Error
            </h2>
            <p class="text-xl text-gray-600 mb-8 max-w-2xl mx-auto leading-relaxed">
                We're experiencing some technical difficulties on our end. 
                Our team has been notified and is working to resolve this issue as quickly as possible.
            </p>
        </div>
        
        <!-- Status Information -->
        <div class="bg-white rounded-2xl shadow-xl p-8 mb-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="text-center">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-server text-2xl text-red-600"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Server Issue</h3>
                    <p class="text-gray-600 text-sm">Temporary server problem</p>
                </div>
                
                <div class="text-center">
                    <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-tools text-2xl text-yellow-600"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Being Fixed</h3>
                    <p class="text-gray-600 text-sm">Our team is working on it</p>
                </div>
                
                <div class="text-center">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-clock text-2xl text-green-600"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Back Soon</h3>
                    <p class="text-gray-600 text-sm">Should be resolved shortly</p>
                </div>
            </div>
        </div>
        
        <!-- What You Can Do -->
        <div class="bg-gray-50 rounded-2xl p-8 mb-12">
            <h3 class="text-2xl font-bold text-gray-900 mb-6">What You Can Do</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="text-left">
                    <h4 class="text-lg font-semibold text-gray-900 mb-3 flex items-center">
                        <i class="fas fa-redo text-blue-600 mr-2"></i>
                        Try Again
                    </h4>
                    <ul class="text-gray-600 space-y-2">
                        <li class="flex items-center gap-2">
                            <i class="fas fa-check text-green-500 text-sm"></i>
                            Refresh this page in a few minutes
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fas fa-check text-green-500 text-sm"></i>
                            Clear your browser cache
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fas fa-check text-green-500 text-sm"></i>
                            Try a different browser
                        </li>
                    </ul>
                </div>
                
                <div class="text-left">
                    <h4 class="text-lg font-semibold text-gray-900 mb-3 flex items-center">
                        <i class="fas fa-route text-purple-600 mr-2"></i>
                        Alternative Options
                    </h4>
                    <ul class="text-gray-600 space-y-2">
                        <li class="flex items-center gap-2">
                            <i class="fas fa-check text-green-500 text-sm"></i>
                            Visit our homepage
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fas fa-check text-green-500 text-sm"></i>
                            Browse other sections
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fas fa-check text-green-500 text-sm"></i>
                            Contact our support team
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-12">
            <button onclick="location.reload()" class="bg-blue-600 hover:bg-blue-700 text-white p-4 rounded-xl transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl">
                <i class="fas fa-redo text-2xl mb-2"></i>
                <div class="text-sm font-semibold">Refresh Page</div>
            </button>
            
            <a href="index.php" class="bg-green-600 hover:bg-green-700 text-white p-4 rounded-xl transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl">
                <i class="fas fa-home text-2xl mb-2"></i>
                <div class="text-sm font-semibold">Go Home</div>
            </a>
            
            <a href="search.php" class="bg-purple-600 hover:bg-purple-700 text-white p-4 rounded-xl transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl">
                <i class="fas fa-search text-2xl mb-2"></i>
                <div class="text-sm font-semibold">Search</div>
            </a>
            
            <a href="mailto:support@edupool.com" class="bg-red-600 hover:bg-red-700 text-white p-4 rounded-xl transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl">
                <i class="fas fa-envelope text-2xl mb-2"></i>
                <div class="text-sm font-semibold">Contact Us</div>
            </a>
        </div>
        
        <!-- Error Details (for development) -->
        <?php if (defined('DEVELOPMENT_MODE') && DEVELOPMENT_MODE): ?>
        <div class="bg-red-50 border border-red-200 rounded-xl p-6 text-left">
            <h4 class="text-lg font-semibold text-red-800 mb-3">
                <i class="fas fa-bug mr-2"></i>
                Development Information
            </h4>
            <div class="text-sm text-red-700 space-y-2">
                <p><strong>Time:</strong> <?php echo date('Y-m-d H:i:s'); ?></p>
                <p><strong>URL:</strong> <?php echo htmlspecialchars($_SERVER['REQUEST_URI'] ?? 'Unknown'); ?></p>
                <p><strong>Method:</strong> <?php echo htmlspecialchars($_SERVER['REQUEST_METHOD'] ?? 'Unknown'); ?></p>
                <p><strong>User Agent:</strong> <?php echo htmlspecialchars(substr($_SERVER['HTTP_USER_AGENT'] ?? 'Unknown', 0, 100)); ?></p>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Contact Information -->
        <div class="mt-12 text-gray-500">
            <p class="mb-2">
                <i class="fas fa-clock mr-2"></i>
                If the problem persists, please contact our support team
            </p>
            <p>
                <i class="fas fa-envelope mr-2"></i>
                Email: 
                <a href="mailto:support@edupool.com" class="text-red-600 hover:text-red-700 font-medium">
                    support@edupool.com
                </a>
            </p>
        </div>
    </div>
</section>

<!-- Auto-refresh script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-refresh after 30 seconds (optional)
    // setTimeout(function() {
    //     location.reload();
    // }, 30000);
    
    // Add loading state to refresh button
    const refreshBtn = document.querySelector('button[onclick="location.reload()"]');
    if (refreshBtn) {
        refreshBtn.addEventListener('click', function() {
            this.innerHTML = '<i class="fas fa-spinner fa-spin text-2xl mb-2"></i><div class="text-sm font-semibold">Refreshing...</div>';
            this.disabled = true;
        });
    }
});

// Track 500 errors (optional - for analytics)
if (typeof gtag !== 'undefined') {
    gtag('event', 'exception', {
        description: '500 Server Error',
        fatal: false
    });
}
</script>

<?php require_once 'includes/footer.php'; ?>
