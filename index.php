<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DAR ESTATE | Loading...</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lottie-web/5.12.2/lottie.min.js"></script>
</head>
<body class="min-h-screen flex flex-col justify-center items-center bg-gray-50">
    <div id="loader" class="w-80 h-80 mb-0"></div>
    <div id="site-name" class="text-3xl font-bold text-blue-900 tracking-wider text-center">DAR ESTATE</div>
    <h1 class="text-xl font-bold text-yellow-500 mt-2 text-center">Where You Find Your Dream House</h1>
    <script>
        lottie.loadAnimation({
            container: document.getElementById('loader'),
            renderer: 'svg',
            loop: true,
            autoplay: true,
            path: 'public/images/lottie/loader.json'
        });
        setTimeout(function() {
            window.location.href = 'public/home.php';
        }, 3000);
    </script>
</body>
</html>