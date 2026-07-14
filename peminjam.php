<?php 
include 'koneksi.php';

if (isset($_POST['tambah_peminjam'])) {
    $nim = $_POST['nim_nidn']; $nama = $_POST['nama']; $prodi = $_POST['prodi'];
    mysqli_query($conn, "INSERT INTO peminjam VALUES ('', '$nim', '$nama', '$prodi')");
    header("Location: peminjam.php");
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM peminjam WHERE id_peminjam=$id");
    header("Location: peminjam.php");
}

$query_peminjam = mysqli_query($conn, "SELECT * FROM peminjam");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Perpustakaan - Data Peminjam</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 font-sans">
    <div class="flex">
        <div class="w-64 bg-indigo-900 h-screen text-white p-5 fixed">
            <h2 class="text-2xl font-bold mb-8">SIP Perpustakaan</h2>
            <nav class="space-y-4">
                <a href="index.php" class="block py-2.5 px-4 rounded hover:bg-indigo-700 transition">Data Buku</a>
                <a href="peminjam.php" class="block py-2.5 px-4 rounded bg-indigo-700 font-semibold">Data Peminjam</a>
                <a href="transaksi.php" class="block py-2.5 px-4 rounded hover:bg-indigo-700 transition">Peminjaman Buku</a>
            </nav>
        </div>
        <div class="ml-64 p-8 w-full">
            <h1 class="text-3xl font-bold text-gray-800 mb-6">Manajemen Peminjam</h1>
            <div class="bg-white p-6 rounded-lg shadow mb-8">
                <h3 class="text-lg font-bold mb-4 text-gray-700">Tambah Anggota / Peminjam</h3>
                <form action="peminjam.php" method="POST" class="grid grid-cols-3 gap-4">
                    <input type="text" name="nim_nidn" placeholder="NIM / NIDN" required class="p-2 border rounded">
                    <input type="text" name="nama" placeholder="Nama Lengkap" required class="p-2 border rounded">
                    <input type="text" name="prodi" placeholder="Program Studi" required class="p-2 border rounded">
                    <button type="submit" name="tambah_peminjam" class="col-span-3 bg-emerald-600 text-white py-2 rounded hover:bg-emerald-700 font-semibold">Simpan Anggota</button>
                </form>
            </div>
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-200 text-gray-700 uppercase text-sm">
                        <tr>
                            <th class="p-4">ID</th>
                            <th class="p-4">NIM/NIDN</th>
                            <th class="p-4">Nama</th>
                            <th class="p-4">Prodi</th>
                            <th class="p-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 text-gray-600">
                        <?php while($row = mysqli_fetch_assoc($query_peminjam)): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="p-4"><?= $row['id_peminjam']; ?></td>
                            <td class="p-4 font-semibold"><?= $row['nim_nidn']; ?></td>
                            <td class="p-4"><?= $row['nama']; ?></td>
                            <td class="p-4"><?= $row['prodi']; ?></td>
                            <td class="p-4">
                                <a href="peminjam.php?hapus=<?= $row['id_peminjam']; ?>" onclick="return confirm('Hapus data peminjam ini?')" class="text-red-600 hover:underline">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>