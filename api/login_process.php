<?php
header('Content-Type: application/json');
require_once '../config/database.php';
require_once '../includes/auth.php';

$response = ['success' => false, 'message' => ''];

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';
    
    if($auth->login($username, $password)) {
        $response['success'] = true;
        $response['message'] = 'Login berhasil';
    } else {
        $response['message'] = 'Username atau password salah';
    }
} else {
    $response['message'] = 'Invalid request method';
}

echo json_encode($response);
?>