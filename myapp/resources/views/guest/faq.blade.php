<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ - LAB ACT 1</title>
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
                <a href="/faq" class="font-semibold text-indigo-600">FAQ</a>
                <a href="/info" class="hover:text-indigo-600">Info</a>
                <!-- Login Button -->
                <a href="/login" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
                    Login
                </a>
            </div>
        </div>
    </nav>

    <!-- FAQ Section -->
    <section class="max-w-4xl mx-auto px-6 py-16">
        <h1 class="text-5xl font-bold text-gray-900 text-center mb-12">Laravel FAQ</h1>

        <div class="space-y-8">
            <!-- FAQ Item -->
            <div class="bg-white shadow-md rounded-xl p-6">
                <h2 class="text-xl font-semibold text-indigo-600">What is Laravel?</h2>
                <p class="mt-2 text-gray-700">
                    Laravel is a PHP web application framework known for its elegant syntax, built-in tools,
                    and support for MVC architecture. It makes development faster and easier.
                </p>
            </div>

            <div class="bg-white shadow-md rounded-xl p-6">
                <h2 class="text-xl font-semibold text-indigo-600">Why use Laravel?</h2>
                <p class="mt-2 text-gray-700">
                    Laravel provides features like routing, Blade templating, Eloquent ORM, authentication,
                    and Artisan CLI. These simplify common web development tasks.
                </p>
            </div>

            <div class="bg-white shadow-md rounded-xl p-6">
                <h2 class="text-xl font-semibold text-indigo-600">What is Artisan?</h2>
                <p class="mt-2 text-gray-700">
                    Artisan is Laravel's command-line tool that automates tasks such as migrations, 
                    database seeding, and generating boilerplate code for controllers, models, and more.
                </p>
            </div>

            <div class="bg-white shadow-md rounded-xl p-6">
                <h2 class="text-xl font-semibold text-indigo-600">What is Blade?</h2>
                <p class="mt-2 text-gray-700">
                    Blade is Laravel’s templating engine that lets you write dynamic views with clean syntax. 
                    It supports template inheritance, loops, and conditionals.
                </p>
            </div>

            <div class="bg-white shadow-md rounded-xl p-6">
                <h2 class="text-xl font-semibold text-indigo-600">Is Laravel beginner-friendly?</h2>
                <p class="mt-2 text-gray-700">
                    Yes! Laravel is considered beginner-friendly thanks to its detailed documentation,
                    active community, and out-of-the-box features.
                </p>
            </div>
        </div>
    </section>
</body>
</html>
