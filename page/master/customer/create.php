<?php
require_once __DIR__ . '/../../../system/database.php';
?>

<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Tambah Customer</h1>
            <p class="text-gray-600 mt-1">Tambahkan customer baru ke database</p>
        </div>
        <a href="dashboard.php?view=master/customer/index" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-xl transition-colors duration-200 flex items-center space-x-2">
            <i class="fas fa-arrow-left"></i>
            <span>Kembali</span>
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl p-8 border border-gray-200/50 max-w-2xl">
        <form action="<?= BASE_URL ?>actions/customer/create.php" method="POST" class="space-y-6">
            <div class="space-y-2">
                <label class="block text-sm font-semibold text-gray-700">
                    <i class="fas fa-user mr-2 text-blue-500"></i>Nama Lengkap
                </label>
                <input type="text" name="name" required 
                       class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 bg-gray-50/50"
                       placeholder="Masukkan nama lengkap">
            </div>
            
            <div class="space-y-2">
                <label class="block text-sm font-semibold text-gray-700">
                    <i class="fas fa-phone mr-2 text-green-500"></i>Nomor Telepon
                </label>
                <input type="text" name="phone" required 
                       class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 bg-gray-50/50"
                       placeholder="08xxxxxxxxxx">
            </div>
            
            <div class="space-y-2">
                <label class="block text-sm font-semibold text-gray-700">
                    <i class="fas fa-map-marker-alt mr-2 text-purple-500"></i>Alamat
                </label>
                <textarea name="address" required rows="4"
                          class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 bg-gray-50/50 resize-none"
                          placeholder="Masukkan alamat lengkap"></textarea>
            </div>
            
            <div class="flex items-center space-x-4 pt-4">
                <button type="submit" 
                        class="bg-gradient-to-r from-green-600 to-emerald-600 text-white px-8 py-3 rounded-xl font-semibold hover:from-green-700 hover:to-emerald-700 transform hover:scale-[1.02] transition-all duration-200 shadow-lg hover:shadow-xl flex items-center space-x-2">
                    <i class="fas fa-save"></i>
                    <span>Simpan Customer</span>
                </button>
                <a href="dashboard.php?view=master/customer/index" 
                   class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-3 rounded-xl font-medium transition-colors duration-200">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
