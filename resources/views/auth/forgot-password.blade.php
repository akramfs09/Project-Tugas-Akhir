@extends('layouts.public')

@section('title', 'Lupa Password - HousePoint')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        {{-- Logo --}}
        <div class="text-center mb-8">
            <a href="{{ route('home') }}">
                <h1 class="text-3xl font-bold text-gray-800">HousePoint</h1>
            </a>
            <p class="text-gray-600 mt-2">Reset Password</p>
        </div>

        {{-- Tombol Kembali --}}
        <div class="mb-4">
            <a href="{{ route('login') }}" 
               class="inline-flex items-center text-gray-600 hover:text-blue-600 bg-white px-4 py-2 rounded-xl shadow-sm text-sm">
                <i class="fas fa-arrow-left mr-2"></i> Kembali ke Login
            </a>
        </div>

        {{-- Card --}}
        <div class="bg-white rounded-2xl shadow-xl p-8">
            @if(session('success'))
                <div class="mb-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded-lg text-sm">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded-lg text-sm">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-lock text-2xl text-blue-600"></i>
                </div>
                <h2 class="text-xl font-semibold text-gray-800 mb-2">Lupa Password?</h2>
                <p class="text-gray-500 text-sm">
                    Masukkan email terdaftar Anda. Kami akan mengirim kode OTP untuk reset password.
                </p>
            </div>

            <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
                @csrf
                
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input type="email" 
                           name="email" 
                           id="email"
                           value="{{ old('email') }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="nama@email.com"
                           required
                           autofocus>
                </div>

                <button type="submit" 
                        class="w-full bg-blue-600 text-white py-2.5 px-4 rounded-lg hover:bg-blue-700 transition-all duration-300 font-medium">
                    <i class="fas fa-paper-plane mr-2"></i> Kirim Kode OTP
                </button>
            </form>
        </div>
    </div>
</div>
@endsection