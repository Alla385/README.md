<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students List</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-6xl mx-auto bg-white p-6 rounded-lg shadow-md">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl font-bold text-gray-800">Students List</h1>
            <div>
                <a href="/students/create" class="bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded mr-2">+ Add Student</a>
                <a href="/" class="text-blue-500 hover:underline">Back to Home</a>
            </div>
        </div>

        <table class="w-full border-collapse border border-gray-300">
            <thead>
                <tr class="bg-gray-200">
                    <th class="border border-gray-300 p-2 text-left">ID</th>
                    <th class="border border-gray-300 p-2 text-left">Name</th>
                    <th class="border border-gray-300 p-2 text-left">Email</th>
                    <th class="border border-gray-300 p-2 text-left">Phone</th>
                    <th class="border border-gray-300 p-2 text-left">City</th>
                    <th class="border border-gray-300 p-2 text-left">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($students as $student)
                <tr>
                    <td class="border border-gray-300 p-2">{{ $student->id }}</td>
                    <td class="border border-gray-300 p-2">{{ $student->name }}</td>
                    <td class="border border-gray-300 p-2">{{ $student->email }}</td>
                    <td class="border border-gray-300 p-2">{{ $student->phone }}</td>
                    <td class="border border-gray-300 p-2">{{ $student->city->name ?? 'N/A' }}</td>
                    <td class="border border-gray-300 p-2">
                        <!-- Кнопки действий -->
                        <a href="/students/{{ $student->id }}" class="text-blue-500 hover:underline mr-2">View</a>
                        <a href="/students/{{ $student->id }}/edit" class="text-yellow-500 hover:underline mr-2">Edit</a>
                        
                        <form action="/students/{{ $student->id }}" method="POST" class="inline" onsubmit="return confirm('Delete this student?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:underline">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        <div class="mt-4">
            {{ $students->links() }}
        </div>
    </div>
</body>
</html>