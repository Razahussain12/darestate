<?php include_once __DIR__ . '/../partials/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DAR ESTATE - Discover Amazing Real Estate</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/animate.css@4.1.1/animate.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
      html, body { overflow-x: hidden; }
      * { box-sizing: border-box; }
      body { background: #f8fafc; }
      .slider-btn { background: rgba(0,0,0,0.3); color: #fff; }
      .slider-dot { transition: background 0.3s; }
      .slider-caption { text-shadow: 0 2px 8px rgba(0,0,0,0.3); }
      footer.bg-darkblue {
        background: #0a2256 !important;
      }
      footer.bg-darkblue, footer.bg-darkblue * {
        color: #fff !important;
        fill: #fff !important;
        border-color: #223366 !important;
      }
      #footerSocial a {
        color: #fff !important;
        opacity: 1 !important;
      }
      #footerSocial a:hover {
        color: #60a5fa !important;
      }
      nav.bg-darkblue {
        background: #0a2256 !important;
      }
      nav.bg-darkblue, nav.bg-darkblue * {
        color: #fff !important;
        fill: #fff !important;
      }
      .dropdown-menu {
        color: #0a2256 !important;
      }
      .dropdown-menu a {
        color: #0a2256 !important;
      }
      #mainNavbar .dropdown-menu,
      #mainNavbar .dropdown-menu a {
        color: #0a2256 !important;
        background: #fff !important;
      }
      /* Category Cards Styling */
      .category-card {
        min-height: 120px;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      }
      .category-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        border-color: #0a2256;
      }
      .category-card .category-icon {
        transition: transform 0.3s ease;
      }
      .category-card:hover .category-icon {
        transform: scale(1.1);
      }
      @media (max-width: 640px) {
        .category-card {
          min-height: 100px;
          padding: 1rem;
        }
      }
    </style>
</head>
<body style="overflow-x:hidden;">
    <?php include 'includes/navbar.php'; ?>
    <style>
    #mainNavbar { margin-bottom: 0; }
    #heroSection { margin-top: 5.5rem; }
    @media (max-width: 768px) { #heroSection { margin-top: 4.5rem; } }
    #heroContent {
        min-height: 350px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 100%;
    }
    </style>
    <!-- Mobile Nav Drawer -->
    <div id="mobileNavDrawer" class="fixed inset-0 bg-white z-50 flex flex-col items-center justify-center space-y-8 text-xl font-semibold hidden animate__animated animate__fadeInDown">
        <button id="closeMobileNavDrawer" class="absolute top-6 right-6 p-2"><svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button>
        <ul id="mobileNavbarLinks" class="flex flex-col items-center space-y-6"></ul>
        <div id="mobileNavbarSocial" class="flex items-center space-x-3 mt-10"></div>
    </div>
    <section id="heroSection" class="relative w-full rounded-3xl overflow-hidden shadow-lg mt-6 mb-10" style="min-height:600px;max-width:100vw;overflow-x:hidden;">
        <div id="heroBg" class="absolute inset-0 w-full h-full bg-cover bg-center transition-all duration-700 scale-100"></div>
        <!-- Navbar inside hero -->
        <div class="relative z-20 flex flex-col md:flex-row md:items-center md:justify-between px-4 md:px-12 pt-6 md:pt-8 space-y-4 md:space-y-0">
            <div id="navbarLogo" class="flex items-center justify-center md:justify-start w-full md:w-auto">
                <!-- Logo will be injected here (site_logo_dark) -->
            </div>
            <div class="flex flex-row w-full md:w-auto justify-between items-center space-x-2 md:space-x-0">
                <button id="bookAppointmentBtn" class="flex-1 md:flex-none bg-white text-gray-900 border-0 shadow px-4 md:px-6 py-2 rounded-full flex items-center justify-center space-x-2 hover:scale-105 hover:bg-gray-100 transition-transform duration-200 animate__animated animate__fadeInRight text-sm md:text-base" onclick="window.location.href='contact.php'">
                    <span>Book Appointment</span>
                    <span class="bg-gray-900 text-white rounded-full p-1 ml-2 flex items-center justify-center"><svg class="w-4 h-4 gold-arrow-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg></span>
                </button>
            </div>
        </div>
        <!-- Hero Content -->
        <div class="relative z-10 flex flex-col justify-center items-center h-[500px] md:h-[600px] px-4 md:px-16">
            <div id="heroContent" class="w-full flex flex-col items-center justify-center h-full animate__animated opacity-0">
                <h1 id="heroTitle" class="text-3xl md:text-5xl font-bold text-white mb-6 text-center" style="line-height:1.1;"></h1>
                <div class="flex justify-center">
                    <button id="exploreBtn" class="bg-white text-gray-900 px-5 md:px-8 py-2 md:py-3 rounded-full font-semibold shadow flex items-center space-x-2 md:space-x-3 hover:scale-105 hover:bg-gray-100 transition-transform duration-200 animate__animated animate__fadeInUp text-sm md:text-base" onclick="window.location.href='properties.php'">
                        <span>Explore Properties</span>
                        <span class="bg-gray-900 text-white rounded-full p-1 flex items-center justify-center"><svg class="w-5 h-5 gold-arrow-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg></span>
                    </button>
                </div>
            </div>
        </div>
        <!-- Stats Bar -->
        <div class="absolute left-0 right-0 bottom-0 mx-2 md:mx-8 mb-2 md:mb-8 bg-white bg-opacity-95 py-4 md:py-8 flex flex-col md:flex-row justify-center items-center space-y-2 md:space-y-0 md:space-x-16 rounded-b-2xl md:rounded-b-3xl shadow-lg animate__animated animate__fadeInUp" style="backdrop-filter: blur(2px);">
            <div class="flex flex-row w-full justify-around md:justify-center md:w-auto">
                <div class="text-center animate__animated animate__fadeInUp mx-2" style="animation-delay:0.2s;">
                    <div class="text-lg md:text-4xl font-bold stat-primary">12+</div>
                    <div class="text-gray-700 text-xs md:text-base">Years Experience</div>
                </div>
                <div class="text-center animate__animated animate__fadeInUp mx-2" style="animation-delay:0.4s;">
                    <div class="text-lg md:text-4xl font-bold stat-primary">200+</div>
                    <div class="text-gray-700 text-xs md:text-base">Successful Projects</div>
                </div>
                <div class="text-center animate__animated animate__fadeInUp mx-2" style="animation-delay:0.6s;">
                    <div class="text-lg md:text-4xl font-bold stat-primary">100+</div>
                    <div class="text-gray-700 text-xs md:text-base">Happy Customers</div>
                </div>
            </div>
        </div>
    </section>
    <main class="max-w-7xl mx-auto py-8 px-4 w-full" style="overflow-x:hidden;">
        <div class="mb-10">
            <h2 class="text-3xl md:text-5xl font-bold mb-2 text-center"  style="color:#0a2256;">Cool Properties You'll Love</h2>
            <p class="text-gray-600 text-base md:text-lg mb-6 text-center"  style="color:#0a2256;">Explore our handpicked selection of premium properties in the most desirable locations</p>
            <div id="propertyGrid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8"></div>
            <div class="flex justify-end mt-6">
                <button id="exploreAllBtn" class="flex items-center bg-gray-900 text-white px-7 py-3 rounded-full font-semibold shadow hover:scale-105 transition-transform duration-200 text-lg">
                    Explore All
                    <span class="bg-white text-gray-900 rounded-full p-1 ml-3 flex items-center justify-center"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg></span>
                </button>
            </div>
            <div id="pagination" class="flex justify-center mt-8 space-x-2"></div>
        </div>
    </main>
    <!-- Testimonials Heading -->
    <div class="w-full flex justify-center mb-4" data-aos="fade-up">
        <h2 class="text-3xl md:text-4xl font-bold text-center"  style="color:#0a2256;">Testimonials</h2>
    </div>
    <!-- Testimonial Slider Section -->
    <section id="testimonialSection" class="max-w-5xl mx-auto my-16 bg-white rounded-3xl shadow-lg p-8 flex flex-col md:flex-row items-center" data-aos="fade-up">
        <div class="w-full md:w-1/2 flex justify-center items-center mb-8 md:mb-0">
            <img id="testimonialImage" src="../images/testimonls/testimonl1.jpg" alt="Client Photo" class="rounded-2xl object-cover w-80 h-64 md:w-96 md:h-80 shadow-lg" style="background:#eee;">
        </div>
        <div class="w-full md:w-1/2 flex flex-col justify-center px-0 md:px-8">
            <div class="text-2xl md:text-3xl font-semibold mb-4" id="testimonialTitle"></div>
            <div class="text-gray-600 text-base md:text-lg mb-6" id="testimonialMessage"></div>
            <div class="flex items-center mb-2" id="testimonialStars"></div>
            <hr class="my-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div>
                        <div class="font-semibold" id="testimonialName"></div>
                    </div>
                </div>
                <div class="flex items-center space-x-2">
                    <button id="testimonialPrev" class="w-10 h-10 flex items-center justify-center rounded-full border border-gray-300 hover:bg-gray-100 transition"><span class="text-2xl">&#8592;</span></button>
                    <button id="testimonialNext" class="w-10 h-10 flex items-center justify-center rounded-full border border-gray-300 hover:bg-gray-100 transition"><span class="text-2xl">&#8594;</span></button>
                </div>
            </div>
        </div>
    </section>
    <!-- Feedback Form Section (now before static image slider) -->
    <section id="feedbackSection" class="w-full flex flex-col items-center justify-center py-16 bg-white" data-aos="fade-up">
        <div class="w-full flex justify-center mb-4" data-aos="fade-up">
            <h2 class="text-3xl md:text-4xl font-bold text-center"  style="color:#0a2256;">Give Us Your Feedback</h2>
        </div>
        <div class="max-w-xl w-full mx-auto bg-gray-50 rounded-3xl shadow-lg p-8">
            <h2 class="text-3xl font-bold mb-6 text-center text-blue-900">We Value Your Feedback</h2>
            <form id="feedbackForm" class="space-y-6">
                <div>
                    <label for="fbName" class="block text-gray-700 font-semibold mb-1">Name</label>
                    <input type="text" id="fbName" name="name" class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700" placeholder="Your Name" required>
                </div>
                <div>
                    <label for="fbMessage" class="block text-gray-700 font-semibold mb-1">Message</label>
                    <textarea id="fbMessage" name="message" class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700" placeholder="Your feedback..." required></textarea>
                </div>
                <div>
                    <label for="fbRating" class="block text-gray-700 font-semibold mb-1">Rating</label>
                    <select id="fbRating" name="rating" class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700" required>
                        <option value="">Select rating</option>
                        <option value="5">★★★★★ (5)</option>
                        <option value="4">★★★★☆ (4)</option>
                        <option value="3">★★★☆☆ (3)</option>
                        <option value="2">★★☆☆☆ (2)</option>
                        <option value="1">★☆☆☆☆ (1)</option>
                    </select>
                </div>
                <button type="submit" class="w-full py-2 bg-blue-900 text-yellow-400 font-bold rounded hover:bg-blue-800 transition">Submit Feedback</button>
                <div id="fbSuccess" class="hidden text-green-600 text-center font-semibold mt-4"></div>
            </form>
        </div>
    </section>
    <!-- Property Modal -->
    <div class="w-full flex justify-center mb-4" data-aos="fade-up">
            <h2 class="text-3xl md:text-4xl font-bold text-center"  style="color:#0a2256;">Some Of Our Properties</h2>
        </div>
    <div id="propertyModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 hidden">
        <div class="bg-white rounded-2xl shadow-lg max-w-2xl w-full p-6 relative animate__animated animate__fadeInDown">
            <button id="closeModalBtn" class="absolute top-2 right-2 z-20 text-gray-500 hover:text-gray-900 text-3xl bg-white bg-opacity-80 rounded-full w-10 h-10 flex items-center justify-center shadow-lg">&times;</button>
            <div id="modalContent"></div>
        </div>
    </div>
    <!-- Static Image Slider Section -->
    
    <section id="staticSliderSection" class="w-full my-16 px-0" data-aos="fade-left">
        <div class="relative w-full flex items-center justify-center">
            <button id="staticSliderPrev" class="absolute left-4 z-10 bg-white bg-opacity-70 rounded-full w-12 h-12 flex items-center justify-center text-3xl font-bold shadow hover:bg-opacity-100 transition hidden md:flex" style="top:50%;transform:translateY(-50%);">&#8592;</button>
            <div id="staticSliderWrapper" class="w-full flex items-center justify-center">
                <!-- Images will be injected here -->
            </div>
            <button id="staticSliderNext" class="absolute right-4 z-10 bg-white bg-opacity-70 rounded-full w-12 h-12 flex items-center justify-center text-3xl font-bold shadow hover:bg-opacity-100 transition hidden md:flex" style="top:50%;transform:translateY(-50%);">&#8594;</button>
        </div>
        <div id="staticSliderIndicators" class="flex justify-center mt-4 space-x-2"></div>
    </section>
    
    <!-- Browse by Category Section -->
    <section id="categoriesSection" class="w-full my-16 px-4" data-aos="fade-up">
        <div class="max-w-6xl mx-auto">
            <h2 class="text-3xl md:text-4xl font-bold text-center mb-12" style="color:#0a2256;">BROWSE BY CATEGORY</h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-7 gap-4 md:gap-6">
                <!-- Home Category -->
                <div class="category-card bg-white rounded-2xl shadow-lg p-6 flex flex-col items-center justify-center text-center hover:shadow-xl transition-all duration-300 cursor-pointer" data-category="home" data-url="<?php echo $base_url; ?>home.php">
                    <div class="category-icon mb-4">
                        <svg class="w-12 h-12 md:w-16 md:h-16" style="color:#0a2256;" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/>
                        </svg>
                    </div>
                    <h3 class="text-sm md:text-base font-semibold" style="color:#666;">Home</h3>
                </div>
                
                <!-- Property Category -->
                <div class="category-card bg-white rounded-2xl shadow-lg p-6 flex flex-col items-center justify-center text-center hover:shadow-xl transition-all duration-300 cursor-pointer" data-category="property" data-url="<?php echo $base_url; ?>properties.php">
                    <div class="category-icon mb-4">
                        <svg class="w-12 h-12 md:w-16 md:h-16" style="color:#0a2256;" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m2.25-18v18m13.5-18v18m2.25-18v18M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.75m-.75 3h.75m-.75 3h.75m-3.75-16.5h3.75V21h-3.75V3Z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm md:text-base font-semibold" style="color:#666;">Property</h3>
                </div>
                
                <!-- Ready to Move Category -->
                <div class="category-card bg-white rounded-2xl shadow-lg p-6 flex flex-col items-center justify-center text-center hover:shadow-xl transition-all duration-300 cursor-pointer" data-category="ready-to-move" data-url="<?php echo $base_url; ?>projects.php?status=on_project">
                    <div class="category-icon mb-4">
                        <svg class="w-12 h-12 md:w-16 md:h-16" style="color:#0a2256;" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm md:text-base font-semibold" style="color:#666;">Ready to Move</h3>
                </div>
                
                <!-- Off-plan Project Category -->
                <div class="category-card bg-white rounded-2xl shadow-lg p-6 flex flex-col items-center justify-center text-center hover:shadow-xl transition-all duration-300 cursor-pointer" data-category="off-plan" data-url="<?php echo $base_url; ?>projects.php?status=off_project">
                    <div class="category-icon mb-4">
                        <svg class="w-12 h-12 md:w-16 md:h-16" style="color:#0a2256;" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655-5.653a2.548 2.548 0 0 1-.1-3.528l.893-.893a2.548 2.548 0 0 1 3.528-.1l5.653 4.655M15.124 8.374a2.548 2.548 0 0 1 .1 3.528l-.893.893a2.548 2.548 0 0 1-3.528.1M9.75 12l3-3"/>
                        </svg>
                    </div>
                    <h3 class="text-sm md:text-base font-semibold" style="color:#666;">Off-plan Project</h3>
                </div>
                
                <!-- Developers Category -->
                <div class="category-card bg-white rounded-2xl shadow-lg p-6 flex flex-col items-center justify-center text-center hover:shadow-xl transition-all duration-300 cursor-pointer" data-category="developers" data-url="<?php echo $base_url; ?>developers.php">
                    <div class="category-icon mb-4">
                        <svg class="w-12 h-12 md:w-16 md:h-16" style="color:#0a2256;" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm md:text-base font-semibold" style="color:#666;">Developers</h3>
                </div>
                
                <!-- Contact Us Category -->
                <div class="category-card bg-white rounded-2xl shadow-lg p-6 flex flex-col items-center justify-center text-center hover:shadow-xl transition-all duration-300 cursor-pointer" data-category="contact" data-url="<?php echo $base_url; ?>contact.php">
                    <div class="category-icon mb-4">
                        <svg class="w-12 h-12 md:w-16 md:h-16" style="color:#0a2256;" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm md:text-base font-semibold" style="color:#666;">Contact Us</h3>
                </div>
                
                <!-- About Us Category -->
                <div class="category-card bg-white rounded-2xl shadow-lg p-6 flex flex-col items-center justify-center text-center hover:shadow-xl transition-all duration-300 cursor-pointer" data-category="about" data-url="<?php echo $base_url; ?>about.php">
                    <div class="category-icon mb-4">
                        <svg class="w-12 h-12 md:w-16 md:h-16" style="color:#0a2256;" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm md:text-base font-semibold" style="color:#666;">About Us</h3>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Contact Us CTA Section -->
    <div class="w-full flex justify-center mb-4" data-aos="fade-up">
            <h2 class="text-3xl md:text-4xl font-bold text-center " style="color:#0a2256;">Let's Contact Us</h2>
        </div>
    <section id="contactCtaSection" class="w-full flex flex-col items-center justify-center py-20" style="background: url('../images/Footer/footer.jpg') center/cover no-repeat;" data-aos="fade-right">
        <div class="max-w-2xl w-full mx-auto text-center text-white" style="backdrop-filter: blur(0.5px); background: rgba(0,0,0,0.25); border-radius: 2rem; padding: 3rem 2rem;">
            <h2 class="text-3xl md:text-5xl font-bold mb-4">Looking for your perfect pad?</h2>
            <p class="text-lg md:text-xl mb-8">Chat with our cool agents for a chill property consultation. We'll help you find the perfect home that fits your vibe!</p>
            <button onclick="window.location.href='contact.php'" class="bg-white text-gray-900 px-8 py-3 rounded-full font-semibold shadow flex items-center justify-center mx-auto text-lg group hover:bg-gray-100 transition">
                Contact us Today
                <span class="ml-3 bg-gray-900 text-white rounded-full w-8 h-8 flex items-center justify-center group-hover:bg-gray-800 transition"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg></span>
            </button>
        </div>
    </section>
    <?php include 'includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    console.log('Footer script loaded');
    document.addEventListener('DOMContentLoaded', () => {
        console.log('DOM fully loaded');
        const settingsUrl = api_base_url + 'settings.php';
        console.log('Fetching settings from:', settingsUrl);
        fetch(settingsUrl)
            .then(res => res.json())
            .then(data => {
                if (data.success && Array.isArray(data.data)) {
                    console.log('Settings fetched:', data.data);
                    renderFooter(data.data);
                } else {
                    console.warn('Settings API did not return expected data:', data);
                }
            })
            .catch(err => {
                console.error('Error fetching settings:', err);
            });
    });
    function renderFooter(settings) {
        console.log('renderFooter called with:', settings);
        const logoDiv = document.getElementById('footerLogo');
        const logoSetting = settings.find(s => s.setting_key === 'site_logo_light');
        if (logoDiv) {
            if (logoSetting && logoSetting.setting_value) {
                const logoPath = logoSetting.setting_value.replace('./', '').replace('assets/', 'images/').replace('public/', '');
                logoDiv.innerHTML = `<img src="${logoPath}" alt="Logo" class="h-12 w-auto">`;
            } else {
                logoDiv.innerHTML = '<span class="text-2xl font-bold text-blue-400">DAR ESTATE</span>';
            }
        }
        const aboutDiv = document.getElementById('footerAbout');
        const aboutSetting = settings.find(s => s.setting_key === 'footer_about_us');
        if (aboutDiv) aboutDiv.textContent = aboutSetting && aboutSetting.setting_value ? aboutSetting.setting_value : '';
        const socialDiv = document.getElementById('footerSocial');
        if (socialDiv) {
            let socials = '';
            for (let i = 0; i < 6; i++) {
                const icon = settings.find(s => s.setting_key === `footer_social_${i}_icon`);
                const url = settings.find(s => s.setting_key === `footer_social_${i}_url`);
                if (icon && icon.setting_value && url && url.setting_value) {
                    socials += `<a href="${url.setting_value}" target="_blank" rel="noopener" class="text-xl"><i class="${icon.setting_value}"></i></a>`;
                }
            }
            socialDiv.innerHTML = socials;
        }
        const footerPages = document.getElementById('footerPages');
        if (footerPages) {
            const pages = [
                {name:'Home',url:'home.php'},
                {name:'Properties',url:'properties.php'},
                {name:'Agents',url:'agents.php'},
                {name:'About Us',url:'about.php'},
                {name:'Contact',url:'contact.php'}
            ];
            footerPages.innerHTML = pages.map(p=>`<li><a href="${p.url}" class="hover:underline">${p.name}</a></li>`).join('');
        }
        const footerSupport = document.getElementById('footerSupport');
        if (footerSupport) {
            const support = [
                {name:'Talk us',url:'contact.php'},
                {name:'Contact',url:'contact.php'},
                {name:'Newsletter',url:'#'},
                {name:'Support',url:'#'}
            ];
            footerSupport.innerHTML = support.map(p=>`<li><a href="${p.url}" class="hover:underline">${p.name}</a></li>`).join('');
        }
        const footerAddress = document.getElementById('footerAddress');
        if (footerAddress) {
            const addressSetting = settings.find(s => s.setting_key === 'footer_address');
            footerAddress.textContent = addressSetting && addressSetting.setting_value ? addressSetting.setting_value : '';
        }
        const footerPhone = document.getElementById('footerPhone');
        if (footerPhone) {
            const phoneSetting = settings.find(s => s.setting_key === 'footer_phone');
            footerPhone.textContent = phoneSetting && phoneSetting.setting_value ? phoneSetting.setting_value : '';
        }
        const footerEmail = document.getElementById('footerEmail');
        if (footerEmail) {
            const emailSetting = settings.find(s => s.setting_key === 'footer_email');
            footerEmail.textContent = emailSetting && emailSetting.setting_value ? emailSetting.setting_value : '';
        }
        const footerCopyright = document.getElementById('footerCopyright');
        if (footerCopyright) {
            footerCopyright.textContent = `©${new Date().getFullYear()} DAR ESTATE - All Rights Reserved`;
        }
    }
    </script>
    <script>
    let whatsappNumber = '';
    let primaryColor = '#1D4ED8', secondaryColor = '#F59E42';
    var base_url = "<?php echo $base_url; ?>";
    var api_base_url = "<?php echo $api_base_url; ?>";
    var image_base_url = "<?php echo $image_base_url; ?>";
    document.addEventListener('DOMContentLoaded', () => {
        // Fetch logo and colors for navbar/slider
        const navbarSettingsUrl = api_base_url + 'settings.php';
        console.log('Fetching navbar settings from:', navbarSettingsUrl);
        fetch(navbarSettingsUrl)
            .then(res => res.json())
            .then(data => {
                if (data.success && Array.isArray(data.data)) {
                    const logoSetting = data.data.find(s => s.setting_key === 'site_logo_dark');
                    const logoDiv = document.getElementById('navbarLogo');
                    if (logoSetting && logoSetting.setting_value) {
                        const logoPath = logoSetting.setting_value.replace('./', '').replace('assets/', 'images/').replace('public/', '');
                        logoDiv.innerHTML = `<img src="${logoPath}" alt="Logo" class="h-10 w-auto mr-2">`;
                    } else {
                        logoDiv.innerHTML = '';
                    }
                    const pc = data.data.find(s => s.setting_key === 'primary_color');
                    const sc = data.data.find(s => s.setting_key === 'secondary_color');
                    if (pc && pc.setting_value) primaryColor = pc.setting_value;
                    if (sc && sc.setting_value) secondaryColor = sc.setting_value;
                    // Apply colors
                    document.querySelectorAll('.bg-blue-700').forEach(el => el.style.backgroundColor = primaryColor);
                    document.querySelectorAll('.hover\\:bg-blue-800').forEach(el => el.addEventListener('mouseenter',e=>e.target.style.backgroundColor=secondaryColor));
                    document.querySelectorAll('.hover\\:bg-blue-800').forEach(el => el.addEventListener('mouseleave',e=>e.target.style.backgroundColor=primaryColor));
                    document.querySelectorAll('.stat-primary').forEach(el => el.style.color = primaryColor);
                    // Force nav links to be white
                    document.querySelectorAll('#mainNavbar .nav-link').forEach(el => el.style.color = '#fff');
                    // Set gold icon color for Book Appointment and Explore Properties
                    document.querySelectorAll('.gold-arrow-icon').forEach(el => {
                        if (secondaryColor) {
                            el.style.color = secondaryColor;
                            el.style.fill = secondaryColor;
                        }
                    });
                }
            });
        // Fetch WhatsApp number on load
        const whatsappUrl = api_base_url + 'get_whatsapp.php';
        console.log('Fetching WhatsApp from:', whatsappUrl);
        fetch(whatsappUrl)
            .then(res => res.json())
            .then(data => {
                if (data.success && data.number) {
                    whatsappNumber = data.number;
                }
            });
        // Fetch hero/slider data for hero section
        const slidersUrl = api_base_url + 'sliders.php';
        console.log('Fetching sliders from:', slidersUrl);
        fetch(slidersUrl)
            .then(res => res.json())
            .then(data => {
                if (data.success && Array.isArray(data.data) && data.data.length) {
                    const slide = data.data[0];
                    const heroBg = document.getElementById('heroBg');
                    // Check if the image path is valid and exists
                    if (slide.image_path && !slide.image_path.includes('slider_68721d4fed4ee3')) {
                        const imagePath = slide.image_path.replace('assets/', 'images/').replace('public/', '');
                        heroBg.style.backgroundImage = `url(../${imagePath})`;
                    } else {
                        // Use a default image if the path is corrupted
                        heroBg.style.backgroundImage = `url(../images/sliders/slider1.jpg)`;
                    }
                    heroBg.classList.add('animate-zoom-bg');
                    document.getElementById('heroTitle').textContent = slide.caption || slide.title || 'Welcome to DAR ESTATE';
                    const heroContent = document.getElementById('heroContent');
                    setTimeout(() => {
                        heroContent.classList.remove('opacity-0');
                        heroContent.classList.add('animate__fadeInLeft', 'opacity-100');
                    }, 300);
                } else {
                    // Set default hero background if no slider data
                    const heroBg = document.getElementById('heroBg');
                    heroBg.style.backgroundImage = `url(${base_url}public/images/sliders/slider1.jpg)`;
                    heroBg.classList.add('animate-zoom-bg');
                    document.getElementById('heroTitle').textContent = 'Welcome to DAR ESTATE';
                    const heroContent = document.getElementById('heroContent');
                    setTimeout(() => {
                        heroContent.classList.remove('opacity-0');
                        heroContent.classList.add('animate__fadeInLeft', 'opacity-100');
                    }, 300);
                }
            })
            .catch(error => {
                console.error('Error loading hero slider:', error);
                // Set default hero background on error
                const heroBg = document.getElementById('heroBg');
                heroBg.style.backgroundImage = `url(../images/sliders/slider1.jpg)`;
                heroBg.classList.add('animate-zoom-bg');
                document.getElementById('heroTitle').textContent = 'Welcome to DAR ESTATE';
                const heroContent = document.getElementById('heroContent');
                setTimeout(() => {
                    heroContent.classList.remove('opacity-0');
                    heroContent.classList.add('animate__fadeInLeft', 'opacity-100');
                }, 300);
            });
        // Fetch states and cities for filters
        fetchStatesAndCities();
        // Fetch properties
        fetchProperties();
        // Init AOS
        AOS.init({ duration: 700, once: true });
        // Mobile menu logic
        const mobileMenuBtn = document.getElementById('navbarMenuBtn');
        const mobileNav = document.getElementById('mobileNavDrawer');
        const closeMobileNav = document.getElementById('closeMobileNavDrawer');
        mobileMenuBtn.addEventListener('click', () => { mobileNav.classList.remove('hidden'); });
        closeMobileNav.addEventListener('click', () => { mobileNav.classList.add('hidden'); });
    });
    // Advanced slider logic
    let sliderIndex = 0, sliderData = [], sliderInterval = null;
    function renderSlider(data) {
        sliderData = data;
        const wrapper = document.getElementById('sliderWrapper');
        const dots = document.getElementById('sliderDots');
        const prevBtn = document.getElementById('sliderPrev');
        const nextBtn = document.getElementById('sliderNext');
        function showSlide(idx, manual = false) {
            sliderIndex = idx;
            const slide = sliderData[idx];
            // If both title and caption exist, show both. If only caption, show it in blue.
            let titleHtml = '';
            if (slide.title) {
                titleHtml += `<div class='text-2xl md:text-4xl font-bold mb-2' style='color:#FFD700;text-shadow:0 2px 8px rgba(0,0,0,0.3);'>${slide.title}</div>`;
            }
            let captionHtml = '';
            if (slide.caption) {
                captionHtml = `<div class='text-3xl md:text-5xl font-bold mb-2 slider-caption animate__animated animate__fadeInDown' style='color:${primaryColor};text-shadow:0 2px 8px rgba(0,0,0,0.3);'>${slide.caption}</div>`;
            }
            if (!slide.title && slide.caption) {
                // Only caption exists, use blue
                titleHtml = `<div class='text-3xl md:text-5xl font-bold mb-2 slider-caption animate__animated animate__fadeInDown' style='color:${primaryColor};text-shadow:0 2px 8px rgba(0,0,0,0.3);'>${slide.caption}</div>`;
                captionHtml = '';
            }
            wrapper.innerHTML = `
                <a href="${slide.link || '#'}" class="block w-full h-full relative group transition-all duration-700">
                    <img src="../${slide.image_path}" alt="Slide" class="object-cover w-full h-[380px] md:h-[480px] transition-all duration-700">
                    <div class="absolute inset-0 flex flex-col justify-center items-center pointer-events-none">
                        ${titleHtml}
                        ${captionHtml}
                    </div>
                </a>
            `;
            dots.innerHTML = sliderData.map((_, i) => `<button class="slider-dot w-4 h-4 rounded-full border-2 ${i === idx ? 'border-white' : 'border-gray-300'}" style="background:${i === idx ? primaryColor : '#fff'}" onclick="showSliderSlide(${i},true)"></button>`).join('');
            prevBtn.style.display = sliderData.length > 1 ? 'block' : 'none';
            nextBtn.style.display = sliderData.length > 1 ? 'block' : 'none';
            if (sliderInterval) clearInterval(sliderInterval);
            if (!manual) sliderInterval = setInterval(() => showSlide((sliderIndex + 1) % sliderData.length), 5000);
        }
        window.showSliderSlide = (i, manual) => showSlide(i, manual);
        prevBtn.onclick = () => showSlide((sliderIndex - 1 + sliderData.length) % sliderData.length, true);
        nextBtn.onclick = () => showSlide((sliderIndex + 1) % sliderData.length, true);
        showSlide(0);
    }
    function fetchStatesAndCities() {
        const statesUrl = api_base_url + 'states.php';
        console.log('Fetching states from:', statesUrl);
        fetch(statesUrl)
            .then(res => res.json())
            .then(data => {
                const stateSel = document.getElementById('stateFilter');
                if (stateSel && data.success && Array.isArray(data.data)) {
                    stateSel.innerHTML = '<option value="">All States</option>' + data.data.map(s => `<option value="${s.id}">${s.name}</option>`).join('');
                }
            });
        const citiesUrl = api_base_url + 'cities.php';
        console.log('Fetching cities from:', citiesUrl);
        fetch(citiesUrl)
            .then(res => res.json())
            .then(data => {
                const citySel = document.getElementById('cityFilter');
                if (citySel && data.success && Array.isArray(data.data)) {
                    citySel.innerHTML = '<option value="">All Cities</option>' + data.data.map(c => `<option value="${c.id}">${c.name}</option>`).join('');
                }
            });
    }
    function fetchProperties() {
        let url = api_base_url + `get_properties.php?page=1&limit=6`;
        console.log('Fetching properties from:', url);
        // No search/filter inputs in new design, so don't reference them
        fetch(url)
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    renderProperties(data.data.properties);
                    // Hide pagination for 6 cards
                    var pag = document.getElementById('pagination');
                    if (pag) pag.innerHTML = '';
                    setTimeout(() => AOS.refresh(), 100);
                } else {
                    Swal.fire('Error', data.error || 'Failed to load properties', 'error');
                }
            });
    }
    function renderProperties(properties) {
        const grid = document.getElementById('propertyGrid');
        if (!grid) return;
        if (!properties.length) {
            grid.innerHTML = '<div class="col-span-full text-center text-gray-500">No properties found.</div>';
            return;
        }
        grid.innerHTML = properties.map((prop, idx) => {
            // Determine animation direction: left for left half, right for right half
            // 3 per row (desktop), 2 per row (tablet), 1 per row (mobile)
            // We'll use idx % 3 for desktop logic
            let aosDir = 'fade-left';
            if (window.innerWidth >= 768) { // md: 3 per row
                aosDir = (idx % 3 === 2) ? 'fade-right' : 'fade-left';
            } else if (window.innerWidth >= 640) { // sm: 2 per row
                aosDir = (idx % 2 === 1) ? 'fade-right' : 'fade-left';
            } else { // mobile: 1 per row
                aosDir = 'fade-left';
            }
            return `
            <div class="bg-white rounded-3xl shadow-lg p-0 flex flex-col cursor-pointer hover:shadow-2xl transition-shadow duration-200 group relative" data-idx="${idx}" data-aos="${aosDir}">
                <div class="relative">
                    ${
                        prop.image
                        ? `<img src="../${(prop.image.startsWith('images/properties/') ? prop.image : 'images/properties/' + prop.image).replace('public/', '')}" alt="Property Image" class="rounded-t-3xl w-full h-56 object-cover">`
                        : `<div class="flex items-center justify-center rounded-t-3xl w-full h-56 bg-gray-200 text-gray-500 text-lg font-semibold">Image not available</div>`
                    }
                    <span class="absolute top-4 right-4 bg-white text-gray-900 text-xs font-semibold px-4 py-1 rounded-full shadow">${prop.type === 'sell' ? 'For Sale' : 'For Rent'}</span>
                    <button class="absolute bottom-4 right-4 bg-green-500 hover:bg-green-600 text-white rounded-full p-2 shadow-lg z-10 whatsapp-btn" data-idx="${idx}" onclick="event.stopPropagation(); sendWhatsAppProperty(${idx})">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M20.52 3.48A11.93 11.93 0 0012 0C5.37 0 0 5.37 0 12c0 2.11.55 4.16 1.6 5.97L0 24l6.18-1.62A11.94 11.94 0 0012 24c6.63 0 12-5.37 12-12 0-3.19-1.24-6.19-3.48-8.52zM12 22c-1.85 0-3.68-.5-5.26-1.44l-.38-.22-3.67.96.98-3.58-.25-.37A9.94 9.94 0 012 12C2 6.48 6.48 2 12 2c2.4 0 4.68.84 6.5 2.36A9.93 9.93 0 0122 12c0 5.52-4.48 10-10 10zm5.2-7.8c-.28-.14-1.65-.81-1.9-.9-.25-.09-.43-.14-.61.14-.18.28-.7.9-.86 1.08-.16.18-.32.2-.6.07-.28-.14-1.18-.44-2.25-1.4-.83-.74-1.39-1.65-1.55-1.93-.16-.28-.02-.43.12-.57.13-.13.28-.34.42-.51.14-.17.18-.29.28-.48.09-.19.05-.36-.02-.5-.07-.14-.61-1.47-.84-2.01-.22-.53-.45-.46-.62-.47-.16-.01-.36-.01-.56-.01-.19 0-.5.07-.76.34-.26.27-1 1-1 2.43 0 1.43 1.03 2.81 1.18 3 .15.19 2.03 3.1 4.93 4.23.69.3 1.23.48 1.65.61.69.22 1.32.19 1.81.12.55-.08 1.65-.67 1.88-1.32.23-.65.23-1.2.16-1.32-.07-.12-.25-.19-.53-.33z"/></svg>
                    </button>
                </div>
                <div class="p-5">
                    <div class="flex items-center text-gray-500 text-sm mb-1">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 12.414a4 4 0 10-1.414 1.414l4.243 4.243a1 1 0 001.414-1.414z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        ${prop.address || prop.city_name || ''}${prop.state_name ? ', ' + prop.state_name : ''}
                    </div>
                    <div class="text-xl font-bold mb-2">${prop.title}</div>
                    <div class="flex items-center text-gray-500 text-xs mb-3 space-x-4">
                        <span><svg class="inline w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16h6a2 2 0 002-2V7a2 2 0 00-2-2H9a2 2 0 00-2 2v7a2 2 0 002 2z"/></svg> ${prop.beds || '-'} Beds</span>
                        <span><svg class="inline w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16h6a2 2 0 002-2V7a2 2 0 00-2-2H9a2 2 0 00-2 2v7a2 2 0 002 2z"/></svg> ${prop.baths || '-'} Baths</span>
                        <span><svg class="inline w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg> ${prop.area ? prop.area + ' sq ft' : ''}</span>
                    </div>
                    <div class="text-lg font-bold text-gray-900 mb-2">AED ${prop.price ? parseFloat(prop.price).toLocaleString() : ''}${prop.type === 'rent' ? '/mo' : ''}</div>
                </div>
            </div>
            `;
        }).join('');
        // Add click event for modal
        Array.from(grid.children).forEach(card => {
            card.addEventListener('click', () => {
                const idx = card.getAttribute('data-idx');
                const prop = properties[idx];
                if (prop && prop.id) {
                    window.location.href = `property_detail.php?id=${prop.id}`;
                }
            });
        });
    }
    function renderPagination(current, total) {
        const pag = document.getElementById('pagination');
        if (total <= 1) { pag.innerHTML = ''; return; }
        let html = '';
        for (let i = 1; i <= total; i++) {
            html += `<button onclick="fetchProperties(${i})" class="px-3 py-1 rounded ${i === current ? 'bg-blue-700 text-white' : 'bg-gray-200 text-gray-700 hover:bg-blue-100'}">${i}</button>`;
        }
        pag.innerHTML = html;
    }
    window.inquireWhatsApp = function(title) {
        if (!whatsappNumber) {
            Swal.fire('Unavailable', 'WhatsApp number not available.', 'warning');
            return;
        }
        const msg = `Hello, I am interested in the property: ${decodeURIComponent(title)}`;
        const url = `https://wa.me/${encodeURIComponent(whatsappNumber)}?text=${encodeURIComponent(msg)}`;
        window.open(url, '_blank');
    }
    // Modal logic
    function showPropertyModal(prop) {
        const modal = document.getElementById('propertyModal');
        const content = document.getElementById('modalContent');
        content.innerHTML = `
            <img src="../${(prop.image || 'images/sliders/slider1.jpg').replace('public/', '')}" alt="Property Image" class="rounded-2xl w-full h-64 object-cover mb-4">
            <div class="flex items-center text-gray-500 text-sm mb-2">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 12.414a4 4 0 10-1.414 1.414l4.243 4.243a1 1 0 001.414-1.414z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                ${prop.address || prop.city_name || ''}${prop.state_name ? ', ' + prop.state_name : ''}
            </div>
            <div class="text-2xl font-bold mb-2">${prop.title}</div>
            <div class="flex items-center text-gray-500 text-xs mb-3 space-x-4">
                <span><svg class="inline w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16h6a2 2 0 002-2V7a2 2 0 00-2-2H9a2 2 0 00-2 2v7a2 2 0 002 2z"/></svg> ${prop.beds || '-'} Beds</span>
                <span><svg class="inline w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16h6a2 2 0 002-2V7a2 2 0 00-2-2H9a2 2 0 00-2 2v7a2 2 0 002 2z"/></svg> ${prop.baths || '-'} Baths</span>
                <span><svg class="inline w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg> ${prop.area ? prop.area + ' sq ft' : ''}</span>
            </div>
            <div class="text-lg font-bold text-gray-900 mb-2">AED ${prop.price ? parseFloat(prop.price).toLocaleString() : ''}${prop.type === 'rent' ? '/mo' : ''}</div>
            <div class="text-gray-700 mb-2">${prop.description || ''}</div>
        `;
        modal.classList.remove('hidden');
    }
    document.getElementById('closeModalBtn').onclick = function() {
        document.getElementById('propertyModal').classList.add('hidden');
    };
    document.getElementById('exploreAllBtn').onclick = function() {
        window.location.href = `properties.php`;
    };
    // WhatsApp logic for each property
    function sendWhatsAppProperty(idx) {
        const prop = window.lastProperties && window.lastProperties[idx];
        let msg = `Hello, I am interested in the property: ${prop ? prop.title : ''}`;
        if (prop && prop.price) msg += `\nPrice: AED ${parseFloat(prop.price).toLocaleString()}`;
        if (prop && prop.address) msg += `\nAddress: ${prop.address}`;
        const url = `https://wa.me/${encodeURIComponent(whatsappNumber)}?text=${encodeURIComponent(msg)}`;
        window.open(url, '_blank');
    }
    // Store last loaded properties for WhatsApp modal use
    window.lastProperties = [];
    </script>
    <script>
    // Add zoom-in animation for hero background
    const style = document.createElement('style');
    style.innerHTML = `
    @keyframes zoomBg {
        0% { transform: scale(1); }
        100% { transform: scale(1.08); }
    }
    .animate-zoom-bg {
        animation: zoomBg 6s ease-in-out forwards;
    }
    `;
    document.head.appendChild(style);
    </script>
    <script>
    // Testimonial slider logic
    let testimonials = [];
    let testimonialIdx = 0;
    function renderTestimonial(idx) {
        if (!testimonials.length) return;
        const t = testimonials[idx];
        document.getElementById('testimonialTitle').textContent = '';
        document.getElementById('testimonialMessage').textContent = t.message || '';
        document.getElementById('testimonialName').textContent = t.name || 'Anonymous';
        // Render stars for rating
        const starsDiv = document.getElementById('testimonialStars');
        let stars = '';
        const rating = parseInt(t.rating) || 0;
        for (let i = 1; i <= 5; i++) {
            stars += `<svg class='inline w-6 h-6' fill='${i <= rating ? '#F59E42' : 'none'}' stroke='#F59E42' stroke-width='2' viewBox='0 0 24 24'><polygon points='12,2 15,9 22,9.3 17,14.1 18.5,21 12,17.8 5.5,21 7,14.1 2,9.3 9,9'/></svg>`;
        }
        starsDiv.innerHTML = stars;
    }
    function fetchTestimonials() {
        const feedbackUrl = api_base_url + 'feedback.php';
        console.log('Fetching testimonials from:', feedbackUrl);
        fetch(feedbackUrl)
            .then(res => res.json())
            .then(data => {
                if (data.success && Array.isArray(data.data)) {
                    testimonials = data.data.map(f => ({
                        message: f.message,
                        name: f.name,
                        rating: f.rating
                    }));
                    testimonialIdx = 0;
                    renderTestimonial(testimonialIdx);
                }
            });
    }
    document.getElementById('testimonialPrev').onclick = function() {
        if (!testimonials.length) return;
        testimonialIdx = (testimonialIdx - 1 + testimonials.length) % testimonials.length;
        renderTestimonial(testimonialIdx);
    };
    document.getElementById('testimonialNext').onclick = function() {
        if (!testimonials.length) return;
        testimonialIdx = (testimonialIdx + 1) % testimonials.length;
        renderTestimonial(testimonialIdx);
    };
    // Auto-slide logic
    let testimonialInterval = null;
    function startTestimonialAutoSlide() {
        testimonialInterval = setInterval(() => {
            if (!testimonials.length) return;
            testimonialIdx = (testimonialIdx + 1) % testimonials.length;
            renderTestimonial(testimonialIdx);
        }, 5000);
    }
    function stopTestimonialAutoSlide() {
        if (testimonialInterval) clearInterval(testimonialInterval);
    }
    const testimonialSection = document.getElementById('testimonialSection');
    testimonialSection.addEventListener('mouseenter', stopTestimonialAutoSlide);
    testimonialSection.addEventListener('mouseleave', startTestimonialAutoSlide);
    fetchTestimonials();
    startTestimonialAutoSlide();
    </script>
    <script>
    // Static image slider logic
    const staticSliderImages = [
        'images/sliders/slider1.jpg',
        'images/sliders/slider2.jpg',
        'images/sliders/slider3.jpg',
        'images/sliders/slider4.jpg',
        'images/sliders/slider5.jpg',
        'images/sliders/slider6.jpg',
        'images/sliders/slider7.jpg',
        'images/sliders/slider8.jpg'
        // Add more images here as needed
    ];
    let staticSliderLoaded = [];
    let staticSliderIdx = 0;
    // Preload images and filter out missing
    function preloadStaticSliderImages(callback) {
        let loaded = 0;
        let found = [];
        staticSliderImages.forEach((src, idx) => {
            const img = new Image();
            img.onload = function() {
                found.push(src);
                loaded++;
                if (loaded === staticSliderImages.length) callback(found);
            };
            img.onerror = function() {
                loaded++;
                if (loaded === staticSliderImages.length) callback(found);
            };
            img.src = src;
        });
    }
    function renderStaticSlider(idx) {
        if (!staticSliderLoaded.length) return;
        const wrapper = document.getElementById('staticSliderWrapper');
        wrapper.innerHTML = `<img src="${staticSliderLoaded[idx]}" alt="Slider Image" class="object-cover rounded-2xl transition-all duration-700" style="width:90vw;max-width:90%;height:18rem;display:block;margin:0 auto;">`;
        // Indicators
        const indicators = document.getElementById('staticSliderIndicators');
        if (staticSliderLoaded.length > 1) {
            indicators.innerHTML = staticSliderLoaded.map((_, i) => `<button class="w-3 h-3 rounded-full mx-1 ${i === idx ? 'bg-gray-800' : 'bg-gray-300'}" style="transition:background 0.3s;"></button>`).join('');
        } else {
            indicators.innerHTML = '';
        }
        // Show/hide arrows
        document.getElementById('staticSliderPrev').style.display = staticSliderLoaded.length > 1 ? 'flex' : 'none';
        document.getElementById('staticSliderNext').style.display = staticSliderLoaded.length > 1 ? 'flex' : 'none';
    }
    function staticSliderGo(idx) {
        staticSliderIdx = idx;
        if (staticSliderIdx < 0) staticSliderIdx = staticSliderLoaded.length - 1;
        if (staticSliderIdx >= staticSliderLoaded.length) staticSliderIdx = 0;
        renderStaticSlider(staticSliderIdx);
    }
    document.getElementById('staticSliderPrev').onclick = function() {
        staticSliderGo(staticSliderIdx - 1);
    };
    document.getElementById('staticSliderNext').onclick = function() {
        staticSliderGo(staticSliderIdx + 1);
    };
    document.getElementById('staticSliderIndicators').onclick = function(e) {
        if (e.target.tagName === 'BUTTON') {
            const idx = Array.from(document.getElementById('staticSliderIndicators').children).indexOf(e.target);
            if (idx >= 0) staticSliderGo(idx);
        }
    };
    // Auto-slide
    let staticSliderInterval = null;
    function startStaticSliderAuto() {
        if (staticSliderLoaded.length <= 1) return;
        staticSliderInterval = setInterval(() => {
            staticSliderGo(staticSliderIdx + 1);
        }, 4000);
    }
    function stopStaticSliderAuto() {
        if (staticSliderInterval) clearInterval(staticSliderInterval);
    }
    document.getElementById('staticSliderSection').addEventListener('mouseenter', stopStaticSliderAuto);
    document.getElementById('staticSliderSection').addEventListener('mouseleave', startStaticSliderAuto);
    preloadStaticSliderImages(function(found) {
        staticSliderLoaded = found;
        staticSliderIdx = 0;
        renderStaticSlider(staticSliderIdx);
        startStaticSliderAuto();
    });
    
    // Category Cards Click Handlers
    document.querySelectorAll('.category-card').forEach(card => {
        card.addEventListener('click', function() {
            const url = this.getAttribute('data-url');
            // Add loading animation
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = '';
                // Redirect to the specified page
                window.location.href = url;
            }, 150);
        });
    });
    </script>
    <script>
    // Navbar dynamic content
    function renderNavbar(settings) {
        // Colors
        const primary = settings.find(s => s.setting_key === 'primary_color');
        const secondary = settings.find(s => s.setting_key === 'secondary_color');
        if (primary && primary.setting_value) {
            document.documentElement.style.setProperty('--primary-color', primary.setting_value);
        }
        if (secondary && secondary.setting_value) {
            document.documentElement.style.setProperty('--secondary-color', secondary.setting_value);
        }
        // Logo (site_logo_light)
        const logoDiv = document.getElementById('navbarLogo');
        const logoSetting = settings.find(s => s.setting_key === 'site_logo_light');
        if (logoSetting && logoSetting.setting_value) {
            const logoPath = logoSetting.setting_value.replace('./', base_url + 'public/').replace('assets/', 'images/');
            logoDiv.innerHTML = `<img src="${logoPath}" alt="Logo" class="h-12 w-auto">`;
        } else {
            logoDiv.innerHTML = '<span class="text-2xl font-bold text-blue-400">DAR ESTATE</span>';
        }
        // Links (use correct URLs)
        const links = [
            {name:'Home',url: base_url + 'home.php'},
            {name:'Property',url: base_url + 'properties.php'},
            {name:'Projects',url: base_url + 'projects.php',dropdown:true,dropdownItems:[
               {name:'Ready to move',url: base_url + 'projects.php?status=on_project',tab:'on_project'},
            {name:'Off-plan Projects',url: base_url + 'projects.php?status=off_project',tab:'off_project'}
            ]},
            {name:'Developers',url: base_url + 'developers.php'},
            {name:'Agents',url: base_url + 'agents.php'},
            {name:'About Us',url: base_url + 'about.php'},
            {name:'Contact Us',url: base_url + 'contact.php'},
        ];
        document.getElementById('navbarLinks').innerHTML = links.map((l, idx)=>{
            if(l.dropdown) {
                return `<li class="relative group dropdown-parent">
                    <a href="${l.url}" class="hover:underline flex items-center dropdown-toggle">${l.name} <span class='ml-1'>&#9662;</span></a>
                    <ul class="dropdown-menu absolute left-0 mt-2 bg-white text-gray-900 rounded shadow-lg py-2 px-4 min-w-[160px] hidden z-50 flex flex-row space-x-4" style="white-space:nowrap;">
                        ${l.dropdownItems.map(d=>`<li><a href="${d.url}" class="block px-2 py-1 hover:bg-gray-100 rounded project-dropdown-item" data-tab="${d.tab}">${d.name}</a></li>`).join('')}
                    </ul>
                </li>`;
            }
            return `<li><a href="${l.url}" class="hover:underline">${l.name}</a></li>`;
        }).join('');
        document.getElementById('mobileNavbarLinks').innerHTML = links.map(l=>{
            if(l.dropdown) {
                return `<li class='sidebar-dropdown-parent'><a href="${l.url}" class='flex items-center sidebar-dropdown-toggle'>${l.name} <span class='ml-1'>&#9662;</span></a><ul class='sidebar-dropdown-menu hidden flex flex-col pl-6 mt-2'>${l.dropdownItems.map(d=>`<li><a href="${d.url}" class="py-1 block project-dropdown-item" data-tab="${d.tab}">${d.name}</a></li>`).join('')}</ul></li>`;
            }
            return `<li><a href="${l.url}" class="py-1 block">${l.name}</a></li>`;
        }).join('');
        // Social
        const socialDiv = document.getElementById('navbarSocial');
        const mobileSocialDiv = document.getElementById('mobileNavbarSocial');
        const socials = [0,1,2,3,4,5].map(i => {
            const icon = settings.find(s => s.setting_key === `footer_social_${i}_icon`);
            const url = settings.find(s => s.setting_key === `footer_social_${i}_url`);
            if (url && url.setting_value) {
                return `<a href="${url.setting_value}" target="_blank" class="transition p-2 text-2xl md:text-3xl text-white hover:text-blue-200"><i class="${icon && icon.setting_value ? icon.setting_value : 'fab fa-facebook'}"></i></a>`;
            }
            return '';
        }).join('');
        socialDiv.innerHTML = socials;
        mobileSocialDiv.innerHTML = `<div class='w-full flex justify-center gap-4 mt-8'>${socials}</div>`;
        setTimeout(()=>{
            document.querySelectorAll('.sidebar-dropdown-parent').forEach(function(parent) {
                const toggle = parent.querySelector('.sidebar-dropdown-toggle');
                const menu = parent.querySelector('.sidebar-dropdown-menu');
                toggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    menu.classList.toggle('hidden');
                });
            });
            // Add click event for mobile dropdown items
            document.querySelectorAll('.sidebar-dropdown-menu .project-dropdown-item').forEach(function(item) {
                item.addEventListener('click', function(e) {
                    e.preventDefault();
                    const tab = item.getAttribute('data-tab');
                    if(tab) window.location.href = `projects.php?status=${tab}`;
                });
            });
        }, 100);
        document.querySelectorAll('.dropdown-parent').forEach(function(parent) {
            const toggle = parent.querySelector('.dropdown-toggle');
            const menu = parent.querySelector('.dropdown-menu');
            toggle.addEventListener('click', function(e) {
                e.preventDefault();
                menu.classList.toggle('hidden');
            });
            // Add click event for desktop dropdown items
            parent.querySelectorAll('.dropdown-menu .project-dropdown-item').forEach(function(item) {
                item.addEventListener('click', function(e) {
                    e.preventDefault();
                    const tab = item.getAttribute('data-tab');
                    if(tab) window.location.href = `projects.php?status=${tab}`;
                });
            });
        });
        if (primary && primary.setting_value) {
            styleMobileSidebar(primary.setting_value);
        }
    }
    const renderNavbarUrl = api_base_url + 'settings.php';
    console.log('Fetching renderNavbar settings from:', renderNavbarUrl);
    fetch(renderNavbarUrl)
        .then(res => res.json())
        .then(data => {
            if (data.success && Array.isArray(data.data)) {
                renderNavbar(data.data);
                renderFooter(data.data); // Ensure footer is rendered with settings
            }
        });
    // Mobile nav logic
    document.getElementById('navbarMenuBtn').onclick = function() {
        document.getElementById('mobileNavDrawer').classList.remove('hidden');
    };
    document.getElementById('closeMobileNavDrawer').onclick = function() {
        document.getElementById('mobileNavDrawer').classList.add('hidden');
    };
    // Style mobile sidebar links and icons with primary color
    function styleMobileSidebar(primaryColor) {
        const sidebar = document.getElementById('mobileNavDrawer');
        sidebar.style.background = '#fff';
        sidebar.querySelectorAll('a, li, svg, i').forEach(el => {
            el.style.color = primaryColor;
        });
    }
    </script>





