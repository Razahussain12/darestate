<?php include_once __DIR__ . '/../partials/config.php'; ?>
<?php
// developers.php - Developers listing page
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Developers - DAR ESTATE</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/animate.css@4.1.1/animate.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
      html, body { overflow-x: hidden; }
      * { box-sizing: border-box; }
      body { background: #f8fafc; }
      .slider-caption { text-shadow: 0 2px 8px rgba(0,0,0,0.3); }
      .developer-card { transition: box-shadow 0.2s; }
      .developer-card:hover { box-shadow: 0 8px 32px rgba(0,0,0,0.12); }
      footer {
        background: #0a2256 !important;
        color: #fff !important;
      }
      footer *, #footerLogo, #footerAbout, #footerPages, #footerSupport, #footerAddress, #footerPhone, #footerEmail, #footerCopyright {
        color: #fff !important;
        fill: #fff !important;
      }
      /* Ensure navbar matches home page */
      #mainNavbar {
        background: #0a2256 !important;
        color: #fff !important;
      }
      #mainNavbar *, #navbarLogo {
        color: #fff !important;
        fill: #fff !important;
      }
      /* Fix: Make dropdown menu text dark blue on white background */
      #mainNavbar .dropdown-menu,
      #mainNavbar .dropdown-menu a {
        color: #0a2256 !important;
        background: #fff !important;
      }
    </style>
</head>
<body style="overflow-x:hidden;">
    <?php include 'includes/navbar.php'; ?>
    <!-- Hero Section -->
    <section id="heroSection" class="relative w-full rounded-3xl overflow-hidden shadow-lg mt-24 mb-10" style="min-height:400px;max-width:100vw;overflow-x:hidden;">
        <div id="heroBg" class="absolute inset-0 w-full h-full bg-cover bg-center transition-all duration-700 scale-100"></div>
        <div class="relative z-10 flex flex-col justify-center items-center h-[300px] md:h-[400px] px-4 md:px-16" style="margin-top:2.5rem;">
            <div id="heroContent" class="w-full flex flex-col items-center justify-center h-full animate__animated opacity-0">
                <h1 id="heroTitle" class="text-3xl md:text-5xl font-bold text-white mb-6 text-center" style="line-height:1.1;">Our Developers</h1>
                <p class="text-white text-lg md:text-2xl text-center">Meet the developers behind our projects.</p>
            </div>
        </div>
    </section>
    <main class="max-w-7xl mx-auto py-8 px-4 w-full" style="overflow-x:hidden;">
        <h2 class="text-4xl font-bold mb-4 text-blue-900 text-center">Our Developers</h2>
        <div id="developersGrid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8"></div>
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
                const logoPath = logoSetting.setting_value.replace('./', base_url + 'public/').replace('assets/', 'images/');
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
let primaryColor = '#0a2256', secondaryColor = '#F59E42';
var base_url = "<?php echo $base_url; ?>";
var api_base_url = "<?php echo $api_base_url; ?>";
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
                // Fallback: Only use color if not white or too light
                if (pc && pc.setting_value && !isColorTooLight(pc.setting_value)) primaryColor = pc.setting_value;
                if (sc && sc.setting_value && !isColorTooLight(sc.setting_value)) secondaryColor = sc.setting_value;
            }
        });
    // Fetch hero background image from sliders API
    const slidersUrl = api_base_url + 'sliders.php';
    console.log('Fetching sliders from:', slidersUrl);
    fetch(slidersUrl)
        .then(res => res.json())
        .then(data => {
            const heroBg = document.getElementById('heroBg');
            if (data.success && Array.isArray(data.data) && data.data.length) {
                const slide = data.data[0];
                if (slide.image_path) {
                    const imagePath = slide.image_path.replace('assets/', 'images/');
                    heroBg.style.backgroundImage = `url(${base_url}public/${imagePath})`;
                } else {
                    heroBg.style.backgroundImage = `url(${base_url}public/images/sliders/slider1.jpg)`;
                }
            } else {
                heroBg.style.backgroundImage = `url(${base_url}public/images/sliders/slider1.jpg)`;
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
    setTimeout(() => {
        const heroContent = document.getElementById('heroContent');
        if (heroContent) {
            heroContent.classList.remove('opacity-0');
            heroContent.classList.add('animate__fadeInLeft', 'opacity-100');
        }
    }, 300);
    AOS.init({ duration: 700, once: true });
    // Ensure developers are fetched on load
    fetchDevelopers();
});
function fetchDevelopers() {
    const developersUrl = api_base_url + 'developers.php';
    console.log('Fetching developers from:', developersUrl);
    fetch(developersUrl)
        .then(res => res.json())
        .then(data => {
            if (data.success && Array.isArray(data.developers)) {
                renderDevelopers(data.developers);
            } else {
                console.warn('Developers API did not return expected data:', data);
            }
        })
        .catch(err => {
            console.error('Error fetching developers:', err);
        });
}
// Helper to check if color is too light (e.g. white)
function isColorTooLight(color) {
    // Accepts hex like #fff, #ffffff, or rgb/rgba
    let c = color.trim();
    if (c.startsWith('#')) {
        if (c.length === 4) c = '#' + c[1]+c[1]+c[2]+c[2]+c[3]+c[3];
        if (c.length === 7) {
            const r = parseInt(c.substr(1,2),16);
            const g = parseInt(c.substr(3,2),16);
            const b = parseInt(c.substr(5,2),16);
            // If all channels are above 230, it's too light
            return (r > 230 && g > 230 && b > 230);
        }
    }
    if (c.startsWith('rgb')) {
        const vals = c.match(/\d+/g);
        if (vals && vals.length >= 3) {
            const [r,g,b] = vals;
            return (r > 230 && g > 230 && b > 230);
        }
    }
    return false;
}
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
        const logoPath = logoSetting.setting_value.replace('./', base_url + 'public/').replace('assets/', 'images/');
        logoDiv.innerHTML = `<img src="${logoPath}" alt="Logo" class="h-12 w-auto">`;
    } else {
        logoDiv.innerHTML = '<span class="text-2xl font-bold text-blue-400">DAR ESTATE</span>';
    }
    // Links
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
function renderDevelopers(developers) {
    const grid = document.getElementById('developersGrid');
    if (!grid) return;
    if (!developers.length) {
        grid.innerHTML = '<div class="col-span-full text-center text-gray-500">No developers found.</div>';
        return;
    }
    grid.innerHTML = developers.map(dev => {
        return `
        <div class="bg-white rounded-3xl shadow-lg overflow-hidden mb-12 developer-card cursor-pointer" style="max-width:340px; min-width:320px; min-height:420px; margin:auto; padding: 2.5rem 1.5rem; display: flex; flex-direction: column; align-items: center; justify-content: center;" onclick="window.location='developer_detail.php?id=${dev.id}'">
            <div class="mb-5 text-6xl" style="color:${secondaryColor};"><i class="fas fa-user-tie"></i></div>
            <div class="text-3xl font-extrabold mb-3" style="color:${primaryColor};">${dev.name}</div>
            <div class="text-lg text-gray-700 mb-1">${dev.email}</div>
            <div class="text-lg text-gray-500 mb-6">${dev.phone}</div>
            <a href="developer_detail.php?id=${dev.id}" class="inline-block px-6 py-3 rounded-lg font-bold text-white text-lg" style="background:${secondaryColor};">View Projects &rarr;</a>
        </div>
        `;
    }).join('');
}
</script>
</body>
</html> 





