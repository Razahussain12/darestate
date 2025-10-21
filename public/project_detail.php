<?php
require_once '../partials/db.php';
require_once __DIR__ . '/../partials/config.php';
$project = null;
$images = [];
$slider_image = null;
$error = '';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM projects WHERE id = ?');
    $stmt->execute([$id]);
    $project = $stmt->fetch();
    if ($project) {
        // Fetch images
        $imgstmt = $pdo->prepare('SELECT image_path FROM project_images WHERE project_id = ?');
        $imgstmt->execute([$id]);
        $images = $imgstmt->fetchAll();
        // Fetch first slider image
        $sliderstmt = $pdo->query('SELECT image_path FROM sliders ORDER BY sort_order ASC, id ASC LIMIT 1');
        $slider_image = $sliderstmt->fetchColumn();
    } else {
        $error = 'Project not found.';
    }
} else {
    $error = 'Invalid project ID.';
}
function safe($v) { return htmlspecialchars($v ?? 'Not available yet'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Details | DAR ESTATE</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/animate.css@4.1.1/animate.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
      body { background: #f8fafc; }
      .slider-caption { text-shadow: 0 2px 8px rgba(0,0,0,0.3); }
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
      .text-outline-white {
        text-shadow:
          -1px -1px 0 #fff,
           1px -1px 0 #fff,
          -1px  1px 0 #fff,
           1px  1px 0 #fff;
      }
    </style>
</head>
<body>
<?php include 'includes/navbar.php'; ?>
<?php if ($error): ?>
    <div class="max-w-2xl mx-auto mt-20 p-8 bg-white rounded-xl shadow text-center text-red-600 text-xl font-bold"><?php echo safe($error); ?></div>
<?php else: ?>
    <!-- Hero Section -->
    <section class="relative w-full rounded-3xl overflow-hidden shadow-lg mt-6 mb-10" style="min-height:400px;max-width:100vw;">
        <div id="heroBg" class="absolute inset-0 w-full h-full bg-cover bg-center transition-all duration-700 scale-100" style="background-image:url('/<?php echo ($slider_image) ? str_replace('assets/', 'images/', str_replace('public/', '', safe($slider_image))) : 'images/sliders/slider1.jpg'; ?>');"></div>
        <div class="relative z-20 flex flex-col justify-center h-[400px] md:h-[600px] px-4 md:px-16">
        </div>
    </section>
            <!-- Project Images Section -->
        <div class="mb-8">
            <h2 class="text-4xl font-bold mb-4 text-blue-900 text-center">Project Images</h2>
            <div class="bg-white rounded-3xl shadow-lg p-6">
                <div class="flex flex-wrap gap-4 justify-center" id="projectImagesPreview">
                    <?php 
                    $uniqueImages = [];
                    if ($images): 
                        // First, collect all valid image paths
                        $validImages = [];
                        foreach ($images as $img): 
                            $imgPath = trim($img['image_path']);
                            if ($imgPath && !empty($imgPath) && $imgPath !== 'null' && $imgPath !== '') {
                                $validImages[] = $imgPath;
                            }
                        endforeach;
                        // Remove duplicates using array_unique
                        $uniqueImages = array_unique($validImages, SORT_STRING);
                        // Filter out any remaining empty values
                        $uniqueImages = array_filter($uniqueImages, function($path) {
                            return !empty(trim($path)) && trim($path) !== 'null';
                        });
                        if (!empty($uniqueImages)):
                            foreach ($uniqueImages as $imgPath):
                    ?>
                        <!--<img src="../<?php echo $imgPath; ?>" alt="Project Image" class="w-32 h-24 object-cover rounded-lg border-2 border-gray-200 cursor-pointer preview-img hover:border-blue-500 transition-all duration-300 shadow-md">-->
                        <img
    src="/<?php echo str_replace('assets/', 'images/', str_replace('public/', '', $imgPath)); ?>"
    alt="Project Image"
    class="w-32 h-24 object-cover rounded-lg border-2 border-gray-200 cursor-pointer preview-img hover:border-blue-500 transition-all duration-300 shadow-md"
    data-img="/<?php echo str_replace('assets/', 'images/', str_replace('public/', '', $imgPath)); ?>"
 >
                    <?php 
                            endforeach;
                        else:
                    ?>
                        <div class="text-gray-500 text-center w-full py-8">No images available</div>
                    <?php 
                        endif;
                    else: 
                    ?>
                        <div class="text-gray-500 text-center w-full py-8">No images available</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <main class="max-w-4xl mx-auto py-8 px-4 bg-white rounded-3xl shadow-lg">
        <div class="mb-8">
            <h2 class="text-4xl font-bold mb-2 text-blue-900 text-center">Project Details</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
            <!--<div class="max-w-2xl mx-auto mt-12 md:mt-32 text-center">-->
            <!--    <h1 class="text-2xl md:text-5xl font-bold mb-3 md:mb-4  text-center " style="color:#0a2256;"><?php echo safe($project['title']); ?></h1>-->
            <!--    <p class="text-base md:text-2xl font-medium mb-5 md:mb-8 text-center " style="color:#0a2256;"><?php echo safe($project['description']); ?></p>-->
            <!--</div>-->

                    <div class="mb-2"><span class="font-semibold">Title:</span> <?php echo safe($project['title']); ?></div>
                    <div class="mb-2"><span class="font-semibold">Description:</span> <?php echo safe($project['description']); ?></div>
                    <div class="mb-2"><span class="font-semibold">Price:</span> AED <?php echo isset($project['price']) ? number_format($project['price']) : 'Not available yet'; ?></div>
                    <div class="mb-2"><span class="font-semibold">Status:</span> <?php echo safe($project['status']); ?></div>
                    <div class="mb-2"><span class="font-semibold">Created At:</span> <?php echo $project['created_at'] ? date('d M Y, h:i A', strtotime($project['created_at'])) : 'Not available yet'; ?></div>
                </div>
            </div>
        </div>

    </main>
    
    <!-- Project Video Section -->
    <div class="max-w-4xl mx-auto mb-8 px-4">
        <h2 class="text-4xl font-bold mb-4 text-blue-900 text-center my-10">Project Video</h2>
        <div class="bg-white rounded-3xl shadow-lg p-6">
            <?php 
            $videoPath = isset($project['video']) ? trim($project['video']) : '';
            if ($videoPath) {
                if (strpos($videoPath, 'images/videos/') !== 0) {
                    $videoPath = 'images/videos/' . ltrim($videoPath, '/');
                }
            }
            ?>
            <?php if (!empty($videoPath) && file_exists(__DIR__ . '/../' . $videoPath)): ?>
                <video controls style="width:100%;max-width:600px;display:block;margin:0 auto;border-radius:1rem;background:#000;outline:none;box-shadow:0 2px 16px rgba(0,0,0,0.08);">
                    <source src="/<?php echo str_replace('assets/', 'images/', str_replace('public/', '', $videoPath)); ?>" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            <?php else: ?>
                <div class="text-center text-gray-500 text-lg font-semibold py-4">Video: Not available yet</div>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>
<?php include 'includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// --- UNIFIED NAVBAR/FOOTER LOGIC FROM home.php ---
let primaryColor = '#1D4ED8', secondaryColor = '#F59E42';
var base_url = "<?php echo $base_url; ?>";
var api_base_url = "<?php echo $api_base_url; ?>";
    
    document.addEventListener("DOMContentLoaded", function() {
    const heroBg = document.getElementById("heroBg");
    const thumbnails = document.querySelectorAll("#projectImagesPreview .preview-img");
    // Collect all image URLs from data-img attributes
    const imageUrls = Array.from(thumbnails).map(img => img.getAttribute('data-img'));
    let currentIndex = 0;
    let autoCycleInterval;
    function showImage(idx) {
        if (imageUrls.length > 0) {
            heroBg.style.backgroundImage = `url('${imageUrls[idx]}')`;
            currentIndex = idx;
        }
    }
    function startAutoCycle() {
        if (autoCycleInterval) clearInterval(autoCycleInterval);
        autoCycleInterval = setInterval(() => {
            let nextIdx = (currentIndex + 1) % imageUrls.length;
            showImage(nextIdx);
        }, 5000);
    }
    if (imageUrls.length > 0) {
        startAutoCycle();
    }
    thumbnails.forEach((img, idx) => {
        img.addEventListener("click", function() {
            showImage(idx);
            startAutoCycle(); // reset timer on manual click
        });
    });
});
// --- UNIFIED NAVBAR/FOOTER LOGIC FROM home.php ---
document.addEventListener('DOMContentLoaded', () => {
    fetch(api_base_url + 'settings.php')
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
        const logoPath = logoSetting.setting_value.replace('./', '/').replace('assets/', 'images/').replace('public/', '');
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
    // Style mobile sidebar links and icons with primary color
    if (primary && primary.setting_value) {
        styleMobileSidebar(primary.setting_value);
    } else {
        styleMobileSidebar('#1D4ED8');
    }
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
}
function styleMobileSidebar(primaryColor) {
    const sidebar = document.getElementById('mobileNavDrawer');
    sidebar.style.background = '#fff';
    sidebar.querySelectorAll('a, li, svg, i').forEach(el => {
        el.style.color = primaryColor;
    });
}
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
                const logoPath = logoSetting.setting_value.replace('./', '/').replace('assets/', 'images/').replace('public/', '');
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
</body>
</html> 





