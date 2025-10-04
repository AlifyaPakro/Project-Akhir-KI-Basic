<?php
require_once __DIR__ . '/../../system/database.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Cek apakah customer ada
    $check = $conn->prepare("SELECT id FROM customers WHERE id = ?");
    $check->bind_param("i", $id);
    $check->execute();
    $result = $check->get_result();
    
    if ($result->num_rows == 0) {
        header("Location: ../../page/dashboard.php?view=master/customer/index&error=Customer tidak ditemukan");
        exit;
    }
    
    // Cek apakah customer sudah pernah melakukan transaksi
    $checkOrder = $conn->prepare("SELECT COUNT(*) as cnt FROM orders WHERE customer_id = ?");
    $checkOrder->bind_param("i", $id);
    $checkOrder->execute();
    $orderResult = $checkOrder->get_result()->fetch_assoc();

    if ($orderResult['cnt'] > 0) {
        header("Location: ../../page/dashboard.php?view=master/customer/index&error=Customer tidak bisa dihapus karena sudah ada transaksi");
        exit;
    }

    $stmt = $conn->prepare("DELETE FROM customers WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: ../../page/dashboard.php?view=master/customer/index&success=Customer berhasil dihapus");
        exit;
    } else {
        header("Location: ../../page/dashboard.php?view=master/customer/index&error=Gagal menghapus customer: " . $conn->error);
        exit;
    }
} else {
    header("Location: ../../page/dashboard.php?view=master/customer/index&error=ID tidak ditemukan");
    exit;
}
