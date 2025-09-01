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
                <a href="/home" class="font-semibold text-indigo-600">Home</a>
                <a href="/about" class="hover:text-indigo-600">About</a>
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
        <h1 class="text-5xl font-bold text-gray-900 mb-6">Welcome to My Website</h1>
        <p class="text-lg text-gray-600 mb-8">
            This is the home page where visitors can explore what the website is about.
        </p>
        <a href="/about" class="bg-indigo-600 text-white px-6 py-3 rounded-lg shadow hover:bg-indigo-700">
            Learn More
        </a>
    </section>

    <!-- Image Grid -->
    <section class="max-w-7xl mx-auto px-4 py-16">
        <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">Things I Like</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
            
            <!-- Cars -->
            <div class="rounded-lg overflow-hidden shadow">
                <img src="https://th.bing.com/th/id/OIP.7IEjUr_hjXYc8q7UFh08bwHaEK?w=322&h=181&c=7&r=0&o=7&pid=1.7&rm=3" alt="Cars" class="w-full h-48 object-cover">
                <div class="p-4">
                    <h3 class="text-lg font-semibold">Cars</h3>
                    <p class="text-gray-600 text-sm">Fast and stylish rides.</p>
                </div>
            </div>

            <!-- Anime -->
            <div class="rounded-lg overflow-hidden shadow">
                <img src="https://m.media-amazon.com/images/I/71mqttVzH-L._AC_UF894,1000_QL80_.jpg" alt="Anime" class="w-full h-48 object-cover">
                <div class="p-4">
                    <h3 class="text-lg font-semibold">Anime (JJK)</h3>
                    <p class="text-gray-600 text-sm">Great storytelling and action.</p>
                </div>
            </div>

            <!-- Games -->
            <div class="rounded-lg overflow-hidden shadow">
                <img src="https://th.bing.com/th/id/OIP.e3i9y38tjZHYlIlcaD-btgHaEK?w=316&h=180&c=7&r=0&o=7&pid=1.7&rm=3" alt="Games" class="w-full h-48 object-cover">
                <div class="p-4">
                    <h3 class="text-lg font-semibold">Games (FPS)</h3>
                    <p class="text-gray-600 text-sm">Competitive and fun shooting games.</p>
                </div>
            </div>

            <!-- Programming -->
            <div class="rounded-lg overflow-hidden shadow">
                <img src="https://woz-u.com/wp-content/uploads/2022/06/Evolution-of-Coding-scaled.jpg" alt="Programming" class="w-full h-48 object-cover">
                <div class="p-4">
                    <h3 class="text-lg font-semibold">Programming</h3>
                    <p class="text-gray-600 text-sm">Building apps and solving problems.</p>
                </div>
            </div>
        </div>
    </section>
</body>
</html>
