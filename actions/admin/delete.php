<?php
require_once __DIR__ . '/../../system/database.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Cek apakah admin yang akan dihapus adalah admin yang sedang login
    session_start();
    if (isset($_SESSION['admin_id']) && $_SESSION['admin_id'] == $id) {
        header("Location: ../../page/dashboard.php?view=master/admin/index&error=Tidak dapat menghapus akun yang sedang aktif");
        exit;
    }
    
    // Cek apakah admin ada
    $check = $conn->prepare("SELECT id FROM admins WHERE id = ?");
    $check->bind_param("i", $id);
    $check->execute();
    $result = $check->get_result();
    
    if ($result->num_rows == 0) {
        header("Location: ../../page/dashboard.php?view=master/admin/index&error=Admin tidak ditemukan");
        exit;
    }

    $stmt = $conn->prepare("DELETE FROM admins WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: ../../page/dashboard.php?view=master/admin/index&success=Admin berhasil dihapus");
        exit;
    } else {
        header("Location: ../../page/dashboard.php?view=master/admin/index&error=Gagal menghapus admin: " . $conn->error);
        exit;
    }
} else {
    header("Location: ../../page/dashboard.php?view=master/admin/index&error=ID tidak ditemukan");
    exit;
}
