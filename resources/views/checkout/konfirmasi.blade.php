<x-app-layout>
    <!-- Checkout Header -->
    <div class="bg-white border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="text-center">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Checkout</h1>
                <p class="text-gray-600">Lengkapi informasi untuk menyelesaikan pesanan Anda</p>
            </div>
        </div>
    </div>

    <!-- Progress Indicator -->
    <div class="bg-white border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex justify-center">
                <div class="flex items-center space-x-8">
                    <!-- Step 1: Pengiriman (Completed) -->
                    <div class="flex items-center">
                        <div class="bg-green-800 text-white rounded-full w-8 h-8 flex items-center justify-center font-semibold text-sm">1</div>
                        <span class="ml-2 text-green-800 font-medium">Pengiriman</span>
                        <div class="ml-8 w-16 h-0.5 bg-green-800"></div>
                    </div>
                    
                    <!-- Step 2: Pembayaran (Completed) -->
                    <div class="flex items-center">
                        <div class="bg-green-800 text-white rounded-full w-8 h-8 flex items-center justify-center font-semibold text-sm">2</div>
                        <span class="ml-2 text-green-800 font-medium">Pembayaran</span>
                        <div class="ml-8 w-16 h-0.5 bg-green-800"></div>
                    </div>
                    
                    <!-- Step 3: Konfirmasi (Active) -->
                    <div class="flex items-center">
                        <div class="bg-green-800 text-white rounded-full w-8 h-8 flex items-center justify-center font-semibold text-sm">3</div>
                        <span class="ml-2 text-green-800 font-medium">Konfirmasi</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="bg-gray-50 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Left Column: Order Confirmation -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-lg shadow-sm p-8">
                        <div class="flex items-center mb-6">
                            <svg class="h-6 w-6 text-green-800 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <h2 class="text-xl font-semibold text-gray-900">Konfirmasi Pesanan</h2>
                        </div>

                        <!-- Shipping Summary -->
                        <div class="bg-gray-50 rounded-lg p-6 mb-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Ringkasan Pengiriman</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                                <div>
                                    <span class="text-gray-600">Nama:</span>
                                    <span class="ml-2 font-medium">dasdasd</span>
                                </div>
                                <div>
                                    <span class="text-gray-600">Email:</span>
                                    <span class="ml-2 font-medium">dasdas</span>
                                </div>
                                <div>
                                    <span class="text-gray-600">Telepon:</span>
                                    <span class="ml-2 font-medium">sadasdas</span>
                                </div>
                                <div>
                                    <span class="text-gray-600">Alamat:</span>
                                    <span class="ml-2 font-medium">dasdas</span>
                                </div>
                                <div>
                                    <span class="text-gray-600">Kota:</span>
                                    <span class="ml-2 font-medium">das, Kalimantan Selatan dasdsa</span>
                                </div>
                                <div>
                                    <span class="text-gray-600">Catatan:</span>
                                    <span class="ml-2 font-medium">dasdsad</span>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Method -->
                        <div class="bg-gray-50 rounded-lg p-6 mb-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Metode Pembayaran</h3>
                            <p class="text-sm font-medium text-gray-900">E-Wallet</p>
                        </div>

                        <!-- Terms and Conditions -->
                        <div class="space-y-4 mb-6">
                            <div class="flex items-start">
                                <input type="checkbox" id="terms" class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded mt-1">
                                <label for="terms" class="ml-3 text-sm text-gray-700">
                                    Saya setuju dengan <span class="text-red-500">*</span>Syarat & Ketentuan dan Kebijakan Privasi yang berlaku
                                </label>
                            </div>
                            <div class="flex items-start">
                                <input type="checkbox" id="newsletter" class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded mt-1">
                                <label for="newsletter" class="ml-3 text-sm text-gray-700">
                                    Saya ingin menerima newsletter dan promosi terbaru
                                </label>
                            </div>
                        </div>

                        <!-- Navigation Buttons -->
                        <div class="flex justify-between pt-6 border-t">
                            <button type="button" class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-6 py-3 rounded-lg font-medium transition-colors">
                                Sebelumnya
                            </button>
                            <button type="button" class="bg-green-800 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-medium transition-colors">
                                Buat Pesanan
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Order Summary -->
                <div class="space-y-6">
                    <!-- Pesanan Anda -->
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Pesanan Anda</h3>
                        <div class="space-y-4">
                            <!-- Product 1 -->
                            <div class="flex items-center space-x-3">
                                <div class="w-12 h-12 bg-gradient-to-br from-green-100 to-green-200 rounded-lg flex items-center justify-center">
                                    <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-900">Al-Quran Standar Hijau Premium</p>
                                    <p class="text-sm text-gray-500">Qty: 2</p>
                                </div>
                                <span class="text-sm font-semibold text-gray-900">Rp 250.000</span>
                            </div>

                            <!-- Product 2 -->
                            <div class="flex items-center space-x-3">
                                <div class="w-12 h-12 bg-gradient-to-br from-green-100 to-green-200 rounded-lg flex items-center justify-center">
                                    <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-900">Al-Quran Custom Premium</p>
                                    <p class="text-sm text-gray-500">Qty: 1</p>
                                </div>
                                <span class="text-sm font-semibold text-gray-900">Rp 275.000</span>
                            </div>
                        </div>
                    </div>

                    <!-- Ringkasan Biaya -->
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Ringkasan Biaya</h3>
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Subtotal</span>
                                <span class="font-medium">Rp 525.000</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Ongkos Kirim</span>
                                <span class="font-medium">Rp 15.000</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Biaya Payment</span>
                                <span class="font-medium">Rp 2.500</span>
                            </div>
                            <div class="border-t pt-3">
                                <div class="flex justify-between">
                                    <span class="text-lg font-bold text-gray-900">Total</span>
                                    <span class="text-xl font-bold text-green-800">Rp 542.500</span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Delivery Estimate -->
                        <div class="mt-4 flex items-center text-sm text-gray-600">
                            <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            Estimasi pengiriman: 2-4 hari kerja
                        </div>
                    </div>

                    <!-- Transaksi Aman -->
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <div class="flex items-center">
                            <svg class="h-6 w-6 text-green-800 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                            <div>
                                <h4 class="font-semibold text-gray-900">Transaksi Aman</h4>
                               
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>