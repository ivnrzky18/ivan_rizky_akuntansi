<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Admin Panel')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f1f3f6;
        }

        .sidebar {
            height: 100vh;
            background-color:rgb(21, 34, 56);
            color: #ffffff;
            width: 250px;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 60px;
        }

        .sidebar a {
            color: #cbd5e1;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 20px;
            text-decoration: none;
            transition: 0.2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: #334155;
            color: #ffffff;
        }

        .navbar-custom {
            height: 60px;
            background-color:rgb(28, 35, 53);
            padding-left: 260px;
            color: #fff;
        }

        .content-wrapper {
            margin-left: 250px;
            padding: 30px;
        }

        .sidebar h4 {
            text-align: center;
            color: #fff;
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .content-wrapper {
                margin-left: 0;
                padding: 20px;
            }

            .navbar-custom {
                padding-left: 0;
            }
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h4>Ivnrzky</h4>
    <a href="/dashboard" class="{{ request()->is('dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="/Djurnal" class="{{ request()->is('djurnal') ? 'active' : '' }}"><i class="bi bi-journal-bookmark"></i> Djurnal</a>
    <a href="/Perkiraan" class="{{ request()->is('perkiraan') ? 'active' : '' }}"><i class="bi bi-list-columns-reverse"></i> Perkiraan</a>
    <a href="/Kelompok" class="{{ request()->is('kelompok') ? 'active' : '' }}"><i class="bi bi-collection"></i> Kelompok</a>
    <a href="/Hjurnal" class="{{ request()->is('hjurnal') ? 'active' : '' }}"><i class="bi bi-book-half"></i> Hjurnal</a>
    <a href="/TabelAkuntansiHistoryBackup" class="{{ request()->is('tabel_akuntansi_history_backup') ? 'active' : '' }}"><i class="bi bi-archive"></i> Data History Backup</a>
    <a href="/TabelAkuntansiJurnalKeluar" class="{{ request()->is('tabel_akuntansi_jurnal_keluar') ? 'active' : '' }}"><i class="bi bi-box-arrow-up"></i> Data Jurnal Keluar</a>
    <a href="/TabelAkuntansiJurnalMasuk" class="{{ request()->is('tabel_akuntansi_jurnal_masuk') ? 'active' : '' }}"><i class="bi bi-box-arrow-in-down"></i> Data Jurnal Masuk</a>
    <a href="/TabelAkuntansiMaster" class="{{ request()->is('tabel_akuntansi_master') ? 'active' : '' }}"><i class="bi bi-list-columns"></i> Data Master</a>
</div>

<!-- Navbar -->
<nav class="navbar navbar-custom navbar-dark">
    <div class="container-fluid">
        <span class="navbar-brand mb-0 h5">@yield('title', 'Admin Panel')</span>
    </div>
</nav>

<!-- Main Content -->
<div class="content-wrapper">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
