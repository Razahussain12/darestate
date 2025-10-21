<?php
require_once '../partials/db.php';
require_once __DIR__ . '/../partials/config.php';
$agents = [];
$stmt = $pdo->query('SELECT * FROM agents ORDER BY id ASC');
$agents = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agents - DAR ESTATE</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/animate.css@4.1.1/animate.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
      html, body { overflow-x: hidden; }
      * { box-sizing: border-box; }
      body { background: #f8fafc; }
      /* Match navbar color to home page */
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
      /* Modern Agent Card Design */
      .agent-card { 
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); 
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        border: 1px solid rgba(10, 34, 86, 0.1);
        position: relative;
        overflow: hidden;
        max-width: 380px;
        width: 100%;
      }
      .agent-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #0a2256, #1e40af, #3b82f6);
        transform: scaleX(0);
        transition: transform 0.3s ease;
      }
      .agent-card:hover::before {
        transform: scaleX(1);
      }
      .agent-card:hover { 
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 25px 50px rgba(10, 34, 86, 0.2);
        border-color: rgba(10, 34, 86, 0.2);
      }
      
      /* Profile Image Styling */
      .agent-profile-container {
        position: relative;
        width: 80px;
        height: 80px;
        margin: 0 auto;
        border-radius: 50%;
        overflow: hidden;
        border: 3px solid #ffffff;
        box-shadow: 0 6px 20px rgba(10, 34, 86, 0.12);
        background: linear-gradient(135deg, #eef2ff, #dbeafe);
        transition: all 0.3s ease;
      }
      .agent-card:hover .agent-profile-container {
        transform: scale(1.05);
        box-shadow: 0 12px 35px rgba(10, 34, 86, 0.25);
      }
      .agent-profile-container img { 
        width: 100%; 
        height: 100%; 
        object-fit: cover; 
        display: block;
        transition: transform 0.3s ease;
      }
      .agent-card:hover .agent-profile-container img {
        transform: scale(1.1);
      }
      .agent-placeholder { 
        color: #64748b; 
        font-weight: 600; 
        font-size: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        height: 100%;
      }
      
      /* Card Content Styling */
      .agent-content {
        padding: 20px 20px 24px 20px;
        text-align: center;
      }
      .agent-name {
        font-size: 1.5rem;
        font-weight: 700;
        color: #0a2256;
        margin-bottom: 8px;
        line-height: 1.2;
      }
      .agent-designation {
        display: inline-block;
        padding: 6px 16px;
        background: linear-gradient(135deg, #eff6ff, #dbeafe);
        color: #0a2256;
        border-radius: 20px;
        font-size: 0.875rem;
        font-weight: 600;
        margin-bottom: 20px;
        border: 1px solid rgba(10, 34, 86, 0.1);
      }
      
      /* Contact Buttons */
      .agent-contact-buttons {
        display: flex;
        flex-direction: column;
        gap: 12px;
      }
      .agent-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 12px 16px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        text-decoration: none;
        position: relative;
        overflow: hidden;
      }
      .agent-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.5s ease;
      }
      .agent-btn:hover::before {
        left: 100%;
      }
      .agent-btn-email {
        background: #ffffff;
        color: #0a2256;
        border: 2px solid #0a2256;
      }
      .agent-btn-email:hover {
        background: #0a2256;
        color: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(10, 34, 86, 0.3);
      }
      .agent-btn-phone {
        background: linear-gradient(135deg, #0a2256, #1e40af);
        color: #ffffff;
        border: 2px solid transparent;
      }
      .agent-btn-phone:hover {
        background: linear-gradient(135deg, #1e40af, #3b82f6);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(30, 64, 175, 0.4);
      }
      
      /* Responsive Design */
      @media (max-width: 640px) {
        .agent-card {
          max-width: 100%;
          margin: 0 auto;
        }
        .agent-profile-container {
          width: 70px;
          height: 70px;
        }
        .agent-name {
          font-size: 1.25rem;
        }
        .agent-content {
          padding: 20px 16px;
        }
        .agent-btn {
          padding: 10px 14px;
          font-size: 0.85rem;
        }
        #agentsGrid {
          gap: 20px;
          padding: 0 10px;
        }
      }
      
      @media (min-width: 641px) and (max-width: 1024px) {
        .agent-card {
          max-width: 350px;
        }
      }
      
      @media (min-width: 1025px) {
        .agent-card {
          max-width: 320px;
        }
      }
      
      /* Grid Layout Improvements */
      #agentsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 24px;
        justify-items: center;
        padding: 0 16px;
      }
      
      @media (min-width: 640px) {
        #agentsGrid {
          grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
          gap: 30px;
        }
      }
      
      @media (min-width: 1024px) {
        #agentsGrid {
          grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
          max-width: 1400px;
          margin: 0 auto;
        }
      }
      
      /* Modal styles */
      .modal-backdrop { background: rgba(0,0,0,.55); }
      .modal-card { 
        width: 100%; 
        max-width: 600px; 
        border-radius: 1.25rem; 
        overflow: hidden; 
        background: #fff; 
        box-shadow: 0 30px 60px rgba(10,34,86,.35);
        margin: 20px;
      }
      .modal-media { 
        background: #eef2ff;
        height: 250px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
      }
      .modal-media img { 
        width: 200px;
        height: 200px;
        object-fit: cover;
        border-radius: 50%;
        border: 4px solid #ffffff;
        box-shadow: 0 8px 25px rgba(10, 34, 86, 0.15);
      }
      .thumb { width: 72px; height: 72px; border-radius: .75rem; overflow:hidden; border:2px solid #e5e7eb; cursor:pointer; }
      .thumb.active { border-color:#0a2256; }
      
      /* Modal responsive design */
      @media (max-width: 768px) {
        .modal-card {
          max-width: 90%;
          margin: 10px;
        }
        .modal-media {
          height: 200px;
        }
        .modal-media img {
          width: 150px;
          height: 150px;
        }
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
      /* Remove custom .agent-card CSS, use Tailwind for cards */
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
                <h1 id="heroTitle" class="text-3xl md:text-5xl font-bold text-white mb-6 text-center" style="line-height:1.1;">Our Agents</h1>
                <p class="text-white text-lg md:text-2xl text-center">Meet our professional real estate agents.</p>
            </div>
        </div>
    </section>
    <main class="max-w-7xl mx-auto py-8 px-4 w-full" style="overflow-x:hidden;">
        <h2 class="text-5xl text-center my-10 font-bold mb-10" style="color:#0a2256;" data-aos="fade-up">Our Team Members</h2>
        <div id="agentsGrid">
            <?php if (empty($agents)): ?>
                <div class="col-span-full text-center text-gray-500">No agents found.</div>
            <?php else: foreach ($agents as $agent): ?>
                <div class="agent-card rounded-2xl shadow-lg cursor-pointer" data-aos="fade-up"
                     data-name="<?php echo htmlspecialchars($agent['name']); ?>"
                     data-designation="<?php echo htmlspecialchars($agent['designation']); ?>"
                     data-email="<?php echo htmlspecialchars($agent['email']); ?>"
                     data-phone="<?php echo htmlspecialchars($agent['phone']); ?>"
                     data-image="<?php echo !empty($agent['profile']) ? $image_base_url.str_replace('assets/', 'images/', htmlspecialchars($agent['profile'])) : ''; ?>">
                    
                    <div class="agent-content">
                        <!-- Profile Image -->
                        <div class="agent-profile-container mb-4">
                            <?php if (!empty($agent['profile'])): ?>
                                <img src="<?php echo $image_base_url; ?><?php echo str_replace('assets/', 'images/', htmlspecialchars($agent['profile'])); ?>" alt="<?php echo htmlspecialchars($agent['name']); ?>">
                            <?php else: ?>
                                <div class="agent-placeholder">
                                    <i class="fas fa-user text-2xl"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Agent Info -->
                        <h3 class="agent-name"><?php echo htmlspecialchars($agent['name']); ?></h3>
                        <div class="agent-designation"><?php echo htmlspecialchars($agent['designation']); ?></div>
                        
                        <!-- Contact Buttons -->
                        <div class="agent-contact-buttons">
                            <a href="mailto:<?php echo htmlspecialchars($agent['email']); ?>" class="agent-btn agent-btn-email">
                                <i class="fas fa-envelope"></i>
                                <span class="truncate"><?php echo htmlspecialchars($agent['email']); ?></span>
                            </a>
                            <a href="tel:<?php echo htmlspecialchars($agent['phone']); ?>" class="agent-btn agent-btn-phone">
                                <i class="fas fa-phone"></i>
                                <span><?php echo htmlspecialchars($agent['phone']); ?></span>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; endif; ?>
        </div>
        <!-- Modal -->
        <div id="agentModal" class="fixed inset-0 hidden items-center justify-center z-[100] modal-backdrop">
            <div class="modal-card relative">
                <button id="agentModalClose" class="absolute top-4 right-4 text-gray-600 text-2xl z-10 hover:text-gray-800"><i class="fas fa-times"></i></button>
                
                <!-- Modal Header with Image -->
                <div class="modal-media">
                    <img id="agentModalImage" src="" alt="Agent">
                </div>
                
                <!-- Modal Content -->
                <div class="p-6">
                    <div class="text-center mb-6">
                        <h3 id="agentModalName" class="text-2xl font-bold mb-2" style="color:#0a2256;"></h3>
                        <span id="agentModalDesignation" class="inline-block px-4 py-2 rounded-full text-sm font-semibold bg-blue-50" style="color:#0a2256;"></span>
                    </div>
                    
                    <div class="space-y-3">
                        <a id="agentModalEmail" href="#" class="w-full inline-flex items-center justify-center gap-3 px-4 py-3 rounded-xl border transition hover:shadow-md" style="border-color:#0a2256;color:#0a2256;">
                            <i class="fas fa-envelope"></i>
                            <span></span>
                        </a>
                        <a id="agentModalPhone" href="#" class="w-full inline-flex items-center justify-center gap-3 px-4 py-3 rounded-xl text-white transition hover:opacity-90" style="background:#0a2256;">
                            <i class="fas fa-phone"></i>
                            <span></span>
                        </a>
                    </div>
                    
                    <div class="mt-6 text-center text-gray-600 text-sm">
                        <p>Experienced and dedicated real estate professional providing tailored property solutions. Connect to explore opportunities.</p>
                    </div>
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
        
        // Set hero background image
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
                        heroBg.style.backgroundImage = `url(${image_base_url}images/sliders/slider1.jpg)`;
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
                heroBg.style.backgroundImage = `url(${base_url}public/images/sliders/slider1.jpg)`;
                heroBg.classList.add('animate-zoom-bg');
            });
        
        // Initialize AOS
        AOS.init({ duration: 700, once: true });
    });
    // Modal interactions
    const modal = document.getElementById('agentModal');
    const modalClose = document.getElementById('agentModalClose');
    const modalImg = document.getElementById('agentModalImage');
    const modalName = document.getElementById('agentModalName');
    const modalDesig = document.getElementById('agentModalDesignation');
    const modalEmail = document.getElementById('agentModalEmail');
    const modalPhone = document.getElementById('agentModalPhone');
    function openModal(data){
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        modalImg.src = data.image || '<?php echo $image_base_url; ?>images/agents/agent_68774db69a5fa.png';
        modalName.textContent = data.name || '';
        modalDesig.textContent = data.designation || '';
        const email = data.email || '';
        const phone = data.phone || '';
        modalEmail.href = email ? `mailto:${email}` : '#';
        modalEmail.querySelector('span').textContent = email;
        modalPhone.href = phone ? `tel:${phone}` : '#';
        modalPhone.querySelector('span').textContent = phone;
    }
    function closeModal(){
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
    document.querySelectorAll('.agent-card').forEach(card => {
        card.addEventListener('click', () => {
            openModal({
                name: card.getAttribute('data-name'),
                designation: card.getAttribute('data-designation'),
                email: card.getAttribute('data-email'),
                phone: card.getAttribute('data-phone'),
                image: card.getAttribute('data-image')
            });
        });
    });
    if (modalClose) modalClose.addEventListener('click', closeModal);
    modal.addEventListener('click', (e)=>{ if(e.target === modal) closeModal(); });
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
</body>
</html> 





