<?php
require_once __DIR__ . '/auth.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'LaundryCrafty' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: #f8f9fa;
            font-size: 14px;
            letter-spacing: -0.2px;
        }
        
        /* Navigation */
        .navbar {
            background-color: #fff;
            border-bottom: 1px solid #e0e0e0;
            padding: 15px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .navbar-brand {
            font-size: 18px;
            font-weight: 600;
            letter-spacing: -0.5px;
            color: #000 !important;
            text-transform: uppercase;
        }
        
        .navbar-brand::before {
            content: "⚫ ";
            font-size: 12px;
            margin-right: 5px;
        }
        
        .nav-link {
            color: #333 !important;
            font-size: 13px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 8px 15px !important;
            transition: color 0.3s;
        }
        
        .nav-link:hover {
            color: #000 !important;
        }
        
        .dropdown-toggle::after {
            margin-left: 8px;
        }
        
        /* Sidebar */
        .sidebar {
            background-color: #fff;
            min-height: calc(100vh - 70px);
            border-right: 1px solid #e0e0e0;
            padding: 20px 0;
            position: sticky;
            top: 70px;
        }
        
        .sidebar .nav-link {
            color: #666;
            padding: 12px 20px;
            border-left: 3px solid transparent;
            text-transform: none;
            font-size: 14px;
            display: flex;
            align-items: center;
        }
        
        .sidebar .nav-link i {
            margin-right: 10px;
            font-size: 16px;
        }
        
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: #f5f5f5;
            color: #000;
            border-left-color: #000;
        }
        
        /* Content */
        .content {
            padding: 30px;
        }
        
        .page-header {
            margin-bottom: 30px;
        }
        
        .page-header h1 {
            font-size: 28px;
            font-weight: 600;
            letter-spacing: -0.5px;
            margin-bottom: 5px;
        }
        
        .page-header p {
            color: #666;
            font-size: 14px;
            margin: 0;
        }
        
        /* Cards */
        .card {
            border: 1px solid #e0e0e0;
            border-radius: 4px;
            box-shadow: none;
            margin-bottom: 20px;
        }
        
        .card-header {
            background-color: #fff;
            border-bottom: 1px solid #e0e0e0;
            padding: 15px 20px;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .card-body {
            padding: 20px;
        }
        
        /* Buttons */
        .btn {
            padding: 10px 20px;
            font-size: 13px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-radius: 4px;
            border: none;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background-color: #000;
            color: #fff;
        }
        
        .btn-primary:hover {
            background-color: #333;
        }
        
        .btn-outline-primary {
            border: 1px solid #000;
            color: #000;
            background-color: transparent;
        }
        
        .btn-outline-primary:hover {
            background-color: #000;
            color: #fff;
        }
        
        .btn-outline-danger {
            border: 1px solid #dc3545;
            color: #dc3545;
            background-color: transparent;
        }
        
        .btn-outline-danger:hover {
            background-color: #dc3545;
            color: #fff;
        }
        
        /* Tables */
        .table {
            font-size: 14px;
        }
        
        .table thead th {
            background-color: #f8f9fa;
            border-bottom: 2px solid #e0e0e0;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
            padding: 15px;
        }
        
        .table tbody td {
            padding: 15px;
            vertical-align: middle;
        }
        
        /* Forms */
        .form-label {
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            margin-bottom: 8px;
        }
        
        .form-control,
        .form-select {
            border: 1px solid #ddd;
            padding: 10px 12px;
            font-size: 14px;
            border-radius: 4px;
        }
        
        .form-control:focus,
        .form-select:focus {
            border-color: #000;
            box-shadow: 0 0 0 0.2rem rgba(0,0,0,0.1);
        }
        
        /* Stats Cards */
        .stat-card {
            background: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 4px;
            padding: 20px;
            text-align: center;
        }
        
        .stat-card h3 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .stat-card p {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #666;
            margin: 0;
        }
        
        /* Badge */
        .badge {
            padding: 6px 12px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        
        /* Alert */
        .alert {
            border-radius: 4px;
            padding: 15px;
            margin-bottom: 20px;
        }
        
        .alert-info {
            background-color: #d1ecf1;
            border: 1px solid #bee5eb;
            color: #0c5460;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="/laundrycrafty/modules/dashboard/index.php">
                LaundryCrafty
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/laundrycrafty/modules/dashboard/index.php">Home</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <?= htmlspecialchars($_SESSION['nama_lengkap']) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="/laundrycrafty/logout.php">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    
    <div class="container-fluid">
        <div class="row">
            <nav class="col-md-2 d-md-block sidebar">
                <div class="position-sticky">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="/laundrycrafty/modules/dashboard/index.php">
                                <i class="bi bi-speedometer2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/laundrycrafty/modules/pelanggan/index.php">
                                <i class="bi bi-people"></i> Pelanggan
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/laundrycrafty/modules/layanan/index.php">
                                <i class="bi bi-gear"></i> Layanan
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/laundrycrafty/modules/transaksi/index.php">
                                <i class="bi bi-cart"></i> Transaksi
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/laundrycrafty/modules/laporan/index.php">
                                <i class="bi bi-graph-up"></i> Laporan
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>
            
            <main class="col-md-10 ms-sm-auto content">
