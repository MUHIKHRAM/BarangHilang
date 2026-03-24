<?php
session_start();
if(isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - LOST & FOUND System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #fef5e7 0%, #fae5d3 50%, #fad7bd 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow-x: hidden;
        }
        
        /* Animated Background Elements */
        body::before {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(211,84,0,0.08) 0%, transparent 70%);
            top: -200px;
            right: -200px;
            border-radius: 50%;
            animation: float 12s ease-in-out infinite;
        }
        
        body::after {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(230,126,34,0.06) 0%, transparent 70%);
            bottom: -250px;
            left: -250px;
            border-radius: 50%;
            animation: float 15s ease-in-out infinite reverse;
        }
        
        @keyframes float {
            0%, 100% { transform: translate(0, 0); }
            50% { transform: translate(40px, 30px); }
        }
        
        /* Floating shapes */
        .shape {
            position: absolute;
            background: rgba(211,84,0,0.04);
            border-radius: 50%;
            z-index: 0;
        }
        
        .shape-1 {
            width: 180px;
            height: 180px;
            top: 15%;
            left: 5%;
            animation: floatShape 14s ease-in-out infinite;
        }
        
        .shape-2 {
            width: 120px;
            height: 120px;
            bottom: 20%;
            right: 8%;
            animation: floatShape 11s ease-in-out infinite reverse;
        }
        
        .shape-3 {
            width: 80px;
            height: 80px;
            top: 60%;
            right: 15%;
            animation: floatShape 9s ease-in-out infinite;
        }
        
        @keyframes floatShape {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-25px) rotate(8deg); }
        }
        
        /* Main Container */
        .auth-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 1200px;
            margin: 20px;
        }
        
        .auth-card {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            border-radius: 40px;
            overflow: hidden;
            box-shadow: 0 30px 60px -20px rgba(0, 0, 0, 0.25);
            display: flex;
            flex-wrap: wrap;
        }
        
        /* Left Side - Hero Section */
        .auth-hero {
            flex: 1;
            min-width: 280px;
            background: linear-gradient(145deg, #d35400 0%, #e67e22 50%, #f39c12 100%);
            padding: 50px 40px;
            color: white;
            position: relative;
            overflow: hidden;
        }
        
        .auth-hero::before {
            content: '';
            position: absolute;
            width: 150%;
            height: 150%;
            background: radial-gradient(circle, rgba(255,255,255,0.08) 2px, transparent 2px);
            background-size: 35px 35px;
            top: -25%;
            left: -25%;
            animation: moveDots 25s linear infinite;
        }
        
        @keyframes moveDots {
            0% { transform: translate(0, 0); }
            100% { transform: translate(40px, 40px); }
        }
        
        .auth-hero .hero-icon {
            font-size: 70px;
            margin-bottom: 30px;
            position: relative;
            z-index: 1;
            text-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .auth-hero h1 {
            font-size: 38px;
            font-weight: 800;
            margin-bottom: 15px;
            line-height: 1.2;
            position: relative;
            z-index: 1;
        }
        
        .auth-hero .tagline {
            font-size: 18px;
            font-weight: 500;
            margin-bottom: 15px;
            opacity: 0.95;
            position: relative;
            z-index: 1;
            letter-spacing: 0.5px;
        }
        
        .auth-hero .description {
            font-size: 14px;
            opacity: 0.85;
            line-height: 1.6;
            margin-bottom: 35px;
            position: relative;
            z-index: 1;
        }
        
        .feature-list {
            list-style: none;
            padding: 0;
            position: relative;
            z-index: 1;
        }
        
        .feature-list li {
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
        }
        
        .feature-list li i {
            width: 24px;
            font-size: 16px;
            background: rgba(255,255,255,0.2);
            padding: 5px;
            border-radius: 8px;
            text-align: center;
        }
        
        .quote {
            margin-top: 35px;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.2);
            font-style: italic;
            font-size: 13px;
            opacity: 0.9;
            position: relative;
            z-index: 1;
        }
        
        .quote i {
            margin-right: 8px;
            font-size: 12px;
        }
        
        /* Right Side - Form Section */
        .auth-form {
            flex: 1;
            min-width: 380px;
            padding: 50px 50px;
            background: white;
        }
        
        .form-header {
            text-align: center;
            margin-bottom: 35px;
        }
        
        .form-header .logo {
            width: 60px;
            height: 60px;
            background: linear-gradient(145deg, #d35400 0%, #e67e22 100%);
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            box-shadow: 0 8px 20px rgba(211,84,0,0.2);
        }
        
        .form-header .logo i {
            font-size: 28px;
            color: white;
        }
        
        .form-header h2 {
            font-size: 30px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 8px;
        }
        
        .form-header p {
            color: #7f8c8d;
            font-size: 14px;
        }
        
        /* Form Styles */
        .input-group-custom {
            position: relative;
            margin-bottom: 22px;
        }
        
        .input-group-custom i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #d35400;
            font-size: 18px;
            z-index: 1;
        }
        
        .input-group-custom input {
            width: 100%;
            padding: 14px 16px 14px 48px;
            border: 2px solid #ecf0f1;
            border-radius: 16px;
            font-size: 15px;
            transition: all 0.3s;
            background: #fefefe;
        }
        
        .input-group-custom input:focus {
            outline: none;
            border-color: #e67e22;
            background: white;
            box-shadow: 0 0 0 4px rgba(230,126,34,0.1);
        }
        
        /* Password Toggle */
        .password-toggle {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #bdc3c7;
            transition: color 0.3s;
            z-index: 2;
        }
        
        .password-toggle:hover {
            color: #d35400;
        }
        
        /* Options Row */
        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        
        .checkbox-custom {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            font-size: 13px;
            color: #5a6e7e;
        }
        
        .checkbox-custom input {
            width: 16px;
            height: 16px;
            cursor: pointer;
            accent-color: #d35400;
        }
        
        .forgot-link {
            color: #d35400;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: color 0.3s;
        }
        
        .forgot-link:hover {
            color: #b84300;
            text-decoration: underline;
        }
        
        /* Buttons */
        .btn-login {
            width: 100%;
            padding: 14px;
            background: linear-gradient(145deg, #d35400 0%, #e67e22 100%);
            border: none;
            border-radius: 16px;
            color: white;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s;
            margin-bottom: 25px;
            cursor: pointer;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(211,84,0,0.3);
        }
        
        /* Divider */
        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 25px 0;
            color: #bdc3c7;
        }
        
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #ecf0f1;
        }
        
        .divider span {
            padding: 0 15px;
            font-size: 13px;
            font-weight: 500;
        }
        
        /* Social Buttons */
        .social-buttons {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
        }
        
        .social-btn {
            flex: 1;
            padding: 12px;
            border: 2px solid #ecf0f1;
            border-radius: 16px;
            background: white;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-weight: 500;
            color: #5a6e7e;
            cursor: pointer;
        }
        
        .social-btn:hover {
            border-color: #e67e22;
            background: #fef5e7;
            transform: translateY(-2px);
        }
        
        .social-btn i {
            font-size: 20px;
        }
        
        .social-btn .fa-facebook-f {
            color: #1877f2;
        }
        
        .social-btn .fa-google {
            color: #ea4335;
        }
        
        /* Signup Link */
        .signup-link {
            text-align: center;
            color: #7f8c8d;
            font-size: 14px;
        }
        
        .signup-link a {
            color: #d35400;
            text-decoration: none;
            font-weight: 600;
        }
        
        .signup-link a:hover {
            text-decoration: underline;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .auth-card {
                flex-direction: column;
                border-radius: 30px;
            }
            
            .auth-hero {
                padding: 35px 25px;
            }
            
            .auth-hero h1 {
                font-size: 28px;
            }
            
            .auth-form {
                padding: 35px 25px;
                min-width: auto;
            }
        }
        
        /* Animation */
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .auth-form {
            animation: slideIn 0.5s ease-out;
        }
        
        .auth-hero {
            animation: slideIn 0.5s ease-out 0.1s both;
        }
    </style>
</head>
<body>
    <!-- Floating Background Shapes -->
    <div class="shape shape-1"></div>
    <div class="shape shape-2"></div>
    <div class="shape shape-3"></div>
    
    <div class="auth-container">
        <div class="auth-card">
            <!-- Left Side - Hero Section -->
            <div class="auth-hero">
                <div class="hero-icon">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <h1>Selamat Datang Kembali!</h1>
                <div class="tagline">"Setiap Barang Punya Cerita, Mari Temukan Lagi"</div>
                <div class="description">
                    Sistem pencatatan barang hilang terpercaya untuk membantu Anda menemukan kembali barang berharga yang hilang.
                </div>
                <ul class="feature-list">
                    <li>
                        <i class="fas fa-search"></i>
                        <span>Lacak barang hilang dengan mudah</span>
                    </li>
                    <li>
                        <i class="fas fa-sync-alt"></i>
                        <span>Update status real-time</span>
                    </li>
                    <li>
                        <i class="fas fa-shield-alt"></i>
                        <span>Sistem aman dan terpercaya</span>
                    </li>
                    <li>
                        <i class="fas fa-bell"></i>
                        <span>Notifikasi ditemukan langsung</span>
                    </li>
                </ul>
                <div class="quote">
                    <i class="fas fa-quote-left"></i> Lebih dari 500+ barang berhasil ditemukan kembali melalui sistem ini
                </div>
            </div>
            
            <!-- Right Side - Form Section -->
            <div class="auth-form">
                <div class="form-header">
                    <div class="logo">
                        <i class="fas fa-search"></i>
                    </div>
                    <h2>Masuk ke Akun</h2>
                    <p>Masukkan kredensial Anda untuk melanjutkan</p>
                </div>
                
                <form id="loginForm">
                    <div class="input-group-custom">
                        <i class="fas fa-user"></i>
                        <input type="text" id="username" name="username" placeholder="Username atau Email" required>
                    </div>
                    
                    <div class="input-group-custom">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="password" name="password" placeholder="Kata Sandi" required>
                        <span class="password-toggle" onclick="togglePassword('password')">
                            <i class="fas fa-eye-slash"></i>
                        </span>
                    </div>
                    
                    <div class="form-options">
                        <label class="checkbox-custom">
                            <input type="checkbox" id="remember"> Ingat Saya
                        </label>
                        <a href="#" class="forgot-link">Lupa Kata Sandi?</a>
                    </div>
                    
                    <button type="submit" class="btn-login">
                        <i class="fas fa-arrow-right-to-bracket"></i> Masuk
                    </button>
                </form>
                
                <div class="divider">
                    <span>Atau masuk dengan</span>
                </div>
                
                <div class="social-buttons">
                    <button class="social-btn" onclick="socialLogin('facebook')">
                        <i class="fab fa-facebook-f"></i>
                        <span>Facebook</span>
                    </button>
                    <button class="social-btn" onclick="socialLogin('google')">
                        <i class="fab fa-google"></i>
                        <span>Google</span>
                    </button>
                </div>
                
                <div class="signup-link">
                    Belum punya akun? <a href="register.php">Daftar Sekarang</a>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const toggle = field.nextElementSibling;
            if (field.type === 'password') {
                field.type = 'text';
                toggle.innerHTML = '<i class="fas fa-eye"></i>';
            } else {
                field.type = 'password';
                toggle.innerHTML = '<i class="fas fa-eye-slash"></i>';
            }
        }
        
        function socialLogin(provider) {
            Swal.fire({
                icon: 'info',
                title: 'Fitur Segera Hadir',
                text: `Login dengan ${provider} akan segera tersedia!`,
                confirmButtonColor: '#d35400'
            });
        }
        
        $(document).ready(function() {
            $('#loginForm').on('submit', function(e) {
                e.preventDefault();
                
                let username = $('#username').val().trim();
                let password = $('#password').val().trim();
                
                if(username === '') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Validasi Gagal',
                        text: 'Username tidak boleh kosong!',
                        confirmButtonColor: '#d35400'
                    });
                    return false;
                }
                
                if(password === '') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Validasi Gagal',
                        text: 'Kata sandi tidak boleh kosong!',
                        confirmButtonColor: '#d35400'
                    });
                    return false;
                }
                
                Swal.fire({
                    title: 'Memproses...',
                    text: 'Mohon tunggu',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                $.ajax({
                    url: '../api/login_process.php',
                    type: 'POST',
                    data: { username: username, password: password },
                    dataType: 'json',
                    success: function(response) {
                        Swal.close();
                        if(response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil Masuk!',
                                text: 'Mengalihkan ke dashboard...',
                                timer: 1500,
                                showConfirmButton: false
                            }).then(function() {
                                window.location.href = 'dashboard.php';
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Login Gagal',
                                text: response.message,
                                confirmButtonColor: '#d35400'
                            });
                        }
                    },
                    error: function() {
                        Swal.close();
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Terjadi kesalahan. Silakan coba lagi.',
                            confirmButtonColor: '#d35400'
                        });
                    }
                });
            });
        });
    </script>
</body>
</html>