<nav class="bg-white shadow-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo dan Nama Website -->
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="flex items-center">
                        <svg class="h-8 w-8 text-green-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                        <span class="ml-2 text-xl font-bold text-green-800">Al-Quran Store</span>
                    </div>
                </div>
            </div>

            <!-- Menu Desktop -->
            <div class="hidden md:block">
                <div class="ml-10 flex items-baseline space-x-8">
                    <a href="/" class="{{ request()->is('/') ? 'text-green-800 border-b-2 border-green-800' : 'text-gray-600 hover:text-green-800' }} px-3 py-2 text-sm font-medium">Beranda</a>
                    <a href="/produk" class="{{ request()->is('produk*') ? 'text-green-800 border-b-2 border-green-800' : 'text-gray-600 hover:text-green-800' }} px-3 py-2 text-sm font-medium">Produk</a>
                    <a href="{{ route('kustomisasi') }}" class="{{ request()->is('kustomisasi*') ? 'text-green-800 border-b-2 border-green-800' : 'text-gray-600 hover:text-green-800' }} px-3 py-2 text-sm font-medium">Kustomisasi</a>
                    <a href="#" class="{{ request()->is('kontak*') ? 'text-green-800 border-b-2 border-green-800' : 'text-gray-600 hover:text-green-800' }} px-3 py-2 text-sm font-medium">Kontak</a>
                    <a href="/order" class="{{ request()->is('order*') ? 'text-green-800 border-l-4 border-green-800' : 'text-gray-600 hover:text-green-800' }} block px-3 py-2 text-base font-medium">Riwayat Pesanan</a>
                </div>
            </div>

            <!-- Ikon Keranjang dan Login Desktop -->
            <div class="hidden md:flex items-center space-x-4">
                <a href="/keranjang" class="relative hover:text-green-800 transition-colors">
                    <svg class="h-6 w-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13l2.5 5m6-5v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6m8 0V9a2 2 0 00-2-2H9a2 2 0 00-2 2v4.01"></path>
                    </svg>
                    <span class="absolute -top-2 -right-2 bg-green-600 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">2</span>
                </a>

                @auth
                    <!-- User sudah login -->
                    <div class="flex items-center space-x-4">
                        @if(Auth::user()->isAdmin())
                            <!-- Admin menu -->
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center hover:text-green-800 transition-colors">
                                <svg class="h-5 w-5 text-gray-600 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                                <span class="text-gray-600 text-sm font-medium">Admin</span>
                            </a>
                        @endif
                        <a href="/profile" class="flex items-center hover:text-green-800 transition-colors">
                            <svg class="h-6 w-6 text-gray-600 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            <span class="text-gray-600 text-sm font-medium">{{ Auth::user()->name }}</span>
                        </a>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="flex items-center hover:text-green-800 transition-colors">
                                <svg class="h-5 w-5 text-gray-600 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                </svg>
                                <span class="text-gray-600 text-sm font-medium">Logout</span>
                            </button>
                        </form>
                    </div>
                @else
                    <!-- User belum login -->
                    <a href="{{ route('login') }}" class="flex items-center hover:text-green-800 transition-colors">
                        <svg class="h-5 w-5 text-gray-600 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                        </svg>
                        <span class="text-gray-600 text-sm font-medium">Masuk</span>
                    </a>
                @endauth
            </div>

            <!-- Tombol Hamburger untuk Mobile -->
            <div class="md:hidden">
                <button id="mobile-menu-button" class="text-gray-600 hover:text-green-800 focus:outline-none focus:text-green-800">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Menu Mobile -->
    <div id="mobile-menu" class="hidden md:hidden">
        <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3 bg-white border-t">
            <a href="/" class="{{ request()->is('/') ? 'text-green-800 border-l-4 border-green-800' : 'text-gray-600 hover:text-green-800' }} block px-3 py-2 text-base font-medium">Beranda</a>
            <a href="/produk" class="{{ request()->is('produk*') ? 'text-green-800 border-l-4 border-green-800' : 'text-gray-600 hover:text-green-800' }} block px-3 py-2 text-base font-medium">Produk</a>
                                <a href="{{ route('kustomisasi') }}" class="{{ request()->is('kustomisasi*') ? 'text-green-800 border-l-4 border-green-800' : 'text-gray-600 hover:text-green-800' }} block px-3 py-2 text-base font-medium">Kustomisasi</a>
            <a href="#" class="{{ request()->is('kontak*') ? 'text-green-800 border-l-4 border-green-800' : 'text-gray-600 hover:text-green-800' }} block px-3 py-2 text-base font-medium">Kontak</a>
            <a href="/order" class="{{ request()->is('order*') ? 'text-green-800 border-l-4 border-green-800' : 'text-gray-600 hover:text-green-800' }} block px-3 py-2 text-base font-medium">Riwayat Pesanan</a>

            <!-- Ikon Mobile -->
            <div class="flex items-center justify-between px-3 py-2 border-t mt-4">
                <div class="flex items-center space-x-4">
                    <a href="/keranjang" class="relative hover:text-green-800 transition-colors">
                        <svg class="h-6 w-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13l2.5 5m6-5v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6m8 0V9a2 2 0 00-2-2H9a2 2 0 00-2 2v4.01"></path>
                        </svg>
                        <span class="absolute -top-2 -right-2 bg-green-600 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">2</span>
                    </a>

                    @auth
                        <!-- User sudah login -->
                        @if(Auth::user()->isAdmin())
                            <!-- Admin menu -->
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center hover:text-green-800 transition-colors">
                                <svg class="h-5 w-5 text-gray-600 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                                <span class="text-gray-600 text-sm font-medium">Admin</span>
                            </a>
                        @endif
                        <a href="/profile" class="flex items-center hover:text-green-800 transition-colors">
                            <svg class="h-6 w-6 text-gray-600 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            <span class="text-gray-600 text-sm font-medium">{{ Auth::user()->name }}</span>
                        </a>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="flex items-center hover:text-green-800 transition-colors">
                                <svg class="h-5 w-5 text-gray-600 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                </svg>
                                <span class="text-gray-600 text-sm font-medium">Logout</span>
                            </button>
                        </form>
                    @else
                        <!-- User belum login -->
                        <a href="{{ route('login') }}" class="flex items-center hover:text-green-800 transition-colors">
                            <svg class="h-5 w-5 text-gray-600 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                            </svg>
                            <span class="text-gray-600 text-sm font-medium">Masuk</span>
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</nav>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');

    mobileMenuButton.addEventListener('click', function() {
        mobileMenu.classList.toggle('hidden');
    });
});
</script>
