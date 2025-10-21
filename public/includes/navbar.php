<?php include_once __DIR__ . '/../../partials/config.php'; ?>
<!-- Navbar Partial -->
<nav id="mainNavbar" class="bg-darkblue w-full fixed top-0 left-0 z-50 flex items-center justify-between px-6 md:px-16 py-3 shadow-lg">
    <div class="flex items-center space-x-4">
        <div id="navbarLogo"></div>
    </div>
    <ul id="navbarLinks" class="hidden md:flex space-x-8 text-white font-medium text-lg">
        <li><a href="home.php" class="hover:underline">Home</a></li>
        <li><a href="properties.php" class="hover:underline">Properties</a></li>
        <li><a href="projects.php" class="hover:underline">Projects</a></li>
        <li><a href="developers.php" class="hover:underline">Developers</a></li>
        <li><a href="agents.php" class="hover:underline">Agents</a></li>
        <li><a href="about.php" class="hover:underline">About Us</a></li>
        <li><a href="contact.php" class="hover:underline">Contact Us</a></li>
    </ul>
    <div id="navbarSocial" class="hidden md:flex items-center space-x-2"></div>
    <button id="navbarMenuBtn" class="md:hidden text-white text-3xl ml-4 focus:outline-none"><i class="fas fa-bars"></i></button>
</nav>
<div id="mobileNavDrawer" class="fixed inset-0 bg-white z-50 flex flex-col items-center justify-center space-y-8 text-xl font-semibold hidden animate__animated animate__fadeInDown">
    <button id="closeMobileNavDrawer" class="absolute top-6 right-6 p-2"><svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button>
    <ul id="mobileNavbarLinks" class="flex flex-col items-center space-y-6"></ul>
    <div id="mobileNavbarSocial" class="flex md:hidden items-center space-x-3 mt-10"></div>
</div>
<!-- Dynamic content (logo, links, social) will be injected by JS -->
<script>
// Hamburger menu open/close logic
const mobileMenuBtn = document.getElementById('navbarMenuBtn');
const mobileNav = document.getElementById('mobileNavDrawer');
const closeMobileNav = document.getElementById('closeMobileNavDrawer');
if (mobileMenuBtn && mobileNav && closeMobileNav) {
    mobileMenuBtn.addEventListener('click', () => { mobileNav.classList.remove('hidden'); });
    closeMobileNav.addEventListener('click', () => { mobileNav.classList.add('hidden'); });
}
</script> 





