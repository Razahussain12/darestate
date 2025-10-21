<?php include_once __DIR__ . '/../partials/config.php'; ?>
<?php
// properties.php - All properties listing page
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Properties - DAR ESTATE</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/animate.css@4.1.1/animate.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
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
    </style>
</head>
<body style="overflow-x:hidden;">
    <?php include 'includes/navbar.php'; ?>
    <!-- Mobile Nav Drawer (copied from home.php) -->
    <div id="mobileNavDrawer" class="fixed inset-0 bg-white z-50 flex flex-col items-center justify-center space-y-8 text-xl font-semibold hidden animate__animated animate__fadeInDown">
        <button id="closeMobileNavDrawer" class="absolute top-6 right-6 p-2"><svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button>
        <ul id="mobileNavbarLinks" class="flex flex-col items-center space-y-6"></ul>
        <div id="mobileNavbarSocial" class="flex md:hidden items-center space-x-3 mt-10"></div>
    </div>
    <!-- Hero Section -->
    <section id="heroSection" class="relative w-full rounded-3xl overflow-hidden shadow-lg mt-24 mb-10" style="min-height:400px;max-width:100vw;overflow-x:hidden;">
        <div id="heroBg" class="absolute inset-0 w-full h-full bg-cover bg-center transition-all duration-700 scale-100" style="background-image:url('../images/sliders/slider1.jpg');"></div>
        <div class="relative z-10 flex flex-col justify-center items-center h-[300px] md:h-[400px] px-4 md:px-16" style="margin-top:2.5rem;">
            <div id="heroContent" class="w-full flex flex-col items-center justify-center h-full animate__animated opacity-0">
                <h1 id="heroTitle" class="text-3xl md:text-5xl font-bold text-white mb-6 text-center" style="line-height:1.1;">All Properties</h1>
                <p class="text-white text-lg md:text-2xl text-center">Browse our complete collection of premium properties.</p>
            </div>
        </div>
    </section>
    <main class="max-w-7xl mx-auto py-8 px-4 w-full" style="overflow-x:hidden;">
    <h2 class="text-3xl md:text-5xl font-bold mb-2 text-center"  style="color:#0a2256;">Cool Properties You’ll Love</h2>
    <p class="text-gray-600 text-base md:text-lg mb-6 text-center"  style="color:#0a2256;">Explore our handpicked selection of premium properties in the most desirable locations</p>
        <div class="mb-10">
            <div id="propertyGrid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8"></div>
        </div>
    </main>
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
    <script>
// --- UNIFIED NAVBAR/FOOTER LOGIC FROM home.php ---
let primaryColor = '#1D4ED8', secondaryColor = '#F59E42';
var base_url = "<?php echo $base_url; ?>";
var api_base_url = "<?php echo $api_base_url; ?>";
var image_base_url = "<?php echo $image_base_url; ?>";
document.addEventListener('DOMContentLoaded', () => {
    const navbarSettingsUrl = api_base_url + 'settings.php';
    console.log('Fetching navbar settings from:', navbarSettingsUrl);
    fetch(navbarSettingsUrl)
        .then(res => res.json())
        .then(data => {
            if (data.success && Array.isArray(data.data)) {
                renderNavbar(data.data);
                renderFooter(data.data);
                const pc = data.data.find(s => s.setting_key === 'primary_color');
                const sc = data.data.find(s => s.setting_key === 'secondary_color');
                if (pc && pc.setting_value) primaryColor = pc.setting_value;
                if (sc && sc.setting_value) secondaryColor = sc.setting_value;
            }
        });
    // Hamburger menu logic (from home.php)
    const mobileMenuBtn = document.getElementById('navbarMenuBtn');
    const mobileNav = document.getElementById('mobileNavDrawer');
    const closeMobileNav = document.getElementById('closeMobileNavDrawer');
    if (mobileMenuBtn && mobileNav && closeMobileNav) {
        mobileMenuBtn.addEventListener('click', () => { mobileNav.classList.remove('hidden'); });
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
    // Fetch and render all properties
    const propertiesUrl = api_base_url + 'get_properties.php?all=1';
    console.log('Fetching properties from:', propertiesUrl);
    fetch(propertiesUrl)
        .then(res => res.json())
        .then(data => {
            if (data.success && data.data && data.data.properties) {
                renderProperties(data.data.properties);
            }
        });
    AOS.init({ duration: 700, once: true });
});
function renderNavbar(settings) {
    const primary = settings.find(s => s.setting_key === 'primary_color');
    const secondary = settings.find(s => s.setting_key === 'secondary_color');
    if (primary && primary.setting_value) {
        document.documentElement.style.setProperty('--primary-color', primary.setting_value);
        document.getElementById('mainNavbar').style.background = primary.setting_value;
        document.querySelectorAll('#mainNavbar, #mainNavbar *').forEach(el => {
            el.style.color = '#fff';
            el.style.fill = '#fff';
        });
    }
    if (secondary && secondary.setting_value) {
        document.documentElement.style.setProperty('--secondary-color', secondary.setting_value);
    }
    // Logo (site_logo_dark)
    const logoDiv = document.getElementById('navbarLogo');
    const logoSetting = settings.find(s => s.setting_key === 'site_logo_dark');
    if (logoSetting && logoSetting.setting_value) {
        const logoPath = logoSetting.setting_value.replace('./', '').replace('assets/', 'images/');
        logoDiv.innerHTML = `<img src="${logoPath}" alt="Logo" class="h-12 w-auto">`;
    } else {
        logoDiv.innerHTML = '<span class="text-2xl font-bold text-blue-400">DAR ESTATE</span>';
    }
    // Links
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
                if(tab) window.location.href = `${base_url}projects.php?status=${tab}`;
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
                if(tab) window.location.href = `${base_url}projects.php?status=${tab}`;
            });
        });
    });
    if (primary && primary.setting_value) {
        styleMobileSidebar(primary.setting_value);
    }
}
function styleMobileSidebar(primaryColor) {
    const sidebar = document.getElementById('mobileNavDrawer');
    sidebar.style.background = '#fff';
    sidebar.querySelectorAll('a, li, svg, i').forEach(el => {
        el.style.color = primaryColor;
    });
}
// Render property cards (same as home.php, but all properties)
function renderProperties(properties) {
    const grid = document.getElementById('propertyGrid');
    if (!grid) return;
    if (!properties.length) {
        grid.innerHTML = '<div class="col-span-full text-center text-gray-500">No properties found.</div>';
        return;
    }
    grid.innerHTML = properties.map((prop, idx) => {
        let aosDir = 'fade-left';
        if (window.innerWidth >= 768) {
            aosDir = (idx % 3 === 2) ? 'fade-right' : 'fade-left';
        } else if (window.innerWidth >= 640) {
            aosDir = (idx % 2 === 1) ? 'fade-right' : 'fade-left';
        } else {
            aosDir = 'fade-left';
        }
        return `
        <div class="bg-white rounded-3xl shadow-lg p-0 flex flex-col cursor-pointer hover:shadow-2xl transition-shadow duration-200 group relative" data-idx="${idx}" data-aos="${aosDir}">
            <div class="relative">
                ${
                    prop.image
                    ? `<img src="${(prop.image.startsWith('images/properties/') ? prop.image : 'images/properties/' + prop.image).replace('public/', '')}" alt="Property Image" class="rounded-t-3xl w-full h-56 object-cover">`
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
    // Add click event for modal/detail redirect
    Array.from(grid.children).forEach(card => {
        card.addEventListener('click', () => {
            const idx = card.getAttribute('data-idx');
            const prop = properties[idx];
            if (prop && prop.id) {
                window.location.href = `${base_url}property_detail.php?id=${prop.id}`;
            }
        });
    });
}
    </script>
</body>
</html> 





