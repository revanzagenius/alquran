<x-admin-layout>
    <!-- Main Content -->
    <div class="lg:ml-64 bg-gray-50 min-h-screen">
        <!-- Header Section -->
        <div class="bg-white shadow-sm border-b">
            <div class="px-6 py-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">Kelola Pengguna</h1>
                        <p class="text-gray-600">Daftar semua pengguna Al-Quran Store</p>
                    </div>
                    <div class="flex items-center space-x-3">
                        <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center">
                            <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Export
                        </button>
                        <button class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center">
                            <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Tambah Pengguna
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search and Filter Section -->
        <div class="px-6 py-6">
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <!-- Search -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Cari Pengguna</label>
                        <div class="relative">
                            <input type="text" placeholder="Cari berdasarkan nama, email, atau nomor telepon..." 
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
                            <option value="active">Aktif</option>
                            <option value="inactive">Tidak Aktif</option>
                            <option value="suspended">Ditangguhkan</option>
                        </select>
                    </div>

                    <!-- Role Filter -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Role</label>
                        <select class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                            <option value="">Semua Role</option>
                            <option value="customer">Customer</option>
                            <option value="admin">Admin</option>
                            <option value="moderator">Moderator</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Users Table -->
        <div class="px-6 pb-6">
            <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                <!-- Table Header -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-gray-900">Daftar Pengguna (2,847 pengguna)</h2>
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
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pengguna</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Telepon</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bergabung</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <!-- User 1 -->
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-10 w-10 bg-green-100 rounded-full flex items-center justify-center mr-4">
                                            <span class="text-sm font-semibold text-green-800">AR</span>
                                        </div>
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">Ahmad Ridwan</div>
                                            <div class="text-sm text-gray-500">ID: USR-001</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">ahmad.ridwan@email.com</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">+62 812-3456-7890</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs font-medium">Customer</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">15 Jan 2024</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex items-center space-x-2">
                                        <button onclick="showUserDetail('USR-001')" class="text-blue-600 hover:text-blue-900">Detail</button>
                                        <button onclick="showUserDelete('USR-001')" class="text-red-600 hover:text-red-900">Hapus</button>
                                    </div>
                                </td>
                            </tr>

                            <!-- User 2 -->
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-10 w-10 bg-purple-100 rounded-full flex items-center justify-center mr-4">
                                            <span class="text-sm font-semibold text-purple-800">SF</span>
                                        </div>
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">Siti Fatimah</div>
                                            <div class="text-sm text-gray-500">ID: USR-002</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">siti.fatimah@email.com</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">+62 813-4567-8901</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs font-medium">Customer</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">10 Jan 2024</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex items-center space-x-2">
                                        <button onclick="showUserDetail('USR-002')" class="text-blue-600 hover:text-blue-900">Detail</button>
                                        <button onclick="showUserDelete('USR-002')" class="text-red-600 hover:text-red-900">Hapus</button>
                                    </div>
                                </td>
                            </tr>

                            <!-- User 3 -->
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-10 w-10 bg-yellow-100 rounded-full flex items-center justify-center mr-4">
                                            <span class="text-sm font-semibold text-yellow-800">MH</span>
                                        </div>
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">Muhammad Hasan</div>
                                            <div class="text-sm text-gray-500">ID: USR-003</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">muhammad.hasan@email.com</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">+62 814-5678-9012</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs font-medium">Customer</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">08 Jan 2024</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex items-center space-x-2">
                                        <button onclick="showUserDetail('USR-003')" class="text-blue-600 hover:text-blue-900">Detail</button>
                                        <button onclick="showUserDelete('USR-003')" class="text-red-600 hover:text-red-900">Hapus</button>
                                    </div>
                                </td>
                            </tr>

                            <!-- User 4 -->
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-10 w-10 bg-pink-100 rounded-full flex items-center justify-center mr-4">
                                            <span class="text-sm font-semibold text-pink-800">FZ</span>
                                        </div>
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">Fatimah Zahra</div>
                                            <div class="text-sm text-gray-500">ID: USR-004</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">fatimah.zahra@email.com</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">+62 815-6789-0123</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs font-medium">Customer</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">05 Jan 2024</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex items-center space-x-2">
                                        <button onclick="showUserDetail('USR-004')" class="text-blue-600 hover:text-blue-900">Detail</button>
                                        <button onclick="showUserDelete('USR-004')" class="text-red-600 hover:text-red-900">Hapus</button>
                                    </div>
                                </td>
                            </tr>

                            <!-- User 5 -->
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-10 w-10 bg-indigo-100 rounded-full flex items-center justify-center mr-4">
                                            <span class="text-sm font-semibold text-indigo-800">AR</span>
                                        </div>
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">Ali Rahman</div>
                                            <div class="text-sm text-gray-500">ID: USR-005</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">ali.rahman@email.com</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">+62 816-7890-1234</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs font-medium">Customer</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">03 Jan 2024</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex items-center space-x-2">
                                        <button onclick="showUserDetail('USR-005')" class="text-blue-600 hover:text-blue-900">Detail</button>
                                        <button onclick="showUserDelete('USR-005')" class="text-red-600 hover:text-red-900">Hapus</button>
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
                            Menampilkan <span class="font-medium">1</span> sampai <span class="font-medium">5</span> dari <span class="font-medium">2,847</span> hasil
                        </div>
                        <div class="flex items-center space-x-2">
                            <button class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
                                Sebelumnya
                            </button>
                            <button class="px-3 py-2 text-sm font-medium text-white bg-green-600 border border-green-600 rounded-lg">1</button>
                            <button class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">2</button>
                            <button class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">3</button>
                            <span class="px-3 py-2 text-sm text-gray-500">...</span>
                            <button class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">570</button>
                            <button class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                                Selanjutnya
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- User Detail Modal -->
    <div id="userDetailModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full">
                <!-- Modal Header -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900">Detail Pengguna</h3>
                        <button onclick="closeUserDetail()" class="text-gray-400 hover:text-gray-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Modal Content -->
                <div class="px-6 py-4">
                    <div id="userDetailContent">
                        <!-- Content will be loaded dynamically -->
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="px-6 py-4 border-t border-gray-200 flex items-center justify-end space-x-3">
                    <button onclick="closeUserDetail()" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- User Delete Modal -->
    <div id="userDeleteModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
                <!-- Modal Header -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900">Hapus Pengguna</h3>
                        <button onclick="closeUserDelete()" class="text-gray-400 hover:text-gray-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Modal Content -->
                <div class="px-6 py-4">
                    <div class="mb-4">
                        <p class="text-sm text-gray-600 mb-4">Apakah Anda yakin ingin menghapus pengguna <span id="deleteUserId" class="font-medium text-gray-900"></span>?</p>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Alasan Penghapusan *</label>
                        <textarea id="deleteReason" rows="3" placeholder="Tuliskan alasan penghapusan pengguna..." 
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"></textarea>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="px-6 py-4 border-t border-gray-200 flex items-center justify-end space-x-3">
                    <button onclick="closeUserDelete()" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                        Batal
                    </button>
                    <button onclick="confirmUserDelete()" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium transition-colors">
                        Hapus Pengguna
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentDeleteUserId = '';

        function showUserDetail(userId) {
            // Sample user data - in real app, this would come from API
            const userData = {
                'USR-001': {
                    name: 'Ahmad Ridwan',
                    email: 'ahmad.ridwan@email.com',
                    phone: '+62 812-3456-7890',
                    role: 'Customer',
                    joinDate: '15 Jan 2024',
                    address: 'Jl. Sudirman No. 123, Jakarta Pusat',
                    totalOrders: 12,
                    totalSpent: 'Rp 2.450.000',
                },
                'USR-002': {
                    name: 'Siti Fatimah',
                    email: 'siti.fatimah@email.com',
                    phone: '+62 813-4567-8901',
                    role: 'Customer',
                    joinDate: '10 Jan 2024',
                    address: 'Jl. Thamrin No. 45, Jakarta Pusat',
                    totalOrders: 0,
                    totalSpent: 'Rp 0',
                }
            };

            const user = userData[userId] || {
                name: 'User ' + userId,
                email: 'user@email.com',
                phone: '+62 800-0000-0000',
                role: 'Customer',
                joinDate: '01 Jan 2024',
                address: 'Alamat tidak tersedia',
                totalOrders: 0,
                totalSpent: 'Rp 0',
            };

            const content = `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h4 class="text-lg font-semibold text-gray-900 mb-4">Informasi Dasar</h4>
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                                <p class="text-sm text-gray-900">${user.name}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Email</label>
                                <p class="text-sm text-gray-900">${user.email}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nomor Telepon</label>
                                <p class="text-sm text-gray-900">${user.phone}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Alamat</label>
                                <p class="text-sm text-gray-900">${user.address}</p>
                            </div>
                        </div>
                    </div>
                    <div>
                        <h4 class="text-lg font-semibold text-gray-900 mb-4">Informasi Akun</h4>
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Role</label>
                                <span class="inline-block px-2 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-800">${user.role}</span>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Bergabung Sejak</label>
                                <p class="text-sm text-gray-900">${user.joinDate}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <h4 class="text-lg font-semibold text-gray-900 mb-4">Statistik Pengguna</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <p class="text-sm font-medium text-gray-700">Total Pesanan</p>
                            <p class="text-2xl font-bold text-gray-900">${user.totalOrders}</p>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <p class="text-sm font-medium text-gray-700">Total Pengeluaran</p>
                            <p class="text-2xl font-bold text-gray-900">${user.totalSpent}</p>
                        </div>
                    </div>
                </div>
            `;

            document.getElementById('userDetailContent').innerHTML = content;
            document.getElementById('userDetailModal').classList.remove('hidden');
        }

        function closeUserDetail() {
            document.getElementById('userDetailModal').classList.add('hidden');
        }

        function showUserEdit(userId) {
            // Redirect to edit page or show edit modal
            alert(`Edit user ${userId} - Redirect to edit page`);
        }

        function showUserDelete(userId) {
            currentDeleteUserId = userId;
            document.getElementById('deleteUserId').textContent = userId;
            document.getElementById('deleteReason').value = '';
            document.getElementById('userDeleteModal').classList.remove('hidden');
        }

        function closeUserDelete() {
            document.getElementById('userDeleteModal').classList.add('hidden');
            currentDeleteUserId = '';
        }

        function confirmUserDelete() {
            const reason = document.getElementById('deleteReason').value.trim();
            if (!reason) {
                alert('Mohon isi alasan penghapusan pengguna');
                return;
            }

            // Here you would typically send the deletion request to the server
            console.log(`Deleting user ${currentDeleteUserId} with reason: ${reason}`);
            
            // Show success message
            alert(`Pengguna ${currentDeleteUserId} berhasil dihapus`);
            
            closeUserDelete();
        }

        // Close modals when clicking outside
        document.addEventListener('click', function(event) {
            if (event.target.classList.contains('fixed')) {
                closeUserDetail();
                closeUserDelete();
            }
        });
    </script>
</x-admin-layout>