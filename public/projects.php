<?php include_once __DIR__ . '/../partials/config.php'; ?>
<?php
// projects.php - Projects listing page
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projects - DAR ESTATE</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/animate.css@4.1.1/animate.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
      html, body { overflow-x: hidden; }
      * { box-sizing: border-box; }
      body { background: #f8fafc; }
      /* Ensure navbar and footer dark theme like home.php */
      /* Force mobile drawer links/icons to use primary color */
      #mobileNavDrawer a, #mobileNavDrawer i, #mobileNavDrawer svg { color: var(--primary-color) !important; }
      footer.bg-darkblue {
        background: #0a2256 !important;
      }
      footer.bg-darkblue, footer.bg-darkblue * {
        color: #fff !important;
        fill: #fff !important;
        border-color: #223366 !important;
      }
      #footerSocial a { color:#fff !important; opacity:1 !important; }
      #footerSocial a:hover { color:#60a5fa !important; }
      nav.bg-darkblue { background:#0a2256 !important; }
      nav.bg-darkblue, nav.bg-darkblue * { color:#fff !important; fill:#fff !important; }
      .slider-btn { background: rgba(0,0,0,0.3); color: #fff; }
      .slider-dot { transition: background 0.3s; }
      .slider-caption { text-shadow: 0 2px 8px rgba(0,0,0,0.3); }
      .project-tab {
        @apply px-6 py-3 rounded-full font-semibold text-sm cursor-pointer transition-colors duration-200;
        background: #e5e7eb;
        color: #0a2256;
        margin-right: 1rem;
        border: 2px solid transparent;
      }
      .project-tab.active {
        background: #0a2256;
        color: #fff;
        border-color: #0a2256;
      }
      .project-tab:hover {
        background: #d1d5db;
        color: #0a2256;
      }
      .project-tab.active:hover {
        background: #1e3a8a;
        color: #fff;
      }
      .project-desc {
        display: -webkit-box;
        -webkit-line-clamp: 5;
        -webkit-box-orient: vertical;
        overflow: hidden;
      }
    </style>
</head>
<body style="overflow-x:hidden;">
    <?php include 'includes/navbar.php'; ?>
    
    <!-- Hero Section -->
    <section id="heroSection" class="relative w-full rounded-3xl overflow-hidden shadow-lg mt-24 mb-10" style="min-height:400px;max-width:100vw;overflow-x:hidden;">
        <div id="heroBg" class="absolute inset-0 w-full h-full bg-cover bg-center transition-all duration-700 scale-100" style="background-image:url('../images/sliders/slider1.jpg');"></div>
        <div class="relative z-10 flex flex-col justify-center items-center h-[300px] md:h-[400px] px-4 md:px-16" style="margin-top:2.5rem;">
            <div id="heroContent" class="w-full flex flex-col items-center justify-center h-full animate__animated opacity-0">
                <h1 id="heroTitle" class="text-3xl md:text-5xl font-bold text-white mb-6 text-center" style="line-height:1.1;">Our Projects</h1>
                <p class="text-white text-lg md:text-2xl text-center">Explore our On Projects and Off Projects.</p>
            </div>
        </div>
    </section>
    <main class="max-w-7xl mx-auto py-8 px-4 w-full" style="overflow-x:hidden;">
        <div class="mb-10 flex flex-row items-center justify-center">
            <button id="onProjectsTab" class="project-tab active px-6 py-3 rounded-full text-sm font-semibold">Ready to move</button>
            <button id="offProjectsTab" class="project-tab px-6 py-3 rounded-full text-sm font-semibold">Off-Plan Projects</button>
        </div>
        <h2 class="text-3xl md:text-5xl font-bold mb-2 text-center mb-10"  style="color:#0a2256;">Our Projects</h2>
        <div id="projectsGrid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8"></div>
    </main>
    <?php include 'includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    console.log('Footer script loaded');
    // --- UNIFIED NAVBAR/FOOTER LOGIC FROM home.php ---
let primaryColor = '#1D4ED8', secondaryColor = '#F59E42';
var base_url = "<?php echo $base_url; ?>";
var api_base_url = "<?php echo $api_base_url; ?>";
var image_base_url = "<?php echo $image_base_url; ?>";
let currentTab = 'on_project';
let allProjects = [];
// Try to get status from URL
const urlParams = new URLSearchParams(window.location.search);
if (urlParams.has('status')) {
    const status = urlParams.get('status');
    if (status === 'on_project' || status === 'off_project') {
        currentTab = status;
    }
}
document.addEventListener('DOMContentLoaded', () => {
    console.log('DOM fully loaded');
    fetch(`${api_base_url}settings.php`)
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
                // Ensure mobile drawer reflects primary color after settings resolve
                if (typeof styleMobileSidebar === 'function') {
                    styleMobileSidebar(primaryColor);
                }
            } else {
                console.warn('Settings API did not return expected data:', data);
            }
        })
        .catch(err => {
            console.error('Error fetching settings:', err);
        });
    // Hamburger menu logic
    const mobileMenuBtn = document.getElementById('navbarMenuBtn');
    const mobileNav = document.getElementById('mobileNavDrawer');
    const closeMobileNav = document.getElementById('closeMobileNavDrawer');
    if (mobileMenuBtn && mobileNav && closeMobileNav) {
        mobileMenuBtn.addEventListener('click', () => { 
            mobileNav.classList.remove('hidden'); 
            // Apply primary color styling when opening drawer
            if (typeof styleMobileSidebar === 'function') {
                styleMobileSidebar(primaryColor);
            }
        });
        closeMobileNav.addEventListener('click', () => { mobileNav.classList.add('hidden'); });
    }
    // Hero animation
    setTimeout(() => {
        const heroContent = document.getElementById('heroContent');
        if (heroContent) {
            heroContent.classList.remove('opacity-0');
            heroContent.classList.add('animate__fadeInLeft', 'opacity-100');
        }
    }, 300);
    // Tab logic
    document.getElementById('onProjectsTab').onclick = function() {
        switchTab('on_project');
    };
    document.getElementById('offProjectsTab').onclick = function() {
        switchTab('off_project');
    };
    setActiveTab();
    // Add a small delay to ensure DOM is ready
    setTimeout(() => {
        fetchProjects();
    }, 100);
    AOS.init({ duration: 700, once: true });
});
function switchTab(tab) {
    if(currentTab === tab) return;
    currentTab = tab;
    setActiveTab();
    fetchProjects();
}
function setActiveTab() {
    document.getElementById('onProjectsTab').classList.toggle('active', currentTab === 'on_project');
    document.getElementById('offProjectsTab').classList.toggle('active', currentTab === 'off_project');
}
function fetchProjects() {
    const apiUrl = `${api_base_url}projects.php?status=${currentTab}`;
    
    fetch(apiUrl)
        .then(res => {
            if (!res.ok) {
                throw new Error(`HTTP error! status: ${res.status}`);
            }
            return res.json();
        })
        .then(data => {
            if (data.success && Array.isArray(data.data)) {
                allProjects = data.data;
                renderProjects();
            } else {
                allProjects = [];
                renderProjects();
            }
        })
        .catch(error => {
            console.error('Error fetching projects:', error);
            allProjects = [];
            renderProjects();
        });
}
function truncateText(text, maxLength = 250) {
    if (!text) return '';
    text = text.replace(/<[^>]*>?/gm, ''); // strip HTML tags
    return text.length > maxLength ? text.substring(0, maxLength) + '...' : text;
}
function renderProjects() {
    const grid = document.getElementById('projectsGrid');
    if (!grid) return;
    if (!allProjects.length) {
        grid.innerHTML = '<div class="col-span-full text-center text-gray-500">No projects uploaded yet.</div>';
        return;
    }
    grid.innerHTML = allProjects.map((proj) => {
        return `
        <div class="bg-white rounded-3xl shadow-lg overflow-hidden mb-8" style="max-width:400px; margin:auto;">
          <div class="relative w-full h-64 bg-gray-100 flex items-center justify-center">
            ${proj.video ?
              `<video src="${proj.video.replace('assets/', 'images/').replace('public/', '')}" class="w-full h-64 object-cover rounded-t-3xl" autoplay loop muted playsinline></video>` :
              `<div class="w-full h-64 bg-gradient-to-br from-blue-100 to-blue-200 flex items-center justify-center text-gray-600 text-lg font-semibold rounded-t-3xl">
                <div class="text-center">
                  <i class="fas fa-building text-4xl mb-2"></i>
                  <div>${proj.title}</div>
                </div>
              </div>`
            }
          </div>
          <div class="p-6">
            <div class="text-2xl font-bold mb-2" style="color:${primaryColor};">${proj.title}</div>
            <div class="text-gray-700 text-base mb-4 project-desc">${truncateText(proj.description, 250)}</div>
            <div class="text-lg font-bold text-gray-900 mb-4">AED ${proj.price ? parseFloat(proj.price).toLocaleString() : 'Price on request'}</div>
            <a href="project_detail.php?id=${proj.id}" class="inline-block px-4 py-2 rounded-lg font-bold text-white" style="background:${secondaryColor};">View full details &rarr;</a>
          </div>
        </div>
        `;
    }).join('');
}
// Navbar and Footer rendering (copied from home.php, without extra fetch)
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
            const logoPath = logoSetting.setting_value.replace('./', '').replace('assets/', 'images/');
            logoDiv.innerHTML = `<img src="${logoPath}" alt="Logo" class="h-12 w-auto">`;
        } else {
            logoDiv.innerHTML = '<span class="text-2xl font-bold text-blue-400">DAR ESTATE</span>';
        }
    }
    const links = [
        {name:'Home',url:'<?php echo $base_url; ?>home.php'},
        {name:'Property',url:'<?php echo $base_url; ?>properties.php'},
        {name:'Projects',url:'<?php echo $base_url; ?>projects.php',dropdown:true,dropdownItems:[
           {name:'Ready to move',url:'<?php echo $base_url; ?>projects.php?status=on_project',tab:'on_project'},
           {name:'Off-plan Projects',url:'<?php echo $base_url; ?>projects.php?status=off_project',tab:'off_project'}
        ]},
        {name:'Developers',url:'<?php echo $base_url; ?>developers.php'},
        {name:'Agents',url:'<?php echo $base_url; ?>agents.php'},
        {name:'About Us',url:'<?php echo $base_url; ?>about.php'},
        {name:'Contact Us',url:'<?php echo $base_url; ?>contact.php'},
    ];
    const navbarLinks = document.getElementById('navbarLinks');
    if (navbarLinks) {
        navbarLinks.innerHTML = links.map((l)=>{
            if(l.dropdown){
                return `<li class="relative group dropdown-parent">
                    <a href="${l.url}" class="hover:underline flex items-center dropdown-toggle">${l.name} <span class='ml-1'>&#9662;</span></a>
                    <ul class="dropdown-menu absolute left-0 mt-2 bg-white text-gray-900 rounded shadow-lg py-2 px-4 min-w-[160px] hidden z-50 flex flex-row space-x-4" style="white-space:nowrap;">
                        ${l.dropdownItems.map(d=>`<li><a href="${d.url}" class="block px-2 py-1 hover:bg-gray-100 rounded project-dropdown-item" data-tab="${d.tab}">${d.name}</a></li>`).join('')}
                    </ul>
                </li>`;
            }
            return `<li><a href="${l.url}" class="hover:underline">${l.name}</a></li>`;
        }).join('');
    }
    const mobileLinks = document.getElementById('mobileNavbarLinks');
    if (mobileLinks) {
        mobileLinks.innerHTML = links.map(l=>{
            if(l.dropdown){
                return `<li class='sidebar-dropdown-parent'><a href="${l.url}" class='flex items-center sidebar-dropdown-toggle'>${l.name} <span class='ml-1'>&#9662;</span></a><ul class='sidebar-dropdown-menu hidden flex flex-col pl-6 mt-2'>${l.dropdownItems.map(d=>`<li><a href="${d.url}" class="py-1 block project-dropdown-item" data-tab="${d.tab}">${d.name}</a></li>`).join('')}</ul></li>`;
            }
            return `<li><a href="${l.url}" class="py-1 block">${l.name}</a></li>`;
        }).join('');
    }
    const socialDiv = document.getElementById('navbarSocial');
    const mobileSocialDiv = document.getElementById('mobileNavbarSocial');
    const socials = [0,1,2,3,4,5].map(i => {
        const icon = settings.find(s => s.setting_key === `footer_social_${i}_icon`);
        const url = settings.find(s => s.setting_key === `footer_social_${i}_url`);
        if (url && url.setting_value) {
            return `<a href="${url.setting_value}" target="_blank" class="transition p-2 text-2xl md:text-3xl hover:text-blue-200"><i class="${icon && icon.setting_value ? icon.setting_value : 'fab fa-facebook'}"></i></a>`;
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
    // Style mobile sidebar links and icons with primary color
    if (typeof styleMobileSidebar === 'function') {
        styleMobileSidebar(primary && primary.setting_value ? primary.setting_value : '#1D4ED8');
    }
}
function renderFooter(settings) {
    console.log('renderFooter called with:', settings);
    const logoDiv = document.getElementById('footerLogo');
    const logoSetting = settings.find(s => s.setting_key === 'site_logo_light');
    if (logoDiv) {
        if (logoSetting && logoSetting.setting_value) {
            const logoPath = logoSetting.setting_value.replace('./', '').replace('assets/', 'images/');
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
    </script>
</body>
</html>





