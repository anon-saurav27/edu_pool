<?php
require_once 'includes/db_connect.php';
require_once 'includes/header.php';
?>

<!-- About Hero Section -->
<section class="relative bg-gradient-to-br from-blue-600 via-blue-700 to-blue-800 text-white overflow-hidden">
    <div class="absolute inset-0 bg-black opacity-20"></div>
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-32">
        <div class="text-center max-w-4xl mx-auto">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6 leading-tight">
                About <span class="text-yellow-300">EduPool</span>
            </h1>
            <p class="text-xl md:text-2xl mb-10 text-blue-100 leading-relaxed">
                Empowering students to discover their perfect educational journey
            </p>
        </div>
    </div>
</section>

<!-- Mission Section -->
<section class="py-16 lg:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">
                    Our Mission
                </h2>
                <p class="text-lg text-gray-600 mb-6 leading-relaxed">
                    EduPool was founded with a simple yet powerful vision: to make quality education accessible to everyone. 
                    We believe that every student deserves the opportunity to find their perfect educational path, regardless 
                    of their background or location.
                </p>
                <p class="text-lg text-gray-600 mb-6 leading-relaxed">
                    Our platform connects students with universities, colleges, and courses that match their aspirations, 
                    helping them make informed decisions about their future.
                </p>
                <div class="flex items-center space-x-4">
                    <div class="bg-blue-100 p-3 rounded-full">
                        <i class="fas fa-graduation-cap text-blue-600 text-xl"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">Education for All</h3>
                        <p class="text-gray-600">Breaking barriers to quality education</p>
                    </div>
                </div>
            </div>
            <div>
                <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                     alt="Students learning" 
                     class="rounded-2xl shadow-lg w-full h-80 object-cover">
            </div>
        </div>
    </div>
</section>

<!-- Values Section -->
<section class="py-16 lg:py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                Our Core Values
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                The principles that guide everything we do
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="bg-white rounded-xl shadow-lg p-8 text-center hover:shadow-xl transition-shadow duration-300">
                <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-users text-blue-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-3">Student-Centric</h3>
                <p class="text-gray-600">Every decision we make puts students first</p>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-8 text-center hover:shadow-xl transition-shadow duration-300">
                <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-shield-alt text-green-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-3">Trust & Transparency</h3>
                <p class="text-gray-600">Honest information about every institution</p>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-8 text-center hover:shadow-xl transition-shadow duration-300">
                <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-lightbulb text-purple-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-3">Innovation</h3>
                <p class="text-gray-600">Constantly improving our platform</p>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-8 text-center hover:shadow-xl transition-shadow duration-300">
                <div class="bg-yellow-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-globe text-yellow-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-3">Accessibility</h3>
                <p class="text-gray-600">Education for everyone, everywhere</p>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="py-16 lg:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                Meet Our Team
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                The passionate individuals behind EduPool
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="bg-white rounded-xl shadow-lg p-6 text-center hover:shadow-xl transition-shadow duration-300">
                <img src="https://static.vecteezy.com/system/resources/thumbnails/024/346/462/small_2x/3d-happy-cartoon-boy-on-transparent-background-generative-ai-png.png" 
                     alt="Team Member" 
                     class="w-32 h-32 rounded-full mx-auto mb-4 object-cover">
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Saurav Giri</h3>
                <p class="text-blue-600 mb-3">Founder & CEO</p>
                <p class="text-gray-600">15+ years in educational technology</p>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6 text-center hover:shadow-xl transition-shadow duration-300">
                <img src="https://static.vecteezy.com/system/resources/thumbnails/024/346/462/small_2x/3d-happy-cartoon-boy-on-transparent-background-generative-ai-png.png" 
                     alt="Team Member" 
                     class="w-32 h-32 rounded-full mx-auto mb-4 object-cover">
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Sagar Khati</h3>
                <p class="text-blue-600 mb-3">Head of Product</p>
                <p class="text-gray-600">Former education consultant</p>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6 text-center hover:shadow-xl transition-shadow duration-300">
                <img src="https://static.vecteezy.com/system/resources/thumbnails/024/346/462/small_2x/3d-happy-cartoon-boy-on-transparent-background-generative-ai-png.png" 
                     alt="Team Member" 
                     class="w-32 h-32 rounded-full mx-auto mb-4 object-cover">
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Rohan Chaudhary</h3>
                <p class="text-blue-600 mb-3">Technical Lead</p>
                <p class="text-gray-600">Full-stack development expert</p>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-16 lg:py-24 bg-gradient-to-r from-blue-600 to-purple-600 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">
                Our Impact
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-center">
            <div>
                <div class="text-4xl md:text-5xl font-bold mb-2">50,000+</div>
                <div class="text-blue-200">Students Helped</div>
            </div>
            <div>
                <div class="text-4xl md:text-5xl font-bold mb-2">500+</div>
                <div class="text-blue-200">Universities</div>
            </div>
            <div>
                <div class="text-4xl md:text-5xl font-bold mb-2">1,200+</div>
                <div class="text-blue-200">Colleges</div>
            </div>
            <div>
                <div class="text-4xl md:text-5xl font-bold mb-2">3,000+</div>
                <div class="text-blue-200">Courses</div>
            </div>
        </div>
    </div>
</section>

<!-- Journey Section -->
<section class="py-16 lg:py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                Our Journey
            </h2>
        </div>

        <div class="max-w-3xl mx-auto">
            <div class="space-y-8">
                <div class="flex items-start space-x-4">
                    <div class="bg-blue-600 text-white rounded-full w-8 h-8 flex items-center justify-center font-bold">1</div>
                    <div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">2022 - The Beginning</h3>
                        <p class="text-gray-600">EduPool was founded with a mission to democratize education access</p>
                    </div>
                </div>
                
                <div class="flex items-start space-x-4">
                    <div class="bg-blue-600 text-white rounded-full w-8 h-8 flex items-center justify-center font-bold">2</div>
                    <div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">2023 - Platform Launch</h3>
                        <p class="text-gray-600">Launched our comprehensive educational platform</p>
                    </div>
                </div>
                
                <div class="flex items-start space-x-4">
                    <div class="bg-blue-600 text-white rounded-full w-8 h-8 flex items-center justify-center font-bold">3</div>
                    <div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">2024 - Rapid Growth</h3>
                        <p class="text-gray-600">Expanded to 500+ universities and 50,000+ students</p>
                    </div>
                </div>
                
                <div class="flex items-start space-x-4">
                    <div class="bg-blue-600 text-white rounded-full w-8 h-8 flex items-center justify-center font-bold">4</div>
                    <div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Future - Global Expansion</h3>
                        <p class="text-gray-600">Expanding to serve students worldwide</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
