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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f4f6fb; }
        .navbar-gradient {
            background: linear-gradient(90deg, #1e3a8a 0%, #4338ca 55%, #6d28d9 100%);
            box-shadow: 0 2px 12px rgba(30, 58, 138, 0.25);
        }
        .navbar-gradient .navbar-brand {
            font-weight: 700;
            letter-spacing: 0.3px;
        }
        .navbar-gradient .navbar-brand i {
            background: rgba(255,255,255,0.15);
            padding: 6px 9px;
            border-radius: 8px;
            margin-right: 8px;
        }
        .navbar-gradient .nav-link {
            color: rgba(255,255,255,0.75) !important;
            font-weight: 500;
            border-radius: 8px;
            padding: 8px 14px !important;
            margin: 0 2px;
            transition: all 0.2s ease;
        }
        .navbar-gradient .nav-link:hover {
            color: #fff !important;
            background: rgba(255,255,255,0.12);
        }
        .navbar-gradient .nav-link.active {
            color: #fff !important;
            background: rgba(255,255,255,0.2);
        }
        .btn-logout {
            background: rgba(255,255,255,0.12);
            color: #fff;
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 8px;
            transition: all 0.2s ease;
        }
        .btn-logout:hover {
            background: #dc3545;
            border-color: #dc3545;
            color: #fff;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-gradient">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <i class="bi bi-box-seam"></i> InventarisKu
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="index.php"><i class="bi bi-house-door me-1"></i>Beranda</a></li>
                <li class="nav-item"><a class="nav-link active" href="data_barang.php"><i class="bi bi-boxes me-1"></i>Data Barang</a></li>
                <li class="nav-item"><a class="nav-link" href="peminjaman.php"><i class="bi bi-arrow-left-right me-1"></i>Peminjaman</a></li>
            </ul>
            <a href="logout.php" class="btn btn-logout btn-sm px-3"><i class="bi bi-box-arrow-right me-1"></i>Keluar</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="mb-0"><i class="bi bi-boxes text-primary me-2"></i>Kelola Master Data Barang</h3>
            <p class="text-muted mb-0">Kelola daftar barang dan stok yang tersedia</p>
        </div>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambah"><i class="bi bi-plus-lg me-1"></i>Tambah Barang Baru</button>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <table class="table table-hover table-striped mb-0">
                <thead style="background: linear-gradient(90deg, #1e3a8a, #4338ca); color: #fff;">
                    <tr>
                        <th width="15%">No</th>
                        <th width="45%">Nama Barang</th>
                        <th width="20%">Stok Tersedia</th>
                        <th width="20%" class="text-center">Kelola</th>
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
                        <td><strong><?php echo $row['nama_barang']; ?></strong></td>
                        <td>
                            <?php
                                $stok = (int)$row['stok'];
                                $warna = $stok <= 3 ? 'bg-danger' : ($stok <= 10 ? 'bg-warning text-dark' : 'bg-success');
                            ?>
                            <span class="badge <?php echo $warna; ?> fs-6 px-3 py-2"><?php echo $stok; ?> unit</span>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-warning btn-sm me-1" data-bs-toggle="modal" data-bs-target="#modalEdit<?php echo $row['id_barang']; ?>"><i class="bi bi-pencil-square"></i> Edit</button>
                            <a href="data_barang.php?hapus=<?php echo $row['id_barang']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin?')"><i class="bi bi-trash3"></i> Hapus</a>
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