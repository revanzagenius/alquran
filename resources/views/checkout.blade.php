<x-app-layout>
    <div class="bg-gray-50 min-h-screen py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900">Checkout</h1>
                <p class="text-gray-600 mt-2">Lengkapi informasi pengiriman dan pembayaran</p>
            </div>

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                    {{ session('error') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Checkout Form -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-lg shadow-lg p-6">
                        <h2 class="text-xl font-semibold text-gray-900 mb-6">Informasi Pengiriman</h2>

                        <form action="{{ route('checkout.process') }}" method="POST">
                            @csrf

                            <!-- Customer Information -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div>
                                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                                    <input type="text" id="name" name="name" value="{{ Auth::user()->name }}" required
                                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500">
                                    @error('name')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                                    <input type="email" id="email" name="email" value="{{ Auth::user()->email }}" required
                                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500">
                                    @error('email')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Nomor Telepon</label>
                                    <input type="text" id="phone" name="phone" value="{{ Auth::user()->phone }}" required
                                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500">
                                    @error('phone')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <!-- Shipping Address -->
                            <div class="mb-6">
                                <label for="address" class="block text-sm font-medium text-gray-700 mb-2">Alamat Lengkap</label>
                                <textarea id="address" name="address" rows="3" required
                                          class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                          placeholder="Masukkan alamat lengkap pengiriman"></textarea>
                                @error('address')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div>
                                    <label for="city" class="block text-sm font-medium text-gray-700 mb-2">Kota</label>
                                    <input type="text" id="city" name="city" required
                                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500">
                                    @error('city')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="postal_code" class="block text-sm font-medium text-gray-700 mb-2">Kode Pos</label>
                                    <input type="text" id="postal_code" name="postal_code" required
                                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500">
                                    @error('postal_code')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <!-- Shipping Method -->
                            <div class="mb-6">
                                <h3 class="text-lg font-medium text-gray-900 mb-4">Metode Pengiriman</h3>
                                <div class="space-y-3">
                                    <label class="flex items-center p-4 border border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50">
                                        <input type="radio" name="shipping_method" value="regular" checked
                                               class="h-4 w-4 text-green-600 focus:ring-green-500">
                                        <div class="ml-3">
                                            <div class="flex justify-between">
                                                <span class="font-medium text-gray-900">Regular (2-3 hari)</span>
                                                <span class="text-gray-900">Rp 15.000</span>
                                            </div>
                                            <p class="text-sm text-gray-500">Pengiriman standar</p>
                                        </div>
                                    </label>

                                    <label class="flex items-center p-4 border border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50">
                                        <input type="radio" name="shipping_method" value="express"
                                               class="h-4 w-4 text-green-600 focus:ring-green-500">
                                        <div class="ml-3">
                                            <div class="flex justify-between">
                                                <span class="font-medium text-gray-900">Express (1 hari)</span>
                                                <span class="text-gray-900">Rp 25.000</span>
                                            </div>
                                            <p class="text-sm text-gray-500">Pengiriman cepat</p>
                                        </div>
                                    </label>
                                </div>
                                @error('shipping_method')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Payment Method -->
                            <div class="mb-6">
                                <h3 class="text-lg font-medium text-gray-900 mb-4">Metode Pembayaran</h3>
                                <div class="space-y-3">
                                    <label class="flex items-center p-4 border border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50">
                                        <input type="radio" name="payment_method" value="transfer" checked
                                               class="h-4 w-4 text-green-600 focus:ring-green-500">
                                        <div class="ml-3">
                                            <span class="font-medium text-gray-900">Transfer Bank</span>
                                            <p class="text-sm text-gray-500">BCA: 1234567890</p>
                                        </div>
                                    </label>

                                    <label class="flex items-center p-4 border border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50">
                                        <input type="radio" name="payment_method" value="cod"
                                               class="h-4 w-4 text-green-600 focus:ring-green-500">
                                        <div class="ml-3">
                                            <span class="font-medium text-gray-900">Cash on Delivery (COD)</span>
                                            <p class="text-sm text-gray-500">Bayar saat barang diterima</p>
                                        </div>
                                    </label>
                                </div>
                                @error('payment_method')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <button type="submit"
                                    class="w-full bg-green-800 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-lg transition duration-200">
                                Proses Pesanan
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-lg shadow-lg p-6">
                        <h2 class="text-xl font-semibold text-gray-900 mb-6">Ringkasan Pesanan</h2>

                        @if($carts->count() > 0)
                            <div class="space-y-4 mb-6">
                                @foreach($carts as $cart)
                                    <div class="flex items-center space-x-4">
                                        <img src="{{ asset('images/products/'.$cart->product->image) }}"
                                             alt="{{ $cart->product->name }}"
                                             class="w-16 h-16 object-cover rounded-lg">
                                        <div class="flex-1">
                                            <h3 class="font-medium text-gray-900">{{ $cart->product->name }}</h3>
                                            <p class="text-sm text-gray-500">Qty: {{ $cart->quantity }}</p>
                                            <p class="text-sm font-medium text-gray-900">Rp {{ number_format($cart->product->price * $cart->quantity, 0, ',', '.') }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="border-t pt-4">
                                <div class="flex justify-between text-sm mb-2">
                                    <span>Subtotal</span>
                                    <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between text-sm mb-2">
                                    <span>Ongkos Kirim</span>
                                    <span id="shipping-cost">Rp 15.000</span>
                                </div>
                                <div class="flex justify-between font-semibold text-lg border-t pt-2">
                                    <span>Total</span>
                                    <span id="grand-total">Rp {{ number_format($total + 15000, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        @else
                            <p class="text-gray-500 text-center py-8">Keranjang belanja kosong</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Update shipping cost and total when shipping method changes
        document.querySelectorAll('input[name="shipping_method"]').forEach(radio => {
            radio.addEventListener('change', function() {
                const shippingCost = this.value === 'express' ? 25000 : 15000;
                const subtotal = {{ $total }};
                const grandTotal = subtotal + shippingCost;

                document.getElementById('shipping-cost').textContent = 'Rp ' + shippingCost.toLocaleString('id-ID');
                document.getElementById('grand-total').textContent = 'Rp ' + grandTotal.toLocaleString('id-ID');
            });
        });
    </script>
</x-app-layout>
