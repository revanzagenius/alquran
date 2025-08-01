<x-app-layout>
    <!-- Main Content -->
    <div class="bg-gray-50 min-h-screen py-8">
        <div class="max-w-4xl mx-auto px-4">
            <!-- Header Section -->
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Formulir Pembelian B2B</h1>
                <p class="text-gray-600">Pembelian Grosir - Lebih dari 100 pcs - Khusus Instansi</p>
            </div>

            <!-- Information Note -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-8">
                <div class="flex items-start">
                    <svg class="h-5 w-5 text-blue-600 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div>
                        <h3 class="text-sm font-medium text-blue-800 mb-1">Informasi Penting</h3>
                        <p class="text-sm text-blue-700">
                            Formulir ini diperuntukkan bagi instansi yang ingin memesan Al-Quran dalam jumlah besar (minimal 100 pcs). 
                            Tim kami akan menghubungi Anda untuk detail harga dan kustomisasi.
                        </p>
                    </div>
                </div>
            </div>

            <!-- B2B Form -->
            <form class="space-y-6">
                <!-- 1. Informasi Instansi -->
                <div class="bg-white rounded-lg shadow-sm">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                            </div>
                            <h2 class="text-lg font-semibold text-gray-900">Informasi Instansi</h2>
                        </div>
                    </div>
                    
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Nama Instansi -->
                            <div class="md:col-span-2">
                                <label for="institutionName" class="block text-sm font-medium text-gray-700 mb-2">
                                    Nama Instansi <span class="text-red-500">*</span>
                                </label>
                                <input type="text" id="institutionName" name="institutionName" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors"
                                       placeholder="Nama lengkap instansi">
                            </div>

                            <!-- Jenis Instansi -->
                            <div class="md:col-span-2">
                                <label for="institutionType" class="block text-sm font-medium text-gray-700 mb-2">
                                    Jenis Instansi
                                </label>
                                <select id="institutionType" name="institutionType"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors">
                                    <option value="">Pilih jenis instansi</option>
                                    <option value="sekolah">Sekolah/Madrasah</option>
                                    <option value="universitas">Universitas/Perguruan Tinggi</option>
                                    <option value="masjid">Masjid/Musholla</option>
                                    <option value="perusahaan">Perusahaan</option>
                                    <option value="pemerintah">Instansi Pemerintah</option>
                                    <option value="yayasan">Yayasan</option>
                                    <option value="lainnya">Lainnya</option>
                                </select>
                            </div>

                            <!-- Alamat Lengkap -->
                            <div class="md:col-span-2">
                                <label for="institutionAddress" class="block text-sm font-medium text-gray-700 mb-2">
                                    Alamat Lengkap
                                </label>
                                <div class="relative">
                                    <textarea id="institutionAddress" name="institutionAddress" rows="3"
                                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors"
                                              placeholder="Alamat lengkap instansi"></textarea>
                                    <div class="absolute top-3 right-3">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                    </div>
                                </div>
                            </div>

                            <!-- Kota -->
                            <div>
                                <label for="city" class="block text-sm font-medium text-gray-700 mb-2">
                                    Kota
                                </label>
                                <input type="text" id="city" name="city"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors"
                                       placeholder="Kota">
                            </div>

                            <!-- Kode Pos -->
                            <div>
                                <label for="postalCode" class="block text-sm font-medium text-gray-700 mb-2">
                                    Kode Pos
                                </label>
                                <input type="text" id="postalCode" name="postalCode"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors"
                                       placeholder="Kode pos">
                            </div>

                            <!-- Telepon Instansi -->
                            <div>
                                <label for="institutionPhone" class="block text-sm font-medium text-gray-700 mb-2">
                                    Telepon Instansi
                                </label>
                                <input type="tel" id="institutionPhone" name="institutionPhone"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors"
                                       placeholder="Nomor telepon">
                            </div>

                            <!-- Email Instansi -->
                            <div>
                                <label for="institutionEmail" class="block text-sm font-medium text-gray-700 mb-2">
                                    Email Instansi
                                </label>
                                <input type="email" id="institutionEmail" name="institutionEmail"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors"
                                       placeholder="Email instansi">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2. Informasi Kontak Person -->
                <div class="bg-white rounded-lg shadow-sm">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <h2 class="text-lg font-semibold text-gray-900">Informasi Kontak Person</h2>
                        </div>
                    </div>
                    
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Nama Kontak Person -->
                            <div class="md:col-span-2">
                                <label for="contactName" class="block text-sm font-medium text-gray-700 mb-2">
                                    Nama Kontak Person <span class="text-red-500">*</span>
                                </label>
                                <input type="text" id="contactName" name="contactName" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors"
                                       placeholder="Nama lengkap PIC">
                            </div>

                            <!-- Jabatan -->
                            <div>
                                <label for="position" class="block text-sm font-medium text-gray-700 mb-2">
                                    Jabatan
                                </label>
                                <input type="text" id="position" name="position"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors"
                                       placeholder="Jabatan/posisi">
                            </div>

                            <!-- Telepon Kontak Person -->
                            <div>
                                <label for="contactPhone" class="block text-sm font-medium text-gray-700 mb-2">
                                    Telepon Kontak Person
                                </label>
                                <input type="tel" id="contactPhone" name="contactPhone"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors"
                                       placeholder="Nomor HP/WA">
                            </div>

                            <!-- Email Kontak Person -->
                            <div class="md:col-span-2">
                                <label for="contactEmail" class="block text-sm font-medium text-gray-700 mb-2">
                                    Email Kontak Person
                                </label>
                                <input type="email" id="contactEmail" name="contactEmail"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors"
                                       placeholder="Email pribadi">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3. Informasi Pesanan -->
                <div class="bg-white rounded-lg shadow-sm">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13l2.5 5m6-5v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6m8 0V9a2 2 0 00-2-2H9a2 2 0 00-2 2v4.01"></path>
                                </svg>
                            </div>
                            <h2 class="text-lg font-semibold text-gray-900">Informasi Pesanan</h2>
                        </div>
                    </div>
                    
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Jenis Produk -->
                            <div>
                                <label for="productType" class="block text-sm font-medium text-gray-700 mb-2">
                                    Jenis Produk
                                </label>
                                <select id="productType" name="productType"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors">
                                    <option value="">Pilih jenis produk</option>
                                    <option value="terjemah">Al-Quran Terjemah Perkata</option>
                                    <option value="latin">Al-Quran Latin Perkata</option>
                                    <option value="tajwid">Al-Quran Tajwid & Terjemah</option>
                                    <option value="tilawah">Al-Quran Nyaman Tilawah</option>
                                </select>
                            </div>

                            <!-- Jumlah Pesanan -->
                            <div>
                                <label for="orderQuantity" class="block text-sm font-medium text-gray-700 mb-2">
                                    Jumlah Pesanan <span class="text-red-500">*</span>
                                </label>
                                <input type="number" id="orderQuantity" name="orderQuantity" min="100" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors"
                                       placeholder="Minimal 100 pcs">
                            </div>

                            <!-- Customization yang Diinginkan -->
                            <div class="md:col-span-2">
                                <label for="customization" class="block text-sm font-medium text-gray-700 mb-2">
                                    Customization yang Diinginkan
                                </label>
                                <div class="relative">
                                    <textarea id="customization" name="customization" rows="3"
                                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors"
                                              placeholder="Jelaskan customization yang diinginkan (logo, cover, warna, dll)"></textarea>
                                    <div class="absolute top-3 right-3">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                    </div>
                                </div>
                            </div>

                            <!-- Catatan Tambahan -->
                            <div class="md:col-span-2">
                                <label for="additionalNotes" class="block text-sm font-medium text-gray-700 mb-2">
                                    Catatan Tambahan
                                </label>
                                <div class="relative">
                                    <textarea id="additionalNotes" name="additionalNotes" rows="3"
                                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors"
                                              placeholder="Catatan tambahan, deadline, atau permintaan khusus lainnya"></textarea>
                                    <div class="absolute top-3 right-3">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 4. Dokumen Pendukung -->
                <div class="bg-white rounded-lg shadow-sm">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <h2 class="text-lg font-semibold text-gray-900">Dokumen Pendukung (Opsional)</h2>
                        </div>
                    </div>
                    
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- NPWP -->
                            <div>
                                <label for="npwp" class="block text-sm font-medium text-gray-700 mb-2">
                                    NPWP
                                </label>
                                <input type="text" id="npwp" name="npwp"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors"
                                       placeholder="Nomor NPWP (jika ada)">
                            </div>

                            <!-- Nomor Izin Usaha -->
                            <div>
                                <label for="businessLicense" class="block text-sm font-medium text-gray-700 mb-2">
                                    Nomor Izin Usaha
                                </label>
                                <input type="text" id="businessLicense" name="businessLicense"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors"
                                       placeholder="NIB/SIUP/dll (jika ada)">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex justify-center pt-6">
                    <button type="submit" 
                            class="bg-green-600 hover:bg-green-700 text-white px-8 py-4 rounded-lg font-medium transition-colors flex items-center text-lg">
                        <svg class="h-6 w-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Kirim Formulir B2B
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>