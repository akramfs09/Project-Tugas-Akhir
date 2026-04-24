<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-gray-100">
    <div class="min-h-screen">
        <nav class="bg-white shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <h1 class="text-xl font-semibold">Admin Dashboard</h1>
                    </div>
                    <div class="flex items-center">
                        <span class="mr-4">Welcome, {{ Auth::user()->profile->nama_lengkap ?? Auth::user()->email }}</span>
                        <span class="mr-4 px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">
                            {{ Auth::user()->role->nama_role }}
                        </span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-red-600 hover:text-red-800">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>

        <main class="py-10">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h2 class="text-2xl font-bold mb-4">Panel Administrasi</h2>
                        <p class="text-gray-600">Kelola properti dan pengguna dari sini.</p>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>