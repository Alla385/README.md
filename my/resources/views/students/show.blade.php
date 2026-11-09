<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Details</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow-md">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Student Details</h1>
            <a href="/students" class="text-blue-500 hover:underline">Back to List</a>
        </div>

        <div class="space-y-3 text-lg">
            <p><strong class="text-gray-700">Name:</strong> {{ $student->name }}</p>
            <p><strong class="text-gray-700">Email:</strong> {{ $student->email }}</p>
            <p><strong class="text-gray-700">Phone:</strong> {{ $student->phone }}</p>
            <p><strong class="text-gray-700">Address:</strong> {{ $student->address }}</p>
            <p><strong class="text-gray-700">City:</strong> {{ $student->city->name ?? 'N/A' }}</p>
        </div>
    </div>
</body>
</html>