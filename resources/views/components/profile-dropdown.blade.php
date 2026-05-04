<div class="relative" x-data="{ open: false }">
    <button @click="open = !open" 
            class="flex items-center space-x-2 text-gray-700 hover:text-blue-600 transition-colors">
        <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center">
            <span class="text-white text-sm font-semibold">
                {{ strtoupper(substr(auth()->user()->profile->nama_lengkap ?? auth()->user()->email, 0, 1)) }}
            </span>
        </div>
        <span class="text-sm font-medium hidden md:block">
            {{ auth()->user()->profile->nama_lengkap ?? auth()->user()->email }}
        </span>
        <i class="fas fa-chevron-down text-xs"></i>
    </button>

    <div x-show="open" @click.away="open = false" 
         class="absolute right-0 mt-2 w-72 bg-white rounded-xl shadow-xl border p-2 z-50"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 transform scale-95"
         x-transition:enter-end="opacity-100 transform scale-100">
        
        <div class="px-3 py-3 border-b mb-2">
            <p class="font-semibold text-sm text-gray-800">{{ auth()->user()->profile->nama_lengkap ?? 'User' }}</p>
            <p class="text-xs text-gray-500">{{ auth()->user()->email }}</p>
            <span class="text-xs bg-blue-100 text-blue-600 px-2 py-0.5 rounded-full mt-1 inline-block capitalize">
                {{ str_replace('_', ' ', auth()->user()->role->nama_role) }}
            </span>
        </div>

        <a href="#" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">
            <i class="fas fa-user-circle w-4 mr-2"></i> Edit Profil
        </a>
        <a href="#" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">
            <i class="fas fa-lock w-4 mr-2"></i> Ganti Password
        </a>

        <hr class="my-2">

        @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-blue-50 text-blue-600' : '' }}">
                <i class="fas fa-tachometer-alt w-4 mr-2"></i> Dashboard
            </a>
            <a href="{{ route('admin.seller-verifications.index') }}" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg {{ request()->routeIs('admin.seller-verifications.*') ? 'bg-blue-50 text-blue-600' : '' }}">
                <i class="fas fa-check-circle w-4 mr-2"></i> Verifikasi Seller
                @php $pendingCount = App\Models\SellerProfile::where('status', 'pending')->count(); @endphp
                @if($pendingCount > 0)
                    <span class="ml-auto bg-yellow-100 text-yellow-800 px-1.5 py-0.5 rounded text-xs">{{ $pendingCount }}</span>
                @endif
            </a>
            <a href="#" class="block px-3 py-2 text-sm text-gray-400 rounded-lg cursor-not-allowed">
                <i class="fas fa-building w-4 mr-2"></i> Moderasi Properti
                <span class="ml-auto text-xs bg-gray-100 px-1.5 py-0.5 rounded">Soon</span>
            </a>
            <a href="#" class="block px-3 py-2 text-sm text-gray-400 rounded-lg cursor-not-allowed">
                <i class="fas fa-users w-4 mr-2"></i> Kelola User
                <span class="ml-auto text-xs bg-gray-100 px-1.5 py-0.5 rounded">Soon</span>
            </a>
            <a href="#" class="block px-3 py-2 text-sm text-gray-400 rounded-lg cursor-not-allowed">
                <i class="fas fa-flag w-4 mr-2"></i> Laporan
                <span class="ml-auto text-xs bg-gray-100 px-1.5 py-0.5 rounded">Soon</span>
            </a>
            {{-- Kelola Admin (HANYA SUPER ADMIN, SEKARANG AKTIF) --}}
            @if(auth()->user()->isSuperAdmin())
                <a href="{{ route('admin.admins.index') }}" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg {{ request()->routeIs('admin.admins.*') ? 'bg-blue-50 text-blue-600' : '' }}">
                    <i class="fas fa-user-shield w-4 mr-2"></i> Kelola Admin
                </a>
            @endif
        @endif

        @if(auth()->user()->hasRole('customer'))
            <a href="{{ route('customer.dashboard') }}" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">
                <i class="fas fa-home w-4 mr-2"></i> Dashboard
            </a>
        @endif

        <hr class="my-2">

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full text-left px-3 py-2 text-sm text-red-600 hover:bg-red-50 rounded-lg">
                <i class="fas fa-sign-out-alt w-4 mr-2"></i> Logout
            </button>
        </form>
    </div>
</div>