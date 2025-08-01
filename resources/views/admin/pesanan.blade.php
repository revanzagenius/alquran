<x-admin-layout>
    <!-- Main Content -->
    <div class="lg:ml-64 bg-gray-50 min-h-screen">
        <!-- Header Section -->
        <div class="bg-white shadow-sm border-b">
            <div class="px-6 py-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">Kelola Pesanan</h1>
                        <p class="text-gray-600">Daftar semua pesanan Al-Quran Store</p>
                    </div>
                    <div class="flex items-center space-x-3">
                        <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center">
                            <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Export
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search and Filter Section -->
        <div class="px-6 py-6">
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                    <!-- Search -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Cari Pesanan</label>
                        <div class="relative">
                            <input type="text" placeholder="Cari berdasarkan ID pesanan atau nama customer..." 
                                   class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                            <svg class="absolute left-3 top-2.5 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                    </div>

                    <!-- Status Filter -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                            <option value="">Semua Status</option>
                            <option value="pending">Pending</option>
                            <option value="processing">Diproses</option>
                            <option value="shipped">Dikirim</option>
                            <option value="completed">Selesai</option>
                            <option value="cancelled">Dibatalkan</option>
                        </select>
                    </div>

                    <!-- Date Filter -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal</label>
                        <select class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                            <option value="">Semua Tanggal</option>
                            <option value="today">Hari Ini</option>
                            <option value="week">Minggu Ini</option>
                            <option value="month">Bulan Ini</option>
                        </select>
                    </div>

                    <!-- Type Filter -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tipe</label>
                        <select class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                            <option value="">Semua Tipe</option>
                            <option value="standard">Standar</option>
                            <option value="custom">Custom</option>
                            <option value="business">Bisnis</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Orders Table -->
        <div class="px-6 pb-6">
            <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                <!-- Table Header -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-gray-900">Daftar Pesanan (156 pesanan)</h2>
                        <div class="flex items-center space-x-2">
                            <button class="text-gray-500 hover:text-gray-700 p-2 rounded-lg hover:bg-gray-100">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                                </svg>
                            </button>
                            <button class="text-gray-500 hover:text-gray-700 p-2 rounded-lg hover:bg-gray-100">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Table Content -->
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipe Order</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produk</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <!-- Order 1 - Standard -->
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-block px-2 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-800">Standard Order</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">Ahmad Ridwan</div>
                                    <div class="text-sm text-gray-500">ahmad@email.com</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">Al-Quran Hijau</div>
                                    <div class="text-sm text-gray-500">Qty: 1</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Al-Quran Terjemah Perkata</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp 125.000</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-medium">Diproses</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">20 Jan 2024</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex items-center space-x-2">
                                        <button onclick="showOrderDetail('ORD-2024-001')" class="text-blue-600 hover:text-blue-900">Detail</button>
                                        <button onclick="showStatusChange('ORD-2024-001', 'Diproses')" class="text-green-600 hover:text-green-900">Ubah Status</button>
                                        <button onclick="showDeleteOrder('ORD-2024-001')" class="text-red-600 hover:text-red-900">Hapus</button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Order 2 - Custom -->
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-block px-2 py-1 text-xs font-medium rounded-full bg-yellow-100 text-yellow-800">Custom Order</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">Siti Fatimah</div>
                                    <div class="text-sm text-gray-500">siti@email.com</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">Al-Quran Premium</div>
                                    <div class="text-sm text-gray-500">Qty: 1</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Al-Quran Latin Perkata</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp 275.000</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded-full text-xs font-medium">Dikirim</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">19 Jan 2024</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex items-center space-x-2">
                                        <button onclick="showOrderDetail('ORD-2024-002')" class="text-blue-600 hover:text-blue-900">Detail</button>
                                        <button onclick="showStatusChange('ORD-2024-002', 'Dikirim')" class="text-green-600 hover:text-green-900">Ubah Status</button>
                                        <button onclick="showDeleteOrder('ORD-2024-002')" class="text-red-600 hover:text-red-900">Hapus</button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Order 3 - Business -->
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-block px-2 py-1 text-xs font-medium rounded-full bg-purple-100 text-purple-800">Business Order</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">PT Maju Bersama</div>
                                    <div class="text-sm text-gray-500">admin@majubersama.com</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">Al-Quran Mini</div>
                                    <div class="text-sm text-gray-500">Qty: 50</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Al-Quran Tajwid & Terjemah</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp 17.500.000</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs font-medium">Selesai</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">18 Jan 2024</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex items-center space-x-2">
                                        <button onclick="showOrderDetail('ORD-2024-003')" class="text-blue-600 hover:text-blue-900">Detail</button>
                                        <button onclick="showStatusChange('ORD-2024-003', 'Selesai')" class="text-green-600 hover:text-green-900">Ubah Status</button>
                                        <button onclick="showDeleteOrder('ORD-2024-003')" class="text-red-600 hover:text-red-900">Hapus</button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Order 4 - Custom -->
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-block px-2 py-1 text-xs font-medium rounded-full bg-yellow-100 text-yellow-800">Custom Order</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">Fatimah Zahra</div>
                                    <div class="text-sm text-gray-500">fatimah@email.com</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">Al-Quran Standar</div>
                                    <div class="text-sm text-gray-500">Qty: 2</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Al-Quran Latin Perkata</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp 250.000</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs font-medium">Pending</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">17 Jan 2024</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex items-center space-x-2">
                                        <button onclick="showOrderDetail('ORD-2024-004')" class="text-blue-600 hover:text-blue-900">Detail</button>
                                        <button onclick="showStatusChange('ORD-2024-004', 'Pending')" class="text-green-600 hover:text-green-900">Ubah Status</button>
                                        <button onclick="showDeleteOrder('ORD-2024-004')" class="text-red-600 hover:text-red-900">Hapus</button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Order 5 - Business -->
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-block px-2 py-1 text-xs font-medium rounded-full bg-purple-100 text-purple-800">Business Order</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">CV Sukses Mandiri</div>
                                    <div class="text-sm text-gray-500">order@suksesmandiri.com</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">Al-Quran Terjemah</div>
                                    <div class="text-sm text-gray-500">Qty: 25</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Al-Quran Terjemah Perkata</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp 9.800.000</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-medium">Diproses</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">16 Jan 2024</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex items-center space-x-2">
                                        <button onclick="showOrderDetail('ORD-2024-005')" class="text-blue-600 hover:text-blue-900">Detail</button>
                                        <button onclick="showStatusChange('ORD-2024-005', 'Diproses')" class="text-green-600 hover:text-green-900">Ubah Status</button>
                                        <button onclick="showDeleteOrder('ORD-2024-005')" class="text-red-600 hover:text-red-900">Hapus</button>
                                    </div>
                                </td>
                            </tr>


                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="px-6 py-4 border-t border-gray-200">
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-700">
                            Menampilkan <span class="font-medium">1</span> sampai <span class="font-medium">5</span> dari <span class="font-medium">156</span> hasil
                        </div>
                        <div class="flex items-center space-x-2">
                            <button class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
                                Sebelumnya
                            </button>
                            <button class="px-3 py-2 text-sm font-medium text-white bg-green-600 border border-green-600 rounded-lg">1</button>
                            <button class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">2</button>
                            <button class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">3</button>
                            <span class="px-3 py-2 text-sm text-gray-500">...</span>
                            <button class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">247</button>
                            <button class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                                Selanjutnya
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Detail Modal -->
    <div id="orderDetailModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-4xl w-full max-h-screen overflow-y-auto">
                <!-- Modal Header -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900">Detail Pesanan</h3>
                        <button onclick="closeOrderDetail()" class="text-gray-400 hover:text-gray-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Modal Content -->
                <div class="px-6 py-4">
                    <div id="orderDetailContent">
                        <!-- Content will be loaded dynamically -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Status Change Modal -->
    <div id="statusChangeModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
                <!-- Modal Header -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900">Ubah Status Pesanan</h3>
                        <button onclick="closeStatusChange()" class="text-gray-400 hover:text-gray-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Modal Content -->
                <div class="px-6 py-4">
                    <div class="mb-4">
                        <p class="text-sm text-gray-600 mb-4">Ubah status pesanan <span id="statusChangeOrderId" class="font-medium text-gray-900"></span></p>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status Saat Ini</label>
                            <span id="currentStatus" class="inline-block px-2 py-1 text-xs font-medium rounded-full"></span>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status Baru *</label>
                            <select id="newStatus" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                                <option value="">Pilih Status Baru</option>
                                <option value="Pending">Pending</option>
                                <option value="Diproses">Diproses</option>
                                <option value="Dikirim">Dikirim</option>
                                <option value="Selesai">Selesai</option>
                                <option value="Dibatalkan">Dibatalkan</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Catatan (Opsional)</label>
                            <textarea id="statusNote" rows="3" placeholder="Tambahkan catatan untuk perubahan status..." 
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="px-6 py-4 border-t border-gray-200 flex items-center justify-end space-x-3">
                    <button onclick="closeStatusChange()" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                        Batal
                    </button>
                    <button onclick="confirmStatusChange()" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium transition-colors">
                        Ubah Status
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Order Modal -->
    <div id="deleteOrderModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
                <!-- Modal Header -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900">Batalkan Pesanan</h3>
                        <button onclick="closeDeleteOrder()" class="text-gray-400 hover:text-gray-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Modal Content -->
                <div class="px-6 py-4">
                    <div class="mb-4">
                        <p class="text-sm text-gray-600 mb-4">Apakah Anda yakin ingin membatalkan pesanan <span id="deleteOrderId" class="font-medium text-gray-900"></span>?</p>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Alasan Pembatalan *</label>
                        <textarea id="cancelReason" rows="3" placeholder="Tuliskan alasan pembatalan pesanan..." 
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"></textarea>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="px-6 py-4 border-t border-gray-200 flex items-center justify-end space-x-3">
                    <button onclick="closeDeleteOrder()" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                        Batal
                    </button>
                    <button onclick="confirmDeleteOrder()" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium transition-colors">
                        Batalkan Pesanan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Order Detail Data - Static Data
        const orderDetails = {
            'ORD-2024-001': {
                orderId: 'ORD-2024-001',
                orderType: 'Standard Order',
                customer: {
                    name: 'Ahmad Ridwan',
                    email: 'ahmad.ridwan@gmail.com',
                    phone: '+62 812-3456-7890',
                    address: 'Jl. Sudirman No. 123, RT 001/RW 002, Kel. Senayan, Kec. Kebayoran Baru, Jakarta Selatan, DKI Jakarta 12190'
                },
                products: [
                    {
                        name: 'Al-Quran Premium',
                        category: 'Al-Quran Terjemah Perkata',
                        sku: 'AQ-TP-001',
                        quantity: 1,
                        price: 125000,
                        total: 125000,
                        description: 'Al-Quran dengan terjemah perkata, ukuran A5, hardcover hijau'
                    }
                ],
                orderInfo: {
                    date: '20 Januari 2024',
                    time: '14:30 WIB',
                    status: 'Diproses',
                    paymentMethod: 'Transfer Bank BCA',
                    paymentStatus: 'Lunas',
                    shippingMethod: 'JNE Regular',
                    trackingNumber: 'JNE1234567890',
                    estimatedDelivery: '22 Januari 2024',
                    subtotal: 125000,
                    shipping: 15000,
                    discount: 0,
                    total: 140000
                },
                customizations: null,
                notes: 'Mohon dibungkus dengan rapi untuk hadiah'
            },
            'ORD-2024-002': {
                orderId: 'ORD-2024-002',
                orderType: 'Custom Order',
                customer: {
                    name: 'Siti Fatimah',
                    email: 'siti.fatimah@yahoo.com',
                    phone: '+62 813-9876-5432',
                    address: 'Jl. Thamrin No. 456, RT 003/RW 004, Kel. Thamrin, Kec. Menteng, Jakarta Pusat, DKI Jakarta 10350'
                },
                products: [
                    {
                        name: 'Al-Quran Premium',
                        category: 'Al-Quran Latin Perkata',
                        sku: 'AQ-LP-002',
                        quantity: 1,
                        price: 275000,
                        total: 275000,
                        description: 'Al-Quran dengan latin perkata, ukuran A5, hardcover premium'
                    }
                ],
                orderInfo: {
                    date: '19 Januari 2024',
                    time: '09:15 WIB',
                    status: 'Dikirim',
                    paymentMethod: 'Transfer Bank Mandiri',
                    paymentStatus: 'Lunas',
                    shippingMethod: 'JNE Express',
                    trackingNumber: 'JNE0987654321',
                    estimatedDelivery: '21 Januari 2024',
                    subtotal: 275000,
                    shipping: 20000,
                    discount: 10000,
                    total: 285000
                },
                customizations: {
                    coverColor: 'Hijau Premium',
                    coverMaterial: 'Kulit Sintetis Premium',
                    embossing: 'Nama: Siti Fatimah',
                    embossingColor: 'Emas',
                    fontStyle: 'Kaligrafi',
                    specialRequest: 'Tulisan embossing dengan font kaligrafi, mohon diperhatikan kerapiannya'
                },
                notes: 'Untuk hadiah pernikahan adik'
            },
            'ORD-2024-003': {
                orderId: 'ORD-2024-003',
                orderType: 'Business Order',
                customer: {
                    name: 'PT Maju Bersama',
                    email: 'admin@majubersama.com',
                    phone: '+62 21-1234-5678',
                    address: 'Jl. Gatot Subroto No. 789, RT 005/RW 006, Kel. Kuningan Barat, Kec. Mampang Prapatan, Jakarta Selatan, DKI Jakarta 12710'
                },
                products: [
                    {
                        name: 'Al-Quran Mini',
                        category: 'Al-Quran Tajwid & Terjemah',
                        sku: 'AQ-TT-003',
                        quantity: 50,
                        price: 350000,
                        total: 17500000,
                        description: 'Al-Quran dengan tajwid dan terjemah, ukuran A5, hardcover premium'
                    }
                ],
                orderInfo: {
                    date: '18 Januari 2024',
                    time: '16:45 WIB',
                    status: 'Selesai',
                    paymentMethod: 'Transfer Bank BNI',
                    paymentStatus: 'Lunas',
                    shippingMethod: 'JNE Cargo',
                    trackingNumber: 'JNE5556667778',
                    estimatedDelivery: '25 Januari 2024',
                    subtotal: 17500000,
                    shipping: 500000,
                    discount: 1000000,
                    total: 17000000
                },
                customizations: {
                    coverColor: 'Putih dengan aksen emas',
                    coverMaterial: 'Kulit Asli Premium',
                    embossing: 'Logo PT Maju Bersama + Nama Perusahaan',
                    embossingColor: 'Emas',
                    fontStyle: 'Modern',
                    specialRequest: 'Untuk hadiah pernikahan karyawan, dengan packaging khusus dan kartu ucapan'
                },
                businessInfo: {
                    companyName: 'PT Maju Bersama',
                    taxNumber: '01.234.567.8-123.000',
                    poNumber: 'PO-2024-001',
                    contactPerson: 'Budi Santoso',
                    contactPhone: '+62 21-1234-5679'
                },
                notes: 'Mohon dikirim sebelum tanggal 25 Januari 2024'
            },
            'ORD-2024-004': {
                orderId: 'ORD-2024-004',
                orderType: 'Custom Order',
                customer: {
                    name: 'Fatimah Zahra',
                    email: 'fatimah.zahra@hotmail.com',
                    phone: '+62 814-1111-2222',
                    address: 'Jl. Asia Afrika No. 321, RT 007/RW 008, Kel. Braga, Kec. Sumur Bandung, Bandung, Jawa Barat 40111'
                },
                products: [
                    {
                        name: 'Al-Quran Standar',
                        category: 'Al-Quran Nyaman Tilawah',
                        sku: 'AQ-NT-004',
                        quantity: 2,
                        price: 125000,
                        total: 250000,
                        description: 'Al-Quran nyaman untuk tilawah, ukuran A5, hardcover biru'
                    }
                ],
                orderInfo: {
                    date: '17 Januari 2024',
                    time: '11:20 WIB',
                    status: 'Pending',
                    paymentMethod: 'Transfer Bank BRI',
                    paymentStatus: 'Menunggu Pembayaran',
                    shippingMethod: 'JNE Regular',
                    trackingNumber: null,
                    estimatedDelivery: null,
                    subtotal: 250000,
                    shipping: 15000,
                    discount: 0,
                    total: 265000
                },
                customizations: {
                    coverColor: 'Biru Navy',
                    coverMaterial: 'Hardcover Standar',
                    embossing: 'Nama: Fatimah Zahra',
                    embossingColor: 'Perak',
                    fontStyle: 'Standard',
                    specialRequest: 'Untuk hadiah ulang tahun, mohon dibungkus dengan kertas kado'
                },
                notes: 'Pembayaran akan dilakukan hari ini'
            },
            'ORD-2024-005': {
                orderId: 'ORD-2024-005',
                orderType: 'Business Order',
                customer: {
                    name: 'CV Sukses Mandiri',
                    email: 'order@suksesmandiri.com',
                    phone: '+62 22-8765-4321',
                    address: 'Jl. Pasteur No. 654, RT 009/RW 010, Kel. Pasteur, Kec. Sukajadi, Bandung, Jawa Barat 40161'
                },
                products: [
                    {
                        name: 'Al-Quran Terjemah',
                        category: 'Al-Quran Terjemah Perkata',
                        sku: 'AQ-TP-005',
                        quantity: 25,
                        price: 400000,
                        total: 10000000,
                        description: 'Al-Quran terjemah perkata dengan embossing logo, ukuran A5, hardcover premium'
                    }
                ],
                orderInfo: {
                    date: '16 Januari 2024',
                    time: '13:10 WIB',
                    status: 'Diproses',
                    paymentMethod: 'Transfer Bank BCA',
                    paymentStatus: 'Lunas',
                    shippingMethod: 'JNE Cargo',
                    trackingNumber: 'JNE1112223334',
                    estimatedDelivery: '23 Januari 2024',
                    subtotal: 10000000,
                    shipping: 300000,
                    discount: 500000,
                    total: 9800000
                },
                customizations: {
                    coverColor: 'Hitam dengan aksen emas',
                    coverMaterial: 'Kulit Sintetis Premium',
                    embossing: 'Logo CV Sukses Mandiri',
                    embossingColor: 'Emas',
                    fontStyle: 'Modern',
                    specialRequest: 'Untuk hadiah corporate event, dengan packaging mewah'
                },
                businessInfo: {
                    companyName: 'CV Sukses Mandiri',
                    taxNumber: '02.345.678.9-234.000',
                    poNumber: 'PO-2024-002',
                    contactPerson: 'Dewi Sartika',
                    contactPhone: '+62 22-8765-4322'
                },
                notes: 'Mohon dikirim dengan packaging yang rapi dan profesional'
            }
        };

        let currentDeleteOrderId = '';
        let currentStatusChangeOrderId = '';

        function showOrderDetail(orderId) {
            const order = orderDetails[orderId];
            if (!order) return;

            const content = `
                <div class="space-y-6">
                                         <!-- Order Header -->
                     <div class="bg-gray-50 rounded-lg p-4">
                         <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                             <div>
                                 <h4 class="text-sm font-medium text-gray-500">Order ID</h4>
                                 <p class="text-lg font-semibold text-gray-900">${order.orderId}</p>
                             </div>
                             <div>
                                 <h4 class="text-sm font-medium text-gray-500">Tipe Order</h4>
                                 <span class="inline-block px-2 py-1 text-xs font-medium rounded-full ${
                                     order.orderType === 'Business Order' ? 'bg-purple-100 text-purple-800' :
                                     order.orderType === 'Custom Order' ? 'bg-yellow-100 text-yellow-800' :
                                     'bg-blue-100 text-blue-800'
                                 }">${order.orderType}</span>
                             </div>
                            <div>
                                <h4 class="text-sm font-medium text-gray-500">Tanggal Order</h4>
                                <p class="text-lg font-semibold text-gray-900">${order.orderInfo.date}</p>
                            </div>
                            <div>
                                <h4 class="text-sm font-medium text-gray-500">Status</h4>
                                <span class="inline-block px-2 py-1 text-xs font-medium rounded-full ${
                                    order.orderInfo.status === 'Diproses' ? 'bg-green-100 text-green-800' :
                                    order.orderInfo.status === 'Dikirim' ? 'bg-gray-100 text-gray-800' :
                                    order.orderInfo.status === 'Selesai' ? 'bg-yellow-100 text-yellow-800' :
                                    'bg-yellow-100 text-yellow-800'
                                }">${order.orderInfo.status}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Customer Information -->
                    <div>
                        <h4 class="text-lg font-semibold text-gray-900 mb-3">Informasi Customer</h4>
                        <div class="bg-white border border-gray-200 rounded-lg p-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Nama</p>
                                    <p class="text-sm text-gray-900">${order.customer.name}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Email</p>
                                    <p class="text-sm text-gray-900">${order.customer.email}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Telepon</p>
                                    <p class="text-sm text-gray-900">${order.customer.phone}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Alamat</p>
                                    <p class="text-sm text-gray-900">${order.customer.address}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    ${order.businessInfo ? `
                    <!-- Business Information -->
                    <div>
                        <h4 class="text-lg font-semibold text-gray-900 mb-3">Informasi Bisnis</h4>
                        <div class="bg-white border border-gray-200 rounded-lg p-4">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Nama Perusahaan</p>
                                    <p class="text-sm text-gray-900">${order.businessInfo.companyName}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">NPWP</p>
                                    <p class="text-sm text-gray-900">${order.businessInfo.taxNumber}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Nomor PO</p>
                                    <p class="text-sm text-gray-900">${order.businessInfo.poNumber}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    ` : ''}

                    <!-- Products -->
                    <div>
                        <h4 class="text-lg font-semibold text-gray-900 mb-3">Produk</h4>
                        <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produk</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kategori</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Qty</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Harga</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    ${order.products.map(product => `
                                        <tr>
                                            <td class="px-4 py-3 text-sm text-gray-900">${product.name}</td>
                                            <td class="px-4 py-3 text-sm text-gray-900">${product.category}</td>
                                            <td class="px-4 py-3 text-sm text-gray-900">${product.quantity}</td>
                                            <td class="px-4 py-3 text-sm text-gray-900">Rp ${product.price.toLocaleString()}</td>
                                            <td class="px-4 py-3 text-sm text-gray-900">Rp ${product.total.toLocaleString()}</td>
                                        </tr>
                                    `).join('')}
                                </tbody>
                            </table>
                        </div>
                    </div>

                    ${order.customizations ? `
                    <!-- Customizations -->
                    <div>
                        <h4 class="text-lg font-semibold text-gray-900 mb-3">Kustomisasi</h4>
                        <div class="bg-white border border-gray-200 rounded-lg p-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Warna Cover</p>
                                    <p class="text-sm text-gray-900">${order.customizations.coverColor}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Material Cover</p>
                                    <p class="text-sm text-gray-900">${order.customizations.coverMaterial}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Embossing</p>
                                    <p class="text-sm text-gray-900">${order.customizations.embossing}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Permintaan Khusus</p>
                                    <p class="text-sm text-gray-900">${order.customizations.specialRequest}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    ` : ''}

                    <!-- Order Summary -->
                    <div>
                        <h4 class="text-lg font-semibold text-gray-900 mb-3">Ringkasan Order</h4>
                        <div class="bg-white border border-gray-200 rounded-lg p-4">
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Subtotal</span>
                                    <span class="text-sm font-medium text-gray-900">Rp ${order.orderInfo.subtotal.toLocaleString()}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Ongkos Kirim (${order.orderInfo.shippingMethod})</span>
                                    <span class="text-sm font-medium text-gray-900">Rp ${order.orderInfo.shipping.toLocaleString()}</span>
                                </div>
                                <div class="border-t pt-3">
                                    <div class="flex justify-between">
                                        <span class="text-base font-semibold text-gray-900">Total</span>
                                        <span class="text-base font-semibold text-gray-900">Rp ${order.orderInfo.total.toLocaleString()}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-4 pt-4 border-t">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <p class="text-sm font-medium text-gray-500">Metode Pembayaran</p>
                                        <p class="text-sm text-gray-900">${order.orderInfo.paymentMethod}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-500">Metode Pengiriman</p>
                                        <p class="text-sm text-gray-900">${order.orderInfo.shippingMethod}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;

            document.getElementById('orderDetailContent').innerHTML = content;
            document.getElementById('orderDetailModal').classList.remove('hidden');
        }

        function closeOrderDetail() {
            document.getElementById('orderDetailModal').classList.add('hidden');
        }

        function showDeleteOrder(orderId) {
            currentDeleteOrderId = orderId;
            document.getElementById('deleteOrderId').textContent = orderId;
            document.getElementById('cancelReason').value = '';
            document.getElementById('deleteOrderModal').classList.remove('hidden');
        }

        function closeDeleteOrder() {
            document.getElementById('deleteOrderModal').classList.add('hidden');
            currentDeleteOrderId = '';
        }

        function confirmDeleteOrder() {
            const reason = document.getElementById('cancelReason').value.trim();
            if (!reason) {
                alert('Mohon isi alasan pembatalan pesanan');
                return;
            }

            // Here you would typically send the cancellation request to the server
            console.log(`Cancelling order ${currentDeleteOrderId} with reason: ${reason}`);
            
            // Show success message
            alert(`Pesanan ${currentDeleteOrderId} berhasil dibatalkan`);
            
            closeDeleteOrder();
        }

        function showStatusChange(orderId, currentStatus) {
            currentStatusChangeOrderId = orderId;
            document.getElementById('statusChangeOrderId').textContent = orderId;
            document.getElementById('newStatus').value = '';
            document.getElementById('statusNote').value = '';
            
            // Set current status badge
            const currentStatusElement = document.getElementById('currentStatus');
            currentStatusElement.textContent = currentStatus;
            currentStatusElement.className = 'inline-block px-2 py-1 text-xs font-medium rounded-full ' + 
                (currentStatus === 'Diproses' ? 'bg-green-100 text-green-800' :
                 currentStatus === 'Dikirim' ? 'bg-gray-100 text-gray-800' :
                 currentStatus === 'Selesai' ? 'bg-yellow-100 text-yellow-800' :
                 currentStatus === 'Pending' ? 'bg-yellow-100 text-yellow-800' :
                 'bg-red-100 text-red-800');
            
            document.getElementById('statusChangeModal').classList.remove('hidden');
        }

        function closeStatusChange() {
            document.getElementById('statusChangeModal').classList.add('hidden');
            currentStatusChangeOrderId = '';
        }

        function confirmStatusChange() {
            const newStatus = document.getElementById('newStatus').value;
            const note = document.getElementById('statusNote').value.trim();
            
            if (!newStatus) {
                alert('Mohon pilih status baru');
                return;
            }

            // Here you would typically send the status change request to the server
            console.log(`Changing status of order ${currentStatusChangeOrderId} to ${newStatus} with note: ${note}`);
            
            // Show success message
            alert(`Status pesanan ${currentStatusChangeOrderId} berhasil diubah menjadi ${newStatus}`);
            
            // Update the status in the table (in a real app, this would be done via AJAX)
            updateOrderStatusInTable(currentStatusChangeOrderId, newStatus);
            
            closeStatusChange();
        }

        function updateOrderStatusInTable(orderId, newStatus) {
            // Find the status cell in the table and update it
            const rows = document.querySelectorAll('tbody tr');
            rows.forEach(row => {
                const actionCell = row.querySelector('td:last-child');
                if (actionCell) {
                    const detailButton = actionCell.querySelector('button[onclick*="' + orderId + '"]');
                    if (detailButton) {
                        const statusCell = row.querySelector('td:nth-child(5)'); // Status column
                        if (statusCell) {
                            const statusBadge = statusCell.querySelector('span');
                            if (statusBadge) {
                                statusBadge.textContent = newStatus;
                                statusBadge.className = 'bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-medium ' + 
                                    (newStatus === 'Diproses' ? 'bg-green-100 text-green-800' :
                                     newStatus === 'Dikirim' ? 'bg-gray-100 text-gray-800' :
                                     newStatus === 'Selesai' ? 'bg-yellow-100 text-yellow-800' :
                                     newStatus === 'Pending' ? 'bg-yellow-100 text-yellow-800' :
                                     'bg-red-100 text-red-800');
                            }
                        }
                    }
                }
            });
        }

        // Close modals when clicking outside
        document.addEventListener('click', function(event) {
            if (event.target.classList.contains('fixed')) {
                closeOrderDetail();
                closeDeleteOrder();
                closeStatusChange();
            }
        });
    </script>
</x-admin-layout>