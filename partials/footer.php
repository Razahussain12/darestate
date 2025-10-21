<?php
// Fetch footer settings
require_once __DIR__ . '/../partials/db.php';
function get_setting($pdo, $key, $default = '') {
    $stmt = $pdo->prepare('SELECT setting_value FROM site_settings WHERE setting_key = ?');
    $stmt->execute([$key]);
    $row = $stmt->fetch();
    return $row && !empty($row['setting_value']) ? $row['setting_value'] : $default;
}
$logo_path = get_setting($pdo, 'site_logo', 'images/Logo/logo.png');
$email = get_setting($pdo, 'footer_email');
$phone = get_setting($pdo, 'footer_phone');
$address = get_setting($pdo, 'footer_address');
// Social icons
$socials = [];
for ($i = 0; $i < 10; $i++) {
    $icon = get_setting($pdo, "footer_social_{$i}_icon");
    $url = get_setting($pdo, "footer_social_{$i}_url");
    if ($icon && $url) $socials[] = [ 'icon' => $icon, 'url' => $url ];
}
$logo_light = get_setting($pdo, 'logo_light', $logo_path);
$about_us = get_setting($pdo, 'footer_about_us');
?>
<footer class="bg-gradient-to-r from-blue-900 via-blue-800 to-blue-900 text-yellow-100 mt-12 shadow-2xl border-t-4 border-yellow-400">
  <div class="max-w-7xl mx-auto px-4 py-12 grid grid-cols-1 md:grid-cols-3 gap-10 items-start">
    <!-- Logo, About Us & copyright -->
    <div class="flex flex-col items-center md:items-start gap-4">
      <div class="bg-white rounded-full shadow-lg p-2 mb-2 flex items-center justify-center w-20 h-20">
        <img src="<?= htmlspecialchars('../' . ltrim($logo_light, '/')) ?>" alt="Logo" class="h-14 w-auto object-contain">
      </div>
      <?php if ($about_us): ?>
        <p class="text-sm text-yellow-100 bg-blue-800 bg-opacity-60 rounded px-4 py-3 mb-2 mt-1 shadow-sm max-w-xs text-center md:text-left font-medium">
          <?= nl2br(htmlspecialchars($about_us)) ?>
        </p>
      <?php endif; ?>
      <span class="text-xs mt-2 tracking-wide opacity-80">&copy; <?= date('Y') ?> DAR ESTATE. All rights reserved.</span>
    </div>
    <!-- Contact info -->
    <div class="flex flex-col items-center md:items-center gap-3">
      <h3 class="font-bold text-xl mb-2 text-yellow-300 tracking-wide">Contact Us</h3>
      <?php if ($email): ?><div class="flex items-center mb-1"><i class="fas fa-envelope mr-2 text-yellow-300"></i><a href="mailto:<?= htmlspecialchars($email) ?>" class="hover:underline text-yellow-100 transition-colors duration-200 hover:text-yellow-400 font-semibold"><?= htmlspecialchars($email) ?></a></div><?php endif; ?>
      <?php if ($phone): ?><div class="flex items-center mb-1"><i class="fas fa-phone mr-2 text-yellow-300"></i><a href="tel:<?= htmlspecialchars($phone) ?>" class="hover:underline text-yellow-100 transition-colors duration-200 hover:text-yellow-400 font-semibold"><?= htmlspecialchars($phone) ?></a></div><?php endif; ?>
      <?php if ($address): ?><div class="flex items-center"><i class="fas fa-map-marker-alt mr-2 text-yellow-300"></i><span class="font-semibold"><?= htmlspecialchars($address) ?></span></div><?php endif; ?>
      <a href="mailto:<?= htmlspecialchars($email) ?>" class="mt-4 inline-block bg-yellow-400 text-blue-900 font-bold px-6 py-2 rounded-full shadow hover:bg-yellow-300 transition">Contact Us</a>
    </div>
    <!-- Social icons -->
    <div class="flex flex-col items-center md:items-start gap-3">
      <h3 class="font-bold text-xl mb-2 text-yellow-300 tracking-wide">Follow Us</h3>
      <div class="flex gap-5 mt-2">
        <?php foreach ($socials as $s): ?>
          <a href="<?= htmlspecialchars($s['url']) ?>" target="_blank" rel="noopener" class="text-yellow-100 hover:text-yellow-400 text-2xl shadow-lg transition-transform duration-300 transform hover:scale-110"><i class="<?= htmlspecialchars($s['icon']) ?>"></i></a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
  <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
  <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet" />
  <script>AOS.init();</script>
</footer> 




