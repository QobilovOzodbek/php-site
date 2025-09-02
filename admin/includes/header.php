<?php if (!isset($pageTitle)) $pageTitle = "Admin"; ?>
<!DOCTYPE html>
<html lang="uz">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= htmlspecialchars($pageTitle) ?> | Admin</title>

    <!-- CSS Kutubxonalar -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/gh/startbootstrap/startbootstrap-sb-admin-2@master/dist/css/sb-admin-2.min.css"
        rel="stylesheet">

    <style>
        body {
            background: #f8f9fc;
        }

        .sidebar .btn {
            text-align: left;
            padding: 8px 10px;
            font-size: 14px;
            border-radius: 6px;
            transition: 0.2s;
            color: white;
            border: none;
        }

        .sidebar .btn:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .topbar-title {
            font-weight: bold;
            color: #2a5298;
            font-size: 18px;
        }

        /* Dark Mode */
        .dark-mode {
            background-color: #1e1e2f !important;
            color: #f8f9fc !important;
        }

        .dark-mode .navbar,
        .dark-mode .sidebar {
            background: #2c2c3e !important;
        }

        .dark-mode .card {
            background: #2f2f40 !important;
            color: #f8f9fc;
        }
    </style>
</head>

<body id="page-top">

    <div id="wrapper">
        <!-- Sidebar -->
        <ul class="navbar-nav sidebar sidebar-dark accordion py-3"
            style="background:linear-gradient(180deg,#1e3c72,#2a5298);" id="accordionSidebar">
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="dashboard.php">
                <i class="fas fa-shield-alt me-2"></i> <span class="fw-bold">Admin Panel</span>
            </a>
            <hr class="sidebar-divider my-2">
            <li class="nav-item mb-2">
                <a class="btn btn-sm w-100" href="dashboard.php">
                    <i class="fas fa-chart-line"></i> Dashboard
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="btn btn-sm w-100" href="contracts.php">
                    <i class="fas fa-file-signature"></i> Shartnomalar
                </a>
            </li>
            <li class="nav-item">
                <a class="btn btn-sm w-100 btn-danger" href="logout.php">
                    <i class="fas fa-sign-out-alt"></i> Chiqish
                </a>
            </li>
        </ul>

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <!-- Topbar -->
                <nav class="navbar navbar-light bg-white topbar mb-3 shadow-sm px-3">
                    <button class="btn btn-outline-secondary btn-sm d-md-none me-2" id="sidebarToggleTop">
                        <i class="fa fa-bars"></i>
                    </button>
                    <span class="topbar-title"><?= htmlspecialchars($pageTitle) ?></span>
                    <div class="ms-auto d-flex align-items-center">
                        <button id="darkModeToggle" class="btn btn-sm btn-outline-dark me-2">
                            <i class="fas fa-moon"></i>
                        </button>
                        <span class="badge bg-secondary"><i class="fas fa-user-circle"></i> Admin</span>
                    </div>
                </nav>
                <div class="container-fluid">
