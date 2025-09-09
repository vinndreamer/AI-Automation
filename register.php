<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_lengkap = $_POST['nama_lengkap'] ?? '';
    $email = $_POST['email'] ?? '';
    $nomor_telepon = $_POST['no_telp'] ?? '';
    $jenis_kendaraan = $_POST['jenis_kendaraan'] ?? '';
    $plat_nomor = $_POST['plat_nomor'] ?? '';
    $status = 'PENDING';
    $tanggal_daftar = date('Y-m-d H:i:s');

    // Helper function to handle upload, with error message
    function handle_upload($input_name, $subfolder, $prefix, &$error) {
        if (!isset($_FILES[$input_name]) || !is_uploaded_file($_FILES[$input_name]['tmp_name'])) {
            $error = 'File ' . $input_name . ' tidak ditemukan.';
            return false;
        }
        if ($_FILES[$input_name]['error'] !== UPLOAD_ERR_OK) {
            $error = 'Upload ' . $input_name . ' gagal. Error code: ' . $_FILES[$input_name]['error'];
            return false;
        }
        // Optional: Batasi tipe file dan size (misal hanya gambar, max 5MB)
        $allowed = ['jpg','jpeg','png','webp'];
        $ext = strtolower(pathinfo($_FILES[$input_name]['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed)) {
            $error = 'File ' . $input_name . ' harus berupa gambar (jpg, jpeg, png, webp).';
            return false;
        }
        if ($_FILES[$input_name]['size'] > 5*1024*1024) {
            $error = 'File ' . $input_name . ' terlalu besar (maks 5MB).';
            return false;
        }
        $filename = uniqid($prefix . '_') . '_' . time() . '.' . $ext;
        $dir = 'uploads/' . $subfolder . '/';
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        $target = $dir . $filename;
        if (move_uploaded_file($_FILES[$input_name]['tmp_name'], $target)) {
            return $target;
        } else {
            $error = 'Gagal memindahkan file ' . $input_name . '.';
            return false;
        }
    }


    $error = '';
    $foto_profil_path = handle_upload('foto_profil', 'profile', 'profile', $error);
    if (!$foto_profil_path) { echo '<script>alert("' . addslashes($error) . '");window.location="index.php";</script>'; exit; }
    $foto_ktp_path = handle_upload('foto_ktp', 'ktp', 'ktp', $error);
    if (!$foto_ktp_path) { echo '<script>alert("' . addslashes($error) . '");window.location="index.php";</script>'; exit; }
    $foto_sim_path = handle_upload('foto_sim', 'sim', 'sim', $error);
    if (!$foto_sim_path) { echo '<script>alert("' . addslashes($error) . '");window.location="index.php";</script>'; exit; }
    $foto_kendaraan_depan_path = handle_upload('foto_kendaraan_depan', 'kendaraan_depan', 'kendaraan_depan', $error);
    if (!$foto_kendaraan_depan_path) { echo '<script>alert("' . addslashes($error) . '");window.location="index.php";</script>'; exit; }
    $foto_kendaraan_belakang_path = handle_upload('foto_kendaraan_belakang', 'kendaraan_belakang', 'kendaraan_belakang', $error);
    if (!$foto_kendaraan_belakang_path) { echo '<script>alert("' . addslashes($error) . '");window.location="index.php";</script>'; exit; }
    $foto_interior_path = handle_upload('foto_interior', 'interior', 'interior', $error);
    if (!$foto_interior_path) { echo '<script>alert("' . addslashes($error) . '");window.location="index.php";</script>'; exit; }

    $stmt = $conn->prepare("INSERT INTO drivers (nama_lengkap, email, nomor_telepon, jenis_kendaraan, plat_nomor, foto_profil_path, foto_ktp_path, foto_sim_path, foto_kendaraan_depan_path, foto_kendaraan_belakang_path, foto_interior_path, status, tanggal_daftar) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    if (!$stmt) {
        die('Prepare failed: ' . $conn->error);
    }
    $stmt->bind_param('sssssssssssss', $nama_lengkap, $email, $nomor_telepon, $jenis_kendaraan, $plat_nomor, $foto_profil_path, $foto_ktp_path, $foto_sim_path, $foto_kendaraan_depan_path, $foto_kendaraan_belakang_path, $foto_interior_path, $status, $tanggal_daftar);
    if ($stmt->execute()) {
        // 1. Ambil ID baru
        $new_driver_id = $conn->insert_id;

        // 2. Kirim ke webhook n8n
    $n8nWebhookUrl = 'http://localhost:5678/webhook-test/0d7d551a-cbb4-4fb9-ba32-1ace85201762';
        $postData = [
            'driver_id' => $new_driver_id,
            'nama_lengkap' => $nama_lengkap,
            'email' => $email,
            'nomor_telepon' => $nomor_telepon,
            'jenis_kendaraan' => $jenis_kendaraan,
            'plat_nomor' => $plat_nomor,
            'foto_profil' => new CURLFile(realpath($foto_profil_path)),
            'foto_ktp' => new CURLFile(realpath($foto_ktp_path)),
            'foto_sim' => new CURLFile(realpath($foto_sim_path)),
            'foto_kendaraan_depan' => new CURLFile(realpath($foto_kendaraan_depan_path)),
            'foto_kendaraan_belakang' => new CURLFile(realpath($foto_kendaraan_belakang_path)),
            'foto_interior' => new CURLFile(realpath($foto_interior_path)),
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $n8nWebhookUrl);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Tidak perlu proses response, tapi biar tidak error
        curl_setopt($ch, CURLOPT_TIMEOUT, 5); // Biar tidak menggantung lama
        @curl_exec($ch); // Fire and forget
        curl_close($ch);

        echo '<script>alert("Pendaftaran berhasil! Tunggu persetujuan admin.");window.location="index.php";</script>';
    } else {
        die('Execute failed: ' . $stmt->error);
    }
} else {
    header('Location: index.php');
    exit;
}
