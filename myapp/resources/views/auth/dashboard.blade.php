<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - LAB ACT 1</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <div class="max-w-7xl mx-auto py-10 px-4">
        <!-- Header with Logout -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Welcome, {{ Auth::user()->name }}!</h1>
                <p class="text-gray-600 mt-2">This is your dashboard.</p>
            </div>
            <!-- Simple Logout Link -->
            <a href="/logout" 
               class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700">
               Logout
            </a>
        </div>

        <!-- Feature Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            
            <!-- Calculator Card -->
            <div class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition">
                <h2 class="text-lg font-semibold mb-2">Calculator</h2>
                <p class="text-gray-600 mb-4">Just a simple calculator made in PHP</p>
                <a href="/calculator" class="text-indigo-600 hover:underline">Go to Calculator</a>
            </div>

            <!-- Mini Dashboard Card -->
            <div class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition">
                <h2 class="text-lg font-semibold mb-2">Mini Dashboard</h2>
                <p class="text-gray-600 mb-4">Quick overview of your activity or stats.</p>
                <a href="/mini-dashboard" class="text-indigo-600 hover:underline">View Dashboard</a>
            </div>
        </div>
    </div>

</body>
</html>
