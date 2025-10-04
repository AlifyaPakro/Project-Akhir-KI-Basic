<?php
session_start();
require_once __DIR__ . '/../system/database.php';

$email    = $_POST['email'];
$password = md5($_POST['password']); // sesuaikan dengan hash di database

$stmt = $conn->prepare("SELECT * FROM admins WHERE email = ? AND password = ?");
$stmt->bind_param("ss", $email, $password);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $admin = $result->fetch_assoc();
    $_SESSION['admin_id']   = $admin['id'];
    $_SESSION['admin_name'] = $admin['name'];
    header("Location: ../page/dashboard.php");
    exit;
} else {
    header("Location: ../page/login.php?error=Email atau Password salah");
    exit;
}
