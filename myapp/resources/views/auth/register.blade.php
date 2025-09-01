<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - LAB ACT 1</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 rounded-2xl shadow-md w-96">
        <h1 class="text-2xl font-bold mb-4 text-center">LAB ACT 1</h1>
        <h2 class="text-xl font-semibold mb-6 text-center">Register</h2>

        <!-- Simple Error Messages -->
        @if ($errors->any())
            <div class="mb-4 text-red-600">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Form -->
        <form action="{{ url('/register') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm">Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                       class="w-full mt-1 px-3 py-2 border rounded-lg">
            </div>

            <div>
                <label for="email" class="block text-sm">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                       class="w-full mt-1 px-3 py-2 border rounded-lg">
            </div>

            <div>
                <label for="password" class="block text-sm">Password</label>
                <input type="password" id="password" name="password" required
                       class="w-full mt-1 px-3 py-2 border rounded-lg">
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required
                       class="w-full mt-1 px-3 py-2 border rounded-lg">
            </div>

            <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700">
                Register
            </button>
        </form>

        <p class="mt-4 text-sm text-center">
            Already have an account? 
            <a href="/login" class="text-indigo-600 hover:underline">/login</a>
        </p>
    </div>

</body>
</html>
