<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Info - LAB ACT 1</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800">
    <!-- Navbar -->
    <nav class="bg-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <div class="text-2xl font-bold text-indigo-600">LAB ACT 1</div>
            <div class="space-x-6 flex items-center">
                <a href="/home" class="hover:text-indigo-600">Home</a>
                <a href="/about" class="hover:text-indigo-600">About</a>
                <a href="/contact" class="hover:text-indigo-600">Contact</a>
                <a href="/faq" class="hover:text-indigo-600">FAQ</a>
                <a href="/info" class="font-semibold text-indigo-600">Info</a>
                <!-- Login Button -->
                <a href="/login" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
                    Login
                </a>
            </div>
        </div>
    </nav>

    <!-- Info Section -->
    <section class="max-w-5xl mx-auto px-6 py-16">
        <h1 class="text-4xl font-bold text-center text-gray-900 mb-8">Information</h1>
        <p class="text-lg text-gray-600 text-center mb-10">
            Technologies used in this project:
        </p>

        <!-- Tech Stack -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10 text-center">
            <div class="p-6 bg-white shadow-md rounded-2xl">
                <img src="https://cdn.worldvectorlogo.com/logos/laravel-2.svg" alt="Laravel Logo" class="w-20 h-20 mx-auto mb-4">
                <h3 class="text-xl font-semibold text-gray-800">Laravel</h3>
                <p class="text-gray-600 mt-2">A modern PHP framework for building scalable web applications.</p>
            </div>
            
            <div class="p-6 bg-white shadow-md rounded-2xl">
                <img src="https://www.php.net/images/logos/new-php-logo.svg" alt="PHP Logo" class="w-20 h-20 mx-auto mb-4">
                <h3 class="text-xl font-semibold text-gray-800">PHP</h3>
                <p class="text-gray-600 mt-2">A widely-used server-side scripting language powering dynamic websites.</p>
            </div>
            
            <div class="p-6 bg-white shadow-md rounded-2xl">
                <img src="https://www.vectorlogo.zone/logos/tailwindcss/tailwindcss-icon.svg" alt="Tailwind CSS Logo" class="w-20 h-20 mx-auto mb-4">
                <h3 class="text-xl font-semibold text-gray-800">Tailwind CSS</h3>
                <p class="text-gray-600 mt-2">A utility-first CSS framework for rapidly building modern designs.</p>
            </div>
        </div>
    </section>
</body>
</html>
