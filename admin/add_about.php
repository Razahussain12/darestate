<?php
// Standardized admin authentication
require_once 'auth_admin.php';
require_once '../partials/db.php';

// Fetch current about and services
$about = $pdo->prepare("SELECT * FROM about_us WHERE section='about' LIMIT 1");
$about->execute();
$about = $about->fetch(PDO::FETCH_ASSOC);
$services = $pdo->prepare("SELECT * FROM about_us WHERE section='services' LIMIT 1");
$services->execute();
$services = $services->fetch(PDO::FETCH_ASSOC);

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $section = $_POST['section'] ?? '';
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    if ($section && $title && $content) {
        // Upsert logic
        $exists = $pdo->prepare("SELECT id FROM about_us WHERE section=? LIMIT 1");
        $exists->execute([$section]);
        $row = $exists->fetch();
        if ($row) {
            $stmt = $pdo->prepare("UPDATE about_us SET title=?, content=? WHERE section=?");
            $ok = $stmt->execute([$title, $content, $section]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO about_us (section, title, content) VALUES (?, ?, ?)");
            $ok = $stmt->execute([$section, $title, $content]);
        }
        if ($ok) {
            $msg = '<div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">Section updated successfully!</div>';
            // Refresh data
            if ($section === 'about') {
                $about = ['section'=>'about','title'=>$title,'content'=>$content];
            } else {
                $services = ['section'=>'services','title'=>$title,'content'=>$content];
            }
        } else {
            $msg = '<div class="bg-red-100 text-red-800 px-4 py-2 rounded mb-4">Error updating section.</div>';
        }
    } else {
        $msg = '<div class="bg-red-100 text-red-800 px-4 py-2 rounded mb-4">All fields are required.</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit About Us & Services | DAR ESTATE</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 min-h-screen">
<?php require_once 'sidebar.php'; ?>
<main class="ml-64 max-w-3xl mx-auto py-12 px-4">
    <h1 class="text-2xl font-bold text-blue-900 mb-6">Edit About Us & Services</h1>
    <?= $msg ?>
    <div class="bg-white rounded shadow p-6 mb-8">
        <h2 class="text-xl font-bold text-blue-900 mb-2">About Us Section</h2>
        <form method="post" class="flex flex-col gap-4">
            <input type="hidden" name="section" value="about">
            <label class="font-semibold text-blue-900">Title</label>
            <input type="text" name="title" class="px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700" value="<?= htmlspecialchars($about['title'] ?? '') ?>" required>
            <label class="font-semibold text-blue-900">Content</label>
            <textarea name="content" rows="4" class="px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700" required><?= htmlspecialchars($about['content'] ?? '') ?></textarea>
            <button type="submit" class="bg-blue-900 text-yellow-400 px-4 py-2 rounded font-semibold hover:bg-blue-800 transition w-40">Save About Us</button>
        </form>
    </div>
    <div class="bg-white rounded shadow p-6">
        <h2 class="text-xl font-bold text-blue-900 mb-2">Services Section</h2>
        <form method="post" class="flex flex-col gap-4">
            <input type="hidden" name="section" value="services">
            <label class="font-semibold text-blue-900">Title</label>
            <input type="text" name="title" class="px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700" value="<?= htmlspecialchars($services['title'] ?? '') ?>" required>
            <label class="font-semibold text-blue-900">Content</label>
            <textarea name="content" rows="4" class="px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700" required><?= htmlspecialchars($services['content'] ?? '') ?></textarea>
            <button type="submit" class="bg-blue-900 text-yellow-400 px-4 py-2 rounded font-semibold hover:bg-blue-800 transition w-40">Save Services</button>
        </form>
    </div>
</main>
</body>
</html> 




