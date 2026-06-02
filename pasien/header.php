<?php
require_once "../config/config.php";
if (!isset($_SESSION['username'])) {
    echo "<script>window.location='" . base_url('auth/login.php') . "';</script>";
    exit();
}
$current_dir = basename(dirname($_SERVER['PHP_SELF']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <title>Sistem Pakar Gizi Buruk</title>

    <!-- General CSS Files -->
    <link rel="stylesheet" href="<?= base_url() ?>/asset/node_modules/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= base_url() ?>/asset/node_modules/@fortawesome/fontawesome-free/css/all.min.css">
    <!-- CSS Libraries -->
    <link rel="stylesheet" href="<?= base_url() ?>/asset/node_modules/bootstrap-social/bootstrap-social.css">

    <!-- Template CSS -->
    <link href="<?= base_url() ?>/asset/datatable/css/datatables.css" rel="stylesheet" type="text/css">
    <link href="<?= base_url() ?>/asset/sweetalert/sweetalert.css" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="<?= base_url() ?>/asset/assets/css/style.css">
    <link rel="stylesheet" href="<?= base_url() ?>/asset/assets/css/components.css">
    <link rel="stylesheet" href="<?= base_url() ?>/asset/assets/css/premium.css">
</head>

<body>
    <div id="app">
        <div class="main-wrapper main-wrapper-1">
            <div class="navbar-bg bg-primary">
                <center>
                    <div class="mt-3 text-white text-center">
                        <h4>Diagnosa Gizi Buruk</h4>
                    </div>
                </center>
            </div>
            <nav class="navbar navbar-expand-lg main-navbar">
                <form class="form-inline mr-auto">
                    <ul class="navbar-nav mr-3">
                        <li><a href="#" data-toggle="sidebar" class="nav-link nav-link-lg"><i class="fas fa-bars"></i></a></li>
                    </ul>
                </form>
                <ul class="navbar-nav navbar-right">
                    <li class="dropdown"><a href="#" data-toggle="dropdown" class="nav-link dropdown-toggle nav-link-lg nav-link-user">
                            <img alt="image" src="<?= base_url() ?>/asset/assets/img/avatar_0.png" class="rounded-circle mr-1">
                            <div class="d-sm-none d-lg-inline-block">Selamat Datang, <?= htmlspecialchars($_SESSION['username']); ?></div>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">
                            <div class="dropdown-divider"></div>
                            <a href="<?= base_url('auth/logout.php') ?>" class="dropdown-item has-icon text-danger">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                        </div>
                    </li>
                </ul>
            </nav>
            <div class="main-sidebar">
                <aside id="sidebar-wrapper">
                    <div class="sidebar-brand sidebar-brand-sm">
                        <a href="<?= base_url('Dashboard/index.php') ?>">SP</a>
                    </div>
                    <ul class="sidebar-menu">
                        <li>
                            <div class="sidebar-brand">
                                <a href="<?= base_url('Dashboard/index.php') ?>">Sistem Pakar</a>
                            </div>
                        </li>
                        <li <?= ($current_dir == 'Dashboard') ? 'class="active"' : '' ?>><a class="nav-link" href="../Dashboard/index.php"><i class="fas fa-home"></i> <span>Home</span></a></li>
                        <li <?= ($current_dir == 'pasien') ? 'class="active"' : '' ?>><a class="nav-link" href="../pasien/index.php"><i class="fas fa-user-injured"></i> <span>Pasien</span></a></li>
                        <li <?= ($current_dir == 'penyakit') ? 'class="active"' : '' ?>><a class="nav-link" href="../penyakit/index.php"><i class="fas fa-disease"></i> <span>Penyakit</span></a></li>
                        <li <?= ($current_dir == 'gejala') ? 'class="active"' : '' ?>><a class="nav-link" href="../gejala/index.php"><i class="fas fa-head-side-cough"></i> <span>Gejala</span></a></li>
                        <li <?= ($current_dir == 'diagnosa') ? 'class="active"' : '' ?>><a class="nav-link" href="../diagnosa/index.php"><i class="fas fa-stethoscope"></i> <span>Diagnosa</span></a></li>
                        <li <?= ($current_dir == 'hasil') ? 'class="active"' : '' ?>><a class="nav-link" href="../hasil/index.php"><i class="fas fa-notes-medical"></i> <span>Hasil</span></a></li>
                        <li><a class="nav-link" href="../auth/logout.php"><i class="fas fa-sign-out-alt"></i> <span>Keluar</span></a></li>
                    </ul>
                </aside>
            </div>
