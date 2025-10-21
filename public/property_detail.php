<?php
require_once '../partials/db.php';
require_once __DIR__ . '/../partials/config.php';
$property = null;
$features = [];
$images = [];
$error = '';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id > 0) {
    // Fetch property with state/city
    $stmt = $pdo->prepare('SELECT p.*, s.name AS state_name, c.name AS city_name FROM properties p LEFT JOIN state s ON p.state_id = s.id LEFT JOIN city c ON p.city_id = c.id WHERE p.id = ?');
    $stmt->execute([$id]);
    $property = $stmt->fetch();
    if ($property) {
        // Fetch features
        $fstmt = $pdo->prepare('SELECT feature_key, feature_value FROM property_features WHERE property_id = ?');
        $fstmt->execute([$id]);
        $features = $fstmt->fetchAll();
        // Fetch images
        $imgstmt = $pdo->prepare('SELECT image_path FROM property_images WHERE property_id = ?');
        $imgstmt->execute([$id]);
        $images = $imgstmt->fetchAll();
    } else {
        $error = 'Property not found.';
    }
} else {
    $error = 'Invalid property ID.';
}
function safe($v) { return htmlspecialchars($v ?? 'Not available yet'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Property Details | DAR ESTATE</title>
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
    </style>
</head>
<body>
<?php include 'includes/navbar.php'; ?>
<?php if ($error): ?>
    <div class="max-w-2xl mx-auto mt-20 p-8 bg-white rounded-xl shadow text-center text-red-600 text-xl font-bold"><?php echo safe($error); ?></div>
<?php else: ?>
    <!-- Hero Section -->
    <section class="relative w-full rounded-3xl overflow-hidden shadow-lg mt-6 mb-10" style="min-height:400px;max-width:100vw;">
        <div id="heroBg" class="absolute inset-0 w-full h-full bg-cover bg-center transition-all duration-700 scale-100" style="background-image:url('<?php echo isset($images[0]['image_path']) ? $image_base_url . safe($images[0]['image_path']) : $image_base_url . 'images/sliders/slider1.jpg'; ?>');"></div>
        <div class="relative z-20 flex flex-col justify-center h-[400px] md:h-[600px] px-4 md:px-16 text-center">
            <!--<div class="max-w-2xl mx-auto animate__animated animate__fadeInLeft mt-12 md:mt-32">-->
            <!--    <h1 class="text-2xl md:text-5xl font-bold mb-3 md:mb-4 leading-tight text-center text-white" ><?php echo safe($property['title']); ?></h1>-->
            <!--    <p class="text-base md:text-2xl font-medium mb-5 md:mb-8 slider-caption text-center text-white" ><?php echo safe($property['description']); ?></p>-->
            <!--</div>-->
        </div>
    </section>
    
    <!-- Property Images Section -->
    <div class="max-w-4xl mx-auto mb-8 px-4">
        <h2 class="text-4xl font-bold mb-4 text-blue-900 text-center">Property Images</h2>
        <div class="bg-white rounded-3xl shadow-lg p-6">
            <div class="flex flex-wrap gap-4 justify-center" id="propertyImagesPreview">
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
                    <img src="<?php echo $image_base_url; ?><?php echo $imgPath; ?>" alt="Property Image" class="w-32 h-24 object-cover rounded-lg border-2 border-gray-200 cursor-pointer preview-img hover:border-blue-500 transition-all duration-300 shadow-md">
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
            <h2 class="text-2xl font-bold mb-2">Property Details</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                  <div class="mb-2 text-center">
                <h1 class="text-2xl md:text-3xl font-bold mb-3 md:mb-4 text-center" ><?php echo safe($property['title']); ?></h1>
                <p class="text-base md:text-xl font-medium mb-5 md:mb-8  text-center" ><?php echo safe($property['description']); ?></p>
            </div>
                    <div class="mb-2"><span class="font-semibold">Price:</span> AED <?php echo isset($property['price']) ? number_format($property['price']) : 'Not available yet'; ?></div>
                    <div class="mb-2"><span class="font-semibold">Type:</span> <?php echo safe($property['type']); ?></div>
                    <div class="mb-2"><span class="font-semibold">Status:</span> <?php echo safe($property['status']); ?></div>
                    <div class="mb-2"><span class="font-semibold">Address:</span> <?php echo safe($property['address']); ?></div>
                    <div class="mb-2"><span class="font-semibold">City:</span> <?php echo safe($property['city_name']); ?></div>
                    <div class="mb-2"><span class="font-semibold">State:</span> <?php echo safe($property['state_name']); ?></div>
                    <div class="mb-2"><span class="font-semibold">Size:</span> <?php echo safe($property['size']); ?></div>
                    <div class="mb-2"><span class="font-semibold">Added By:</span> <?php echo safe($property['added_role']); ?></div>
                    <div class="mb-2"><span class="font-semibold">Created At:</span> <?php echo safe($property['created_at']); ?></div>
                </div>
                <div>
                    <div class="mb-2 font-semibold">Features:</div>
                    <ul class="list-disc list-inside">
                        <?php if ($features): foreach ($features as $f): ?>
                            <li><?php echo safe($f['feature_key']); ?>: <?php echo safe($f['feature_value']); ?></li>
                        <?php endforeach; else: ?>
                            <li>Not available yet</li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
            <div class="mt-8 flex justify-end">
                <?php 
                $waMsg = 'Hello, I am interested in the property: ' . ($property['title'] ?? '') . "\nPrice: $" . (isset($property['price']) ? number_format($property['price']) : '') . "\nAddress: " . ($property['address'] ?? '');
                ?>
                <a href="https://wa.me/?text=<?php echo urlencode($waMsg); ?>" target="_blank" class="bg-green-500 hover:bg-green-600 text-white px-6 py-3 rounded-full font-semibold shadow flex items-center space-x-2">
                    <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M20.52 3.48A11.93 11.93 0 0012 0C5.37 0 0 5.37 0 12c0 2.11.55 4.16 1.6 5.97L0 24l6.18-1.62A11.94 11.94 0 0012 24c6.63 0 12-5.37 12-12 0-3.19-1.24-6.19-3.48-8.52zM12 22c-1.85 0-3.68-.5-5.26-1.44l-.38-.22-3.67.96.98-3.58-.25-.37A9.94 9.94 0 012 12C2 6.48 6.48 2 12 2c2.4 0 4.68.84 6.5 2.36A9.93 9.93 0 0122 12c0 5.52-4.48 10-10 10zm5.2-7.8c-.28-.14-1.65-.81-1.9-.9-.25-.09-.43-.14-.61.14-.18.28-.7.9-.86 1.08-.16.18-.32.2-.6.07-.28-.14-1.18-.44-2.25-1.4-.83-.74-1.39-1.65-1.55-1.93-.16-.28-.02-.43.12-.57.13-.13.28-.34.42-.51.14-.17.18-.29.28-.48.09-.19.05-.36-.02-.5-.07-.14-.61-1.47-.84-2.01-.22-.53-.45-.46-.62-.47-.16-.01-.36-.01-.56-.01-.19 0-.5.07-.76.34-.26.27-1 1-1 2.43 0 1.43 1.03 2.81 1.18 3 .15.19 2.03 3.1 4.93 4.23.69.3 1.23.48 1.65.61.69.22 1.32.19 1.81.12.55-.08 1.65-.67 1.88-1.32.23-.65.23-1.2.16-1.32-.07-.12-.25-.19-.53-.33z"/></svg>
                    WhatsApp Inquiry
                </a>
            </div>
        </div>
    </main>
    <div class="max-w-4xl mx-auto mb-6">
        <?php 
        $videoPath = isset($property['video']) ? trim($property['video']) : '';
        if ($videoPath) {
            // Ensure the path starts with assets/videos/
            if (strpos($videoPath, 'images/videos/') !== 0) {
                $videoPath = 'images/videos/' . ltrim($videoPath, '/');
            }
        }
        ?>
        <?php if (!empty($videoPath) && file_exists(__DIR__ . '/../' . $videoPath)): ?>
            <video controls style="width:100%;max-width:600px;display:block;margin:0 auto;border-radius:1rem;background:#000;outline:none;box-shadow:0 2px 16px rgba(0,0,0,0.08);" poster="<?php echo isset($images[0]['image_path']) ? $image_base_url . safe($images[0]['image_path']) : $image_base_url . 'images/sliders/slider1.jpg'; ?>">
                <source src="<?php echo $image_base_url; ?><?php echo $videoPath; ?>" type="video/mp4">
                Your browser does not support the video tag.
            </video>
        <?php else: ?>
            <div class="text-center text-gray-500 text-lg font-semibold py-4">Video: Not available yet</div>
        <?php endif; ?>
    </div>
<?php endif; ?>
<?php include 'includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    console.log('Footer script loaded');
var base_url = "<?php echo $base_url; ?>";
var api_base_url = "<?php echo $api_base_url; ?>";
var image_base_url = "<?php echo $image_base_url; ?>";
document.addEventListener('DOMContentLoaded', () => {
        console.log('DOM fully loaded');
    fetch(api_base_url + 'settings.php')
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
        logoDiv.innerHTML = `<img src="${logoSetting.setting_value.replace('./', image_base_url).replace('assets/', 'images/')}" alt="Logo" class="h-12 w-auto">`;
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
document.addEventListener('DOMContentLoaded', function() {
    var imgs = document.querySelectorAll('.preview-img');
    var heroBg = document.getElementById('heroBg');
    // Collect all image URLs from src attributes
    var imageUrls = Array.from(imgs).map(img => img.src);
    var currentIndex = 0;
    var autoCycleInterval;
    function showImage(idx) {
        if (imageUrls.length > 0) {
            heroBg.style.backgroundImage = 'url(' + imageUrls[idx] + ')';
            currentIndex = idx;
        }
    }
    function startAutoCycle() {
        if (autoCycleInterval) clearInterval(autoCycleInterval);
        autoCycleInterval = setInterval(function() {
            var nextIdx = (currentIndex + 1) % imageUrls.length;
            showImage(nextIdx);
        }, 5000);
    }
    if (imageUrls.length > 0) {
        startAutoCycle();
    }
    imgs.forEach(function(img, idx) {
        img.addEventListener('click', function() {
            showImage(idx);
            startAutoCycle(); // reset timer on manual click
        });
    });
});
</script>
</body>
</html> 





