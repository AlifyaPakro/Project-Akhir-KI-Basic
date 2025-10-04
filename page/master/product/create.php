<?php
require_once __DIR__ . '/../../../system/database.php';
?>

<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Tambah Buku</h1>
            <p class="text-gray-600 mt-1">Tambahkan buku baru ke katalog</p>
        </div>
        <a href="dashboard.php?view=master/product/index" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-xl transition-colors duration-200 flex items-center space-x-2">
            <i class="fas fa-arrow-left"></i>
            <span>Kembali</span>
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl p-8 border border-gray-200/50 max-w-4xl">
        <form action="<?= BASE_URL ?>actions/product/create.php" method="POST" enctype="multipart/form-data" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-gray-700">
                        <i class="fas fa-book mr-2 text-blue-500"></i>Judul Buku
                    </label>
                    <input type="text" name="name" required 
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 bg-gray-50/50"
                           placeholder="Masukkan judul buku">
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-gray-700">
                        <i class="fas fa-tags mr-2 text-green-500"></i>Kategori Buku
                    </label>
                    <select name="category_id" required 
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 bg-gray-50/50">
                        <option value="">-- Pilih Kategori Buku --</option>
                        <?php
                        $cats = $conn->query("SELECT * FROM categories ORDER BY name ASC");
                        while ($c = $cats->fetch_assoc()) {
                            echo "<option value='{$c['id']}'>{$c['name']}</option>";
                        }
                        ?>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-gray-700">
                        <i class="fas fa-dollar-sign mr-2 text-yellow-500"></i>Harga (Rp)
                    </label>
                    <input type="number" name="price" required 
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 bg-gray-50/50"
                           placeholder="0">
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-gray-700">
                        <i class="fas fa-boxes mr-2 text-purple-500"></i>Stok
                    </label>
                    <input type="number" name="stock" required 
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 bg-gray-50/50"
                           placeholder="0">
                </div>
            </div>

            <div class="space-y-2">
                <label class="block text-sm font-semibold text-gray-700">
                    <i class="fas fa-image mr-2 text-indigo-500"></i>Cover Buku
                </label>
                <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-blue-400 transition-colors duration-200">
                    <input type="file" name="image" accept="image/*" 
                           class="hidden" id="image-upload">
                    <label for="image-upload" class="cursor-pointer">
                        <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-4"></i>
                        <p class="text-gray-600 font-medium">Klik untuk upload gambar</p>
                        <p class="text-gray-400 text-sm">PNG, JPG, JPEG (Max 5MB)</p>
                    </label>
                </div>
            </div>
            
            <div class="flex items-center space-x-4 pt-4">
                <button type="submit" 
                        class="bg-gradient-to-r from-green-600 to-emerald-600 text-white px-8 py-3 rounded-xl font-semibold hover:from-green-700 hover:to-emerald-700 transform hover:scale-[1.02] transition-all duration-200 shadow-lg hover:shadow-xl flex items-center space-x-2">
                    <i class="fas fa-save"></i>
                    <span>Simpan Buku</span>
                </button>
                <a href="dashboard.php?view=master/product/index" 
                   class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-3 rounded-xl font-medium transition-colors duration-200">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

