<?php include_once __DIR__ . '/../partials/config.php'; ?>
<?php
// public/contact.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - DAR ESTATE</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/animate.css@4.1.1/animate.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
      html, body { overflow-x: hidden; }
      * { box-sizing: border-box; }
      body { background: #f8fafc; }
      nav.bg-darkblue {
        background: #0a2256 !important;
      }
      nav.bg-darkblue, nav.bg-darkblue * {
        color: #fff !important;
        fill: #fff !important;
      }
      #mainNavbar {
        background: #0a2256 !important;
        color: #fff !important;
      }
      #mainNavbar *, #navbarLogo {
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
      /* Fix: Make dropdown menu text dark blue on white background */
      #mainNavbar .dropdown-menu,
      #mainNavbar .dropdown-menu a {
        color: #0a2256 !important;
        background: #fff !important;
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
                <h1 id="heroTitle" class="text-3xl md:text-5xl font-bold text-white mb-6 text-center" style="line-height:1.1;">Contact Us</h1>
                <p class="text-white text-lg md:text-2xl text-center">We'd love to hear from you!</p>
            </div>
        </div>
    </section>
<main class="max-w-5xl mx-auto py-12 px-4 w-full" style="overflow-x:hidden;">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
        <!-- Feedback Form -->
        <div class="bg-white rounded-3xl shadow-lg p-10 flex flex-col justify-center" data-aos="fade-up">
            <h2 class="text-2xl font-bold text-blue-900 mb-6 flex items-center"><i class="fas fa-comment-dots mr-3 text-orange-400"></i> Feedback Form</h2>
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
        <!-- Message Form -->
        <div class="bg-white rounded-3xl shadow-lg p-10 flex flex-col justify-center" data-aos="fade-up" data-aos-delay="150">
            <h2 class="text-2xl font-bold text-blue-900 mb-6 flex items-center"><i class="fas fa-envelope mr-3 text-orange-400"></i> Message Us</h2>
            <form id="messageForm" class="space-y-6">
                <div>
                    <label for="msgName" class="block text-gray-700 font-semibold mb-1">Name</label>
                    <input type="text" id="msgName" name="name" class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700" placeholder="Your Name" required>
                </div>
                <div>
                    <label for="msgEmail" class="block text-gray-700 font-semibold mb-1">Email</label>
                    <input type="email" id="msgEmail" name="email" class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700" placeholder="Your Email" required>
                </div>
                <div>
                    <label for="msgPhone" class="block text-gray-700 font-semibold mb-1">Phone</label>
                    <input type="text" id="msgPhone" name="phone" class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700" placeholder="Your Phone Number" required>
                </div>
                <div>
                    <label for="msgSubject" class="block text-gray-700 font-semibold mb-1">Subject</label>
                    <input type="text" id="msgSubject" name="subject" class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700" placeholder="Subject" required>
                </div>
                <div>
                    <label for="msgMessage" class="block text-gray-700 font-semibold mb-1">Message</label>
                    <textarea id="msgMessage" name="message" class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700" placeholder="Your message..." required></textarea>
                </div>
                <button type="submit" class="w-full py-2 bg-blue-900 text-yellow-400 font-bold rounded hover:bg-blue-800 transition">Send Message</button>
                <div id="msgSuccess" class="hidden text-green-600 text-center font-semibold mt-4"></div>
            </form>
        </div>
    </div>
</main>
<?php include 'includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    console.log('Footer script loaded');
    document.addEventListener('DOMContentLoaded', () => {
        console.log('DOM fully loaded');
        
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
                        heroBg.style.backgroundImage = `url(${imagePath})`;
                    } else {
                        heroBg.style.backgroundImage = `url(${base_url}public/images/sliders/slider1.jpg)`;
                    }
                    heroBg.classList.add('animate-zoom-bg');
                } else {
                    // Set default hero background
                    const heroBg = document.getElementById('heroBg');
                    heroBg.style.backgroundImage = `url(images/sliders/slider1.jpg)`;
                    heroBg.classList.add('animate-zoom-bg');
                }
            })
            .catch(error => {
                console.error('Error loading hero slider:', error);
                // Set default hero background on error
                const heroBg = document.getElementById('heroBg');
                heroBg.style.backgroundImage = `url(images/sliders/slider1.jpg)`;
                heroBg.classList.add('animate-zoom-bg');
            });
        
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
    </script>
    <script>
// --- UNIFIED NAVBAR/FOOTER LOGIC FROM home.php ---
let primaryColor = '#0a2256', secondaryColor = '#F59E42';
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
    setTimeout(() => {
        const heroContent = document.getElementById('heroContent');
        if (heroContent) {
            heroContent.classList.remove('opacity-0');
            heroContent.classList.add('animate__fadeInLeft', 'opacity-100');
        }
    }, 300);
    AOS.init({ duration: 700, once: true });
    // Hamburger menu logic (from home.php)
    const mobileMenuBtn = document.getElementById('navbarMenuBtn');
    const mobileNav = document.getElementById('mobileNavDrawer');
    const closeMobileNav = document.getElementById('closeMobileNavDrawer');
    if (mobileMenuBtn && mobileNav && closeMobileNav) {
        mobileMenuBtn.addEventListener('click', () => { mobileNav.classList.remove('hidden'); });
        closeMobileNav.addEventListener('click', () => { mobileNav.classList.add('hidden'); });
    }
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
        const logoPath = logoSetting.setting_value.replace('./', image_base_url).replace('assets/', 'images/');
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
// Feedback form submission (AJAX)
document.getElementById('feedbackForm').onsubmit = function(e) {
    e.preventDefault();
    const name = document.getElementById('fbName').value.trim();
    const message = document.getElementById('fbMessage').value.trim();
    const rating = document.getElementById('fbRating').value;
    const fbSuccess = document.getElementById('fbSuccess');
    fbSuccess.classList.add('hidden');
    fetch(api_base_url + 'feedback.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ name, message, rating })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            fbSuccess.textContent = 'Thank you for your feedback!';
            fbSuccess.classList.remove('hidden');
            document.getElementById('feedbackForm').reset();
        } else {
            fbSuccess.textContent = data.error || 'Something went wrong.';
            fbSuccess.classList.remove('hidden');
            fbSuccess.classList.add('text-red-600');
        }
    })
    .catch(() => {
        fbSuccess.textContent = 'Something went wrong.';
        fbSuccess.classList.remove('hidden');
        fbSuccess.classList.add('text-red-600');
    });
};
// Message form submission (AJAX, just show success for now)
document.getElementById('messageForm').onsubmit = function(e) {
    e.preventDefault();
    const name = document.getElementById('msgName').value.trim();
    const email = document.getElementById('msgEmail').value.trim();
    const phone = document.getElementById('msgPhone').value.trim();
    const subject = document.getElementById('msgSubject').value.trim();
    const message = document.getElementById('msgMessage').value.trim();
    const msgSuccess = document.getElementById('msgSuccess');
    msgSuccess.classList.add('hidden');
    fetch(api_base_url + 'contact.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ name, email, phone, subject, message })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            msgSuccess.textContent = 'Your message has been sent!';
            msgSuccess.classList.remove('hidden');
            msgSuccess.classList.remove('text-red-600');
            document.getElementById('messageForm').reset();
        } else {
            msgSuccess.textContent = data.error || 'Something went wrong.';
            msgSuccess.classList.remove('hidden');
            msgSuccess.classList.add('text-red-600');
        }
    })
    .catch(() => {
        msgSuccess.textContent = 'Something went wrong.';
        msgSuccess.classList.remove('hidden');
        msgSuccess.classList.add('text-red-600');
    });
};
</script>
</body>
</html> 





