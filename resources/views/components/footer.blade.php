<footer class="bg-gray-800 text-white py-12 mt-auto">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            {{-- About --}}
            <div>
                <h3 class="text-xl font-bold mb-4">
                    <i class="fas fa-home mr-2"></i>HousePoint
                </h3>
                <p class="text-gray-300 text-sm leading-relaxed">
                    Platform katalog properti terpercaya yang menghubungkan pembeli dengan penjual.
                </p>
            </div>

            {{-- Quick Links --}}
            <div>
                <h4 class="text-lg font-semibold mb-4">Menu Cepat</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('home') }}" class="text-gray-300 hover:text-white transition-colors">Beranda</a></li>
                    <li><a href="{{ route('home') }}#properties" class="text-gray-300 hover:text-white transition-colors">Properti</a></li>
                    <li><a href="{{ route('home') }}#about" class="text-gray-300 hover:text-white transition-colors">Tentang</a></li>
                    <li><a href="{{ route('home') }}#contact" class="text-gray-300 hover:text-white transition-colors">Kontak</a></li>
                </ul>
            </div>

            {{-- Contact --}}
            <div>
                <h4 class="text-lg font-semibold mb-4">Kontak Kami</h4>
                <ul class="space-y-2 text-sm text-gray-300">
                    <li><i class="fas fa-envelope mr-2"></i> info@housepoint.com</li>
                    <li><i class="fas fa-phone mr-2"></i> (021) 1234-5678</li>
                    <li><i class="fas fa-map-marker-alt mr-2"></i> Jakarta, Indonesia</li>
                </ul>
            </div>
        </div>

        <div class="border-t border-gray-700 mt-8 pt-8 text-center text-sm text-gray-400">
            <p>&copy; {{ date('Y') }} HousePoint. All rights reserved.</p>
        </div>
    </div>
</footer>