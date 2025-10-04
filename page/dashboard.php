<?php
require_once __DIR__ . '/../system/app.php';
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$view = $_GET['view'] ?? 'dashboard/index';
$file = __DIR__ . '/' . $view . '.php';

if (!file_exists($file)) {
    $file = __DIR__ . '/../' . $view . '.php';
}

error_log("Mencari file: $file");
error_log("File exists: " . (file_exists($file) ? 'YES' : 'NO'));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Buku Alifya - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gradient-to-br from-slate-50 to-blue-50 min-h-screen">
<div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside class="w-72 bg-white/80 backdrop-blur-sm shadow-xl border-r border-gray-200/50">
        <div class="p-6">
            <!-- Logo & Brand -->
            <div class="flex items-center space-x-3 mb-8">
                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center">
                    <i class="fas fa-book text-white text-lg"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-800">Toko Buku</h2>
                    <p class="text-sm text-gray-500">Alifya</p>
                </div>
            </div>
            
            <!-- Navigation -->
            <nav class="space-y-2">
                <a href="dashboard.php?view=dashboard/index" class="flex items-center space-x-3 px-4 py-3 rounded-xl hover:bg-blue-50 hover:text-blue-600 transition-all duration-200 group">
                    <i class="fas fa-home w-5 text-gray-400 group-hover:text-blue-500"></i>
                    <span class="font-medium">Dashboard</span>
                </a>
                <a href="dashboard.php?view=transaksi" class="flex items-center space-x-3 px-4 py-3 rounded-xl hover:bg-green-50 hover:text-green-600 transition-all duration-200 group">
                    <i class="fas fa-shopping-cart w-5 text-gray-400 group-hover:text-green-500"></i>
                    <span class="font-medium">Transaksi</span>
                </a>
                <a href="dashboard.php?view=master/customer/index" class="flex items-center space-x-3 px-4 py-3 rounded-xl hover:bg-purple-50 hover:text-purple-600 transition-all duration-200 group">
                    <i class="fas fa-users w-5 text-gray-400 group-hover:text-purple-500"></i>
                    <span class="font-medium">Customer</span>
                </a>
                <a href="dashboard.php?view=master/category/index" class="flex items-center space-x-3 px-4 py-3 rounded-xl hover:bg-orange-50 hover:text-orange-600 transition-all duration-200 group">
                    <i class="fas fa-tags w-5 text-gray-400 group-hover:text-orange-500"></i>
                    <span class="font-medium">Kategori Buku</span>
                </a>
                <a href="dashboard.php?view=master/product/index" class="flex items-center space-x-3 px-4 py-3 rounded-xl hover:bg-indigo-50 hover:text-indigo-600 transition-all duration-200 group">
                    <i class="fas fa-book w-5 text-gray-400 group-hover:text-indigo-500"></i>
                    <span class="font-medium">Buku</span>
                </a>
                <a href="dashboard.php?view=master/admin/index" class="flex items-center space-x-3 px-4 py-3 rounded-xl hover:bg-gray-50 hover:text-gray-600 transition-all duration-200 group">
                    <i class="fas fa-user-shield w-5 text-gray-400 group-hover:text-gray-500"></i>
                    <span class="font-medium">Admin</span>
                </a>
                <a href="dashboard.php?view=laporan/index" class="flex items-center space-x-3 px-4 py-3 rounded-xl hover:bg-yellow-50 hover:text-yellow-600 transition-all duration-200 group">
                    <i class="fas fa-chart-bar w-5 text-gray-400 group-hover:text-yellow-500"></i>
                    <span class="font-medium">Laporan</span>
                </a>
                
                <!-- Divider -->
                <div class="border-t border-gray-200 my-4"></div>
                
                <a href="../actions/logout.php" class="flex items-center space-x-3 px-4 py-3 rounded-xl hover:bg-red-50 hover:text-red-600 transition-all duration-200 group">
                    <i class="fas fa-sign-out-alt w-5 text-gray-400 group-hover:text-red-500"></i>
                    <span class="font-medium">Logout</span>
                </a>
            </nav>
        </div>
    </aside>

    <!-- Content -->
    <main class="flex-1 p-8 overflow-y-auto">
        <?php
        // DEBUG INFO
        echo "<!-- Mencari file: $file -->";
        echo "<!-- File exists: " . (file_exists($file) ? 'YES' : 'NO') . " -->";
        
        if (file_exists($file)) {
            include $file;
        } else {
            echo "<div class='bg-red-100 border border-red-400 text-red-700 p-4 rounded'>";
            echo "<h3 class='font-bold'>Error 404 - Halaman Tidak Ditemukan</h3>";
            echo "<p>File: " . htmlspecialchars($file) . "</p>";
            echo "<p class='text-sm'>Pastikan file ada di folder page/</p>";
            echo "</div>";
        }
        ?>
    </main>
</div>
</body>
</html>