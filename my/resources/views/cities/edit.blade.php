<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit City</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-lg mx-auto bg-white p-6 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold mb-6">Edit City</h1>
        <form action="/cities/{{ $city->id }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">City Name</label>
                <input type="text" name="name" value="{{ old('name', $city->name) }}" class="w-full border p-2 rounded" required>
                @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <button type="submit" class="bg-yellow-500 text-white py-2 px-4 rounded">Update City</button>
            <a href="/cities" class="ml-4 text-gray-500">Cancel</a>
        </form>
    </div>
</body>
</html>