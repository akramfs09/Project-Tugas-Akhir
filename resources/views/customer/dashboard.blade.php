@extends('layouts.customer')

@section('title', 'Dashboard Customer - HousePoint')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-800">Dashboard Customer</h1>
        <p class="text-gray-500 mt-1">Selamat datang, {{ auth()->user()->profile->nama_lengkap ?? 'User' }}!</p>
    </div>
    
    {{-- Stats Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-heart text-blue-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Properti Favorit</p>
                    <p class="text-2xl font-bold text-gray-800">0</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-eye text-green-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Properti Dilihat</p>
                    <p class="text-2xl font-bold text-gray-800">0</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-flag text-yellow-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Laporan Saya</p>
                    <p class="text-2xl font-bold text-gray-800">0</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Welcome Card --}}
    <div class="bg-white rounded-xl shadow-sm p-8 border border-gray-100 text-center">
        <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-smile text-3xl text-blue-600"></i>
        </div>
        <h2 class="text-xl font-semibold text-gray-800 mb-2">Selamat Datang di HousePoint!</h2>
        <p class="text-gray-500 max-w-md mx-auto">
            Jelajahi berbagai properti impian Anda. Fitur lengkap akan segera hadir.
        </p>
        <a href="{{ route('home') }}" 
           class="inline-block mt-4 bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-all text-sm font-medium">
            <i class="fas fa-search mr-2"></i> Jelajahi Properti
        </a>
    </div>
</div>
@endsection