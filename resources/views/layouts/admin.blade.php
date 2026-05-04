<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'Dashboard Admin - HousePoint')</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    {{-- Alpine.js untuk dropdown --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    @stack('styles')
</head>
<body class="bg-gray-100 min-h-screen">
    
    <div class="flex">
        {{-- Sidebar --}}
        <x-sidebar-admin />
        
        <div class="flex-1">
            {{-- Navbar --}}
            <nav class="bg-white shadow-sm h-16 flex items-center justify-between px-6">
                <div>
                    <a href="{{ route('home') }}" class="text-lg font-bold text-gray-800">
                        <i class="fas fa-home mr-2 text-blue-600"></i>HousePoint
                    </a>
                </div>
                
                <div class="flex items-center space-x-4">
                    {{-- Profile Dropdown --}}
                    <x-profile-dropdown />
                </div>
            </nav>
            
            {{-- Main Content --}}
            <main class="p-6">
                @yield('content')
            </main>
        </div>
    </div>
    
    @stack('scripts')
</body>
</html>