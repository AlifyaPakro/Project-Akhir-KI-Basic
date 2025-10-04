<?php
require_once __DIR__ . '/../system/database.php';

// Check if order ID is provided
$order_id = $_GET['id'] ?? 0;
if (!$order_id) {
    die("Order ID tidak valid");
}

// Get order data
$order_query = $conn->prepare("
    SELECT o.*, c.name as customer_name, c.address, c.phone, a.name as admin_name 
    FROM orders o 
    LEFT JOIN customers c ON o.customer_id = c.id 
    LEFT JOIN admins a ON o.admin_id = a.id 
    WHERE o.id = ?
");
$order_query->bind_param("i", $order_id);
$order_query->execute();
$order_result = $order_query->get_result();

if ($order_result->num_rows === 0) {
    die("Transaksi tidak ditemukan");
}

$order = $order_result->fetch_assoc();

// Get order items
$items_query = $conn->prepare("
    SELECT op.*, p.name as product_name, p.price as product_price
    FROM order_products op 
    LEFT JOIN products p ON op.product_id = p.id 
    WHERE op.order_id = ?
    ORDER BY op.id
");
$items_query->bind_param("i", $order_id);
$items_query->execute();
$items = $items_query->get_result();

// Get shop info (you can create a settings table for this)
$shop_name = "Beauty Mart-ZA";
$shop_address = "Jalan Mawar Kristal No. 27, Kelurahan Cahaya, Kecamatan Estetika, Kabupaten Pesona Raya";
$shop_phone = "0812-3456-7890";
$shop_footer = "Terima kasih telah berbelanja di toko kami";

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk #<?= $order_id ?> - <?= $shop_name ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Thermal printer style */
        @media print {
            body {
                width: 80mm !important;
                margin: 0 !important;
                padding: 5px !important;
                font-size: 12px !important;
                font-family: 'Courier New', monospace !important;
            }
            .no-print {
                display: none !important;
            }
            .struk-container {
                width: 100% !important;
                max-width: 100% !important;
                padding: 0 !important;
                margin: 0 !important;
                box-shadow: none !important;
            }
            .border-none-print {
                border: none !important;
            }
            .text-center-print {
                text-align: center !important;
            }
        }
        
        /* Screen style */
        @media screen {
            body {
                background-color: #f3f4f6;
                padding: 20px;
            }
            .struk-container {
                background: white;
                border-radius: 8px;
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                margin: 0 auto;
                max-width: 80mm;
            }
        }
    </style>
</head>
<body>
    <!-- Control buttons (only visible on screen) -->
    <div class="no-print flex justify-center gap-2 mb-4">
        <button onclick="window.print()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 flex items-center">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m4 4h6a2 2 0 002-2v-4a2 2 0 00-2-2h-6a2 2 0 00-2 2v4a2 2 0 002 2z"/>
            </svg>
            Cetak Struk
        </button>
        <button onclick="window.close()" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 flex items-center">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
            Tutup
        </button>
    </div>

    <!-- Receipt content -->
    <div class="struk-container p-4">
        <!-- Header -->
        <div class="text-center border-b border-gray-300 pb-2 mb-3">
            <h1 class="text-lg font-bold uppercase"><?= $shop_name ?></h1>
            <p class="text-xs"><?= $shop_address ?></p>
            <p class="text-xs">Telp: <?= $shop_phone ?></p>
        </div>

        <!-- Transaction info -->
        <div class="text-xs mb-3 space-y-1">
            <div class="flex justify-between">
                <span class="font-semibold">No. Struk:</span>
                <span>#<?= $order_id ?></span>
            </div>
            <div class="flex justify-between">
                <span class="font-semibold">Tanggal:</span>
                <span><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></span>
            </div>
            <div class="flex justify-between">
                <span class="font-semibold">Kasir:</span>
                <span><?= $order['admin_name'] ?></span>
            </div>
            <?php if (!empty($order['customer_name'])): ?>
            <div class="flex justify-between">
                <span class="font-semibold">Customer:</span>
                <span><?= $order['customer_name'] ?></span>
            </div>
            <?php endif; ?>
        </div>

        <!-- Items list -->
        <div class="mb-3">
            <div class="flex justify-between text-xs font-semibold border-b border-gray-300 pb-1 mb-1">
                <span class="w-1/2">ITEM</span>
                <span class="w-1/6 text-right">QTY</span>
                <span class="w-1/3 text-right">SUBTOTAL</span>
            </div>
            
            <?php while ($item = $items->fetch_assoc()): ?>
            <div class="flex justify-between text-xs py-1 border-b border-gray-200">
                <span class="w-1/2"><?= $item['product_name'] ?></span>
                <span class="w-1/6 text-right"><?= $item['quantity'] ?></span>
                <span class="w-1/3 text-right">Rp <?= number_format($item['total_price'], 0, ',', '.') ?></span>
            </div>
            <?php endwhile; ?>
        </div>

        <!-- Total section -->
        <div class="border-t border-gray-300 pt-2 text-xs space-y-1">
            <div class="flex justify-between">
                <span>Total Item:</span>
                <span><?= $order['total_product'] ?> item</span>
            </div>
            <div class="flex justify-between font-bold text-sm">
                <span>TOTAL:</span>
                <span>Rp <?= number_format($order['total_payment'], 0, ',', '.') ?></span>
            </div>
        </div>

        <!-- Payment info -->
        <div class="text-center text-xs mt-4 pt-3 border-t border-gray-300">
            <p class="font-semibold">** <?= $shop_footer ?> **</p>
            <p class="mt-1">Barang yang sudah dibeli</p>
            <p>tidak dapat ditukar/dikembalikan</p>
        </div>

    <script>
        // Auto print if autoPrint parameter is set
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('autoPrint') === '1') {
            window.onload = function() {
                setTimeout(function() {
                    window.print();
                }, 500);
            }
        }

        // Close window after print
        window.onafterprint = function() {
            if (urlParams.get('autoPrint') === '1') {
                setTimeout(function() {
                    window.close();
                }, 1000);
            }
        };
    </script>
</body>
</html>