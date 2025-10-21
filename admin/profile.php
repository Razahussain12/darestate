<?php
// Standardized admin authentication
require_once 'auth_admin.php';
require_once '../partials/db.php';

// Get admin user from session (set in auth_admin.php)
$admin_id = $_SESSION['admin_user']['id'] ?? null;
if (!$admin_id) {
    header('Location: login.php');
    exit;
}

// Fetch admin info
$stmt = $pdo->prepare('SELECT username, name, email, phone FROM admins WHERE id = ? LIMIT 1');
$stmt->execute([$admin_id]);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

$profile_msg = '';
$pass_msg = '';

// Update profile
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    if ($name && $email && $phone) {
        $stmt = $pdo->prepare('UPDATE admins SET name=?, email=?, phone=? WHERE id=?');
        if ($stmt->execute([$name, $email, $phone, $admin_id])) {
            $profile_msg = '<div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">Profile updated successfully!</div>';
            $admin['name'] = $name;
            $admin['email'] = $email;
            $admin['phone'] = $phone;
        } else {
            $profile_msg = '<div class="bg-red-100 text-red-800 px-4 py-2 rounded mb-4">Error updating profile.</div>';
        }
    } else {
        $profile_msg = '<div class="bg-red-100 text-red-800 px-4 py-2 rounded mb-4">All fields are required.</div>';
    }
}

// Change password
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current = $_POST['current_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    if ($current && $new && $confirm) {
        // Fetch current hash
        $stmt = $pdo->prepare('SELECT password FROM admins WHERE id=?');
        $stmt->execute([$admin_id]);
        $row = $stmt->fetch();
        if ($row && password_verify($current, $row['password'])) {
            if ($new === $confirm) {
                if (strlen($new) >= 6) {
                    $hash = password_hash($new, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare('UPDATE admins SET password=? WHERE id=?');
                    if ($stmt->execute([$hash, $admin_id])) {
                        $pass_msg = '<div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">Password changed successfully!</div>';
                    } else {
                        $pass_msg = '<div class="bg-red-100 text-red-800 px-4 py-2 rounded mb-4">Error updating password.</div>';
                    }
                } else {
                    $pass_msg = '<div class="bg-red-100 text-red-800 px-4 py-2 rounded mb-4">New password must be at least 6 characters.</div>';
                }
            } else {
                $pass_msg = '<div class="bg-red-100 text-red-800 px-4 py-2 rounded mb-4">New passwords do not match.</div>';
            }
        } else {
            $pass_msg = '<div class="bg-red-100 text-red-800 px-4 py-2 rounded mb-4">Current password is incorrect.</div>';
        }
    } else {
        $pass_msg = '<div class="bg-red-100 text-red-800 px-4 py-2 rounded mb-4">All fields are required.</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Profile | DAR ESTATE</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 min-h-screen">
<?php require_once 'sidebar.php'; ?>
<main class="ml-64 max-w-2xl mx-auto py-12 px-4">
    <h1 class="text-2xl font-bold text-blue-900 mb-6">Admin Profile</h1>
    <div class="bg-white rounded shadow p-6 mb-8">
        <h2 class="text-xl font-bold text-blue-900 mb-4">Profile Details</h2>
        <?= $profile_msg ?>
        <form method="post" class="flex flex-col gap-4">
            <label class="font-semibold text-blue-900">Username</label>
            <input type="text" value="<?= htmlspecialchars($admin['username']) ?>" class="px-3 py-2 border rounded bg-gray-100" readonly>
            <label class="font-semibold text-blue-900">Name</label>
            <input type="text" name="name" value="<?= htmlspecialchars($admin['name']) ?>" class="px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700" required>
            <label class="font-semibold text-blue-900">Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($admin['email']) ?>" class="px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700" required>
            <label class="font-semibold text-blue-900">Phone</label>
            <input type="text" name="phone" value="<?= htmlspecialchars($admin['phone']) ?>" class="px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700" required>
            <button type="submit" name="update_profile" class="bg-blue-900 text-yellow-400 px-4 py-2 rounded font-semibold hover:bg-blue-800 transition w-40">Update Profile</button>
        </form>
    </div>
    <div class="bg-white rounded shadow p-6">
        <h2 class="text-xl font-bold text-blue-900 mb-4">Change Password</h2>
        <?= $pass_msg ?>
        <form method="post" class="flex flex-col gap-4">
            <label class="font-semibold text-blue-900">Current Password</label>
            <input type="password" name="current_password" class="px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700" required>
            <label class="font-semibold text-blue-900">New Password</label>
            <input type="password" name="new_password" class="px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700" required>
            <label class="font-semibold text-blue-900">Confirm New Password</label>
            <input type="password" name="confirm_password" class="px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700" required>
            <button type="submit" name="change_password" class="bg-blue-900 text-yellow-400 px-4 py-2 rounded font-semibold hover:bg-blue-800 transition w-40">Change Password</button>
        </form>
    </div>
</main>
</body>
</html> 




