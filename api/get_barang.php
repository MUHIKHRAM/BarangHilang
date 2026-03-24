<?php
header('Content-Type: application/json');
require_once '../config/database.php';
require_once '../includes/auth.php';

if(!$auth->isLoggedIn()) {
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

$query = "SELECT * FROM barang_hilang ORDER BY id DESC";
$result = $db->query($query);

$barang = [];
while($row = $result->fetch_assoc()) {
    $barang[] = $row;
}

echo json_encode(['data' => $barang]);
?>