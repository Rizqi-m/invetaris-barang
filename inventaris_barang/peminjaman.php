<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}

date_default_timezone_set('Asia/Jakarta');
$pesan_error = '';

// ---- PINJAM BARANG ----
if (isset($_POST['pinjam'])) {
    $id_barang = intval($_POST['id_barang']);
    $jumlah    = intval($_POST['jumlah']);
    $durasi    = intval($_POST['durasi']);              // dalam menit
    if ($durasi === 0) {                                // pilihan "Custom"
        $angka   = intval($_POST['durasi_custom']);
        $satuan  = $_POST['satuan'] ?? 'menit';
        $pengali = ['menit' => 1, 'jam' => 60, 'hari' => 1440];
        $durasi  = $angka * ($pengali[$satuan] ?? 1);   // dikonversi ke menit
    }
    $id_user = $_SESSION['id_user'];

    if ($id_barang < 1 || $jumlah < 1 || $durasi < 1) {
        $pesan_error = "Barang, jumlah, dan durasi harus diisi dengan benar.";
    } elseif ($durasi > 525600) {                       // batas maksimal 365 hari
        $pesan_error = "Durasi pinjam maksimal 365 hari.";
    } else {
        mysqli_begin_transaction($koneksi);

        // kurangi stok hanya kalau stok cukup (aman dari dua orang pinjam bersamaan)
        $stmt = mysqli_prepare($koneksi,
            "UPDATE barang SET stok = stok - ? WHERE id_barang = ? AND stok >= ?");
        mysqli_stmt_bind_param($stmt, "iii", $jumlah, $id_barang, $jumlah);
        mysqli_stmt_execute($stmt);

        if (mysqli_stmt_affected_rows($stmt) === 1) {
            $tgl     = date('Y-m-d');
            $mulai   = date('Y-m-d H:i:s');
            $batas   = date('Y-m-d H:i:s', time() + $durasi * 60);

            $stmt2 = mysqli_prepare($koneksi,
                "INSERT INTO peminjaman
                 (id_barang, id_user, tgl_pinjam, waktu_pinjam, durasi_menit, batas_kembali, jumlah, status)
                 VALUES (?, ?, ?, ?, ?, ?, ?, 'dipinjam')");
            mysqli_stmt_bind_param($stmt2, "iissisi",
                $id_barang, $id_user, $tgl, $mulai, $durasi, $batas, $jumlah);
            mysqli_stmt_execute($stmt2);

            mysqli_commit($koneksi);
            header("Location: peminjaman.php");
            exit;
        } else {
            mysqli_rollback($koneksi);
            $pesan_error = "Stok tidak cukup.";
        }
    }
}

// ---- KEMBALIKAN BARANG ----
if (isset($_POST['kembalikan'])) {
    $id = intval($_POST['id_peminjaman']);
    mysqli_begin_transaction($koneksi);

    $stmt = mysqli_prepare($koneksi,
        "SELECT id_barang, jumlah FROM peminjaman
         WHERE id_peminjaman = ? AND status = 'dipinjam' FOR UPDATE");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($data) {
        $sekarang = date('Y-m-d H:i:s');
        $u1 = mysqli_prepare($koneksi,
            "UPDATE peminjaman SET status='dikembalikan', waktu_kembali=? WHERE id_peminjaman=?");
        mysqli_stmt_bind_param($u1, "si", $sekarang, $id);
        mysqli_stmt_execute($u1);

        $u2 = mysqli_prepare($koneksi,
            "UPDATE barang SET stok = stok + ? WHERE id_barang = ?");
        mysqli_stmt_bind_param($u2, "ii", $data['jumlah'], $data['id_barang']);
        mysqli_stmt_execute($u2);
    }
    mysqli_commit($koneksi);
    header("Location: peminjaman.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi Peminjaman</title>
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
                <li class="nav-item"><a class="nav-link" href="data_barang.php"><i class="bi bi-boxes me-1"></i>Data Barang</a></li>
                <li class="nav-item"><a class="nav-link active" href="peminjaman.php"><i class="bi bi-arrow-left-right me-1"></i>Peminjaman</a></li>
            </ul>
            <a href="logout.php" class="btn btn-logout btn-sm px-3"><i class="bi bi-box-arrow-right me-1"></i>Keluar</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h3><i class="bi bi-arrow-left-right text-primary me-2"></i>Data Jurnal Transaksi Peminjaman Barang</h3>
    <p class="text-muted">Pinjam barang dengan batas waktu. Timer akan menghitung mundur sampai waktu habis.</p>
    <hr>

    <?php if ($pesan_error): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($pesan_error); ?></div>
    <?php endif; ?>

    <!-- FORM PINJAM -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-success text-white">Pinjam Barang</div>
        <div class="card-body">
            <form method="POST" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-bold">Barang</label>
                    <select name="id_barang" class="form-select" required>
                        <option value="">-- pilih barang --</option>
                        <?php
                        $qb = mysqli_query($koneksi, "SELECT * FROM barang WHERE stok > 0 ORDER BY nama_barang");
                        while ($b = mysqli_fetch_assoc($qb)) {
                            echo "<option value='" . $b['id_barang'] . "'>" .
                                 htmlspecialchars($b['nama_barang']) .
                                 " (stok: " . $b['stok'] . ")</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-bold">Jumlah</label>
                    <input type="number" name="jumlah" class="form-control" min="1" value="1" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Lama Pinjam</label>
                    <select name="durasi" id="durasi" class="form-select">
                        <option value="30">30 menit</option>
                        <option value="60" selected>1 jam</option>
                        <option value="180">3 jam</option>
                        <option value="1440">1 hari</option>
                        <option value="0">Custom...</option>
                    </select>
                    <div class="input-group mt-2 d-none" id="custom_wrap">
                        <input type="number" name="durasi_custom" id="durasi_custom"
                               class="form-control" min="1" placeholder="Angka">
                        <select name="satuan" class="form-select" style="max-width: 110px;">
                            <option value="menit">menit</option>
                            <option value="jam">jam</option>
                            <option value="hari" selected>hari</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" name="pinjam" class="btn btn-success w-100">Pinjam Sekarang</button>
                </div>
            </form>
        </div>
    </div>

    <!-- TABEL PEMINJAMAN -->
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0 align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>ID</th>
                        <th>Barang</th>
                        <th>Peminjam</th>
                        <th>Jumlah</th>
                        <th>Batas Kembali</th>
                        <th>Sisa Waktu</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $sql = "SELECT p.id_peminjaman, b.nama_barang, u.username, p.jumlah,
                               p.batas_kembali, p.status
                        FROM peminjaman p
                        INNER JOIN barang b ON p.id_barang = b.id_barang
                        INNER JOIN users u  ON p.id_user = u.id_user
                        ORDER BY p.status ASC, p.batas_kembali ASC";
                $q = mysqli_query($koneksi, $sql);

                if (mysqli_num_rows($q) > 0) {
                    while ($row = mysqli_fetch_assoc($q)) {
                        $aktif = ($row['status'] === 'dipinjam');
                        echo "<tr>";
                        echo "<td><strong>#TRX-" . $row['id_peminjaman'] . "</strong></td>";
                        echo "<td>" . htmlspecialchars($row['nama_barang']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['username']) . "</td>";
                        echo "<td>" . $row['jumlah'] . " unit</td>";
                        echo "<td>" . ($row['batas_kembali'] ? date('d M Y H:i', strtotime($row['batas_kembali'])) : '-') . "</td>";
                        echo "<td>";
                        if ($aktif) {
                            $ms = strtotime($row['batas_kembali']) * 1000;   // epoch dalam milidetik
                            echo "<span class='timer badge bg-primary fs-6' data-deadline='" . $ms . "'>--:--:--</span>";
                        } else {
                            echo "<span class='badge bg-success'>Dikembalikan</span>";
                        }
                        echo "</td><td>";
                        if ($aktif) {
                            echo "<form method='POST' onsubmit=\"return confirm('Barang sudah dikembalikan?')\">
                                    <input type='hidden' name='id_peminjaman' value='" . $row['id_peminjaman'] . "'>
                                    <button name='kembalikan' class='btn btn-sm btn-outline-success'>Kembalikan</button>
                                  </form>";
                        }
                        echo "</td></tr>";
                    }
                } else {
                    echo "<tr><td colspan='7' class='text-center text-muted py-3'>Belum ada riwayat transaksi peminjaman ditemukan.</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Selisih jam server vs jam browser, supaya timer akurat walau jam perangkat salah
const offset = <?php echo time() * 1000; ?> - Date.now();

const pad = n => String(n).padStart(2, '0');

function format(ms) {
    let s = Math.floor(ms / 1000);
    const d = Math.floor(s / 86400); s %= 86400;
    const h = Math.floor(s / 3600);  s %= 3600;
    const m = Math.floor(s / 60);    s %= 60;
    return (d > 0 ? d + ' hari ' : '') + pad(h) + ':' + pad(m) + ':' + pad(s);
}

function tick() {
    const sekarang = Date.now() + offset;
    document.querySelectorAll('.timer').forEach(el => {
        const sisa = Number(el.dataset.deadline) - sekarang;
        if (sisa <= 0) {
            el.textContent = 'WAKTU HABIS';
            el.className = 'timer badge bg-danger fs-6';
        } else {
            el.textContent = format(sisa);
            // kuning saat tinggal 5 menit
            el.className = 'timer badge fs-6 ' + (sisa <= 5 * 60000 ? 'bg-warning text-dark' : 'bg-primary');
        }
    });
}
tick();
setInterval(tick, 1000);

// tampilkan input custom hanya jika memilih "Custom"
document.getElementById('durasi').addEventListener('change', function () {
    const wrap = document.getElementById('custom_wrap');
    const c = document.getElementById('durasi_custom');
    wrap.classList.toggle('d-none', this.value !== '0');
    c.required = (this.value === '0');
});
</script>
</body>
</html>
