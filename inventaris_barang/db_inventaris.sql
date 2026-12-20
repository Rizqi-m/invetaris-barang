ALTER TABLE peminjaman
  ADD COLUMN waktu_pinjam  DATETIME NULL AFTER tgl_pinjam,
  ADD COLUMN durasi_menit  INT NOT NULL DEFAULT 0 AFTER waktu_pinjam,
  ADD COLUMN batas_kembali DATETIME NULL AFTER durasi_menit,
  ADD COLUMN waktu_kembali DATETIME NULL AFTER batas_kembali,
  ADD COLUMN status ENUM('dipinjam','dikembalikan') NOT NULL DEFAULT 'dipinjam' AFTER waktu_kembali;

UPDATE peminjaman SET status = 'dikembalikan' WHERE batas_kembali IS NULL;