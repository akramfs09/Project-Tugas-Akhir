@extends('layouts.public')

@section('title', 'PropertiKita - Temukan Properti Impian Anda')

@section('content')

<!-- ==========================================
HERO SECTION
========================================== -->
<section class="relative bg-gradient-to-br from-blue-600 to-indigo-700 text-white">
    <div class="absolute inset-0 bg-black opacity-30"></div>
    <div class="relative max-w-7xl mx-auto px-4 py-24 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl md:text-6xl font-bold mb-6 animate-fade-in">
            Temukan Properti Impian Anda
        </h1>
        <p class="text-xl md:text-2xl mb-10 text-blue-100 max-w-3xl mx-auto">
            Platform katalog properti terpercaya. Jelajahi ratusan rumah, apartemen, dan properti komersial.
        </p>
        
        {{-- Search Box --}}
        <div class="max-w-2xl mx-auto bg-white rounded-xl shadow-2xl p-4">
            <form action="{{ route('home') }}" method="GET" class="flex flex-col md:flex-row gap-3">
                <div class="flex-1">
                    <input type="text" 
                           name="search" 
                           placeholder="Cari properti... (contoh: Rumah, Apartemen)" 
                           value="{{ request('search') }}"
                           class="w-full px-4 py-3 rounded-lg border border-gray-300 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <button type="submit" 
                        class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 transition-all duration-200 font-semibold">
                    <i class="fas fa-search mr-2"></i> Cari
                </button>
            </form>
        </div>

        {{-- Stats --}}
        <div class="flex justify-center space-x-8 mt-12">
            <div class="text-center">
                <div class="text-3xl font-bold">{{ $totalProperties ?? 0 }}</div>
                <div class="text-blue-200 text-sm">Properti</div>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold">{{ $totalSellers ?? 0 }}</div>
                <div class="text-blue-200 text-sm">Penjual</div>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold">{{ $totalUsers ?? 0 }}</div>
                <div class="text-blue-200 text-sm">Pengguna</div>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================
FEATURES SECTION
========================================== -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-4">Mengapa Memilih PropertiKita?</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Kami menyediakan platform yang aman dan mudah untuk menemukan properti terbaik.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            {{-- Feature 1 --}}
            <div class="text-center p-6">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-shield-alt text-2xl text-blue-600"></i>
                </div>
                <h3 class="text-xl font-semibold mb-2">Properti Terverifikasi</h3>
                <p class="text-gray-600">Semua properti ditinjau oleh tim kami untuk memastikan keaslian data.</p>
            </div>

            {{-- Feature 2 --}}
            <div class="text-center p-6">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-headset text-2xl text-blue-600"></i>
                </div>
                <h3 class="text-xl font-semibold mb-2">Dukungan 24/7</h3>
                <p class="text-gray-600">Tim support kami siap membantu Anda kapan saja melalui berbagai saluran.</p>
            </div>

            {{-- Feature 3 --}}
            <div class="text-center p-6">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-star text-2xl text-blue-600"></i>
                </div>
                <h3 class="text-xl font-semibold mb-2">Rating & Review</h3>
                <p class="text-gray-600">Lihat rating dan review dari pembeli lain sebelum memutuskan.</p>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================
PROPERTIES GRID SECTION
========================================== -->
<section id="properties" class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-3xl font-bold text-gray-800">Properti Terbaru</h2>
            <a href="#" class="text-blue-600 hover:text-blue-800 font-medium text-sm">
                Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>

        {{-- Grid Properti --}}
        @if(isset($properties) && $properties->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($properties as $property)
                    <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300 group">
                        {{-- Image --}}
                        <div class="relative overflow-hidden">
                            {{-- Placeholder image --}}
                            <div class="w-full h-48 bg-gradient-to-br from-blue-100 to-blue-200 flex items-center justify-center">
                                <i class="fas fa-home text-4xl text-blue-400"></i>
                            </div>
                            
                            {{-- Badge --}}
                            <div class="absolute top-3 left-3">
                                <span class="bg-blue-600 text-white text-xs px-3 py-1 rounded-full">
                                    {{ $property->type ?? 'Rumah' }}
                                </span>
                            </div>
                            
                            {{-- Action buttons (muncul saat hover) --}}
                            <div class="absolute top-3 right-3 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                                <button onclick="alert('Silakan login untuk menyimpan favorit')" 
                                        class="w-8 h-8 bg-white rounded-full shadow flex items-center justify-center hover:bg-red-50 transition-colors">
                                    <i class="far fa-heart text-gray-400 hover:text-red-500 text-sm"></i>
                                </button>
                            </div>
                        </div>

                        {{-- Content --}}
                        <div class="p-4">
                            <h3 class="font-semibold text-gray-800 mb-2 truncate">
                                {{ $property->title ?? 'Properti Sample' }}
                            </h3>
                            
                            <div class="flex items-center text-gray-500 text-sm mb-3">
                                <i class="fas fa-map-marker-alt mr-1"></i>
                                <span class="truncate">{{ $property->location ?? 'Lokasi properti' }}</span>
                            </div>

                            <div class="flex justify-between items-center">
                                <span class="text-blue-600 font-bold">
                                    {{ $property->price_formatted ?? 'Rp 0' }}
                                </span>
                                <a href="{{ route('login') }}" 
                                   class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                                    Detail
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            @if($properties instanceof \Illuminate\Pagination\AbstractPaginator)
                <div class="mt-8">
                    {{ $properties->links() }}
                </div>
            @endif
        @else
            {{-- Empty State --}}
            <div class="text-center py-12">
                <div class="w-24 h-24 bg-gray-200 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-building text-4xl text-gray-400"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-600 mb-2">Belum Ada Properti</h3>
                <p class="text-gray-500 mb-6">Properti akan muncul di sini setelah ditambahkan oleh seller.</p>
                
                @if(!auth()->check())
                    <a href="{{ route('login') }}" 
                       class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-all">
                        Daftar Sebagai Seller
                    </a>
                @endif
            </div>
        @endif
    </div>
</section>

<!-- ==========================================
CALL TO ACTION SECTION
========================================== -->
@if(!auth()->check())
<section class="py-16 bg-gradient-to-br from-blue-600 to-indigo-700">
    <div class="max-w-4xl mx-auto px-4 text-center text-white">
        <h2 class="text-3xl font-bold mb-4">Siap Menemukan Properti Impian?</h2>
        <p class="text-xl text-blue-100 mb-8">
            Daftar sekarang dan dapatkan akses ke ribuan properti terbaik.
        </p>
        <div class="flex justify-center space-x-4">
            <a href="{{ route('login') }}" 
               class="bg-white text-blue-600 px-8 py-3 rounded-lg hover:bg-gray-100 transition-all font-semibold">
                <i class="fas fa-user-plus mr-2"></i> Daftar Gratis
            </a>
            <a href="#properties" 
               class="border-2 border-white text-white px-8 py-3 rounded-lg hover:bg-white hover:text-blue-600 transition-all font-semibold">
                <i class="fas fa-search mr-2"></i> Jelajahi Properti
            </a>
        </div>
    </div>
</section>
@endif

<!-- ==========================================
ABOUT SECTION
========================================== -->
<section id="about" class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl font-bold text-gray-800 mb-6">Tentang PropertiKita</h2>
                <p class="text-gray-600 leading-relaxed mb-4">
                    PropertiKita adalah platform katalog properti yang bertujuan mempertemukan pembeli dan penjual properti 
                    dalam satu ekosistem yang transparan dan terpercaya.
                </p>
                <p class="text-gray-600 leading-relaxed mb-6">
                    Didirikan pada tahun 2024, kami berkomitmen untuk menyediakan layanan terbaik dengan fitur-fitur 
                    inovatif yang memudahkan Anda dalam mencari properti idaman.
                </p>
                <div class="space-y-3">
                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-check-circle text-green-500 mr-3"></i>
                        <span>Properti terverifikasi oleh tim profesional</span>
                    </div>
                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-check-circle text-green-500 mr-3"></i>
                        <span>Keamanan data pengguna terjamin</span>
                    </div>
                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-check-circle text-green-500 mr-3"></i>
                        <span>Dukungan pelanggan yang responsif</span>
                    </div>
                </div>
            </div>
            <div class="flex justify-center">
                <div class="w-full max-w-md bg-gray-100 rounded-xl p-8 text-center">
                    <i class="fas fa-building text-6xl text-blue-600 mb-4"></i>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Berkembang Bersama</h3>
                    <p class="text-gray-600">Ratusan properti telah terdaftar di platform kami</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================
CONTACT SECTION
========================================== -->
<section id="contact" class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-4">Hubungi Kami</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Ada pertanyaan? Jangan ragu untuk menghubungi tim support kami.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-4xl mx-auto">
            <div class="text-center p-6 bg-white rounded-xl shadow-md">
                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-envelope text-blue-600"></i>
                </div>
                <h4 class="font-semibold mb-2">Email</h4>
                <p class="text-gray-600 text-sm">info@propertikita.com</p>
            </div>

            <div class="text-center p-6 bg-white rounded-xl shadow-md">
                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-phone text-blue-600"></i>
                </div>
                <h4 class="font-semibold mb-2">Telepon</h4>
                <p class="text-gray-600 text-sm">(021) 1234-5678</p>
            </div>

            <div class="text-center p-6 bg-white rounded-xl shadow-md">
                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-whatsapp text-blue-600"></i>
                </div>
                <h4 class="font-semibold mb-2">WhatsApp</h4>
                <p class="text-gray-600 text-sm">+62 812-3456-7890</p>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    // Smooth scroll untuk anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
</script>
@endpush