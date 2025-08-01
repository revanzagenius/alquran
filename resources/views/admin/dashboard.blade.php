<x-admin-layout>
    <!-- Main Content -->
    <div class="lg:ml-64 bg-gray-50 min-h-screen">
        <!-- Header Section -->
        <div class="bg-white shadow-sm border-b">
            <div class="px-6 py-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Dashboard Admin</h1>
                <p class="text-gray-600">Selamat datang di panel admin Al-Quran Store</p>
            </div>
        </div>

        <!-- Alerts Section -->
        <div class="px-6 py-6 space-y-4">
            <!-- Low Stock Alert -->
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <svg class="h-6 w-6 text-yellow-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                        </svg>
                        <span class="text-yellow-800 font-medium">5 produk dengan stok menipis</span>
                    </div>
                    <button class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                        Lihat Detail
                    </button>
                </div>
            </div>

            <!-- Pending Orders Alert -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <svg class="h-6 w-6 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span class="text-blue-800 font-medium">23 pesanan menunggu konfirmasi</span>
                    </div>
                    <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                        Proses Sekarang
                    </button>
                </div>
            </div>

            <!-- Sales Target Alert -->
            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <svg class="h-6 w-6 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span class="text-green-800 font-medium">Target penjualan bulan ini tercapai</span>
                    </div>
                    <button class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                        Lihat Laporan
                    </button>
                </div>
            </div>
        </div>

        <!-- KPIs Section -->
        <div class="px-6 pb-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Total Pengguna -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Total Pengguna</p>
                            <p class="text-3xl font-bold text-gray-900">2,847</p>
                            <p class="text-sm text-green-600 mt-1">+12.5% dari periode sebelumnya</p>
                        </div>
                        <div class="bg-blue-100 p-3 rounded-lg">
                            <svg class="h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Total Produk -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Total Produk</p>
                            <p class="text-3xl font-bold text-gray-900">156</p>
                            <p class="text-sm text-green-600 mt-1">+8 dari periode sebelumnya</p>
                        </div>
                        <div class="bg-green-100 p-3 rounded-lg">
                            <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Pendapatan -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Pendapatan</p>
                            <p class="text-3xl font-bold text-gray-900">Rp 234.5M</p>
                            <p class="text-sm text-green-600 mt-1">+18.2% dari periode sebelumnya</p>
                        </div>
                        <div class="bg-yellow-100 p-3 rounded-lg">
                            <svg class="h-8 w-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="px-6 pb-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Recent Orders Section -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h2 class="text-xl font-semibold text-gray-900">Pesanan Terbaru</h2>
                            <p class="text-sm text-gray-600">5 pesanan terakhir yang masuk</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <!-- Order 1 -->
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                    <span class="text-sm font-semibold text-green-800">001</span>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">Ahmad Ridwan</p>
                                    <p class="text-sm text-gray-600">Al-Quran Custom Premium</p>
                                    <p class="text-sm font-semibold text-gray-900">Rp 275.000</p>
                                </div>
                            </div>
                            <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-medium">Diproses</span>
                        </div>

                        <!-- Order 2 -->
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <span class="text-sm font-semibold text-blue-800">002</span>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">Siti Fatimah</p>
                                    <p class="text-sm text-gray-600">Al-Quran Standar Hijau</p>
                                    <p class="text-sm font-semibold text-gray-900">Rp 125.000</p>
                                </div>
                            </div>
                            <span class="bg-gray-100 text-gray-800 px-3 py-1 rounded-full text-xs font-medium">Dikirim</span>
                        </div>

                        <!-- Order 3 -->
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center">
                                    <span class="text-sm font-semibold text-yellow-800">003</span>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">Muhammad Hasan</p>
                                    <p class="text-sm text-gray-600">Al-Quran Custom Wedding</p>
                                    <p class="text-sm font-semibold text-gray-900">Rp 350.000</p>
                                </div>
                            </div>
                            <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-xs font-medium">Selesai</span>
                        </div>

                        <!-- Order 4 -->
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center">
                                    <span class="text-sm font-semibold text-yellow-800">004</span>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">Fatimah Zahra</p>
                                    <p class="text-sm text-gray-600">Al-Quran Standar Biru</p>
                                    <p class="text-sm font-semibold text-gray-900">Rp 125.000</p>
                                </div>
                            </div>
                            <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-xs font-medium">Pending</span>
                        </div>

                        <!-- Order 5 -->
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                    <span class="text-sm font-semibold text-green-800">005</span>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">Ali Rahman</p>
                                    <p class="text-sm text-gray-600">Al-Quran Custom Gold</p>
                                    <p class="text-sm font-semibold text-gray-900">Rp 400.000</p>
                                </div>
                            </div>
                            <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-medium">Diproses</span>
                        </div>
                    </div>

                    <div class="mt-6">
                        <button class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 py-2 px-4 rounded-lg font-medium transition-colors">
                            Lihat Semua Pesanan
                        </button>
                    </div>
                </div>

                <!-- Best-Selling Products Section -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h2 class="text-xl font-semibold text-gray-900">Produk Terlaris</h2>
                            <p class="text-sm text-gray-600">Produk dengan penjualan tertinggi</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <!-- Product 1 -->
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                            <div class="flex items-center space-x-3">
                                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                    <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">Al-Quran Standar Hijau</p>
                                    <p class="text-sm text-gray-600">156 terjual • Stok: 23</p>
                                    <p class="text-sm font-semibold text-gray-900">Rp 19.500.000</p>
                                </div>
                            </div>
                        </div>

                        <!-- Product 2 -->
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                            <div class="flex items-center space-x-3">
                                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                    <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">Al-Quran Custom Premium</p>
                                    <p class="text-sm text-gray-600">89 terjual • Stok: 12</p>
                                    <p class="text-sm font-semibold text-gray-900">Rp 24.475.000</p>
                                </div>
                            </div>
                            <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs font-medium">Stok Menipis</span>
                        </div>

                        <!-- Product 3 -->
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                            <div class="flex items-center space-x-3">
                                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                    <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">Al-Quran Standar Biru</p>
                                    <p class="text-sm text-gray-600">134 terjual • Stok: 45</p>
                                    <p class="text-sm font-semibold text-gray-900">Rp 16.750.000</p>
                                </div>
                            </div>
                        </div>

                        <!-- Product 4 -->
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                            <div class="flex items-center space-x-3">
                                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                    <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">Al-Quran Custom Wedding</p>
                                    <p class="text-sm text-gray-600">34 terjual • Stok: 8</p>
                                    <p class="text-sm font-semibold text-gray-900">Rp 11.900.000</p>
                                </div>
                            </div>
                            <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs font-medium">Stok Menipis</span>
                        </div>
                    </div>

                    <div class="mt-6">
                        <button class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 py-2 px-4 rounded-lg font-medium transition-colors">
                            Lihat Semua Produk
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>