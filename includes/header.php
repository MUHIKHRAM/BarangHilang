<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pencatatan Barang Hilang</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- DataTables 2.3.7 CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.7/css/dataTables.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.3/css/responsive.dataTables.min.css">
    
    <!-- SweetAlert2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: #fef9e8;
            color: #2c3e50;
        }
        
                /* SweetAlert2 Custom Styling - Light Theme */
        .swal2-popup {
            font-family: 'Inter', sans-serif;
            border-radius: 20px !important;
        }

        .swal2-title {
            color: #2c3e50 !important;
        }

        .swal2-html-container {
            color: #5a6e7e !important;
        }

        .swal2-confirm {
            background: linear-gradient(145deg, #d35400 0%, #e67e22 100%) !important;
            border: none !important;
            border-radius: 12px !important;
            font-weight: 600 !important;
        }

        .swal2-cancel {
            background: #ecf0f1 !important;
            color: #5a6e7e !important;
            border: none !important;
            border-radius: 12px !important;
        }

        .swal2-icon.swal2-success {
            border-color: #27ae60 !important;
        }

        .swal2-icon.swal2-success .swal2-success-ring {
            border-color: rgba(39,174,96,0.3) !important;
        }

        .swal2-icon.swal2-error {
            border-color: #e74c3c !important;
        }

        .swal2-icon.swal2-warning {
            border-color: #f39c12 !important;
        }

        .swal2-icon.swal2-question {
            border-color: #d35400 !important;
        }

        .swal2-popup.swal2-toast {
            border-radius: 12px !important;
        }

        /* Navbar Modern - Orange Theme */
        .navbar {
            background: linear-gradient(135deg, #ff6b35 0%, #f7931e 100%);
            padding: 12px 0;
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            letter-spacing: -0.5px;
            color: #ffffff !important;
        }
        
        .navbar-brand i {
            color: #ffffff;
            margin-right: 10px;
        }
        
        .nav-link {
            color: rgba(255,255,255,0.9) !important;
            font-weight: 500;
            transition: all 0.3s;
            margin: 0 10px;
        }
        
        .nav-link:hover {
            color: #ffffff !important;
            transform: translateY(-2px);
        }
        
        /* Main Content */
        .main-content {
            padding: 40px 30px;
            min-height: calc(100vh - 70px);
            background: #fef9e8;
        }
        
        /* Cards Modern */
        .card {
            background: #ffffff;
            border: none;
            border-radius: 16px;
            margin-bottom: 20px;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(247,147,30,0.15);
        }
        
        .card-header {
            background: transparent;
            border-bottom: 2px solid #fef0e0;
            padding: 20px 25px;
            font-weight: 600;
            color: #2c3e50;
        }
        
        .card-body {
            padding: 25px;
        }
        
        /* Stats Cards */
        .stats-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 25px;
            text-align: center;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(247,147,30,0.2);
        }
        
        .stats-card i {
            font-size: 40px;
            margin-bottom: 15px;
        }
        
        .stats-card i.text-orange { color: #ff6b35; }
        .stats-card i.text-green { color: #28a745; }
        .stats-card i.text-warning { color: #f39c12; }
        
        .stats-card h3 {
            font-size: 32px;
            font-weight: 700;
            margin: 10px 0;
            color: #2c3e50;
        }
        
        .stats-card p {
            color: #7f8c8d;
            margin: 0;
            font-size: 14px;
            font-weight: 500;
        }
        
        /* Buttons */
        .btn-primary {
            background: linear-gradient(135deg, #ff6b35 0%, #f7931e 100%);
            border: none;
            border-radius: 10px;
            padding: 10px 24px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #f05a28 0%, #e67e22 100%);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255,107,53,0.4);
        }
        
        .btn-success {
            background: transparent;
            border: 1px solid #28a745;
            color: #28a745;
            border-radius: 8px;
            padding: 6px 16px;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .btn-success:hover {
            background: #28a745;
            color: #ffffff;
            transform: translateY(-2px);
        }
        
        .btn-warning {
            background: transparent;
            border: 1px solid #f39c12;
            color: #f39c12;
            border-radius: 8px;
            padding: 6px 16px;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .btn-warning:hover {
            background: #f39c12;
            color: #ffffff;
            transform: translateY(-2px);
        }
        
        .btn-danger {
            background: transparent;
            border: 1px solid #e74c3c;
            color: #e74c3c;
            border-radius: 8px;
            padding: 6px 16px;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .btn-danger:hover {
            background: #e74c3c;
            color: #ffffff;
            transform: translateY(-2px);
        }
        
        .btn-sm {
            padding: 5px 12px;
            font-size: 12px;
        }
        
        /* DataTables Custom Styling - Light Theme */
        .dataTable {
            color: #2c3e50 !important;
            border-collapse: separate !important;
            border-spacing: 0 !important;
        }
        
        .dataTable thead th {
            background: #fef9e8 !important;
            color: #ff6b35 !important;
            border-bottom: 2px solid #ff6b35 !important;
            padding: 15px !important;
            font-weight: 700 !important;
            font-size: 14px;
        }
        
        .dataTable tbody td {
            padding: 12px 15px !important;
            border-bottom: 1px solid #f0f0f0 !important;
            color: #2c3e50 !important;
        }
        
        .dataTable tbody tr:hover {
            background: #fff5e8 !important;
        }
        
        /* DataTables Controls */
        .dt-layout-row {
            margin-bottom: 20px !important;
        }
        
        .dt-search input {
            background: #ffffff !important;
            border: 1px solid #e0e0e0 !important;
            border-radius: 10px !important;
            padding: 8px 15px !important;
            color: #2c3e50 !important;
            margin-left: 10px !important;
        }
        
        .dt-search input:focus {
            border-color: #ff6b35 !important;
            outline: none !important;
            box-shadow: 0 0 0 3px rgba(255,107,53,0.1) !important;
        }
        
        .dt-length select {
            background: #ffffff !important;
            border: 1px solid #e0e0e0 !important;
            border-radius: 10px !important;
            padding: 8px !important;
            color: #2c3e50 !important;
            margin: 0 8px !important;
        }
        
        .dt-paging {
            margin-top: 20px !important;
        }
        
        .dt-paging-button {
            background: #ffffff !important;
            border: 1px solid #e0e0e0 !important;
            border-radius: 8px !important;
            color: #2c3e50 !important;
            margin: 0 3px !important;
            padding: 8px 12px !important;
        }
        
        .dt-paging-button.current {
            background: #ff6b35 !important;
            border-color: #ff6b35 !important;
            color: #ffffff !important;
        }
        
        .dt-paging-button:hover:not(.disabled) {
            background: #ff6b35 !important;
            border-color: #ff6b35 !important;
            color: #ffffff !important;
        }
        
        .dt-info {
            color: #7f8c8d !important;
            margin-top: 10px !important;
        }
        
        /* Status Badges */
        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }
        
        .status-hilang {
            background: #fee2e2;
            color: #e74c3c;
        }
        
        .status-ditemukan {
            background: #e0f7e8;
            color: #28a745;
        }
        
        .status-pencarian {
            background: #fff3e0;
            color: #f39c12;
        }
        
        /* Modal Custom */
        .modal-content {
            background: #ffffff;
            border: none;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.1);
        }
        
        .modal-header {
            border-bottom: 2px solid #fef0e0;
            padding: 20px 25px;
        }
        
        .modal-header .modal-title {
            color: #2c3e50;
            font-weight: 700;
        }
        
        .modal-body {
            padding: 25px;
        }
        
        .modal-footer {
            border-top: 1px solid #f0f0f0;
            padding: 20px 25px;
        }
        
        .form-control {
            background: #ffffff;
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            color: #2c3e50;
            padding: 12px 15px;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            background: #ffffff;
            border-color: #ff6b35;
            box-shadow: 0 0 0 3px rgba(255,107,53,0.1);
            color: #2c3e50;
        }
        
        .form-label {
            color: #2c3e50;
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        .form-label .text-danger {
            color: #e74c3c !important;
        }
        
        /* Animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .fade-in {
            animation: fadeIn 0.5s ease;
        }
        
        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f0f0f0;
        }
        
        ::-webkit-scrollbar-thumb {
            background: #ff6b35;
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #e05a2a;
        }
        
        /* Headings */
        h2 {
            font-weight: 700;
            letter-spacing: -0.5px;
            margin-bottom: 30px;
            position: relative;
            display: inline-block;
            color: #2c3e50;
        }
        
        h2:after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 50px;
            height: 3px;
            background: #ff6b35;
            border-radius: 2px;
        }
        
        /* Text Colors */
        .text-orange {
            color: #ff6b35 !important;
        }
        
        .bg-orange-light {
            background: #fff5e8;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <a class="navbar-brand" href="dashboard.php">
            <i class="fas fa-search"></i> LOST & FOUND
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <?php if(isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true): ?>
                <li class="nav-item">
                    <span class="nav-link">
                        <i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['full_name']); ?>
                    </span>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="dashboard.php">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="logout.php">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </li>
                <?php else: ?>
                <li class="nav-item">
                    <a class="nav-link" href="login.php">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="register.php">
                        <i class="fas fa-user-plus"></i> Register
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<div class="container-fluid main-content">