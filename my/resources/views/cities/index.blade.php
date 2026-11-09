<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cities List</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-4xl mx-auto bg-white p-6 rounded-lg shadow-md">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl font-bold text-gray-800">Cities List</h1>
            <div>
                <a href="/cities/create" class="bg-green-500 hover:bg-green-600 text-white py-2 px-4 rounded mr-2">+ Add City</a>
                <a href="/" class="text-blue-500 hover:underline">Back to Home</a>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <table class="w-full border-collapse border border-gray-300">
            <thead>
                <tr class="bg-gray-200">
                    <th class="border border-gray-300 p-2 text-left">ID</th>
                    <th class="border border-gray-300 p-2 text-left">City Name</th>
                    <th class="border border-gray-300 p-2 text-left">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cities as $city)
                <tr>
                    <td class="border border-gray-300 p-2">{{ $city->id }}</td>
                    <td class="border border-gray-300 p-2">{{ $city->name }}</td>
                    <td class="border border-gray-300 p-2">
                        <a href="/cities/{{ $city->id }}/edit" class="text-yellow-500 hover:underline mr-2">Edit</a>
                        
                        <form action="/cities/{{ $city->id }}" method="POST" class="inline" onsubmit="return confirm('Удалить этот город?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:underline">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>