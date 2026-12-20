<?php
// Pelacak error aktif
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
include 'koneksi.php';

// Pengaman jika belum melakukan login
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}

// PROSES 1: AKSI TAMBAH DATA BARANG
if(isset($_POST['tambah_barang'])){
    $nama_barang = mysqli_real_escape_string($koneksi, $_POST['nama_barang']);
    $stok = intval($_POST['stok']);
    
    $query = "INSERT INTO barang (nama_barang, stok) VALUES ('$nama_barang', '$stok')";
    if(mysqli_query($koneksi, $query)){
        header("Location: data_barang.php");
        exit;
    }
}

// PROSES 2: AKSI EDIT DATA BARANG
if(isset($_POST['edit_barang'])){
    $id_barang = intval($_POST['id_barang']);
    $nama_barang = mysqli_real_escape_string($koneksi, $_POST['nama_barang']);
    $stok = intval($_POST['stok']);
    
    $query = "UPDATE barang SET nama_barang='$nama_barang', stok='$stok' WHERE id_barang=$id_barang";
    if(mysqli_query($koneksi, $query)){
        header("Location: data_barang.php");
        exit;
    }
}

// PROSES 3: AKSI HAPUS DATA BARANG
if(isset($_GET['hapus'])){
    $id_barang = intval($_GET['hapus']);
    
    $query = "DELETE FROM barang WHERE id_barang=$id_barang";
    if(mysqli_query($koneksi, $query)){
        header("Location: data_barang.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Master Data Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="index.php">Dashboard Inventaris</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link active" href="data_barang.php">Data Barang (CRUD)</a></li>
                <li class="nav-item"><a class="nav-link" href="peminjaman.php">Transaksi Peminjaman</a></li>
            </ul>
        </div>
        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
</nav>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Kelola Master Data Barang</h3>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambah">Tambah Barang Baru</button>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover table-striped mb-0">
                <thead class="table-primary">
                    <tr>
                        <th width="15%">ID Barang</th>
                        <th width="45%">Nama Item Barang</th>
                        <th width="20%">Sisa Stok</th>
                        <th width="20%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $ambil_data = mysqli_query($koneksi, "SELECT * FROM barang ORDER BY id_barang DESC");
                    if(mysqli_num_rows($ambil_data) > 0) {
                        while($row = mysqli_fetch_assoc($ambil_data)){
                    ?>
                    <tr>
                        <td><?php echo $row['id_barang']; ?></td>
                        <td><?php echo $row['nama_barang']; ?></td>
                        <td><span class="badge bg-secondary fs-6"><?php echo $row['stok']; ?> unit</span></td>
                        <td class="text-center">
                            <button class="btn btn-warning btn-sm me-1" data-bs-toggle="modal" data-bs-target="#modalEdit<?php echo $row['id_barang']; ?>">Edit</button>
                            <a href="data_barang.php?hapus=<?php echo $row['id_barang']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin?')">Hapus</a>
                        </td>
                    </tr>

                    <div class="modal fade" id="modalEdit<?php echo $row['id_barang']; ?>" data-bs-backdrop="static" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header bg-warning text-dark">
                                    <h5 class="modal-title">Form Modifikasi Data Barang</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="" method="POST">
                                    <div class="modal-body">
                                        <input type="hidden" name="id_barang" value="<?php echo $row['id_barang']; ?>">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Nama Barang</label>
                                            <input type="text" name="nama_barang" class="form-control" value="<?php echo $row['nama_barang']; ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Stok</label>
                                            <input type="number" name="stok" class="form-control" value="<?php echo $row['stok']; ?>" min="0" required>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" name="edit_barang" class="btn btn-warning">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <?php 
                        }
                    } else {
                        echo "<tr><td colspan='4' class='text-center text-muted py-3'>Tidak ada data barang di database.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambah" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Form Tambah Barang Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control" placeholder="Contoh: Laptop Asus" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Jumlah Stok</label>
                        <input type="number" name="stok" class="form-control" placeholder="Contoh: 10" min="0" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="tambah_barang" class="btn btn-success">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>