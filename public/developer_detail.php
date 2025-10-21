<?php
require_once '../partials/db.php';
require_once __DIR__ . '/../partials/config.php';
$developer = null;
$projects = [];
$error = '';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM developers WHERE id = ?');
    $stmt->execute([$id]);
    $developer = $stmt->fetch();
    if ($developer) {
        // Get projects by this developer
        $project_ids = array_filter(array_map('intval', explode(',', $developer['projects_id'])));
        if (!empty($project_ids)) {
            $in = str_repeat('?,', count($project_ids) - 1) . '?';
            $projstmt = $pdo->prepare('SELECT * FROM projects WHERE id IN (' . $in . ')');
            $projstmt->execute($project_ids);
            $projects = $projstmt->fetchAll();
        }
    } else {
        $error = 'Developer not found.';
    }
} else {
    $error = 'Invalid developer ID.';
}
function safe($v) { return htmlspecialchars($v ?? 'Not available yet'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Developer Details | DAR ESTATE</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/animate.css@4.1.1/animate.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
      body { background: #f8fafc; }
      .slider-caption { text-shadow: 0 2px 8px rgba(0,0,0,0.3); }
      .developer-card { transition: box-shadow 0.2s; }
      .developer-card:hover { box-shadow: 0 8px 32px rgba(0,0,0,0.12); }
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
    </style>
</head>
<body style="overflow-x:hidden;">
<?php include 'includes/navbar.php'; ?>
<?php if ($error): ?>
    <div class="max-w-2xl mx-auto mt-20 p-8 bg-white rounded-xl shadow text-center text-red-600 text-xl font-bold"><?php echo safe($error); ?></div>
<?php else: ?>
    <!-- Hero Section -->
    <section id="heroSection" class="relative w-full rounded-3xl overflow-hidden shadow-lg mt-24 mb-10" style="min-height:300px;max-width:100vw;overflow-x:hidden;">
        <div id="heroBg" class="absolute inset-0 w-full h-full bg-cover bg-center transition-all duration-700 scale-100" style="background-image:url('../images/sliders/slider1.jpg');"></div>
        <div class="relative z-10 flex flex-col justify-center items-center h-[200px] md:h-[300px] px-4 md:px-16" style="margin-top:2.5rem;">
            <div id="heroContent" class="w-full flex flex-col items-center justify-center h-full animate__animated opacity-0">
                <div class="mb-3 text-8xl text-white"><i class="fas fa-user-tie"></i></div>
                <h1 id="heroTitle" class="text-3xl md:text-5xl font-bold text-white mb-2 text-center uppercase" style="line-height:1.1; "><?php echo safe($developer['name']); ?></h1>
                <p class="text-white text-lg md:text-2xl text-center"><?php echo safe($developer['email']); ?> | <?php echo safe($developer['phone']); ?></p>
            </div>
        </div>
    </section>
    <main class="max-w-7xl mx-auto py-8 px-4 w-full" style="overflow-x:hidden;">
        <h2 class="text-5xl text-center my-10  font-bold mb-10" style="color:#0a2256;">Projects by <?php echo safe($developer['name']); ?></h2>
        <div id="projectsGrid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
            <?php if (empty($projects)): ?>
                <div class="col-span-full text-center text-gray-500">No projects found for this developer.</div>
            <?php else: foreach ($projects as $proj): ?>
                <div class="bg-white rounded-3xl shadow-lg overflow-hidden mb-8 developer-card" style="max-width:400px; margin:auto;">
                    <div class="relative w-full h-64 bg-gray-100 flex items-center justify-center">
                        <?php if (!empty($proj['video'])): ?>
                            <video src="../<?php echo safe($proj['video']); ?>" class="w-full h-64 object-cover rounded-t-3xl" autoplay loop muted playsinline></video>
                        <?php else: ?>
                            <div class="w-full h-64 flex items-center justify-center bg-gray-200 text-gray-400 text-6xl"><i class="fa fa-building"></i></div>
                        <?php endif; ?>
                    </div>
                    <div class="p-6">
                        <div class="text-2xl font-bold mb-2" style="color:#1D4ED8;"><?php echo safe($proj['title']); ?></div>
                        <div class="text-gray-700 text-base mb-4"><?php echo safe($proj['description']); ?></div>
                        <a href="project_detail.php?id=<?php echo $proj['id']; ?>" class="inline-block px-4 py-2 rounded-lg font-bold text-white" style="background:#F59E42;">View full details &rarr;</a>
                    </div>
                </div>
            <?php endforeach; endif; ?>
        </div>
    </main>
<?php endif; ?>
<?php include 'includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    console.log('Footer script loaded');
    document.addEventListener('DOMContentLoaded', () => {
        console.log('DOM fully loaded');
        fetch('../api/settings.php')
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
                logoDiv.innerHTML = `<img src="${logoSetting.setting_value.replace('./','../')}" alt="Logo" class="h-12 w-auto">`;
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
                {name:'Home',url:'<?php echo $base_url; ?>public/home.php'},
                {name:'Properties',url:'<?php echo $base_url; ?>public/properties.php'},
                {name:'Agents',url:'<?php echo $base_url; ?>public/agents.php'},
                {name:'About Us',url:'<?php echo $base_url; ?>public/about.php'},
                {name:'Contact',url:'<?php echo $base_url; ?>public/contact.php'}
            ];
            footerPages.innerHTML = pages.map(p=>`<li><a href="${p.url}" class="hover:underline">${p.name}</a></li>`).join('');
        }
        const footerSupport = document.getElementById('footerSupport');
        if (footerSupport) {
            const support = [
                {name:'Talk us',url:'<?php echo $base_url; ?>public/contact.php'},
                {name:'Contact',url:'<?php echo $base_url; ?>public/contact.php'},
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





