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
    <title>Register - LOST & FOUND System</title>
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
            width: 450px;
            height: 450px;
            background: radial-gradient(circle, rgba(211,84,0,0.07) 0%, transparent 70%);
            top: -200px;
            left: -200px;
            border-radius: 50%;
            animation: float 14s ease-in-out infinite;
        }
        
        body::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(230,126,34,0.05) 0%, transparent 70%);
            bottom: -180px;
            right: -180px;
            border-radius: 50%;
            animation: float 16s ease-in-out infinite reverse;
        }
        
        @keyframes float {
            0%, 100% { transform: translate(0, 0); }
            50% { transform: translate(35px, 25px); }
        }
        
        /* Floating shapes */
        .shape {
            position: absolute;
            background: rgba(211,84,0,0.04);
            border-radius: 50%;
            z-index: 0;
        }
        
        .shape-1 {
            width: 200px;
            height: 200px;
            top: 10%;
            right: 3%;
            animation: floatShape 13s ease-in-out infinite;
        }
        
        .shape-2 {
            width: 130px;
            height: 130px;
            bottom: 15%;
            left: 5%;
            animation: floatShape 10s ease-in-out infinite reverse;
        }
        
        .shape-3 {
            width: 90px;
            height: 90px;
            top: 55%;
            left: 15%;
            animation: floatShape 8s ease-in-out infinite;
        }
        
        @keyframes floatShape {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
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
            animation: moveDots 22s linear infinite;
        }
        
        @keyframes moveDots {
            0% { transform: translate(0, 0); }
            100% { transform: translate(45px, 45px); }
        }
        
        .auth-hero .hero-icon {
            font-size: 65px;
            margin-bottom: 25px;
            position: relative;
            z-index: 1;
            text-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .auth-hero h1 {
            font-size: 36px;
            font-weight: 800;
            margin-bottom: 12px;
            line-height: 1.2;
            position: relative;
            z-index: 1;
        }
        
        .auth-hero .tagline {
            font-size: 17px;
            font-weight: 500;
            margin-bottom: 15px;
            opacity: 0.95;
            position: relative;
            z-index: 1;
            letter-spacing: 0.3px;
        }
        
        .auth-hero .description {
            font-size: 14px;
            opacity: 0.85;
            line-height: 1.6;
            margin-bottom: 30px;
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
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
        }
        
        .feature-list li i {
            width: 24px;
            font-size: 15px;
            background: rgba(255,255,255,0.2);
            padding: 5px;
            border-radius: 8px;
            text-align: center;
        }
        
        .stat-badge {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.2);
            display: flex;
            justify-content: space-between;
            text-align: center;
            position: relative;
            z-index: 1;
        }
        
        .stat-item {
            flex: 1;
        }
        
        .stat-number {
            font-size: 24px;
            font-weight: 800;
            display: block;
        }
        
        .stat-label {
            font-size: 11px;
            opacity: 0.8;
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
            margin-bottom: 30px;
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
            margin-bottom: 20px;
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
        
        /* Password Strength */
        .password-strength {
            margin-top: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .strength-bar {
            flex: 1;
            height: 5px;
            background: #ecf0f1;
            border-radius: 3px;
            overflow: hidden;
        }
        
        .strength-bar-fill {
            height: 100%;
            width: 0%;
            transition: all 0.3s;
            border-radius: 3px;
        }
        
        .strength-weak .strength-bar-fill {
            width: 33%;
            background: #e74c3c;
        }
        
        .strength-medium .strength-bar-fill {
            width: 66%;
            background: #f39c12;
        }
        
        .strength-strong .strength-bar-fill {
            width: 100%;
            background: #27ae60;
        }
        
        .strength-text {
            min-width: 55px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .strength-weak .strength-text { color: #e74c3c; }
        .strength-medium .strength-text { color: #f39c12; }
        .strength-strong .strength-text { color: #27ae60; }
        
        /* Buttons */
        .btn-register {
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
        
        .btn-register:hover {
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
        
        /* Login Link */
        .login-link {
            text-align: center;
            color: #7f8c8d;
            font-size: 14px;
        }
        
        .login-link a {
            color: #d35400;
            text-decoration: none;
            font-weight: 600;
        }
        
        .login-link a:hover {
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
            
            .stat-badge {
                flex-wrap: wrap;
                gap: 15px;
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
                    <i class="fas fa-hands-helping"></i>
                </div>
                <h1>Bergabung Bersama Kami!</h1>
                <div class="tagline">"Bersama Temukan Kembali Barang Berharga Anda"</div>
                <div class="description">
                    Daftar sekarang dan jadi bagian dari komunitas yang peduli membantu sesama menemukan barang yang hilang.
                </div>
                <ul class="feature-list">
                    <li>
                        <i class="fas fa-gem"></i>
                        <span>Gratis selamanya</span>
                    </li>
                    <li>
                        <i class="fas fa-chart-line"></i>
                        <span>Lacak status secara real-time</span>
                    </li>
                    <li>
                        <i class="fas fa-bell"></i>
                        <span>Notifikasi ketika barang ditemukan</span>
                    </li>
                    <li>
                        <i class="fas fa-users"></i>
                        <span>Terhubung dengan banyak pengguna</span>
                    </li>
                </ul>
                <div class="stat-badge">
                    <div class="stat-item">
                        <span class="stat-number">500+</span>
                        <span class="stat-label">Barang Ditemukan</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">1000+</span>
                        <span class="stat-label">Pengguna Aktif</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">90%</span>
                        <span class="stat-label">Tingkat Keberhasilan</span>
                    </div>
                </div>
            </div>
            
            <!-- Right Side - Form Section -->
            <div class="auth-form">
                <div class="form-header">
                    <div class="logo">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <h2>Buat Akun Baru</h2>
                    <p>Isi data diri Anda untuk memulai</p>
                </div>
                
                <form id="registerForm">
                    <div class="input-group-custom">
                        <i class="fas fa-user"></i>
                        <input type="text" id="username" name="username" placeholder="Username" required>
                    </div>
                    
                    <div class="input-group-custom">
                        <i class="fas fa-user-circle"></i>
                        <input type="text" id="full_name" name="full_name" placeholder="Nama Lengkap" required>
                    </div>
                    
                    <div class="input-group-custom">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="password" name="password" placeholder="Buat Kata Sandi" required>
                        <span class="password-toggle" onclick="togglePassword('password')">
                            <i class="fas fa-eye-slash"></i>
                        </span>
                    </div>
                    
                    <div id="passwordStrength" class="password-strength">
                        <div class="strength-bar">
                            <div class="strength-bar-fill"></div>
                        </div>
                        <span class="strength-text"></span>
                    </div>
                    
                    <div class="input-group-custom">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="confirm_password" name="confirm_password" placeholder="Konfirmasi Kata Sandi" required>
                        <span class="password-toggle" onclick="togglePassword('confirm_password')">
                            <i class="fas fa-eye-slash"></i>
                        </span>
                    </div>
                    
                    <button type="submit" class="btn-register">
                        <i class="fas fa-user-plus"></i> Daftar Sekarang
                    </button>
                </form>
                
                <div class="divider">
                    <span>Atau daftar dengan</span>
                </div>
                
                <div class="social-buttons">
                    <button class="social-btn" onclick="socialSignup('facebook')">
                        <i class="fab fa-facebook-f"></i>
                        <span>Facebook</span>
                    </button>
                    <button class="social-btn" onclick="socialSignup('google')">
                        <i class="fab fa-google"></i>
                        <span>Google</span>
                    </button>
                </div>
                
                <div class="login-link">
                    Sudah punya akun? <a href="login.php">Masuk di sini</a>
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
        
        function socialSignup(provider) {
            Swal.fire({
                icon: 'info',
                title: 'Fitur Segera Hadir',
                text: `Daftar dengan ${provider} akan segera tersedia!`,
                confirmButtonColor: '#d35400'
            });
        }
        
        function checkPasswordStrength(password) {
            let strength = 0;
            if(password.length >= 6) strength++;
            if(password.match(/[a-z]+/)) strength++;
            if(password.match(/[A-Z]+/)) strength++;
            if(password.match(/[0-9]+/)) strength++;
            if(password.match(/[$@#&!]+/)) strength++;
            
            let strengthClass = '';
            let strengthText = '';
            
            if(password.length === 0) {
                strengthClass = '';
                strengthText = '';
            } else if(strength <= 2) {
                strengthClass = 'strength-weak';
                strengthText = 'Lemah';
            } else if(strength === 3) {
                strengthClass = 'strength-medium';
                strengthText = 'Sedang';
            } else {
                strengthClass = 'strength-strong';
                strengthText = 'Kuat';
            }
            
            $('#passwordStrength').removeClass('strength-weak strength-medium strength-strong');
            if(strengthClass) {
                $('#passwordStrength').addClass(strengthClass);
                $('.strength-text').text(strengthText);
            } else {
                $('.strength-text').text('');
                $('.strength-bar-fill').css('width', '0%');
            }
        }
        
        $(document).ready(function() {
            $('#password').on('keyup', function() {
                checkPasswordStrength($(this).val());
            });
            
            $('#registerForm').on('submit', function(e) {
                e.preventDefault();
                
                let username = $('#username').val().trim();
                let full_name = $('#full_name').val().trim();
                let password = $('#password').val();
                let confirm_password = $('#confirm_password').val();
                
                if(username === '') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Validasi Gagal',
                        text: 'Username tidak boleh kosong!',
                        confirmButtonColor: '#d35400'
                    });
                    return false;
                }
                
                if(username.length < 3) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Validasi Gagal',
                        text: 'Username minimal 3 karakter!',
                        confirmButtonColor: '#d35400'
                    });
                    return false;
                }
                
                if(full_name === '') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Validasi Gagal',
                        text: 'Nama lengkap tidak boleh kosong!',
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
                
                if(password.length < 6) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Validasi Gagal',
                        text: 'Kata sandi minimal 6 karakter!',
                        confirmButtonColor: '#d35400'
                    });
                    return false;
                }
                
                if(password !== confirm_password) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Validasi Gagal',
                        text: 'Konfirmasi kata sandi tidak cocok!',
                        confirmButtonColor: '#d35400'
                    });
                    return false;
                }
                
                Swal.fire({
                    title: 'Memproses...',
                    text: 'Membuat akun baru',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                $.ajax({
                    url: '../api/register_process.php',
                    type: 'POST',
                    data: {
                        username: username,
                        full_name: full_name,
                        password: password
                    },
                    dataType: 'json',
                    success: function(response) {
                        Swal.close();
                        if(response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Pendaftaran Berhasil!',
                                text: 'Silakan masuk dengan akun Anda',
                                confirmButtonColor: '#d35400'
                            }).then(function() {
                                window.location.href = 'login.php';
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Pendaftaran Gagal',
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