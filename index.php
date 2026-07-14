<?php 
include 'koneksi.php';

if (isset($_POST['tambah_buku'])) {
    $judul = $_POST['judul']; $penulis = $_POST['penulis']; $penerbit = $_POST['penerbit']; $stok = $_POST['stok'];
    mysqli_query($conn, "INSERT INTO buku VALUES ('', '$judul', '$penulis', '$penerbit', '$stok')");
    header("Location: index.php");
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM buku WHERE id_buku=$id");
    header("Location: index.php");
}

$search = "";
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $query_buku = mysqli_query($conn, "SELECT * FROM buku WHERE judul LIKE '%$search%'");
} else {
    $query_buku = mysqli_query($conn, "SELECT * FROM buku");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Perpustakaan Kampus - Buku</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 font-sans">
    <div class="flex">
        <div class="w-64 bg-indigo-900 h-screen text-white p-5 fixed">
            <h2 class="text-2xl font-bold mb-8">SIP Perpustakaan</h2>
            <nav class="space-y-4">
                <a href="index.php" class="block py-2.5 px-4 rounded bg-indigo-700 font-semibold">Data Buku</a>
                <a href="peminjam.php" class="block py-2.5 px-4 rounded hover:bg-indigo-700 transition">Data Peminjam</a>
                <a href="transaksi.php" class="block py-2.5 px-4 rounded hover:bg-indigo-700 transition">Peminjaman Buku</a>
            </nav>
        </div>
        <div class="ml-64 p-8 w-full">
            <header class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-gray-800">Manajemen Buku</h1>
                <form action="index.php" method="GET" class="flex gap-2">
                    <input type="text" name="search" value="<?= $search; ?>" placeholder="Cari judul buku..." class="px-4 py-2 border rounded-lg focus:outline-indigo-500">
                    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">Cari</button>
                </form>
            </header>
            <div class="bg-white p-6 rounded-lg shadow mb-8">
                <h3 class="text-lg font-bold mb-4 text-gray-700">Tambah Buku Baru</h3>
                <form action="index.php" method="POST" class="grid grid-cols-4 gap-4">
                    <input type="text" name="judul" placeholder="Judul Buku" required class="p-2 border rounded">
                    <input type="text" name="penulis" placeholder="Penulis" required class="p-2 border rounded">
                    <input type="text" name="penerbit" placeholder="Penerbit" required class="p-2 border rounded">
                    <input type="number" name="stok" placeholder="Stok" required class="p-2 border rounded">
                    <button type="submit" name="tambah_buku" class="col-span-4 bg-emerald-600 text-white py-2 rounded hover:bg-emerald-700 font-semibold">Simpan Buku</button>
                </form>
            </div>
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-200 text-gray-700 uppercase text-sm">
                        <tr>
                            <th class="p-4">ID</th>
                            <th class="p-4">Judul Buku</th>
                            <th class="p-4">Penulis</th>
                            <th class="p-4">Penerbit</th>
                            <th class="p-4">Stok</th>
                            <th class="p-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 text-gray-600">
                        <?php while($row = mysqli_fetch_assoc($query_buku)): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="p-4"><?= $row['id_buku']; ?></td>
                            <td class="p-4 font-semibold text-gray-800"><?= $row['judul']; ?></td>
                            <td class="p-4"><?= $row['penulis']; ?></td>
                            <td class="p-4"><?= $row['penerbit']; ?></td>
                            <td class="p-4"><?= $row['stok']; ?></td>
                            <td class="p-4">
                                <a href="index.php?hapus=<?= $row['id_buku']; ?>" onclick="return confirm('Hapus buku ini?')" class="text-red-600 hover:underline">Hapus</a>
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