<?php
require_once '../partials/db.php';
require_once __DIR__ . '/../partials/config.php';
$about = $services = null;
$stmt = $pdo->prepare("SELECT * FROM about_us WHERE section = 'about' LIMIT 1");
$stmt->execute();
$about = $stmt->fetch();
$stmt2 = $pdo->prepare("SELECT * FROM about_us WHERE section = 'services' LIMIT 1");
$stmt2->execute();
$services = $stmt2->fetch();

// Debug: Check if data exists
if (!$about) {
    error_log("No about data found in database");
}
if (!$services) {
    error_log("No services data found in database");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - DAR ESTATE</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/animate.css@4.1.1/animate.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
      html, body { overflow-x: hidden; }
      * { box-sizing: border-box; }
      body { background: #f8fafc; }
      /* Match navbar color to other pages */
      #mainNavbar {
        background: #0a2256 !important;
        color: #fff !important;
      }
      /* Force mobile drawer links/icons to use primary color */
      #mobileNavDrawer a, #mobileNavDrawer i, #mobileNavDrawer svg { color: var(--primary-color) !important; }
      #mainNavbar *, #navbarLogo {
        color: #fff !important;
        fill: #fff !important;
      }
      nav.bg-darkblue {
        background: #0a2256 !important;
      }
      nav.bg-darkblue, nav.bg-darkblue * {
        color: #fff !important;
        fill: #fff !important;
      }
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
      .dropdown-menu {
        color: #0a2256 !important;
      }
      .dropdown-menu a {
        color: #0a2256 !important;
      }
      /* Hero background zoom animation */
      @keyframes zoomBg {
        0% { transform: scale(1); }
        100% { transform: scale(1.08); }
      }
      .animate-zoom-bg {
        animation: zoomBg 6s ease-in-out forwards;
      }
    </style>
</head>
<body style="overflow-x:hidden;">
<?php include 'includes/navbar.php'; ?>
    <section id="heroSection" class="relative w-full rounded-3xl overflow-hidden shadow-lg mt-24 mb-10" style="min-height:400px;max-width:100vw;overflow-x:hidden;">
        <div id="heroBg" class="absolute inset-0 w-full h-full bg-cover bg-center transition-all duration-700 scale-100"></div>
        <div class="relative z-10 flex flex-col justify-center items-center h-[300px] md:h-[400px] px-4 md:px-16" style="margin-top:2.5rem;">
            <div id="heroContent" class="w-full flex flex-col items-center justify-center h-full animate__animated opacity-0">
                <h1 id="heroTitle" class="text-3xl md:text-5xl font-bold text-white mb-6 text-center" style="line-height:1.1;">About Us</h1>
                <p class="text-white text-lg md:text-2xl text-center">Discover our story and services</p>
            </div>
        </div>
    </section>
<main class="max-w-7xl mx-auto py-12 px-4 w-full flex flex-col gap-10" style="overflow-x:hidden;">
    <!-- About Us Section: Card with text left, image right -->
    <div class="flex flex-col md:flex-row gap-10 items-center mb-10">
        <div class="bg-white rounded-3xl shadow-lg p-10 w-full flex flex-col md:flex-row items-center justify-between" data-aos="fade-up">
            <div class="w-full md:w-2/3 flex flex-col items-start text-left">
                <h2 class="text-3xl md:text-4xl font-bold text-blue-900 mb-4 flex items-center"><i class="fas fa-building mr-3 text-orange-400"></i> <?php echo htmlspecialchars($about['title'] ?? 'About Us'); ?></h2>
                <p class="text-lg text-gray-700 leading-relaxed"><?php echo nl2br(htmlspecialchars($about['content'] ?? 'DAR ESTATE is a leading real estate company dedicated to helping you find your dream home. With years of experience in the industry, we provide exceptional service and expertise to guide you through every step of your real estate journey. Our team of professional agents is committed to delivering personalized solutions that meet your unique needs and exceed your expectations.')); ?></p>
            </div>
            <div class="w-full md:w-1/3 flex justify-center items-center mt-8 md:mt-0">
                <img src="../images/about/about1.jpg" alt="About Us" class="rounded-2xl shadow-lg w-full max-w-md object-cover">
            </div>
        </div>
    </div>
    <!-- Services Section: Card with image left, text right -->
    <div class="flex flex-col md:flex-row gap-10 items-center">
        <div class="bg-white rounded-3xl shadow-lg p-10 w-full flex flex-col md:flex-row items-center justify-between" data-aos="fade-up" data-aos-delay="150">
            <div class="w-full md:w-1/3 flex justify-center items-center mb-8 md:mb-0 md:mr-10">
                <img src="../images/about/about1.jpg" alt="Our Services" class="rounded-2xl shadow-lg w-full max-w-md object-cover">
            </div>
            <div class="w-full md:w-2/3 flex flex-col items-start text-left">
                <h2 class="text-3xl md:text-4xl font-bold text-blue-900 mb-4 flex items-center"><i class="fas fa-cogs mr-3 text-orange-400"></i> <?php echo htmlspecialchars($services['title'] ?? 'Our Services'); ?></h2>
                <p class="text-lg text-gray-700 leading-relaxed"><?php echo nl2br(htmlspecialchars($services['content'] ?? 'We offer a comprehensive range of real estate services including property sales, rentals, property management, investment consulting, and market analysis. Our expert team provides personalized guidance for first-time buyers, seasoned investors, and everyone in between. From luxury villas to commercial properties, we help you make informed decisions in today\'s dynamic real estate market.')); ?></p>
            </div>
        </div>
    </div>
</main>
<?php include 'includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    console.log('Footer script loaded');
var base_url = "<?php echo $base_url; ?>";
var api_base_url = "<?php echo $api_base_url; ?>";
var image_base_url = "<?php echo $image_base_url; ?>";
let primaryColor = '#1D4ED8', secondaryColor = '#F59E42';
document.addEventListener('DOMContentLoaded', () => {
        console.log('DOM fully loaded');
    const settingsUrl = api_base_url + 'settings.php';
    console.log('Fetching settings from:', settingsUrl);
    fetch(settingsUrl)
        .then(res => res.json())
        .then(data => {
            if (data.success && Array.isArray(data.data)) {
                    console.log('Settings fetched:', data.data);
                renderNavbar(data.data);
                renderFooter(data.data);
                const pc = data.data.find(s => s.setting_key === 'primary_color');
                const sc = data.data.find(s => s.setting_key === 'secondary_color');
                if (pc && pc.setting_value) primaryColor = pc.setting_value;
                if (sc && sc.setting_value) secondaryColor = sc.setting_value;
                if (typeof styleMobileSidebar === 'function') { styleMobileSidebar(primaryColor); }
                } else {
                    console.warn('Settings API did not return expected data:', data);
                }
            })
            .catch(err => {
                console.error('Error fetching settings:', err);
            });
        
        // Hero animation
    setTimeout(() => {
        const heroContent = document.getElementById('heroContent');
        if (heroContent) {
            heroContent.classList.remove('opacity-0');
            heroContent.classList.add('animate__fadeInLeft', 'opacity-100');
        }
    }, 300);
        
        // Initialize AOS
    AOS.init({ duration: 700, once: true });
        
        // Set hero background image (same as agents/developers pages)
        const slidersUrl = api_base_url + 'sliders.php';
        console.log('Fetching sliders from:', slidersUrl);
        fetch(slidersUrl)
            .then(res => res.json())
            .then(data => {
                if (data.success && Array.isArray(data.data) && data.data.length) {
                    const slide = data.data[0];
                    const heroBg = document.getElementById('heroBg');
                    if (slide.image_path && !slide.image_path.includes('slider_68721d4fed4ee3')) {
                        const imagePath = slide.image_path.replace('assets/', 'images/');
                        heroBg.style.backgroundImage = `url(${image_base_url}${imagePath})`;
                    } else {
                        heroBg.style.backgroundImage = `url(${base_url}public/images/sliders/slider1.jpg)`;
                    }
                    heroBg.classList.add('animate-zoom-bg');
                } else {
                    // Set default hero background
                    const heroBg = document.getElementById('heroBg');
                    heroBg.style.backgroundImage = `url(${image_base_url}images/sliders/slider1.jpg)`;
                    heroBg.classList.add('animate-zoom-bg');
                }
            })
            .catch(error => {
                console.error('Error loading hero slider:', error);
                // Set default hero background on error
                const heroBg = document.getElementById('heroBg');
                heroBg.style.backgroundImage = `url(${image_base_url}images/sliders/slider1.jpg)`;
                heroBg.classList.add('animate-zoom-bg');
            });
        
        // Debug: Check if content elements exist
        console.log('About content check:');
        console.log('Hero content element:', document.getElementById('heroContent'));
        console.log('About section exists:', document.querySelector('[data-aos="fade-up"]'));
        console.log('Main content exists:', document.querySelector('main'));
    });
    function renderFooter(settings) {
        console.log('renderFooter called with:', settings);
        const logoDiv = document.getElementById('footerLogo');
        const logoSetting = settings.find(s => s.setting_key === 'site_logo_light');
        if (logoDiv) {
    if (logoSetting && logoSetting.setting_value) {
        const logoPath = logoSetting.setting_value.replace('./', image_base_url).replace('assets/', 'images/');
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
                {name:'Home',url:'<?php echo $base_url; ?>home.php'},
                {name:'Properties',url:'<?php echo $base_url; ?>properties.php'},
                {name:'Agents',url:'<?php echo $base_url; ?>agents.php'},
                {name:'About Us',url:'<?php echo $base_url; ?>about.php'},
                {name:'Contact',url:'<?php echo $base_url; ?>contact.php'}
            ];
            footerPages.innerHTML = pages.map(p=>`<li><a href="${p.url}" class="hover:underline">${p.name}</a></li>`).join('');
        }
        const footerSupport = document.getElementById('footerSupport');
        if (footerSupport) {
            const support = [
                {name:'Talk us',url:'<?php echo $base_url; ?>contact.php'},
                {name:'Contact',url:'<?php echo $base_url; ?>contact.php'},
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
    function renderNavbar(settings) {
        const primary = settings.find(s => s.setting_key === 'primary_color');
        const secondary = settings.find(s => s.setting_key === 'secondary_color');
        if (primary && primary.setting_value) {
            document.documentElement.style.setProperty('--primary-color', primary.setting_value);
        }
        if (secondary && secondary.setting_value) {
            document.documentElement.style.setProperty('--secondary-color', secondary.setting_value);
        }
        const logoDiv = document.getElementById('navbarLogo');
        const logoSetting = settings.find(s => s.setting_key === 'site_logo_light');
        if (logoDiv) {
            if (logoSetting && logoSetting.setting_value) {
                const logoPath = logoSetting.setting_value.replace('./', image_base_url).replace('assets/', 'images/');
                logoDiv.innerHTML = `<img src="${logoPath}" alt="Logo" class="h-12 w-auto">`;
            } else {
                logoDiv.innerHTML = '<span class="text-2xl font-bold text-blue-400">DAR ESTATE</span>';
            }
        }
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
        const navbarLinks = document.getElementById('navbarLinks');
        if (navbarLinks) {
            navbarLinks.innerHTML = links.map((l)=>{
                if(l.dropdown){
                    return `<li class=\"relative group dropdown-parent\">\n                        <a href=\"${l.url}\" class=\"hover:underline flex items-center dropdown-toggle\">${l.name} <span class='ml-1'>&#9662;</span></a>\n                        <ul class=\"dropdown-menu absolute left-0 mt-2 bg-white text-gray-900 rounded shadow-lg py-2 px-4 min-w-[160px] hidden z-50 flex flex-row space-x-4\" style=\"white-space:nowrap;\">\n                            ${l.dropdownItems.map(d=>`<li><a href=\"${d.url}\" class=\"block px-2 py-1 hover:bg-gray-100 rounded project-dropdown-item\" data-tab=\"${d.tab}\">${d.name}</a></li>`).join('')}\n                        </ul>\n                    </li>`;
                }
                return `<li><a href=\"${l.url}\" class=\"hover:underline\">${l.name}</a></li>`;
            }).join('');
        }
        const mobileLinks = document.getElementById('mobileNavbarLinks');
        if (mobileLinks) {
            mobileLinks.innerHTML = links.map(l=>{
                if(l.dropdown){
                    return `<li class='sidebar-dropdown-parent'><a href=\"${l.url}\" class='flex items-center sidebar-dropdown-toggle'>${l.name} <span class='ml-1'>&#9662;</span></a><ul class='sidebar-dropdown-menu hidden flex flex-col pl-6 mt-2'>${l.dropdownItems.map(d=>`<li><a href=\"${d.url}\" class=\"py-1 block project-dropdown-item\" data-tab=\"${d.tab}\">${d.name}</a></li>`).join('')}</ul></li>`;
                }
                return `<li><a href=\"${l.url}\" class=\"py-1 block\">${l.name}</a></li>`;
            }).join('');
        }
        const socialDiv = document.getElementById('navbarSocial');
        const mobileSocialDiv = document.getElementById('mobileNavbarSocial');
        const socials = [0,1,2,3,4,5].map(i => {
            const icon = settings.find(s => s.setting_key === `footer_social_${i}_icon`);
            const url = settings.find(s => s.setting_key === `footer_social_${i}_url`);
            if (url && url.setting_value) {
                return `<a href=\"${url.setting_value}\" target=\"_blank\" class=\"transition p-2 text-2xl md:text-3xl hover:text-blue-200\"><i class=\"${icon && icon.setting_value ? icon.setting_value : 'fab fa-facebook'}\"></i></a>`;
            }
            return '';
        }).join('');
        if (socialDiv) socialDiv.innerHTML = socials;
        if (mobileSocialDiv) mobileSocialDiv.innerHTML = `<div class='w-full flex justify-center gap-4 mt-8'>${socials}</div>`;
        setTimeout(()=>{
            document.querySelectorAll('.sidebar-dropdown-parent').forEach(function(parent) {
                const toggle = parent.querySelector('.sidebar-dropdown-toggle');
                const menu = parent.querySelector('.sidebar-dropdown-menu');
                if(toggle && menu){
                    toggle.addEventListener('click', function(e) {
                        e.preventDefault();
                        menu.classList.toggle('hidden');
                    });
                }
            });
            document.querySelectorAll('.sidebar-dropdown-menu .project-dropdown-item').forEach(function(item) {
                item.addEventListener('click', function(e) {
                    e.preventDefault();
                    const tab = item.getAttribute('data-tab');
                    if(tab) window.location.href = `${base_url}projects.php?status=${tab}`;
                });
            });
        }, 100);
        document.querySelectorAll('.dropdown-parent').forEach(function(parent) {
            const toggle = parent.querySelector('.dropdown-toggle');
            const menu = parent.querySelector('.dropdown-menu');
            if(toggle && menu){
                toggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    menu.classList.toggle('hidden');
                });
            }
            parent.querySelectorAll('.dropdown-menu .project-dropdown-item').forEach(function(item) {
                item.addEventListener('click', function(e) {
                    e.preventDefault();
                    const tab = item.getAttribute('data-tab');
                    if(tab) window.location.href = `${base_url}projects.php?status=${tab}`;
                });
            });
        });
        if (typeof styleMobileSidebar === 'function') {
            styleMobileSidebar(primary && primary.setting_value ? primary.setting_value : '#1D4ED8');
        }
    }
</script>
</body>
</html> 





