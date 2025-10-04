<?php
require_once __DIR__ . '/../../system/database.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Cek apakah kategori ada
    $check = $conn->prepare("SELECT id FROM categories WHERE id = ?");
    $check->bind_param("i", $id);
    $check->execute();
    $result = $check->get_result();
    
    if ($result->num_rows == 0) {
        header("Location: ../../page/dashboard.php?view=master/category/index&error=Kategori tidak ditemukan");
        exit;
    }
    
    // Cek apakah kategori masih digunakan oleh produk
    $checkProduct = $conn->prepare("SELECT COUNT(*) as cnt FROM products WHERE category_id = ?");
    $checkProduct->bind_param("i", $id);
    $checkProduct->execute();
    $productResult = $checkProduct->get_result()->fetch_assoc();

    if ($productResult['cnt'] > 0) {
        header("Location: ../../page/dashboard.php?view=master/category/index&error=Kategori tidak bisa dihapus karena masih digunakan oleh produk");
        exit;
    }

    $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: ../../page/dashboard.php?view=master/category/index&success=Kategori berhasil dihapus");
        exit;
    } else {
        header("Location: ../../page/dashboard.php?view=master/category/index&error=Gagal menghapus kategori: " . $conn->error);
        exit;
    }
} else {
    header("Location: ../../page/dashboard.php?view=master/category/index&error=ID tidak ditemukan");
    exit;
}
