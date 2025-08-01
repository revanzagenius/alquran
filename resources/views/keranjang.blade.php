<x-app-layout>
    <!-- Navigation Back -->
    <div class="bg-white border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <a href="/produk" class="text-green-800 hover:text-green-600 flex items-center text-sm mr-6">
                        <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                        Lanjutkan Belanja
                    </a>
                </div>
                <h1 class="text-2xl font-bold text-gray-900">Keranjang Belanja</h1>
                <div class="w-32"></div>
            </div>
        </div>
    </div>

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

    <!-- Shopping Cart Content -->
    <div class="bg-gray-50 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Left Column - Cart Items -->
                <div class="lg:col-span-2 space-y-6">
                    @forelse($carts as $cart)
                        <div class="bg-white rounded-lg shadow-sm p-6 relative">
                            <!-- Delete Button -->
                            <form action="{{ route('cart.destroy', $cart->id) }}" method="POST" class="absolute top-4 right-4">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </form>
                            <div class="flex space-x-4">
                                <!-- Product Image -->
                                <div class="flex-shrink-0">
                                                                    @if($cart->product->image)
                                    <img src="{{ asset('images/products/'.$cart->product->image) }}" alt="{{ $cart->product->name }}" class="w-24 h-24 object-cover rounded-lg">
                                @else
                                        <div class="w-24 h-24 bg-gradient-to-br from-green-100 to-green-200 rounded-lg flex items-center justify-center">
                                            <svg class="h-12 w-12 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                <!-- Product Details -->
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <h3 class="text-lg font-semibold text-gray-900">{{ $cart->product->name }}</h3>
                                            <div class="mt-1">
                                                <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs font-medium">{{ $cart->product->category->name ?? '-' }}</span>
                                            </div>
                                            <!-- Pricing -->
                                            <div class="mt-3 space-y-1">
                                                <div class="flex items-center gap-3">
                                                    <span class="text-xl font-bold text-green-800">{{ $cart->product->formatted_price }}</span>
                                                </div>
                                            </div>
                                            <!-- Quantity Control -->
                                            <div class="mt-4 flex items-center space-x-3">
                                                <span class="text-gray-700 text-sm">Jumlah:</span>
                                                <form action="{{ route('cart.update', $cart->id) }}" method="POST" class="flex items-center border border-gray-300 rounded-lg">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" name="quantity" value="{{ $cart->quantity - 1 }}" class="px-3 py-1 text-gray-600 hover:text-gray-800" @if($cart->quantity <= 1) disabled @endif>
                                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                                                        </svg>
                                                    </button>
                                                    <span class="px-4 py-1 text-gray-900 font-medium">{{ $cart->quantity }}</span>
                                                    <button type="submit" name="quantity" value="{{ $cart->quantity + 1 }}" class="px-3 py-1 text-gray-600 hover:text-gray-800">
                                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                                        </svg>
                                                    </button>
                                                </form>
                                            </div>
                                            <!-- Subtotal -->
                                            <div class="mt-3">
                                                <p class="text-lg font-semibold text-gray-900">Subtotal: Rp {{ number_format($cart->product->price * $cart->quantity, 0, ',', '.') }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="bg-white rounded-lg shadow-sm p-6 text-center text-gray-500">Keranjang belanja Anda kosong.</div>
                    @endforelse
                </div>
                <!-- Right Column - Order Summary -->
                <div class="space-y-6">
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Ringkasan Pesanan</h3>
                        @php
                            $total = $carts->sum(function($cart) {
                                return $cart->product->price * $cart->quantity;
                            });
                        @endphp
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Subtotal ({{ $carts->sum('quantity') }} item)</span>
                                <span class="font-medium">Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Pengiriman</span>
                                <span class="text-green-600 font-medium">GRATIS</span>
                            </div>
                            <div class="border-t pt-3">
                                <div class="flex justify-between">
                                    <span class="text-lg font-bold text-gray-900">Total</span>
                                    <span class="text-xl font-bold text-green-800">Rp {{ number_format($total, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                        <!-- Checkout Button -->
                        <a href="{{ route('checkout') }}" class="block w-full bg-green-800 hover:bg-green-700 text-white py-3 px-6 rounded-lg font-semibold mt-6 text-center transition-colors @if($carts->isEmpty()) opacity-50 pointer-events-none @endif">
                            Lanjut ke Checkout
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
