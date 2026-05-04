<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'HousePoint - Platform Katalog Properti')</title>
    
    {{-- Meta Tags --}}
    <meta name="description" content="@yield('meta_description', 'Platform katalog properti terpercaya. Temukan rumah, apartemen, dan properti impian Anda.')">
    
    {{-- Favicon --}}
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    
    {{-- TailwindCSS & JS --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    @stack('styles')
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">
    
    {{-- Navbar Publik --}}
    <x-navbar-public />
    
    {{-- Main Content --}}
    <main class="flex-grow">
        @yield('content')
    </main>
    
    {{-- Footer --}}
    <x-footer />
    
    @stack('scripts')
</body>
</html>