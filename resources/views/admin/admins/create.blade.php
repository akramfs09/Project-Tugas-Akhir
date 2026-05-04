@extends('layouts.admin')

@section('title', 'Tambah Admin - HousePoint')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-8">
        <a href="{{ route('admin.admins.index') }}" 
           class="text-gray-600 hover:text-blue-600 text-sm mb-2 inline-block transition-colors">
            <i class="fas fa-arrow-left mr-1"></i> Kembali ke Daftar Admin
        </a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">➕ Tambah Admin Baru</h1>
        <p class="text-gray-500 mt-1">Buat akun admin untuk mengelola platform</p>
    </div>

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

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <form method="POST" action="{{ route('admin.admins.store') }}" class="space-y-5">
            @csrf
            
            <div>
                <label for="nama_lengkap" class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                <input type="text" 
                       name="nama_lengkap" 
                       id="nama_lengkap"
                       value="{{ old('nama_lengkap') }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                       placeholder="Masukkan nama lengkap"
                       required>
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                <input type="email" 
                       name="email" 
                       id="email"
                       value="{{ old('email') }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                       placeholder="admin@housepoint.com"
                       required>
            </div>

            <div>
                <label for="divisi" class="block text-sm font-medium text-gray-700 mb-2">Divisi</label>
                <input type="text" 
                       name="divisi" 
                       id="divisi"
                       value="{{ old('divisi') }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                       placeholder="IT, Marketing, Finance, dll"
                       required>
            </div>

            <div>
                <label for="jabatan" class="block text-sm font-medium text-gray-700 mb-2">Jabatan (Opsional)</label>
                <input type="text" 
                       name="jabatan" 
                       id="jabatan"
                       value="{{ old('jabatan') }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                       placeholder="Manager, Staff, dll">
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

            <hr class="border-gray-200">

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                <div class="relative">
                    <input type="password" 
                           name="password" 
                           id="password"
                           class="w-full px-4 py-2 pr-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                           placeholder="Minimal 8 karakter"
                           required>
                    <button type="button" 
                            class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-600 transition-colors"
                            onclick="togglePassword('password', this)">
                        <i class="fas fa-eye text-sm"></i>
                    </button>
                </div>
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
                            class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-600 transition-colors"
                            onclick="togglePassword('password_confirmation', this)">
                        <i class="fas fa-eye text-sm"></i>
                    </button>
                </div>
            </div>

            <button type="submit" 
                    class="w-full bg-blue-600 text-white py-2.5 px-4 rounded-lg hover:bg-blue-700 transition-all font-medium">
                <i class="fas fa-save mr-2"></i> Simpan Admin
            </button>
        </form>
    </div>
</div>

@push('scripts')
<script>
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
</script>
@endpush
@endsection