<?php
// Sidebar for admin pages
$logo_path = '../images/Logo/logo.png';
try {
    require_once __DIR__ . '/../partials/db.php';
    $stmt = $pdo->prepare('SELECT setting_value FROM site_settings WHERE setting_key = ?');
    $stmt->execute(['site_logo']);
    $row = $stmt->fetch();
    if ($row && !empty($row['setting_value'])) {
        $logo_path = '../' . ltrim($row['setting_value'], '/');
    }
} catch (Exception $e) {}
$page = basename($_SERVER['PHP_SELF']);
$links = [
    [ 'name' => 'Dashboard', 'href' => '/admin/index.php', 'icon' => 'fa-solid fa-gauge' ],
    [ 'name' => 'Agents', 'href' => '/admin/agents.php', 'icon' => 'fa-solid fa-users' ],
    [ 'name' => 'Properties', 'href' => '/admin/properties.php', 'icon' => 'fa-solid fa-building' ],
    [ 'name' => 'Projects', 'href' => '/admin/projects.php', 'icon' => 'fa-solid fa-project-diagram' ],
    [ 'name' => 'Developers', 'href' => '/admin/developers.php', 'icon' => 'fa-solid fa-code' ],
    [ 'name' => 'Add State', 'href' => '/admin/add_state.php', 'icon' => 'fa-solid fa-map' ],
    [ 'name' => 'Add City', 'href' => '/admin/add_city.php', 'icon' => 'fa-solid fa-city' ],
    [ 'name' => 'Add Slide', 'href' => '/admin/slider.php', 'icon' => 'fa-solid fa-images' ],
    [ 'name' => 'About Us', 'href' => '/admin/add_about.php', 'icon' => 'fa-solid fa-info-circle' ],
    [ 'name' => 'User Messages', 'href' => '/admin/messages.php', 'icon' => 'fa-solid fa-envelope' ],
    [ 'name' => 'User Feedbacks', 'href' => '/admin/feedbacks.php', 'icon' => 'fa-solid fa-star' ],
    [ 'name' => 'Settings', 'href' => '/admin/settings.php', 'icon' => 'fa-solid fa-gear' ],
    [ 'name' => 'Profile', 'href' => '/admin/profile.php', 'icon' => 'fa-solid fa-user' ],
];
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
<aside id="admin-sidebar" class="fixed top-0 left-0 h-full w-64 bg-blue-900 text-yellow-400 flex flex-col shadow-lg z-50">
    <div class="flex items-center gap-2 px-6 py-6 border-b border-blue-800">
        <img src="<?= htmlspecialchars($logo_path) ?>" alt="Logo" class="h-10 w-10 rounded-full bg-white p-1 shadow" />
        <span class="font-bold text-xl tracking-wide">DAR ESTATE</span>
    </div>
    <nav class="flex-1 flex flex-col gap-1 mt-4 px-2">
        <?php foreach (
            $links as $l): ?>
            <a href="<?= $l['href'] ?>" class="flex items-center gap-3 px-4 py-2 rounded-lg font-semibold transition-colors duration-200 <?= $page === $l['href'] ? 'bg-yellow-400 text-blue-900' : 'hover:bg-blue-800 hover:text-yellow-300' ?>">
                <i class="<?= $l['icon'] ?> text-lg"></i>
                <span><?= $l['name'] ?></span>
            </a>
        <?php endforeach; ?>
    </nav>
    <div class="mt-auto px-6 py-4 border-t border-blue-800">
        <button id="admin-logout" class="w-full flex items-center gap-2 justify-center bg-yellow-400 text-blue-900 font-bold px-4 py-2 rounded hover:bg-yellow-300 transition"><i class="fas fa-sign-out-alt"></i>Logout</button>
    </div>
</aside>
<script>
// Logout logic
const logoutBtn = document.getElementById('admin-logout');
if (logoutBtn) {
    logoutBtn.onclick = function() {
        localStorage.removeItem('dar_jwt');
        localStorage.removeItem('dar_user');
        document.cookie = 'dar_jwt=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;';
        window.location.href = 'login.php';
    };
}
</script>
<style>
body { overflow-x: hidden; }
</style> 




