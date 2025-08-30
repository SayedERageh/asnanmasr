<?php
session_start();
include('include/config.php');

if(!isset($_SESSION['id']) || $_SESSION['id'] == 0) {
    header('location:logout.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم | الرئيسية</title>
    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Cairo', sans-serif !important; }
        #sidebar { width: 220px; position: fixed; top: 0; bottom: 0; background: #343a40; color: #fff; padding-top: 60px; }
        #sidebar a { color: #fff; display: block; padding: 10px 20px; text-decoration: none; }
        #sidebar a:hover { background: #495057; }
        .content { margin-right: 220px; padding: 20px; }
        .navbar { position: fixed; top: 0; right: 0; left: 220px; z-index: 1000; }
    </style>
</head>
<body>

<!-- Sidebar -->
<div id="sidebar">
    <h4 class="text-center py-3">لوحة التحكم</h4>
    <a href="dashboard.php"><i class="fa fa-home"></i> الرئيسية</a>
    <a href="companies.php"><i class="fa fa-building"></i> الشركات</a>
    <a href="price_lists.php"><i class="fa fa-list"></i> قوائم الأسعار</a>
    <a href="logout.php"><i class="fa fa-sign-out"></i> تسجيل خروج</a>
</div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <span class="navbar-brand">مرحبًا، <?= htmlspecialchars($_SESSION['name'] ?? 'المستخدم') ?></span>
    </div>
</nav>

<!-- Main content -->
<div class="content">
    <div class="container-fluid">
        <h2>لوحة التحكم الرئيسية</h2>
        <p>هنا يمكنك إدارة الشركات وقوائم الأسعار وكل محتوى الموقع.</p>
    </div>
</div>

<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
