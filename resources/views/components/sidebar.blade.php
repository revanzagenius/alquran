<!-- Sidebar -->
<div id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-white shadow-lg transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out">
    <!-- Header -->
    <div class="flex items-center px-6 py-4 border-b border-gray-200">
        <div class="flex items-center">
            <svg class="h-8 w-8 text-green-800 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
            </svg>
            <span class="text-xl font-bold text-green-800">Admin Panel</span>
        </div>
    </div>

    <!-- Navigation Items -->
    <nav class="mt-6 px-4">
        <!-- Main Navigation Section -->
        <div class="space-y-2">
            <!-- Dashboard -->
            <a href="/admin/dashboard" class="flex items-center px-3 py-3 rounded-lg font-medium transition-colors {{ request()->is('admin/dashboard') ? 'text-white bg-green-800' : 'text-gray-700 hover:bg-gray-100' }}">
                <svg class="h-5 w-5 mr-3 {{ request()->is('admin/dashboard') ? 'text-white' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                Dashboard
            </a>

            <!-- Produk -->
            <a href="{{ route('admin.products.index') }}" class="flex items-center px-3 py-3 rounded-lg font-medium transition-colors {{ request()->is('admin/products*') ? 'text-white bg-green-800' : 'text-gray-700 hover:bg-gray-100' }}">
                <svg class="h-5 w-5 mr-3 {{ request()->is('admin/products*') ? 'text-white' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
                Produk
            </a>

            <!-- Kategori -->
            <a href="{{ route('admin.categories.index') }}" class="flex items-center px-3 py-3 rounded-lg font-medium transition-colors {{ request()->is('admin/categories*') ? 'text-white bg-green-800' : 'text-gray-700 hover:bg-gray-100' }}">
                <svg class="h-5 w-5 mr-3 {{ request()->is('admin/categories*') ? 'text-white' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                </svg>
                Kategori
            </a>

            <!-- Pesanan -->
            <a href="/admin/pesanan" class="flex items-center px-3 py-3 rounded-lg font-medium transition-colors {{ request()->is('admin/pesanan*') ? 'text-white bg-green-800' : 'text-gray-700 hover:bg-gray-100' }}">
                <svg class="h-5 w-5 mr-3 {{ request()->is('admin/pesanan*') ? 'text-white' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13l2.5 5m6-5v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6m8 0V9a2 2 0 00-2-2H9a2 2 0 00-2 2v4.01"></path>
                </svg>
                Pesanan
            </a>

            <!-- Pengguna -->
            <a href="/admin/pengguna" class="flex items-center px-3 py-3 rounded-lg font-medium transition-colors {{ request()->is('admin/pengguna*') ? 'text-white bg-green-800' : 'text-gray-700 hover:bg-gray-100' }}">
                <svg class="h-5 w-5 mr-3 {{ request()->is('admin/pengguna*') ? 'text-white' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                </svg>
                Pengguna
            </a>

            <!-- Laporan -->
            <a href="/admin/laporan" class="flex items-center px-3 py-3 rounded-lg font-medium transition-colors {{ request()->is('admin/laporan*') ? 'text-white bg-green-800' : 'text-gray-700 hover:bg-gray-100' }}">
                <svg class="h-5 w-5 mr-3 {{ request()->is('admin/laporan*') ? 'text-white' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
                Laporan
            </a>

            <!-- Pengaturan -->
            <a href="/admin/pengaturan" class="flex items-center px-3 py-3 rounded-lg font-medium transition-colors {{ request()->is('admin/pengaturan*') ? 'text-white bg-green-800' : 'text-gray-700 hover:bg-gray-100' }}">
                <svg class="h-5 w-5 mr-3 {{ request()->is('admin/pengaturan*') ? 'text-white' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                Pengaturan
            </a>
        </div>

        <!-- Separator -->
        <div class="border-t border-gray-200 my-6"></div>

        <!-- Utility Links Section -->
        <div class="space-y-2">
            <!-- Kembali ke Toko -->
            <a href="/" class="flex items-center px-3 py-3 text-gray-700 hover:bg-gray-100 rounded-lg font-medium transition-colors">
                <svg class="h-5 w-5 mr-3 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                Kembali ke Toko
            </a>

            <!-- Logout -->
            <form action="{{ route('logout') }}" method="POST" class="w-full">
                @csrf
                <button type="submit" class="flex items-center w-full px-3 py-3 text-gray-700 hover:bg-gray-100 rounded-lg font-medium transition-colors">
                    <svg class="h-5 w-5 mr-3 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    Logout
                </button>
            </form>
        </div>
    </nav>
</div>

<!-- Mobile Overlay -->
<div id="sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden hidden" onclick="toggleSidebar()"></div>

<!-- Hamburger Button -->
<button id="hamburger-button" class="fixed top-4 left-4 z-50 lg:hidden bg-white p-2 rounded-lg shadow-lg" onclick="toggleSidebar()">
    <svg class="h-6 w-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
    </svg>
</button>

<!-- Close Button (Mobile) -->
<button id="close-button" class="fixed top-4 right-4 z-50 lg:hidden bg-white p-2 rounded-lg shadow-lg hidden" onclick="toggleSidebar()">
    <svg class="h-6 w-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
    </svg>
</button>

<script>
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    const hamburgerButton = document.getElementById('hamburger-button');
    const closeButton = document.getElementById('close-button');

    if (sidebar.classList.contains('-translate-x-full')) {
        // Open sidebar
        sidebar.classList.remove('-translate-x-full');
        overlay.classList.remove('hidden');
        hamburgerButton.classList.add('hidden');
        closeButton.classList.remove('hidden');
    } else {
        // Close sidebar
        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('hidden');
        hamburgerButton.classList.remove('hidden');
        closeButton.classList.add('hidden');
    }
}

// Close sidebar when clicking on a link (mobile)
document.addEventListener('DOMContentLoaded', function() {
    const sidebarLinks = document.querySelectorAll('#sidebar a');
    const isMobile = window.innerWidth < 1024; // lg breakpoint

    if (isMobile) {
        sidebarLinks.forEach(link => {
            link.addEventListener('click', function() {
                toggleSidebar();
            });
        });
    }
});

// Close sidebar on window resize if switching to desktop
window.addEventListener('resize', function() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    const hamburgerButton = document.getElementById('hamburger-button');
    const closeButton = document.getElementById('close-button');

    if (window.innerWidth >= 1024) {
        // Desktop view - always show sidebar
        sidebar.classList.remove('-translate-x-full');
        overlay.classList.add('hidden');
        hamburgerButton.classList.add('hidden');
        closeButton.classList.add('hidden');
    } else {
        // Mobile view - hide sidebar by default
        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('hidden');
        hamburgerButton.classList.remove('hidden');
        closeButton.classList.add('hidden');
    }
});
</script>
