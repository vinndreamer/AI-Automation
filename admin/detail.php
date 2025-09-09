<?php
require '../config.php';
if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}
$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM drivers WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$driver = $result->fetch_assoc();
if (!$driver) {
    echo '<p>Data tidak ditemukan.</p>';
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Driver</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="container mx-auto p-4 md:p-8">
        <h1 class="text-2xl font-bold mb-4">Detail Driver</h1>
        <div class="bg-white p-6 rounded-lg shadow-lg">
            <div class="flex flex-col md:flex-row gap-6">
                <div>
                    <img src="../<?php echo htmlspecialchars($driver['foto_profil_path']); ?>" class="w-32 h-32 rounded-full object-cover mb-4" alt="Foto Profil">
                    <div class="space-y-2">
                        <img src="../<?php echo htmlspecialchars($driver['foto_ktp_path']); ?>" class="w-40 rounded" alt="KTP">
                        <img src="../<?php echo htmlspecialchars($driver['foto_sim_path']); ?>" class="w-40 rounded" alt="SIM">
                    </div>
                </div>
                <div class="flex-1">
                    <div class="mb-2"><span class="font-semibold">Nama:</span> <?php echo htmlspecialchars($driver['nama_lengkap']); ?></div>
                    <div class="mb-2"><span class="font-semibold">Email:</span> <?php echo htmlspecialchars($driver['email']); ?></div>
                    <div class="mb-2"><span class="font-semibold">No. Telp:</span> <?php echo htmlspecialchars($driver['no_telp']); ?></div>
                    <div class="mb-2"><span class="font-semibold">Jenis Kendaraan:</span> <?php echo htmlspecialchars($driver['jenis_kendaraan']); ?></div>
                    <div class="mb-2"><span class="font-semibold">Plat Nomor:</span> <?php echo htmlspecialchars($driver['plat_nomor']); ?></div>
                    <div class="mb-2"><span class="font-semibold">Tanggal Daftar:</span> <?php echo htmlspecialchars($driver['tanggal_daftar']); ?></div>
                    <div class="mb-2"><span class="font-semibold">Status:</span> <?php echo htmlspecialchars($driver['status']); ?></div>
                </div>
                <div class="space-y-2">
                    <img src="../<?php echo htmlspecialchars($driver['foto_kendaraan_depan_path']); ?>" class="w-40 rounded" alt="Kendaraan Depan">
                    <img src="../<?php echo htmlspecialchars($driver['foto_kendaraan_belakang_path']); ?>" class="w-40 rounded" alt="Kendaraan Belakang">
                    <img src="../<?php echo htmlspecialchars($driver['foto_interior_path']); ?>" class="w-40 rounded" alt="Interior">
                </div>
            </div>
            <div class="flex gap-4 mt-8">
                <a href="update_status.php?id=<?php echo $driver['id']; ?>&status=APPROVED" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-6 rounded-full">Approve</a>
                <a href="update_status.php?id=<?php echo $driver['id']; ?>&status=REJECTED" class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-6 rounded-full">Reject</a>
                <a href="index.php" class="bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-6 rounded-full">Kembali</a>
            </div>
        </div>
    </div>
</body>
</html>
