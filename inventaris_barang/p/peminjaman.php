<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi Peminjaman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="index.php">Dashboard Inventaris</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="data_barang.php">Data Barang (CRUD)</a></li>
                <li class="nav-item"><a class="nav-link active" href="peminjaman.php">Transaksi Peminjaman</a></li>
            </ul>
        </div>
        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
</nav>

<div class="container mt-4">
    <h3>Data Jurnal Transaksi Peminjaman Barang</h3>
    <p class="text-muted">Halaman ini menampilkan log peminjaman barang terintegrasi dengan Relasi SQL JOIN.</p>
    <hr>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-primary">
                    <tr>
                        <th>ID Transaksi</th>
                        <th>Nama Item Barang (SQL JOIN)</th>
                        <th>Petugas / Penginput (SQL JOIN)</th>
                        <th>Tanggal Peminjaman</th>
                        <th>Kuantitas Pinjam</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // SQL Query menggunakan INNER JOIN untuk menggabungkan 3 tabel terkait
                    $sql_join = "SELECT 
                                    peminjaman.id_peminjaman, 
                                    barang.nama_barang, 
                                    users.username, 
                                    peminjaman.tgl_pinjam, 
                                    peminjaman.jumlah 
                                 FROM peminjaman 
                                 INNER JOIN barang ON peminjaman.id_barang = barang.id_barang 
                                 INNER JOIN users ON peminjaman.id_user = users.id_user 
                                 ORDER BY peminjaman.id_peminjaman ASC";
                    
                    $query_join = mysqli_query($koneksi, $sql_join);
                    
                    if(mysqli_num_rows($query_join) > 0){
                        while($row = mysqli_fetch_assoc($query_join)){
                            echo "<tr>";
                            echo "<td><strong>#TRX-0" . $row['id_peminjaman'] . "</strong></td>";
                            echo "<td>" . $row['nama_barang'] . "</td>"; // Menampilkan Nama Barang riil, hasil dari JOIN tabel barang
                            echo "<td>" . $row['username'] . "</td>";    // Menampilkan Nama User riil, hasil dari JOIN tabel users
                            echo "<td>" . date('d F Y', strtotime($row['tgl_pinjam'])) . "</td>";
                            echo "<td>" . $row['jumlah'] . " unit</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' class='text-center text-muted py-3'>Belum ada riwayat transaksi peminjaman ditemukan.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>