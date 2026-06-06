<?php
// Pastikan file koneksi ada
if (!file_exists('db.php')) {
    die("Error: File db.php tidak ditemukan!");
}
include 'db.php';

// Menangani aksi POST untuk menambah produk
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_product'])) {
    $stmt = $conn->prepare("INSERT INTO products (name, category, buy_price, sell_price, stock) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssddd", $_POST['name'], $_POST['category'], $_POST['buy_price'], $_POST['sell_price'], $_POST['stock']);
    if (!$stmt->execute()) {
        echo "Error eksekusi: " . $conn->error;
    }
    header("Location: produk.php");
    exit;
}

// Mengambil data dengan pengecekan
$products = $conn->query("SELECT * FROM products ORDER BY id DESC");
$history = $conn->query("SELECT * FROM transactions ORDER BY transaction_date DESC LIMIT 10");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Toko - Warung Warga</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
    <div class="max-w-6xl mx-auto">
        <h1 class="text-3xl font-bold mb-6 text-gray-800">Manajemen Toko</h1>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Bagian Stok Produk -->
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h2 class="text-xl font-bold mb-4 text-blue-600">Stok Produk</h2>
                <button onclick="document.getElementById('addForm').classList.toggle('hidden')" class="bg-green-600 text-white px-4 py-2 rounded mb-4 hover:bg-green-700 w-full">+ Tambah Produk</button>
                
                <form id="addForm" method="POST" class="hidden grid grid-cols-1 gap-2 mb-4 p-4 border rounded bg-gray-50">
                    <input type="text" name="name" placeholder="Nama Produk" class="p-2 border rounded" required>
                    <input type="text" name="category" placeholder="Kategori" class="p-2 border rounded">
                    <input type="number" name="buy_price" placeholder="Harga Beli" class="p-2 border rounded" required>
                    <input type="number" name="sell_price" placeholder="Harga Jual" class="p-2 border rounded" required>
                    <input type="number" name="stock" placeholder="Stok Awal" class="p-2 border rounded" required>
                    <button type="submit" name="add_product" class="bg-blue-600 text-white p-2 rounded">Simpan Produk</button>
                </form>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-200"><th class="p-2 border">Nama</th><th class="p-2 border">Jual</th><th class="p-2 border">Stok</th></tr>
                        </thead>
                        <tbody>
                            <?php if ($products && $products->num_rows > 0): ?>
                                <?php while($row = $products->fetch_assoc()): ?>
                                <tr class="border-b"><td class="p-2"><?= htmlspecialchars($row['name']) ?></td><td class="p-2">Rp<?= number_format($row['sell_price']) ?></td><td class="p-2"><?= $row['stock'] ?></td></tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="3" class="p-4 text-center text-gray-500">Belum ada produk.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Bagian Riwayat Transaksi -->
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h2 class="text-xl font-bold mb-4 text-blue-600">Riwayat Transaksi Terakhir</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-200"><th class="p-2 border">Waktu</th><th class="p-2 border">Total</th></tr>
                        </thead>
                        <tbody>
                            <?php if ($history && $history->num_rows > 0): ?>
                                <?php while($row = $history->fetch_assoc()): ?>
                                <tr class="border-b"><td class="p-2 text-sm"><?= $row['transaction_date'] ?></td><td class="p-2">Rp<?= number_format($row['total_amount']) ?></td></tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="2" class="p-4 text-center text-gray-500">Belum ada transaksi.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="mt-6">
            <a href="index.html" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">&larr; Kembali ke Kasir</a>
        </div>
    </div>
</body>
</html>