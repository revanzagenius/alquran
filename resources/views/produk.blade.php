<x-app-layout>
    <!-- Flash Messages -->
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        </div>
    @endif

    <!-- Header Section -->
    <section class="bg-white py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-3xl md:text-4xl font-bold text-green-800 mb-3">
                    Katalog Produk Al-Quran
                </h1>
                <p class="text-base text-gray-600 max-w-2xl mx-auto">
                    Temukan Al-Quran berkualitas premium sesuai kebutuhan spiritual Anda
                </p>
            </div>
        </div>
    </section>

    <!-- Search and Filter Section -->
    <section class="bg-gray-50 py-4 border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row gap-3 items-center">
                <!-- Search Input -->
                <div class="flex-1 relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <input type="text" placeholder="Cari produk..." class="w-full pl-9 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent text-sm">
                </div>

                <!-- Category Dropdown -->
                <div class="relative">
                    <select class="appearance-none bg-white border border-gray-300 rounded-lg px-3 py-2 pr-6 focus:ring-2 focus:ring-green-500 focus:border-transparent text-sm">
                        <option>Semua Kategori</option>
                        <option>Al-Quran Standar</option>
                        <option>Al-Quran Custom</option>
                        <option>Al-Quran Premium</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center pr-2 pointer-events-none">
                        <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>
                </div>

                <!-- Sort Dropdown -->
                <div class="relative">
                    <select class="appearance-none bg-white border border-gray-300 rounded-lg px-3 py-2 pr-6 focus:ring-2 focus:ring-green-500 focus:border-transparent text-sm">
                        <option>Nama A-Z</option>
                        <option>Harga Terendah</option>
                        <option>Harga Tertinggi</option>
                        <option>Rating Tertinggi</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center pr-2 pointer-events-none">
                        <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>
                </div>

                <!-- Filter Button -->
                {{-- <button class="bg-white border border-gray-300 rounded-lg px-4 py-3 flex items-center gap-2 hover:bg-gray-50 transition-colors">
                    <svg class="h-5 w-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                    </svg>
                    <span class="text-gray-700">Filter Lainnya</span>
                </button> --}}
            </div>
        </div>
    </section>

    <!-- Product Listings Section -->
    <section class="py-8 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($products as $product)
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
                        <!-- Product Image Gallery -->
                        <div class="relative group">
                            <div class="product-gallery" data-product-id="{{ $product->id }}">
                                @if($product->images->count() > 0)
                                    @foreach($product->images as $index => $image)
                                        <img src="{{ asset('images/products/'.$image->image) }}"
                                             alt="{{ $product->name }}"
                                             class="w-full h-64 object-cover {{ $index === 0 ? 'active' : 'hidden' }}"
                                             data-index="{{ $index }}">
                                    @endforeach
                                @else
                                    <img src="{{ asset('images/products/'.$product->image) }}"
                                         alt="{{ $product->name }}"
                                         class="w-full h-64 object-cover">
                                @endif

                                <!-- Navigation Arrows -->
                                @if($product->images->count() > 1)
                                    <button class="absolute left-2 top-1/2 transform -translate-y-1/2 bg-black bg-opacity-50 text-white p-2 rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-200 prev-btn" onclick="changeImage({{ $product->id }}, -1)">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                        </svg>
                                    </button>
                                    <button class="absolute right-2 top-1/2 transform -translate-y-1/2 bg-black bg-opacity-50 text-white p-2 rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-200 next-btn" onclick="changeImage({{ $product->id }}, 1)">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                        </svg>
                                    </button>

                                    <!-- Image Indicators -->
                                    <div class="absolute bottom-2 left-1/2 transform -translate-x-1/2 flex space-x-1">
                                        @foreach($product->images as $index => $image)
                                            <button class="w-2 h-2 rounded-full bg-white bg-opacity-50 {{ $index === 0 ? 'bg-opacity-100' : '' }} indicator" onclick="goToImage({{ $product->id }}, {{ $index }})"></button>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                        <!-- Product Info -->
                        <div class="p-4">
                            <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $product->name }}</h3>
                            <p class="text-gray-600 mb-3 text-sm">{{ $product->description }}</p>
                            <div class="mb-3">
                                <span class="text-xl font-bold text-green-800">{{ $product->formatted_price }}</span>
                            </div>
                            <div class="flex gap-2">
                                <a href="#" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 py-2 px-3 rounded-lg font-medium transition-colors text-sm text-center">Lihat Detail</a>
                                @if($product->stock > 0)
                                    <form action="{{ route('cart.store') }}" method="POST" class="flex-1">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <button type="submit" class="w-full bg-green-800 hover:bg-green-700 text-white py-2 px-3 rounded-lg font-medium transition-colors flex items-center justify-center gap-1 text-sm">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13l2.5 5m6-5v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6m8 0V9a2 2 0 00-2-2H9a2 2 0 00-2 2v4.01"></path>
                                            </svg>
                                            Tambah ke Keranjang
                                        </button>
                                    </form>
                                @else
                                    <button class="flex-1 bg-gray-300 text-gray-500 py-2 px-3 rounded-lg font-medium cursor-not-allowed flex items-center justify-center gap-1 text-sm" disabled>
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13l2.5 5m6-5v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6m8 0V9a2 2 0 00-2-2H9a2 2 0 00-2 2v4.01"></path>
                                        </svg>
                                        Stok Habis
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center text-gray-500 py-12">Belum ada produk tersedia.</div>
                @endforelse
            </div>
        </div>
    </section>

    <script>
        // Image Gallery Functions
        function changeImage(productId, direction) {
            const gallery = document.querySelector(`[data-product-id="${productId}"]`);
            const images = gallery.querySelectorAll('img[data-index]');
            const indicators = gallery.querySelectorAll('.indicator');

            if (images.length === 0) return;

            let currentIndex = 0;
            for (let i = 0; i < images.length; i++) {
                if (images[i].classList.contains('active')) {
                    currentIndex = i;
                    break;
                }
            }

            let newIndex = currentIndex + direction;
            if (newIndex < 0) newIndex = images.length - 1;
            if (newIndex >= images.length) newIndex = 0;

            // Hide current image
            images[currentIndex].classList.remove('active');
            images[currentIndex].classList.add('hidden');
            indicators[currentIndex].classList.remove('bg-opacity-100');
            indicators[currentIndex].classList.add('bg-opacity-50');

            // Show new image
            images[newIndex].classList.remove('hidden');
            images[newIndex].classList.add('active');
            indicators[newIndex].classList.remove('bg-opacity-50');
            indicators[newIndex].classList.add('bg-opacity-100');
        }

        function goToImage(productId, index) {
            const gallery = document.querySelector(`[data-product-id="${productId}"]`);
            const images = gallery.querySelectorAll('img[data-index]');
            const indicators = gallery.querySelectorAll('.indicator');

            if (images.length === 0) return;

            // Hide all images
            images.forEach(img => {
                img.classList.remove('active');
                img.classList.add('hidden');
            });

            // Reset all indicators
            indicators.forEach(indicator => {
                indicator.classList.remove('bg-opacity-100');
                indicator.classList.add('bg-opacity-50');
            });

            // Show selected image
            images[index].classList.remove('hidden');
            images[index].classList.add('active');
            indicators[index].classList.remove('bg-opacity-50');
            indicators[index].classList.add('bg-opacity-100');
        }
    </script>
</x-app-layout>
