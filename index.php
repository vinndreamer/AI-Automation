<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Driver - Taxi Offline</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto max-w-lg p-8 bg-white rounded-lg shadow-lg mt-10">
        <h1 class="text-2xl font-bold mb-6 text-center">Form Pendaftaran Driver</h1>
        <form action="register.php" method="post" enctype="multipart/form-data">
            <!-- Data Diri -->
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="nama_lengkap">Nama Lengkap</label>
                <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="nama_lengkap" name="nama_lengkap" type="text" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="email">Email</label>
                <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" id="email" name="email" type="email" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="no_telp">Nomor Telepon</label>
                <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" id="no_telp" name="no_telp" type="tel" required>
            </div>
            <!-- Data Kendaraan -->
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="jenis_kendaraan">Jenis Kendaraan</label>
                <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" id="jenis_kendaraan" name="jenis_kendaraan" required>
                    <option value="">Pilih Jenis Kendaraan</option>
                    <option value="motorcycle">Motorcycle</option>
                    <option value="car">Car</option>
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="plat_nomor">Plat Nomor</label>
                <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" id="plat_nomor" name="plat_nomor" type="text" required>
            </div>
            <!-- Upload Dokumen & Foto -->
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="foto_profil">Upload Foto Profil</label>
                <input class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none" id="foto_profil" name="foto_profil" type="file" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="foto_ktp">Upload Foto KTP</label>
                <input class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none" id="foto_ktp" name="foto_ktp" type="file" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="foto_sim">Upload Foto SIM</label>
                <input class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none" id="foto_sim" name="foto_sim" type="file" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="foto_kendaraan_depan">Foto Kendaraan Tampak Depan</label>
                <input class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none" id="foto_kendaraan_depan" name="foto_kendaraan_depan" type="file" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="foto_kendaraan_belakang">Foto Kendaraan Tampak Belakang</label>
                <input class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none" id="foto_kendaraan_belakang" name="foto_kendaraan_belakang" type="file" required>
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="foto_interior">Foto Interior Kendaraan (Dashboard)</label>
                <input class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none" id="foto_interior" name="foto_interior" type="file" required>
            </div>
            <div class="flex items-center justify-center">
                <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" type="submit">
                    Daftar Sekarang
                </button>
            </div>
        </form>
    </div>
</body>
</html>
