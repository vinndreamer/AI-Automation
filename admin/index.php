<?php
require '../config.php';
$result = $conn->query("SELECT * FROM drivers WHERE status = 'PENDING' ORDER BY tanggal_daftar DESC");
$pending_count = $result->num_rows;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Aktivasi Driver</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="container mx-auto p-4 md:p-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Aktivasi Driver</h1>
        <div class="bg-white p-4 rounded-lg shadow mb-6">
            <p class="text-lg font-semibold">Total driver pending: <span class="text-blue-600"><?php echo $pending_count; ?></span></p>
        </div>
        <div class="space-y-4">
            <?php while($driver = $result->fetch_assoc()): ?>
                <div class="bg-white p-4 rounded-lg shadow-md flex items-center justify-between">
                    <div class="flex items-center">
                        <img class="w-14 h-14 rounded-full mr-4 object-cover" src="../<?php echo htmlspecialchars($driver['foto_profil_path']); ?>" alt="Foto Profil">
                        <div>
                            <p class="font-bold text-lg text-gray-900"><?php echo htmlspecialchars($driver['nama_lengkap']); ?></p>
                            <p class="text-sm text-gray-500">[<?php echo htmlspecialchars($driver['jenis_kendaraan'] ?? '-'); ?>] <?php echo htmlspecialchars($driver['plat_nomor'] ?? '-'); ?></p>
                            <p class="text-xs text-gray-400"><?php echo date('d-m-Y H:i', strtotime($driver['tanggal_daftar'])); ?></p>
                        </div>
                    </div>
                    <div class="flex space-x-2">
                        <a href="detail.php?id=<?php echo $driver['id']; ?>" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded-full text-sm">Lihat Detail</a>
                        <a href="update_status.php?id=<?php echo $driver['id']; ?>&status=APPROVED" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded-full text-sm">Approve</a>
                        <a href="update_status.php?id=<?php echo $driver['id']; ?>&status=REJECTED" class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded-full text-sm">Reject</a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>
