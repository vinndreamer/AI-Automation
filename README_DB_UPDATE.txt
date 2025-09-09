# Update Struktur Tabel `drivers` untuk Form Lengkap

Tambahkan kolom berikut ke tabel `drivers`:

```sql
ALTER TABLE `drivers`
  ADD COLUMN `no_telp` VARCHAR(20) NOT NULL AFTER `email`,
  ADD COLUMN `jenis_kendaraan` ENUM('motorcycle','car') NOT NULL AFTER `no_telp`,
  ADD COLUMN `plat_nomor` VARCHAR(20) NOT NULL AFTER `jenis_kendaraan`,
  ADD COLUMN `foto_ktp_path` VARCHAR(255) NOT NULL AFTER `foto_profil_path`,
  ADD COLUMN `foto_sim_path` VARCHAR(255) NOT NULL AFTER `foto_ktp_path`,
  ADD COLUMN `foto_kendaraan_depan_path` VARCHAR(255) NOT NULL AFTER `foto_sim_path`,
  ADD COLUMN `foto_kendaraan_belakang_path` VARCHAR(255) NOT NULL AFTER `foto_kendaraan_depan_path`,
  ADD COLUMN `foto_interior_path` VARCHAR(255) NOT NULL AFTER `foto_kendaraan_belakang_path`;
```

- Jalankan perintah di atas pada database `taxioffline_mvp`.
