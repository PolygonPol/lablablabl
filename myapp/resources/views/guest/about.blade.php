<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - LAB ACT 1</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800">
    <!-- Navbar -->
    <nav class="bg-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <div class="text-2xl font-bold text-indigo-600">LAB ACT 1</div>
            <div class="space-x-6 flex items-center">
                <a href="/home" class="hover:text-indigo-600">Home</a>
                <a href="/about" class="font-semibold text-indigo-600">About</a>
                <a href="/contact" class="hover:text-indigo-600">Contact</a>
                <a href="/faq" class="hover:text-indigo-600">FAQ</a>
                <a href="/info" class="hover:text-indigo-600">Info</a>
                <!-- Login Button -->
                <a href="/login" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
                    Login
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="max-w-7xl mx-auto px-4 py-20 text-center">
        <h1 class="text-5xl font-bold text-gray-900 mb-6">ABOUT</h1>
        <p class="text-lg text-gray-600 mb-8">
            This website is created as part of our web development course project with the use of Laravel and Tailwind CSS.
        </p>
        <p class="text-lg text-gray-600 mb-8">
            We are also tasked to create 5 Guest pages and 3 Authenticated pages.
        </p>

        <!-- Logos Section -->
        <div class="flex justify-center items-center space-x-12 mt-10">
            <!-- Laravel -->
            <div class="flex flex-col items-center">
                <img src="https://upload.wikimedia.org/wikipedia/commons/9/9a/Laravel.svg" alt="Laravel Logo" class="h-24 w-24">
                <p class="mt-2 text-sm text-gray-700 font-semibold">Laravel</p>
            </div>

            <!-- PHP -->
            <div class="flex flex-col items-center">
                <img src="https://www.php.net/images/logos/new-php-logo.svg" alt="PHP Logo" class="h-24 w-24">
                <p class="mt-2 text-sm text-gray-700 font-semibold">PHP</p>
            </div>

            <!-- Tailwind -->
            <div class="flex flex-col items-center">
                <img src="https://upload.wikimedia.org/wikipedia/commons/d/d5/Tailwind_CSS_Logo.svg" alt="Tailwind Logo" class="h-24 w-24">
                <p class="mt-2 text-sm text-gray-700 font-semibold">Tailwind CSS</p>
            </div>
        </div>
    </section>
</body>
</html>
