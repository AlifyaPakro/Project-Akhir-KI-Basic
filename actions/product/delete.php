<?php
require_once __DIR__ . '/../../system/database.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Cek apakah produk ada
    $check = $conn->prepare("SELECT id, image FROM products WHERE id = ?");
    $check->bind_param("i", $id);
    $check->execute();
    $result = $check->get_result();
    
    if ($result->num_rows == 0) {
        header("Location: ../../page/dashboard.php?view=master/product/index&error=Produk tidak ditemukan");
        exit;
    }
    
    $product = $result->fetch_assoc();
    
    // Cek apakah produk sudah pernah dipakai di order
    $checkOrder = $conn->prepare("SELECT COUNT(*) as cnt FROM order_products WHERE product_id = ?");
    $checkOrder->bind_param("i", $id);
    $checkOrder->execute();
    $orderResult = $checkOrder->get_result()->fetch_assoc();

    if ($orderResult['cnt'] > 0) {
        header("Location: ../../page/dashboard.php?view=master/product/index&error=Produk tidak bisa dihapus karena sudah ada di transaksi");
        exit;
    }

    // Hapus produk
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        // Hapus file gambar jika ada
        if ($product['image'] && file_exists(__DIR__ . '/../../' . $product['image'])) {
            unlink(__DIR__ . '/../../' . $product['image']);
        }
        
        header("Location: ../../page/dashboard.php?view=master/product/index&success=Produk berhasil dihapus");
        exit;
    } else {
        header("Location: ../../page/dashboard.php?view=master/product/index&error=Gagal menghapus produk: " . $conn->error);
        exit;
    }
} else {
    header("Location: ../../page/dashboard.php?view=master/product/index&error=ID tidak ditemukan");
    exit;
}
