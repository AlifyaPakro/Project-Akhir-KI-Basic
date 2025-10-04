<?php
require_once __DIR__ . '/../../../system/database.php';
?>

<div class="space-y-6">
    <!-- Notifications -->
    <?php if (isset($_GET['success'])): ?>
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl flex items-center space-x-2">
            <i class="fas fa-check-circle"></i>
            <span><?= htmlspecialchars($_GET['success']) ?></span>
        </div>
    <?php endif; ?>
    
    <?php if (isset($_GET['error'])): ?>
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl flex items-center space-x-2">
            <i class="fas fa-exclamation-triangle"></i>
            <span><?= htmlspecialchars($_GET['error']) ?></span>
        </div>
    <?php endif; ?>

    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Daftar Buku</h1>
            <p class="text-gray-600 mt-1">Kelola katalog buku toko</p>
        </div>
        <a href="dashboard.php?view=master/product/create" 
           class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-6 py-3 rounded-xl font-semibold hover:from-indigo-700 hover:to-purple-700 transform hover:scale-[1.02] transition-all duration-200 shadow-lg hover:shadow-xl flex items-center space-x-2">
            <i class="fas fa-plus"></i>
            <span>Tambah Buku</span>
        </a>
    </div>

    <!-- Table Card -->
    <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl border border-gray-200/50 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                    <tr>
                        <th class="py-4 px-6 text-left text-sm font-semibold text-gray-700">Cover</th>
                        <th class="py-4 px-6 text-left text-sm font-semibold text-gray-700">Judul Buku</th>
                        <th class="py-4 px-6 text-left text-sm font-semibold text-gray-700">Kategori</th>
                        <th class="py-4 px-6 text-left text-sm font-semibold text-gray-700">Harga</th>
                        <th class="py-4 px-6 text-left text-sm font-semibold text-gray-700">Stok</th>
                        <th class="py-4 px-6 text-left text-sm font-semibold text-gray-700">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php
                    $result = $conn->query("SELECT p.*, c.name AS category_name 
                                            FROM products p 
                                            LEFT JOIN categories c ON p.category_id = c.id 
                                            WHERE p.is_active=1 ORDER BY p.id DESC");
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()):
                    ?>
                    <tr class="hover:bg-gray-50/50 transition-colors duration-200">
                        <td class="py-4 px-6">
                            <?php if ($row['image']): ?>
                                <img src="<?= BASE_URL . $row['image'] ?>" 
                                     class="h-16 w-16 object-cover rounded-xl shadow-sm">
                            <?php else: ?>
                                <div class="h-16 w-16 bg-gray-100 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-book text-gray-400 text-xl"></i>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td class="py-4 px-6">
                            <div>
                                <p class="font-medium text-gray-800"><?= htmlspecialchars($row['name']) ?></p>
                                <p class="text-sm text-gray-500">ID: #<?= $row['id'] ?></p>
                            </div>
                        </td>
                        <td class="py-4 px-6">
                            <span class="bg-orange-100 text-orange-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                                <?= htmlspecialchars($row['category_name']) ?>
                            </span>
                        </td>
                        <td class="py-4 px-6">
                            <span class="font-semibold text-green-600">Rp <?= number_format($row['price'], 0, ',', '.') ?></span>
                        </td>
                        <td class="py-4 px-6">
                            <span class="bg-purple-100 text-purple-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                                <?= $row['stock'] ?> item
                            </span>
                        </td>
                        <td class="py-4 px-6">
                            <div class="flex items-center space-x-3">
                                <a href="dashboard.php?view=master/product/update&id=<?= $row['id'] ?>" 
                                   class="bg-blue-100 hover:bg-blue-200 text-blue-700 px-3 py-1.5 rounded-lg text-sm font-medium transition-colors duration-200 flex items-center space-x-1">
                                    <i class="fas fa-edit text-xs"></i>
                                    <span>Edit</span>
                                </a>
                                <a href="<?= BASE_URL ?>actions/product/delete.php?id=<?= $row['id'] ?>" 
                                   class="bg-red-100 hover:bg-red-200 text-red-700 px-3 py-1.5 rounded-lg text-sm font-medium transition-colors duration-200 flex items-center space-x-1"
                                   onclick="return confirm('Yakin hapus buku ini?')">
                                    <i class="fas fa-trash text-xs"></i>
                                    <span>Hapus</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php 
                        endwhile;
                    } else {
                        echo "<tr>
                                <td colspan='6' class='py-12 text-center'>
                                    <div class='flex flex-col items-center space-y-3'>
                                        <i class='fas fa-book text-gray-300 text-4xl'></i>
                                        <p class='text-gray-500 font-medium'>Belum ada buku</p>
                                        <p class='text-gray-400 text-sm'>Tambahkan buku pertama ke katalog</p>
                                    </div>
                                </td>
                              </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
