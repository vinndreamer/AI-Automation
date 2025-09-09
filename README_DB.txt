# Struktur Tabel `drivers` untuk MVP

Gunakan SQL berikut untuk membuat tabel di database MySQL/MariaDB:

```sql
CREATE TABLE `drivers` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama_lengkap` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `foto_profil_path` VARCHAR(255) NOT NULL,
  `status` ENUM('PENDING','APPROVED','REJECTED') NOT NULL DEFAULT 'PENDING',
  `tanggal_daftar` DATETIME NOT NULL
);
```

- Simpan file ini sebagai referensi setup database.
- Pastikan database `taxioffline_mvp` sudah dibuat sebelum menjalankan aplikasi.
