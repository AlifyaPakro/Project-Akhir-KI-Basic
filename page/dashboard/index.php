<?php
require_once dirname(__DIR__, 2) . '/system/app.php';
require_once dirname(__DIR__, 2) . '/system/database.php';

$pdo = $GLOBALS['pdo'] ?? connection();

// Ambil data summary
$totalCustomer = $pdo->query("SELECT COUNT(*) AS total FROM customers")->fetch()['total'] ?? 0;
$totalProduct  = $pdo->query("SELECT COUNT(*) AS total FROM products")->fetch()['total'] ?? 0;
$totalOrder    = $pdo->query("SELECT COUNT(*) AS total FROM orders")->fetch()['total'] ?? 0;

// Ambil transaksi terbaru
$stmt = $pdo->query("
    SELECT o.*, c.name AS customer_name 
    FROM orders o
    LEFT JOIN customers c ON o.customer_id = c.id
    ORDER BY o.id DESC LIMIT 5
");
$orders = $stmt->fetchAll();
?>

<div class="space-y-8">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-4xl font-bold text-gray-800 mb-2">Dashboard</h1>
            <p class="text-gray-600">Selamat datang di sistem manajemen Toko Buku Alifya</p>
        </div>
        <div class="flex items-center space-x-2 text-sm text-gray-500">
            <i class="fas fa-calendar-alt"></i>
            <span><?= date('d M Y, H:i') ?></span>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Total Customer -->
        <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl p-6 border border-gray-200/50 hover:shadow-2xl transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Customer</p>
                    <p class="text-3xl font-bold text-blue-600 mt-2"><?= htmlspecialchars($totalCustomer) ?></p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-users text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Produk -->
        <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl p-6 border border-gray-200/50 hover:shadow-2xl transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Produk</p>
                    <p class="text-3xl font-bold text-green-600 mt-2"><?= htmlspecialchars($totalProduct) ?></p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-book text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Transaksi -->
        <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl p-6 border border-gray-200/50 hover:shadow-2xl transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Transaksi</p>
                    <p class="text-3xl font-bold text-purple-600 mt-2"><?= htmlspecialchars($totalOrder) ?></p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-shopping-cart text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Transactions -->
    <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl p-6 border border-gray-200/50">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Transaksi Terbaru</h2>
            <a href="dashboard.php?view=transaksi" class="text-blue-600 hover:text-blue-700 font-medium flex items-center space-x-2">
                <span>Lihat Semua</span>
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-200">
                        <th class="py-4 px-4 text-left text-sm font-semibold text-gray-600">ID</th>
                        <th class="py-4 px-4 text-left text-sm font-semibold text-gray-600">Customer</th>
                        <th class="py-4 px-4 text-left text-sm font-semibold text-gray-600">Total Produk</th>
                        <th class="py-4 px-4 text-left text-sm font-semibold text-gray-600">Total Bayar</th>
                        <th class="py-4 px-4 text-left text-sm font-semibold text-gray-600">Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($orders): ?>
                        <?php foreach ($orders as $o): ?>
                            <tr class="border-b border-gray-100 hover:bg-gray-50/50 transition-colors duration-200">
                                <td class="py-4 px-4">
                                    <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                                        #<?= htmlspecialchars($o['id']) ?>
                                    </span>
                                </td>
                                <td class="py-4 px-4 font-medium text-gray-800"><?= htmlspecialchars($o['customer_name']) ?></td>
                                <td class="py-4 px-4">
                                    <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                                        <?= htmlspecialchars($o['total_product']) ?> item
                                    </span>
                                </td>
                                <td class="py-4 px-4 font-semibold text-gray-800">Rp <?= number_format($o['total_payment'], 0, ',', '.') ?></td>
                                <td class="py-4 px-4 text-sm text-gray-600"><?= date('d M Y, H:i', strtotime($o['created_at'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="py-12 text-center">
                                <div class="flex flex-col items-center space-y-3">
                                    <i class="fas fa-shopping-cart text-gray-300 text-4xl"></i>
                                    <p class="text-gray-500 font-medium">Belum ada transaksi</p>
                                    <p class="text-gray-400 text-sm">Mulai dengan membuat transaksi pertama</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
