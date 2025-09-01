<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculator - LAB ACT 1</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 rounded-2xl shadow-md w-96">
        <h1 class="text-2xl font-bold mb-4 text-center">LAB ACT 1</h1>
        <h2 class="text-xl font-semibold mb-4 text-center">Calculator</h2>

        <!-- Back to Dashboard Button -->
        <div class="mb-4 text-center">
            <a href="{{ url('/dashboard') }}" 
               class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                Back to Dashboard
            </a>
        </div>

        @php
            $result = '';
            if(request()->has('num1') && request()->has('num2') && request()->has('operation')) {
                $num1 = request('num1');
                $num2 = request('num2');
                $op = request('operation');

                switch($op) {
                    case 'add': $result = $num1 + $num2; break;
                    case 'subtract': $result = $num1 - $num2; break;
                    case 'multiply': $result = $num1 * $num2; break;
                    case 'divide': $result = $num2 != 0 ? $num1 / $num2 : 'Error: Division by zero'; break;
                }
            }
        @endphp

        <form method="GET" action="" class="space-y-4">
            <div>
                <label class="block text-sm font-medium">Number 1</label>
                <input type="number" name="num1" value="{{ request('num1') }}" required
                       class="w-full mt-1 px-3 py-2 border rounded-lg focus:ring focus:ring-indigo-200">
            </div>

            <div>
                <label class="block text-sm font-medium">Number 2</label>
                <input type="number" name="num2" value="{{ request('num2') }}" required
                       class="w-full mt-1 px-3 py-2 border rounded-lg focus:ring focus:ring-indigo-200">
            </div>

            <div>
                <label class="block text-sm font-medium">Operation</label>
                <select name="operation" required
                        class="w-full mt-1 px-3 py-2 border rounded-lg focus:ring focus:ring-indigo-200">
                    <option value="add" {{ request('operation') == 'add' ? 'selected' : '' }}>Add</option>
                    <option value="subtract" {{ request('operation') == 'subtract' ? 'selected' : '' }}>Subtract</option>
                    <option value="multiply" {{ request('operation') == 'multiply' ? 'selected' : '' }}>Multiply</option>
                    <option value="divide" {{ request('operation') == 'divide' ? 'selected' : '' }}>Divide</option>
                </select>
            </div>

            <button type="submit"
                    class="w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700">
                Calculate
            </button>
        </form>

        @if($result !== '')
            <div class="mt-6 p-4 bg-gray-100 rounded-lg text-center text-lg font-semibold">
                Result: {{ $result }}
            </div>
        @endif
    </div>

</body>
</html>
