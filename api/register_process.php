<?php
header('Content-Type: application/json');
require_once '../config/database.php';

$response = ['success' => false, 'message' => ''];

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $full_name = isset($_POST['full_name']) ? trim($_POST['full_name']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';
    
    // Validasi input
    if(empty($username)) {
        $response['message'] = 'Username tidak boleh kosong';
        echo json_encode($response);
        exit();
    }
    
    if(strlen($username) < 3) {
        $response['message'] = 'Username minimal 3 karakter';
        echo json_encode($response);
        exit();
    }
    
    if(empty($full_name)) {
        $response['message'] = 'Nama lengkap tidak boleh kosong';
        echo json_encode($response);
        exit();
    }
    
    if(empty($password)) {
        $response['message'] = 'Password tidak boleh kosong';
        echo json_encode($response);
        exit();
    }
    
    if(strlen($password) < 6) {
        $response['message'] = 'Password minimal 6 karakter';
        echo json_encode($response);
        exit();
    }
    
    // Cek apakah username sudah ada
    $checkStmt = $db->prepare("SELECT id FROM users WHERE username = ?");
    $checkStmt->bind_param("s", $username);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();
    
    if($checkResult->num_rows > 0) {
        $response['message'] = 'Username sudah digunakan, silakan pilih username lain';
        echo json_encode($response);
        exit();
    }
    
    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert user baru
    $stmt = $db->prepare("INSERT INTO users (username, password, full_name) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $hashedPassword, $full_name);
    
    if($stmt->execute()) {
        $response['success'] = true;
        $response['message'] = 'Registrasi berhasil! Silakan login.';
    } else {
        $response['message'] = 'Gagal mendaftar: ' . $db->error;
    }
    
    $stmt->close();
} else {
    $response['message'] = 'Invalid request method';
}

echo json_encode($response);
?>