<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Panel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="text-center">
        <h1 class="text-4xl font-bold text-gray-800 mb-8">Admin Panels</h1>
        
        <div class="flex justify-center gap-6">
            <!-- Кнопка для студентов -->
            <a href="{{ route('students.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 px-8 rounded-lg text-xl shadow-md transition">
                Students Panel
            </a>

            <!-- Кнопка для городов -->
            <a href="{{ route('cities.index') }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-4 px-8 rounded-lg text-xl shadow-md transition">
                Cities Panel
            </a>
        </div>
    </div>
</body>
</html>