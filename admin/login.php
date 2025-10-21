<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | DAR ESTATE</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    // Theme switch for logo
    function setLogo() {
        const logo = document.getElementById('logo-img');
        if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
            logo.src = '../images/Logo/logo-white.png';
        } else {
            logo.src = '../images/Logo/logo.png';
        }
    }
    window.onload = setLogo;
    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', setLogo);
    </script>
</head>

<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-900 to-yellow-400">
    <div class="bg-white bg-opacity-90 rounded-lg shadow-lg p-8 w-full max-w-md">
        <div class="flex flex-col items-center mb-6">
            <img id="logo-img" src="../images/Logo/logo.png" alt="DAR ESTATE Logo" class="h-20 mb-2">
            <h1 class="text-2xl font-bold text-blue-900">Admin Login</h1>
        </div>
        <form id="loginForm" class="space-y-4">
            <div>
                <label class="block text-gray-700">Username</label>
                <input type="text" name="username" class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700" required>
            </div>
            <div class="relative">
                <label class="block text-gray-700">Password</label>
                <input type="password" name="password" id="loginPassword" class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700 pr-10" required>
                <span id="toggleLoginPassword"
                      class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-blue-900 cursor-pointer"
                      style="height: 1.5rem; display: flex; align-items: center;">
                    <i class="fas fa-eye"></i>
                </span>
            </div>
            <button type="submit" class="w-full py-2 bg-blue-900 text-yellow-400 font-bold rounded hover:bg-blue-800 transition">Login</button>
        </form>
    </div>
    <script>
    // Clear any existing invalid JWT cookies and localStorage on page load
    document.cookie = 'dar_jwt=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;';
    localStorage.removeItem('dar_jwt');
    localStorage.removeItem('dar_user');
    
    // Redirect to dashboard if already logged in as admin
    const jwt = localStorage.getItem('dar_jwt');
    const user = JSON.parse(localStorage.getItem('dar_user') || '{}');
    if (jwt && user && user.role === 'admin') {
        window.location.href = '/admin/index.php';
    }
    
    document.getElementById('loginForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const username = this.username.value.trim();
        const password = this.password.value;
        if (!username || !password) {
            Swal.fire('Error', 'Please enter both username and password.', 'error');
            return;
        }
        const payload = { username, password, role: 'admin' };
        try {
            const res = await fetch('../api/login.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            const data = await res.json();
            if (data.success) {
                localStorage.setItem('dar_jwt', data.data.token);
                localStorage.setItem('dar_user', JSON.stringify(data.data.user));
                // Set JWT as cookie for PHP authentication (8 hours, path=/, SameSite=Lax)
                const expires = new Date(Date.now() + 8*60*60*1000).toUTCString();
                document.cookie = `dar_jwt=${data.data.token}; expires=${expires}; path=/; SameSite=Lax`;
                window.location.href = '/admin/index.php';
            } else {
                Swal.fire('Login Failed', data.error || 'Invalid credentials.', 'error');
            }
        } catch (err) {
            Swal.fire('Error', 'Server error. Please try again later.', 'error');
        }
    });

    // Show/hide password logic
    const loginPassword = document.getElementById('loginPassword');
    const toggleLoginPassword = document.getElementById('toggleLoginPassword');
    toggleLoginPassword.onclick = function() {
        const type = loginPassword.type === 'password' ? 'text' : 'password';
        loginPassword.type = type;
        this.innerHTML = `<i class="fas fa-${type === 'password' ? 'eye' : 'eye-slash'}"></i>`;
    };
    </script>
</body>
</html> 




