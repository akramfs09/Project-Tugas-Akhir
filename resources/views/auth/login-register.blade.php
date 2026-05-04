@extends('layouts.public')

@section('title', 'HousePoint - Login & Register')

@section('content')
<div class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <!-- Logo/Brand -->
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-block">
                <h1 class="text-3xl font-bold text-gray-800 hover:text-blue-600 transition-colors">HousePoint</h1>
            </a>
            <p class="text-gray-600 mt-2">Platform Katalog Properti Terpercaya</p>
        </div>

        <!-- Tombol Kembali ke Beranda -->
        <div class="mb-4 text-center">
            <a href="{{ route('home') }}" 
               class="inline-flex items-center text-gray-600 hover:text-blue-600 transition-colors duration-200 bg-white px-5 py-2.5 rounded-xl shadow-sm hover:shadow-md text-sm font-medium">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Kembali ke Beranda
            </a>
        </div>

        <!-- Card Container -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <!-- Tab Headers -->
            <div class="flex border-b border-gray-200">
                <button id="loginTab" 
                        class="flex-1 py-4 px-6 text-center font-medium transition-all duration-300 text-blue-600 border-b-2 border-blue-600">
                    Login
                </button>
                <button id="registerTab" 
                        class="flex-1 py-4 px-6 text-center font-medium transition-all duration-300 text-gray-500 hover:text-gray-700">
                    Register
                </button>
            </div>

            <!-- Alert Messages -->
            @if(session('success'))
                <div class="mx-6 mt-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mx-6 mt-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded-lg text-sm">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mx-6 mt-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded-lg text-sm">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Login Form -->
            <div id="loginForm" class="p-6">
                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf
                    
                    <div>
                        <label for="login_email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input type="email" 
                               name="email" 
                               id="login_email" 
                               value="{{ old('email') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                               placeholder="nama@email.com"
                               required>
                    </div>

                    <div>
                        <label for="login_password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                        <div class="relative">
                            <input type="password" 
                                   name="password" 
                                   id="login_password"
                                   class="w-full px-4 py-2 pr-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                   placeholder="••••••••"
                                   required>
                            <button type="button" 
                                    class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-600"
                                    onclick="togglePassword('login_password', this)">
                                <i class="fas fa-eye text-sm"></i>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <label class="flex items-center">
                            <input type="checkbox" name="remember" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <span class="ml-2 text-sm text-gray-600">Ingat saya</span>
                        </label>
                        
                        <a href="{{ route('password.request') }}" class="text-sm text-blue-600 hover:text-blue-800">Lupa password?</a>
                    </div>

                    <button type="submit" 
                            class="w-full bg-blue-600 text-white py-2.5 px-4 rounded-lg hover:bg-blue-700 transition-all duration-300 font-medium">
                        Masuk
                    </button>
                </form>
            </div>

            <!-- Register Form -->
            <div id="registerForm" class="p-6 hidden">
                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf
                    
                    <div>
                        <label for="nama_lengkap" class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                        <input type="text" 
                               name="nama_lengkap" 
                               id="nama_lengkap"
                               value="{{ old('nama_lengkap') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                               placeholder="Nama lengkap Anda"
                               required>
                    </div>

                    <div>
                        <label for="register_email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input type="email" 
                               name="email" 
                               id="register_email"
                               value="{{ old('email') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                               placeholder="nama@email.com"
                               required>
                    </div>

                    <div>
                        <label for="no_hp" class="block text-sm font-medium text-gray-700 mb-2">Nomor HP (Opsional)</label>
                        <input type="tel" 
                               name="no_hp" 
                               id="no_hp"
                               value="{{ old('no_hp') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                               placeholder="081234567890">
                    </div>

                    <div>
                        <label for="register_password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                        <div class="relative">
                            <input type="password" 
                                    name="password" 
                                    id="register_password"
                                    class="w-full px-4 py-2 pr-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                    placeholder="Minimal 8 karakter"
                                    required>
                            <button type="button" 
                                    class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-600"
                                    onclick="togglePassword('register_password', this)">
                                <i class="fas fa-eye text-sm"></i>
                            </button>
                        </div>
                        <p class="mt-1 text-xs text-gray-400">
                            <i class="fas fa-info-circle mr-1"></i> 
                            Minimal 8 karakter. Sebaiknya gunakan kombinasi huruf besar, kecil, angka, dan simbol.
                        </p>
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password</label>
                        <div class="relative">
                            <input type="password" 
                                    name="password_confirmation" 
                                    id="password_confirmation"
                                    class="w-full px-4 py-2 pr-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                    placeholder="Ulangi password"
                                    required>
                            <button type="button" 
                                    class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-600"
                                    onclick="togglePassword('password_confirmation', this)">
                                <i class="fas fa-eye text-sm"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" 
                            class="w-full bg-blue-600 text-white py-2.5 px-4 rounded-lg hover:bg-blue-700 transition-all duration-300 font-medium">
                        Daftar Sekarang
                    </button>
                </form>
            </div>

            <!-- Footer -->
            <div class="bg-gray-50 px-6 py-4 text-center text-sm text-gray-600">
                Dengan mendaftar, Anda menyetujui 
                <a href="#" class="text-blue-600 hover:text-blue-800">Syarat & Ketentuan</a> 
                dan 
                <a href="#" class="text-blue-600 hover:text-blue-800">Kebijakan Privasi</a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // ==========================================
    // TOGGLE PASSWORD
    // ==========================================
    function togglePassword(inputId, button) {
        const input = document.getElementById(inputId);
        const icon = button.querySelector('i');
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    // ==========================================
    // TAB SWITCHING
    // ==========================================
    document.addEventListener('DOMContentLoaded', function() {
        const loginTab = document.getElementById('loginTab');
        const registerTab = document.getElementById('registerTab');
        const loginForm = document.getElementById('loginForm');
        const registerForm = document.getElementById('registerForm');

        // Switch to Login
        loginTab.addEventListener('click', function() {
            loginForm.classList.remove('hidden');
            registerForm.classList.add('hidden');
            
            loginTab.classList.add('text-blue-600', 'border-b-2', 'border-blue-600');
            loginTab.classList.remove('text-gray-500');
            
            registerTab.classList.remove('text-blue-600', 'border-b-2', 'border-blue-600');
            registerTab.classList.add('text-gray-500');
        });

        // Switch to Register
        registerTab.addEventListener('click', function() {
            registerForm.classList.remove('hidden');
            loginForm.classList.add('hidden');
            
            registerTab.classList.add('text-blue-600', 'border-b-2', 'border-blue-600');
            registerTab.classList.remove('text-gray-500');
            
            loginTab.classList.remove('text-blue-600', 'border-b-2', 'border-blue-600');
            loginTab.classList.add('text-gray-500');
        });

        // Check if there are validation errors and switch to register tab if needed
        @if($errors->has('nama_lengkap') || $errors->has('password_confirmation'))
            registerTab.click();
        @endif
    });
</script>
@endpush