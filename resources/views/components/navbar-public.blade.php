<nav class="bg-white shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center space-x-2">
                <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
                    <i class="fas fa-home text-white text-sm"></i>
                </div>
                <span class="text-xl font-bold text-gray-800">House<span class="text-blue-600">Point</span></span>
            </a>

            {{-- Desktop Menu --}}
            <div class="hidden md:flex items-center space-x-6">
                <a href="{{ route('home') }}" class="text-gray-600 hover:text-blue-600 transition-colors duration-200 text-sm">
                    Beranda
                </a>
                <a href="{{ route('home') }}#properties" class="text-gray-600 hover:text-blue-600 transition-colors duration-200 text-sm">
                    Properti
                </a>
                <a href="{{ route('home') }}#about" class="text-gray-600 hover:text-blue-600 transition-colors duration-200 text-sm">
                    Tentang
                </a>
                <a href="{{ route('home') }}#contact" class="text-gray-600 hover:text-blue-600 transition-colors duration-200 text-sm">
                    Kontak
                </a>
            </div>

            {{-- Auth Buttons --}}
            <div class="flex items-center space-x-3">
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" 
                           class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-all duration-200 text-sm font-medium">
                            <i class="fas fa-cog mr-1"></i> Dashboard Admin
                        </a>
                    @else
                        <a href="{{ route('customer.dashboard') }}" 
                           class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-all duration-200 text-sm font-medium">
                            <i class="fas fa-user mr-1"></i> Dashboard
                        </a>
                    @endif
                    
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-gray-600 hover:text-red-600 transition-colors duration-200 text-sm">
                            <i class="fas fa-sign-out-alt mr-1"></i> Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" 
                       class="text-gray-600 hover:text-blue-600 transition-colors duration-200 text-sm font-medium">
                        Login
                    </a>
                    <a href="{{ route('login') }}" 
                       class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-all duration-200 text-sm font-medium">
                        Daftar
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>