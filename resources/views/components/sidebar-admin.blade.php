<aside class="w-64 bg-gray-800 text-white min-h-screen p-4">
    <div class="mb-8 pt-4 px-4">
        <h2 class="text-lg font-semibold">Admin Panel</h2>
        <p class="text-xs text-gray-400 mt-1 capitalize">{{ str_replace('_', ' ', auth()->user()->role->nama_role) }}</p>
    </div>
    
    <nav class="space-y-1">
        {{-- Dashboard --}}
        <a href="{{ route('admin.dashboard') }}" 
           class="flex items-center px-4 py-3 text-gray-300 rounded-lg hover:bg-gray-700 hover:text-white transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-700 text-white font-medium' : '' }}">
            <i class="fas fa-tachometer-alt w-5 mr-3"></i>
            <span>Dashboard</span>
        </a>
        
        {{-- Verifikasi Seller (AKTIF) --}}
        <a href="{{ route('admin.seller-verifications.index') }}" 
           class="flex items-center px-4 py-3 text-gray-300 rounded-lg hover:bg-gray-700 hover:text-white transition-all duration-200 {{ request()->routeIs('admin.seller-verifications.*') ? 'bg-gray-700 text-white font-medium' : '' }}">
            <i class="fas fa-check-circle w-5 mr-3"></i>
            <span>Verifikasi Seller</span>
            @php $pendingCount = App\Models\SellerProfile::where('status', 'pending')->count(); @endphp
            @if($pendingCount > 0)
                <span class="ml-auto bg-yellow-500 text-white text-xs px-2 py-0.5 rounded-full">{{ $pendingCount }}</span>
            @endif
        </a>
        
        {{-- Moderasi Properti --}}
        <a href="#" 
           class="flex items-center px-4 py-3 text-gray-500 rounded-lg cursor-not-allowed">
            <i class="fas fa-building w-5 mr-3"></i>
            <span>Moderasi Properti</span>
            <span class="ml-auto text-xs bg-gray-700 px-2 py-0.5 rounded text-gray-400">Segera</span>
        </a>
        
        {{-- Kelola User --}}
        <a href="#" 
           class="flex items-center px-4 py-3 text-gray-500 rounded-lg cursor-not-allowed">
            <i class="fas fa-users w-5 mr-3"></i>
            <span>Kelola User</span>
            <span class="ml-auto text-xs bg-gray-700 px-2 py-0.5 rounded text-gray-400">Segera</span>
        </a>
        
        {{-- Laporan --}}
        <a href="#" 
           class="flex items-center px-4 py-3 text-gray-500 rounded-lg cursor-not-allowed">
            <i class="fas fa-flag w-5 mr-3"></i>
            <span>Laporan</span>
            <span class="ml-auto text-xs bg-gray-700 px-2 py-0.5 rounded text-gray-400">Segera</span>
        </a>

        {{-- Kelola Admin (HANYA SUPER ADMIN) --}}
        @if(auth()->user()->isSuperAdmin())
            <hr class="border-gray-700 my-3">
            <a href="{{ route('admin.admins.index') }}" 
               class="flex items-center px-4 py-3 text-gray-300 rounded-lg hover:bg-gray-700 hover:text-white transition-all duration-200 {{ request()->routeIs('admin.admins.*') ? 'bg-gray-700 text-white font-medium' : '' }}">
                <i class="fas fa-user-shield w-5 mr-3"></i>
                <span>Kelola Admin</span>
            </a>
        @endif
    </nav>
</aside>