@extends('layouts.admin')

@section('title', 'Dashboard Admin - HousePoint')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-800">Dashboard Admin</h1>
        <p class="text-gray-500 mt-1">Panel administrasi HousePoint</p>
    </div>
    
    {{-- Stats Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <p class="text-sm text-gray-500 font-medium">Total Properti</p>
                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-building text-blue-600 text-sm"></i>
                </div>
            </div>
            <p class="text-3xl font-bold text-gray-800">0</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <p class="text-sm text-gray-500 font-medium">Total User</p>
                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-users text-green-600 text-sm"></i>
                </div>
            </div>
            <p class="text-3xl font-bold text-gray-800">0</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <p class="text-sm text-gray-500 font-medium">Seller Pending</p>
                <div class="w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-clock text-yellow-600 text-sm"></i>
                </div>
            </div>
            <p class="text-3xl font-bold text-yellow-600">0</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <p class="text-sm text-gray-500 font-medium">Laporan Masuk</p>
                <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-flag text-red-600 text-sm"></i>
                </div>
            </div>
            <p class="text-3xl font-bold text-red-600">0</p>
        </div>
    </div>

    {{-- Welcome Card --}}
    <div class="bg-white rounded-xl shadow-sm p-8 text-center">
        <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-crown text-3xl text-blue-600"></i>
        </div>
        <h2 class="text-xl font-semibold text-gray-800 mb-2">Panel Administrasi</h2>
        <p class="text-gray-500 max-w-md mx-auto">
            Kelola properti, user, dan verifikasi seller dari sini. Fitur lengkap akan segera hadir.
        </p>
    </div>
</div>
@endsection