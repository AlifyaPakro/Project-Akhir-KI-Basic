<?php
require_once __DIR__ . '/../../system/database.php';

// Ambil data order
$result = $conn->query("
    SELECT o.*, a.name as admin_name, c.name as customer_name
    FROM orders o
    LEFT JOIN admins a ON o.admin_id = a.id
    LEFT JOIN customers c ON o.customer_id = c.id
    ORDER BY o.id DESC
");

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Transaksi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-6">
        <h2 class="text-2xl font-bold mb-6">Laporan Transaksi</h2>

        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full border border-gray-300">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-3 border text-left">ID</th>
                            <th class="p-3 border text-left">Tanggal</th>
                            <th class="p-3 border text-left">Customer</th>
                            <th class="p-3 border text-left">Kasir</th>
                            <th class="p-3 border text-left">Total Item</th>
                            <th class="p-3 border text-left">Total Bayar</th>
                            <th class="p-3 border text-left">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="p-3 border">#<?= $row['id'] ?></td>
                                    <td class="p-3 border"><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></td>
                                    <td class="p-3 border"><?= htmlspecialchars($row['customer_name']) ?></td>
                                    <td class="p-3 border"><?= htmlspecialchars($row['admin_name']) ?></td>
                                    <td class="p-3 border text-center"><?= $row['total_product'] ?></td>
                                    <td class="p-3 border">Rp <?= number_format($row['total_payment'], 0, ',', '.') ?></td>
                                    <td class="p-3 border">
                                        <div class="flex space-x-2">
                                            <a href="dashboard.php?view=laporan/detail&id=<?= $row['id'] ?>" 
                                               class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700">
                                               Detail
                                            </a>
                                            <a href="struk.php?id=<?= $row['id'] ?>" 
                                               target="_blank"
                                               class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700">
                                               Cetak
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="p-4 border text-center text-gray-500">
                                    Tidak ada data transaksi
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>