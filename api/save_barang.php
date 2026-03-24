<?php
header('Content-Type: application/json');
require_once '../config/database.php';
require_once '../includes/auth.php';

if(!$auth->isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$response = ['success' => false, 'message' => ''];

$id = isset($_POST['barang_id']) ? intval($_POST['barang_id']) : 0;
$nama_barang = $db->real_escape_string($_POST['nama_barang']);
$lokasi = $db->real_escape_string($_POST['lokasi']);
$tanggal_hilang = $db->real_escape_string($_POST['tanggal_hilang']);
$deskripsi = $db->real_escape_string($_POST['deskripsi']);

if($id > 0) {
    // Update existing barang
    $query = "UPDATE barang_hilang SET 
              nama_barang = '$nama_barang',
              lokasi = '$lokasi',
              tanggal_hilang = '$tanggal_hilang',
              deskripsi = '$deskripsi'
              WHERE id = $id";
    
    if($db->query($query)) {
        $response['success'] = true;
        $response['message'] = 'Data barang berhasil diperbarui';
    } else {
        $response['message'] = 'Gagal memperbarui data';
    }
} else {
    // Insert new barang
    $query = "INSERT INTO barang_hilang (nama_barang, lokasi, tanggal_hilang, deskripsi, status) 
              VALUES ('$nama_barang', '$lokasi', '$tanggal_hilang', '$deskripsi', 'Hilang')";
    
    if($db->query($query)) {
        $response['success'] = true;
        $response['message'] = 'Data barang berhasil ditambahkan';
    } else {
        $response['message'] = 'Gagal menambahkan data';
    }
}

echo json_encode($response);
?>