<?php
require_once __DIR__ . '/../../../system/database.php';
?>

<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Tambah Kategori Buku</h1>
            <p class="text-gray-600 mt-1">Tambahkan kategori baru untuk mengorganisir buku</p>
        </div>
        <a href="dashboard.php?view=master/category/index" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-xl transition-colors duration-200 flex items-center space-x-2">
            <i class="fas fa-arrow-left"></i>
            <span>Kembali</span>
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl p-8 border border-gray-200/50 max-w-2xl">
        <form action="<?= BASE_URL ?>actions/category/create.php" method="POST" class="space-y-6">
            <div class="space-y-2">
                <label class="block text-sm font-semibold text-gray-700">
                    <i class="fas fa-tags mr-2 text-orange-500"></i>Nama Kategori Buku
                </label>
                <input type="text" name="name" required 
                       class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 bg-gray-50/50"
                       placeholder="Contoh: Novel, Komik, Buku Pelajaran">
            </div>
            
            <div class="flex items-center space-x-4 pt-4">
                <button type="submit" 
                        class="bg-gradient-to-r from-green-600 to-emerald-600 text-white px-8 py-3 rounded-xl font-semibold hover:from-green-700 hover:to-emerald-700 transform hover:scale-[1.02] transition-all duration-200 shadow-lg hover:shadow-xl flex items-center space-x-2">
                    <i class="fas fa-save"></i>
                    <span>Simpan Kategori</span>
                </button>
                <a href="dashboard.php?view=master/category/index" 
                   class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-3 rounded-xl font-medium transition-colors duration-200">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
