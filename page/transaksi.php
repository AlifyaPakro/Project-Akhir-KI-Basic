<?php
require_once __DIR__ . '/../system/database.php';

// Auto print struk setelah transaksi
if (isset($_GET['printStruk']) && !empty($_GET['printStruk'])) {
    $order_id = $_GET['printStruk'];
    echo "<script>
        window.open('../struk.php?id={$order_id}&autoPrint=1', '_blank');
    </script>";
}

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$products = $conn->query("SELECT p.*, c.name as category_name 
                          FROM products p 
                          LEFT JOIN categories c ON p.category_id = c.id 
                          WHERE p.is_active=1 ORDER BY p.id DESC");

// Ambil customer
$customers = $conn->query("SELECT * FROM customers ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi POS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-6">
        <!-- Notifikasi Success/Error -->
        <?php if (isset($_GET['success'])): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                <?= htmlspecialchars($_GET['success']) ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_GET['error'])): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <?= htmlspecialchars($_GET['error']) ?>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-3 gap-6">
            <!-- Produk -->
            <div class="col-span-2">
                <h2 class="text-2xl font-bold mb-4">🛒 Transaksi</h2>
                <div class="grid grid-cols-3 gap-4">
                    <?php while ($row = $products->fetch_assoc()): ?>
                    <div class="bg-white shadow rounded-lg p-4 flex flex-col items-center">
                        <?php if ($row['image']): ?>
                            <img src="<?= BASE_URL . '/' . $row['image'] ?>" 
                                 alt="<?= htmlspecialchars($row['name']) ?>" 
                                 class="h-24 w-24 object-cover rounded mb-2">
                        <?php else: ?>
                            <div class="h-24 w-24 flex items-center justify-center bg-gray-200 text-gray-500 mb-2">
                                No Image
                            </div>
                        <?php endif; ?>

                        <h3 class="font-semibold text-center"><?= $row['name'] ?></h3>
                        <p class="text-gray-600">Rp <?= number_format($row['price'],0,',','.') ?></p>
                        <p class="text-sm text-gray-400">Stok: <?= $row['stock'] ?></p>

                        <button 
                            onclick="addToCart(<?= $row['id'] ?>, '<?= htmlspecialchars($row['name']) ?>', <?= $row['price'] ?>)" 
                            class="mt-2 bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700">
                            + Tambah
                        </button>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>

            <!-- Keranjang -->
            <div>
                <h2 class="text-xl font-bold mb-2">🛍️ Keranjang</h2>
                
                <!-- Pilih customer -->
                <form action="../actions/transaksi/save.php" method="POST" id="cartForm">
                    <label class="block mb-2 text-sm font-medium">Customer</label>
                    <select name="customer_id" class="w-full border p-2 rounded mb-4" required>
                        <?php while ($c = $customers->fetch_assoc()): ?>
                            <option value="<?= $c['id'] ?>"><?= $c['name'] ?></option>
                        <?php endwhile; ?>
                    </select>

                    <div id="cartItems" class="space-y-2 mb-4">
                        <p class="text-gray-500">Keranjang kosong</p>
                    </div>

                    <div class="flex justify-between font-bold text-lg border-t pt-2">
                        <span>Total:</span>
                        <span id="cartTotal">Rp 0</span>
                    </div>

                    <button type="submit" 
                            class="mt-4 w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
                        💾 Simpan Transaksi
                    </button>
                </form>
            </div>
        </div>

        <script>
        let cart = {};

        function addToCart(id, name, price) {
            if (!cart[id]) {
                cart[id] = { name, price, qty: 1 };
            } else {
                cart[id].qty++;
            }
            renderCart();
        }

        function removeFromCart(id) {
            if (cart[id]) {
                cart[id].qty--;
                if (cart[id].qty <= 0) {
                    delete cart[id];
                }
            }
            renderCart();
        }

        function renderCart() {
            const cartItemsDiv = document.getElementById('cartItems');
            const cartTotal = document.getElementById('cartTotal');
            cartItemsDiv.innerHTML = '';

            let total = 0;
            for (let id in cart) {
                let item = cart[id];
                let subtotal = item.price * item.qty;
                total += subtotal;

                cartItemsDiv.innerHTML += `
                    <div class="flex justify-between items-center border p-2 rounded">
                        <div>
                            <p class="font-semibold">${item.name}</p>
                            <p class="text-sm text-gray-600">Rp ${item.price.toLocaleString()}</p>
                        </div>
                        <div class="flex items-center space-x-2">
                            <button type="button" onclick="removeFromCart(${id})" 
                                    class="px-2 bg-red-500 text-white rounded">-</button>
                            <span>${item.qty}</span>
                            <button type="button" onclick="addToCart(${id}, '${item.name}', ${item.price})" 
                                    class="px-2 bg-green-500 text-white rounded">+</button>
                        </div>
                        <div>
                            <p class="font-semibold">Rp ${subtotal.toLocaleString()}</p>
                        </div>
                        <input type="hidden" name="quantity[${id}]" value="${item.qty}">
                    </div>
                `;
            }

            if (Object.keys(cart).length === 0) {
                cartItemsDiv.innerHTML = '<p class="text-gray-500">Keranjang kosong</p>';
            }

            cartTotal.innerText = 'Rp ' + total.toLocaleString();
        }
        </script>
    </div>
</body>
</html>