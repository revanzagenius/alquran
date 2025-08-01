<x-app-layout>
    <div class="bg-gray-50 min-h-screen py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-lg shadow-lg p-8 text-center">
                <div class="mb-6">
                    <svg class="mx-auto h-16 w-16 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>

                <h1 class="text-3xl font-bold text-gray-900 mb-4">Pesanan Berhasil!</h1>
                <p class="text-gray-600 mb-8">Terima kasih telah berbelanja di Al-Quran Store</p>

                @if(isset($orderData))
                    <div class="bg-gray-50 rounded-lg p-6 mb-6">
                        <h2 class="text-xl font-semibold text-gray-900 mb-4">Detail Pesanan</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-left">
                            <div>
                                <p class="text-sm text-gray-600">Nomor Pesanan</p>
                                <p class="font-medium">{{ $orderData['order_number'] }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Tanggal Pesanan</p>
                                <p class="font-medium">{{ \Carbon\Carbon::parse($orderData['created_at'])->format('d M Y H:i') }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Total Pembayaran</p>
                                <p class="font-medium text-lg text-green-600">Rp {{ number_format($orderData['total_amount'], 0, ',', '.') }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Status</p>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    {{ ucfirst($orderData['status']) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-6 mb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Pengiriman</h3>
                        <div class="text-left">
                            <p class="font-medium">{{ $orderData['customer_name'] }}</p>
                            <p class="text-gray-600">{{ $orderData['customer_email'] }}</p>
                            <p class="text-gray-600">{{ $orderData['customer_phone'] }}</p>
                            <p class="text-gray-600 mt-2">{{ $orderData['shipping_address'] }}</p>
                            <p class="text-gray-600">{{ $orderData['shipping_city'] }} {{ $orderData['shipping_postal_code'] }}</p>
                        </div>
                    </div>

                    @if(isset($orderItems) && count($orderItems) > 0)
                        <div class="bg-gray-50 rounded-lg p-6 mb-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Item Pesanan</h3>
                            <div class="space-y-3">
                                @foreach($orderItems as $item)
                                    <div class="flex items-center space-x-4">
                                        <img src="{{ asset('images/products/'.$item['product']['image']) }}"
                                             alt="{{ $item['product']['name'] }}"
                                             class="w-12 h-12 object-cover rounded">
                                        <div class="flex-1 text-left">
                                            <p class="font-medium">{{ $item['product']['name'] }}</p>
                                            <p class="text-sm text-gray-600">Qty: {{ $item['quantity'] }}</p>
                                            <p class="text-sm font-medium">Rp {{ number_format($item['product']['price'] * $item['quantity'], 0, ',', '.') }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if($orderData['payment_method'] === 'transfer')
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-6">
                            <h3 class="text-lg font-semibold text-blue-900 mb-4">Instruksi Pembayaran</h3>
                            <div class="text-left">
                                <p class="text-blue-800 mb-2">Silakan transfer ke rekening berikut:</p>
                                <div class="bg-white p-4 rounded border">
                                    <p class="font-medium">Bank BCA</p>
                                    <p class="text-lg font-bold">1234567890</p>
                                    <p class="text-sm text-gray-600">a.n. Al-Quran Store</p>
                                    <p class="text-sm text-gray-600 mt-2">Jumlah: Rp {{ number_format($orderData['total_amount'], 0, ',', '.') }}</p>
                                </div>
                                <p class="text-sm text-blue-700 mt-2">Pesanan akan diproses setelah pembayaran diterima</p>
                            </div>
                        </div>
                    @endif
                @endif

                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="/produk" class="bg-green-800 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg transition duration-200">
                        Lanjut Belanja
                    </a>
                    <a href="/order" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-3 px-6 rounded-lg transition duration-200">
                        Lihat Pesanan
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
