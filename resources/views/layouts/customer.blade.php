<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'Dashboard Customer - HousePoint')</title>
    
    {{-- TailwindCSS & JS --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    @stack('styles')
</head>
<body class="bg-gray-50 min-h-screen">
    
    {{-- Navbar untuk user login --}}
    <x-navbar-auth />
    
    <div class="flex">
        {{-- Sidebar Customer --}}
        <x-sidebar-customer />
        
        {{-- Main Content --}}
        <main class="flex-1 p-6 bg-gray-50">
            @yield('content')
        </main>
    </div>
    
    @stack('scripts')
</body>
</html>