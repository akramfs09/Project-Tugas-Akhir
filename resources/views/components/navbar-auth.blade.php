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

            {{-- Right Menu --}}
            <div class="flex items-center space-x-4">
                <span class="text-sm text-gray-600">
                    <i class="fas fa-user-circle mr-1"></i>
                    {{ auth()->user()->profile->nama_lengkap ?? auth()->user()->email }}
                </span>
                
                <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full font-medium">
                    {{ auth()->user()->role->nama_role }}
                </span>
                
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-gray-600 hover:text-red-600 transition-colors duration-200 text-sm">
                        <i class="fas fa-sign-out-alt mr-1"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>