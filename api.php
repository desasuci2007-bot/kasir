<?php
header('Content-Type: application/json');
include 'db.php';

$action = $_GET['action'] ?? '';

// Contoh: Ambil semua produk
if ($action == 'get_products') {
    $result = $conn->query("SELECT * FROM products");
    echo json_encode($result->fetch_all(MYSQLI_ASSOC));
}

// Contoh: Simpan transaksi baru
if ($action == 'save_transaction') {
    $data = json_decode(file_get_contents('php://input'), true);
    // Masukkan data ke tabel transactions dan transaction_details
    // Gunakan transaksi SQL agar data konsisten
}
?>