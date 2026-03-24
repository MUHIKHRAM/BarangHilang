<?php
header('Content-Type: application/json');
require_once '../config/database.php';
require_once '../includes/auth.php';

if(!$auth->isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
$status = isset($_POST['status']) ? $db->real_escape_string($_POST['status']) : '';

$allowedStatus = ['Hilang', 'Ditemukan', 'Dalam Pencarian'];

if($id > 0 && in_array($status, $allowedStatus)) {
    $query = "UPDATE barang_hilang SET status = '$status' WHERE id = $id";
    
    if($db->query($query)) {
        $message = $status == 'Ditemukan' ? 'Barang ditandai sebagai ditemukan' : 'Status barang diperbarui';
        echo json_encode(['success' => true, 'message' => $message]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal memperbarui status']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Data tidak valid']);
}
?>