<?php
header('Content-Type: application/json');
require_once '../config/database.php';
require_once '../includes/auth.php';

if(!$auth->isLoggedIn()) {
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

$totalProducts = $db->query("SELECT COUNT(*) as count FROM barang_hilang")->fetch_assoc()['count'];
$hilang = $db->query("SELECT COUNT(*) as count FROM barang_hilang WHERE status = 'Hilang'")->fetch_assoc()['count'];
$ditemukan = $db->query("SELECT COUNT(*) as count FROM barang_hilang WHERE status = 'Ditemukan'")->fetch_assoc()['count'];
$pencarian = $db->query("SELECT COUNT(*) as count FROM barang_hilang WHERE status = 'Dalam Pencarian'")->fetch_assoc()['count'];

echo json_encode([
    'totalProducts' => $totalProducts,
    'hilang' => $hilang,
    'ditemukan' => $ditemukan,
    'pencarian' => $pencarian
]);
?>