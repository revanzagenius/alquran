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
                    
                    <!-- Step 2: Pembayaran (Active) -->
                    <div class="flex items-center">
                        <div class="bg-green-800 text-white rounded-full w-8 h-8 flex items-center justify-center font-semibold text-sm">2</div>
                        <span class="ml-2 text-green-800 font-medium">Pembayaran</span>
                        <div class="ml-8 w-16 h-0.5 bg-gray-300"></div>
                    </div>
                    
                    <!-- Step 3: Konfirmasi (Inactive) -->
                    <div class="flex items-center">
                        <div class="bg-gray-200 border-2 border-gray-300 text-gray-500 rounded-full w-8 h-8 flex items-center justify-center font-semibold text-sm">3</div>
                        <span class="ml-2 text-gray-500 font-medium">Konfirmasi</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="bg-gray-50 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Left Column: Payment Methods -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-lg shadow-sm p-8">
                        <div class="flex items-center mb-6">
                            <svg class="h-6 w-6 text-green-800 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                            </svg>
                            <h2 class="text-xl font-semibold text-gray-900">Metode Pembayaran</h2>
                        </div>

                        <div class="space-y-4">
                            <!-- Transfer Bank -->
                            <div class="border border-gray-200 rounded-lg p-4">
                                <div class="flex items-center">
                                    <input type="radio" name="payment_method" id="transfer_bank" class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300" checked>
                                    <label for="transfer_bank" class="ml-3 flex-1">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <p class="text-sm font-medium text-gray-900">Transfer Bank</p>
                                                <p class="text-sm text-gray-500">BCA, Mandiri, BNI, BRI</p>
                                                <p class="text-sm text-gray-500">Proses: 1-3 jam</p>
                                            </div>
                                            <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs font-medium">Gratis</span>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <!-- E-Wallet -->
                            <div class="border border-gray-200 rounded-lg p-4">
                                <div class="flex items-center">
                                    <input type="radio" name="payment_method" id="ewallet" class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300">
                                    <label for="ewallet" class="ml-3 flex-1">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <p class="text-sm font-medium text-gray-900">E-Wallet</p>
                                                <p class="text-sm text-gray-500">GoPay, OVO, DANA, ShopeePay</p>
                                                <p class="text-sm text-gray-500">Proses: Instant</p>
                                            </div>
                                            <span class="text-sm font-medium text-gray-900">+Rp 2.500</span>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <!-- Kartu Kredit -->
                            <div class="border border-gray-200 rounded-lg p-4">
                                <div class="flex items-center">
                                    <input type="radio" name="payment_method" id="credit_card" class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300">
                                    <label for="credit_card" class="ml-3 flex-1">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <p class="text-sm font-medium text-gray-900">Kartu Kredit</p>
                                                <p class="text-sm text-gray-500">Visa, Mastercard, JCB</p>
                                                <p class="text-sm text-gray-500">Proses: Instant</p>
                                            </div>
                                            <span class="text-sm font-medium text-gray-900">+Rp 5.000</span>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <!-- COD -->
                            <div class="border border-gray-200 rounded-lg p-4">
                                <div class="flex items-center">
                                    <input type="radio" name="payment_method" id="cod" class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300">
                                    <label for="cod" class="ml-3 flex-1">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <p class="text-sm font-medium text-gray-900">Bayar di Tempat (COD)</p>
                                                <p class="text-sm text-gray-500">Bayar saat barang diterima</p>
                                                <p class="text-sm text-gray-500">Proses: Saat pengiriman</p>
                                            </div>
                                            <span class="text-sm font-medium text-gray-900">+Rp 10.000</span>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Navigation Buttons -->
                        <div class="flex justify-between pt-6 border-t mt-8">
                            <button type="button" class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-6 py-3 rounded-lg font-medium transition-colors">
                                Sebelumnya
                            </button>
                            <button type="button" class="bg-green-800 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-medium transition-colors">
                                Selanjutnya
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
                            <div class="border-t pt-3">
                                <div class="flex justify-between">
                                    <span class="text-lg font-bold text-gray-900">Total</span>
                                    <span class="text-xl font-bold text-green-800">Rp 540.000</span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Delivery Estimate -->
                        <div class="mt-4 flex items-center text-sm text-gray-600">
                            <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path>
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