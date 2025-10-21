<?php
// Fetch logo path from site_settings
$logo_path = '../images/Logo/logo.png';
try {
    require_once __DIR__ . '/../partials/db.php';
    $stmt = $pdo->prepare('SELECT setting_value FROM site_settings WHERE setting_key = ?');
    $stmt->execute(['site_logo']);
    $row = $stmt->fetch();
    if ($row && !empty($row['setting_value'])) {
        $logo_path = '../' . ltrim($row['setting_value'], '/');
    }
} catch (Exception $e) {}
// Determine user role from localStorage via JS, as PHP is function-based and stateless here
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
<style>
/* Mobile nav slide-in/out animation */
#mobile-nav {
  transition: transform 0.3s cubic-bezier(0.4,0,0.2,1);
  transform: translateX(100%);
  position: fixed;
  top: 0; right: 0; height: 100vh; width: 18rem;
  background: white;
  z-index: 100;
  box-shadow: -2px 0 8px rgba(0,0,0,0.08);
  display: flex; flex-direction: column;
  padding: 2rem 1.5rem 1.5rem 1.5rem;
}
#mobile-nav.open { transform: translateX(0); }
#mobile-nav .close-btn { align-self: flex-end; font-size: 1.7rem; color: #1D3557; margin-bottom: 2rem; cursor: pointer; }
#mobile-nav nav a { font-size: 1.2rem; margin-bottom: 1.5rem; }
#mobile-nav .avatar { margin-top: auto; }
</style>
<header class="bg-white shadow mb-6 w-full">
    <div class="w-full flex items-center justify-between px-2 py-2" style="overflow-x:visible;">
        <div class="flex items-center space-x-2 animate__animated animate__fadeInLeft min-w-[180px]">
            <img id="header-logo" src="<?= htmlspecialchars($logo_path) ?>" alt="DAR ESTATE Logo" class="h-10 mr-2 transition-transform duration-300 hover:scale-110">
            <span class="font-bold text-lg text-blue-900">DAR ESTATE</span>
        </div>
        <div class="flex items-center flex-1 justify-between min-w-0">
            <nav id="nav-links" class="hidden md:flex items-center space-x-1 animate__animated animate__fadeInRight h-full text-base overflow-x-auto whitespace-nowrap flex-nowrap w-full min-w-0"></nav>
            <div class="flex items-center gap-2 ml-2 hidden md:flex">
                <div id="avatar-dropdown" class="relative">
                    <img id="user-avatar" src="https://ui-avatars.com/api/?name=User" alt="Avatar" class="h-11 w-11 rounded-full border-2 border-blue-900 shadow-md bg-white object-cover cursor-pointer transition-transform duration-300 hover:scale-110">
                <div id="dropdown-menu" class="absolute right-0 mt-2 w-40 bg-white rounded shadow-lg py-2 z-50 hidden">
                    <a href="#" id="profile-link" class="block px-4 py-2 text-blue-900 hover:bg-gray-100"><i class="fas fa-user mr-2"></i>Profile</a>
                    <a href="#" id="logout-link" class="block px-4 py-2 text-red-600 hover:bg-gray-100"><i class="fas fa-sign-out-alt mr-2"></i>Logout</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Hamburger for mobile, far right -->
        <button id="mobile-menu-btn" class="block md:hidden text-3xl text-blue-900 ml-2 focus:outline-none" aria-label="Open menu">
            <i class="fas fa-bars"></i>
        </button>
        <!-- Mobile nav overlay -->
        <div id="mobile-nav" class="md:hidden" style="display:none;">
            <span class="close-btn" id="close-mobile-nav"><i class="fas fa-times"></i></span>
            <nav id="mobile-nav-links" class="flex flex-col"></nav>
        </div>
    </div>
    <style>
    #nav-links a {
      display: flex;
      align-items: center;
      gap: 0.18rem;
      font-size: 0.97rem;
      padding: 0.12rem 0.32rem;
      border-radius: 0.375rem;
      transition: background 0.2s, color 0.2s;
      height: 38px;
      white-space: nowrap;
    }
    #nav-links a:hover {
      background: #f3f4f6;
      color: #d4af37;
    }
    </style>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.js"></script>
    <script>
    // Logo switch for theme
    function setHeaderLogo() {
        const logo = document.getElementById('header-logo');
        if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
            logo.src = '../images/Logo/logo-white.png';
        } else {
            logo.src = '../images/Logo/logo.png';
        }
    }
    setHeaderLogo();
    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', setHeaderLogo);

    // Responsive nav
    const nav = document.getElementById('nav-links');
    const avatarDropdown = document.getElementById('avatar-dropdown');
    const userAvatar = document.getElementById('user-avatar');
    // Mobile nav
    const mobileNav = document.getElementById('mobile-nav');
    const mobileNavLinks = document.getElementById('mobile-nav-links');
    let user = null;
    try { user = JSON.parse(localStorage.getItem('dar_user') || '{}'); } catch(e) {}
    let links = [];
    let avatarName = 'User';
    let profileHref = '#';
    if (user && user.role === 'admin') {
        links = [
            { name: 'Dashboard', href: '/admin/index.php', icon: 'fa-solid fa-gauge' },
            { name: 'Agents', href: '/admin/agents.php', icon: 'fa-solid fa-users' },
            { name: 'Properties', href: '/admin/properties.php', icon: 'fa-solid fa-building' },
            { name: 'Projects', href: '/admin/projects.php', icon: 'fa-solid fa-project-diagram' },
            { name: 'Developers', href: '/admin/developers.php', icon: 'fa-solid fa-code' },
            { name: 'Add State', href: '/admin/add_state.php', icon: 'fa-solid fa-map' },
            { name: 'Add City', href: '/admin/add_city.php', icon: 'fa-solid fa-city' },
            { name: 'Add Slide', href: '/admin/slider.php', icon: 'fa-solid fa-images' },
            { name: 'About Us', href: '/admin/add_about.php', icon: 'fa-solid fa-info-circle' },
            { name: 'User Messages', href: '/admin/messages.php', icon: 'fa-solid fa-envelope' },
            { name: 'User Feedbacks', href: '/admin/feedbacks.php', icon: 'fa-solid fa-star' },
            { name: 'Settings', href: '/admin/settings.php', icon: 'fa-solid fa-gear' }
        ];
        avatarName = user.name || user.username || 'Admin';
        profileHref = 'profile.php';
    } else if (user && user.role === 'agent') {
        links = [
            { name: 'Dashboard', href: '../agent/index.php', icon: 'fa-solid fa-gauge' },
            { name: 'My Properties', href: '../agent/properties.php', icon: 'fa-solid fa-building' },
            { name: 'Profile', href: '../agent/profile.php', icon: 'fa-solid fa-user' }
        ];
        avatarName = user.name || user.username || 'Agent';
        profileHref = '../agent/profile.php';
    } else {
        links = [
            { name: 'Home', href: '../public/index.php', icon: 'fa-solid fa-house' },
            { name: 'Properties', href: '../public/properties.php', icon: 'fa-solid fa-building' },
            { name: 'About', href: '../public/about.php', icon: 'fa-solid fa-circle-info' },
            { name: 'Contact', href: '../public/contact.php', icon: 'fa-solid fa-envelope' }
        ];
    }
    nav.innerHTML = links.map(l => `<a href="${l.href}" class="flex items-center text-blue-900 hover:text-yellow-500 font-semibold transition-colors duration-200"><i class="${l.icon} mr-2"></i>${l.name}</a>`).join('');
    // Mobile nav links: all main links plus Profile and Logout
    mobileNavLinks.innerHTML =
        links.map(l => `<a href="${l.href}" class="flex items-center text-blue-900 hover:text-yellow-500 font-semibold transition-colors duration-200 mb-2"><i class="${l.icon} mr-2"></i>${l.name}</a>`).join('') +
        `<a href="profile.php" class="flex items-center text-blue-900 hover:text-yellow-500 font-semibold transition-colors duration-200 mb-2"><i class="fas fa-user mr-2"></i>Profile</a>
        <a href="#" id="mobile-logout-link" class="flex items-center text-red-600 hover:text-yellow-500 font-semibold transition-colors duration-200 mb-2"><i class="fas fa-sign-out-alt mr-2"></i>Logout</a>`;
    // Show avatar and dropdown for logged-in users
    if (user && (user.role === 'admin' || user.role === 'agent')) {
        avatarDropdown.style.display = 'block';
        userAvatar.src = `https://ui-avatars.com/api/?name=${encodeURIComponent(avatarName)}`;
        document.getElementById('profile-link').href = profileHref;
    } else {
        avatarDropdown.style.display = 'none';
    }
    // Avatar dropdown logic (desktop)
    let dropdownOpen = false;
    if (userAvatar) {
        userAvatar.onclick = function(e) {
            e.stopPropagation();
            dropdownOpen = !dropdownOpen;
            document.getElementById('dropdown-menu').style.display = dropdownOpen ? 'block' : 'none';
        };
    }
    var logoutLink = document.getElementById('logout-link');
    if (logoutLink) {
        logoutLink.onclick = function(e) {
            e.preventDefault();
            localStorage.removeItem('dar_jwt');
            localStorage.removeItem('dar_user');
            document.cookie = 'dar_jwt=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;';
            window.location.href = (user && user.role === 'admin') ? '/admin/login.php' : '/agent/login.php';
        };
    }
    // Mobile avatar dropdown logic
    let mobileDropdownOpen = false;
    const mobileAvatarBtn = document.getElementById('mobile-avatar-btn');
    if (mobileAvatarBtn) {
        mobileAvatarBtn.onclick = function(e) {
            e.stopPropagation();
            mobileDropdownOpen = !mobileDropdownOpen;
            document.getElementById('mobile-dropdown-menu').style.display = mobileDropdownOpen ? 'block' : 'none';
        };
    }
    // Mobile logout logic (safe)
    var mobileLogout = document.getElementById('mobile-logout-link');
    if (mobileLogout) {
        mobileLogout.onclick = function(e) {
            e.preventDefault();
            localStorage.removeItem('dar_jwt');
            localStorage.removeItem('dar_user');
            document.cookie = 'dar_jwt=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;';
            window.location.href = (user && user.role === 'admin') ? '/admin/login.php' : '/agent/login.php';
        };
    }
    // Note: For slider image 404 errors, ensure the image file exists at the path in your database (e.g., uploads/sliders/slider1.jpg). If not, upload the image or update the path in the DB.
    // Close dropdowns on outside click
    window.addEventListener('click', function() {
        var dropdownMenu = document.getElementById('dropdown-menu');
        if (dropdownMenu) dropdownMenu.style.display = 'none';
        dropdownOpen = false;
        var mobileDropdownMenu = document.getElementById('mobile-dropdown-menu');
        if (mobileDropdownMenu) mobileDropdownMenu.style.display = 'none';
        mobileDropdownOpen = false;
    });
    // Mobile menu toggle with animation
    const mobileBtn = document.getElementById('mobile-menu-btn');
    const closeMobileNav = document.getElementById('close-mobile-nav');
    if (mobileBtn) {
        mobileBtn.onclick = function() {
            mobileNav.style.display = 'flex';
            setTimeout(() => mobileNav.classList.add('open'), 10);
        };
    }
    if (closeMobileNav) {
        closeMobileNav.onclick = function() {
            mobileNav.classList.remove('open');
            setTimeout(() => mobileNav.style.display = 'none', 300);
        };
    }
    </script>
</header> 




