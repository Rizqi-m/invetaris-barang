<?php
session_start();
include 'koneksi.php'; // Hubungkan ke database db_inventaris

// Pengaman session agar halaman hanya bisa diakses jika sudah login
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}

// 1. Query mengambil total jenis barang di tabel master
$query_barang = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM barang");
$total_barang = mysqli_fetch_assoc($query_barang)['total'];

// 2. Query mengambil total transaksi di tabel peminjaman
$query_pinjam = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM peminjaman");
$total_pinjam = mysqli_fetch_assoc($query_pinjam)['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Inventaris Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="index.php">Dashboard Inventaris</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="data_barang.php">Data Barang (CRUD)</a></li>
                <li class="nav-item"><a class="nav-link" href="peminjaman.php">Transaksi Peminjaman</a></li>
            </ul>
            <span class="navbar-text text-white me-3">
                Login sebagai: <strong><?php echo $_SESSION['username']; ?> (<?php echo $_SESSION['role']; ?>)</strong>
            </span>
            <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h3>Selamat Datang di Sistem Inventaris</h3>
    <p class="text-muted">Gunakan menu di atas untuk mengelola data master atau melihat transaksi.</p>
    <hr>

    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card text-white bg-success mb-3 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Total Ragam Barang</h5>
                    <p class="card-text fs-2 fw-bold"><?php echo $total_barang; ?> Item</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card text-white bg-warning mb-3 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Total Transaksi Peminjaman</h5>
                    <p class="card-text fs-2 fw-bold"><?php echo $total_pinjam; ?> Transaksi</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8 mx-auto bg-white p-4 rounded shadow-sm mb-4">
            <h5 class="text-center mb-3">Grafik Batang Jumlah Data Inventaris</h5>
            <div style="width: 100%; margin: auto;">
                <canvas id="canvasChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
    // Inisialisasi Chart.js secara dinamis berdasarkan data PHP dari database
    const ctx = document.getElementById('canvasChart').getContext('2d');
    const canvasChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Data Barang Master', 'Data Transaksi Peminjaman'],
            datasets: [{
                label: 'Jumlah Entitas Data',
                data: [<?php echo $total_barang; ?>, <?php echo $total_pinjam; ?>],
                backgroundColor: [
                    'rgba(40, 167, 69, 0.6)',
                    'rgba(255, 193, 7, 0.6)'
                ],
                borderColor: [
                    'rgba(40, 167, 69, 1)',
                    'rgba(255, 193, 7, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1 }
                }
            }
        }
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>