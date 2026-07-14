<?php 
include 'koneksi.php';

if (isset($_POST['pinjam_buku'])) {
    $id_buku = $_POST['id_buku'];
    $id_peminjam = $_POST['id_peminjam'];
    $tgl_pinjam = date('Y-m-d');

    $cek_stok = mysqli_query($conn, "SELECT stok FROM buku WHERE id_buku = $id_buku");
    $data_buku = mysqli_fetch_assoc($cek_stok);

    if ($data_buku['stok'] > 0) {
        mysqli_query($conn, "INSERT INTO peminjaman (id_buku, id_peminjam, tanggal_pinjam, status) VALUES ($id_buku, $id_peminjam, '$tgl_pinjam', 'Dipinjam')");
        mysqli_query($conn, "UPDATE buku SET stok = stok - 1 WHERE id_buku = $id_buku");
        header("Location: transaksi.php");
    } else {
        echo "<script>alert('Gagal! Stok buku habis.'); window.location='transaksi.php';</script>";
    }
}

if (isset($_GET['kembali'])) {
    $id_peminjaman = $_GET['kembali'];
    $tgl_kembali = date('Y-m-d');

    $peminjaman_info = mysqli_query($conn, "SELECT id_buku FROM peminjaman WHERE id_peminjaman = $id_peminjaman");
    $data_pjm = mysqli_fetch_assoc($peminjaman_info);
    $id_buku = $data_pjm['id_buku'];

    mysqli_query($conn, "UPDATE peminjaman SET tanggal_kembali = '$tgl_kembali', status = 'Dikembalikan' WHERE id_peminjaman = $id_peminjaman");
    mysqli_query($conn, "UPDATE buku SET stok = stok + 1 WHERE id_buku = $id_buku");
    header("Location: transaksi.php");
}

$query_transaksi = mysqli_query($conn, "SELECT peminjaman.*, buku.judul, peminjam.nama FROM peminjaman 
    JOIN buku ON peminjaman.id_buku = buku.id_buku 
    JOIN peminjam ON peminjaman.id_peminjam = peminjam.id_peminjam ORDER BY id_peminjaman DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Perpustakaan - Sirkulasi Transaksi</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 font-sans">
    <div class="flex">
        <div class="w-64 bg-indigo-900 h-screen text-white p-5 fixed">
            <h2 class="text-2xl font-bold mb-8">SIP Perpustakaan</h2>
            <nav class="space-y-4">
                <a href="index.php" class="block py-2.5 px-4 rounded hover:bg-indigo-700 transition">Data Buku</a>
                <a href="peminjam.php" class="block py-2.5 px-4 rounded hover:bg-indigo-700 transition">Data Peminjam</a>
                <a href="transaksi.php" class="block py-2.5 px-4 rounded bg-indigo-700 font-semibold">Peminjaman Buku</a>
            </nav>
        </div>
        <div class="ml-64 p-8 w-full">
            <h1 class="text-3xl font-bold text-gray-800 mb-6">Sirkulasi Peminjaman & Pengembalian</h1>
            <div class="bg-white p-6 rounded-lg shadow mb-8">
                <h3 class="text-lg font-bold mb-4 text-gray-700">Form Peminjaman Baru</h3>
                <form action="transaksi.php" method="POST" class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">Pilih Buku</label>
                        <select name="id_buku" required class="w-full p-2.5 border rounded-lg bg-gray-50">
                            <?php 
                            $buku_opt = mysqli_query($conn, "SELECT * FROM buku WHERE stok > 0");
                            while($b = mysqli_fetch_assoc($buku_opt)) echo "<option value='".$b['id_buku']."'>".$b['judul']." (Stok: ".$b['stok'].")</option>";
                            ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">Pilih Nama Peminjam</label>
                        <select name="id_peminjam" required class="w-full p-2.5 border rounded-lg bg-gray-50">
                            <?php 
                            $peminjam_opt = mysqli_query($conn, "SELECT * FROM peminjam");
                            while($p = mysqli_fetch_assoc($peminjam_opt)) echo "<option value='".$p['id_peminjam']."'>".$p['nama']." - ".$p['nim_nidn']."</option>";
                            ?>
                        </select>
                    </div>
                    <button type="submit" name="pinjam_buku" class="col-span-2 bg-indigo-600 text-white py-2.5 rounded-lg font-bold hover:bg-indigo-700 transition">Proses Pinjam Buku</button>
                </form>
            </div>
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-200 text-gray-700 uppercase text-sm">
                        <tr>
                            <th class="p-4">Peminjam</th>
                            <th class="p-4">Buku</th>
                            <th class="p-4">Tgl Pinjam</th>
                            <th class="p-4">Tgl Kembali</th>
                            <th class="p-4">Status</th>
                            <th class="p-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 text-gray-600">
                        <?php while($row = mysqli_fetch_assoc($query_transaksi)): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="p-4 font-semibold"><?= $row['nama']; ?></td>
                            <td class="p-4"><?= $row['judul']; ?></td>
                            <td class="p-4"><?= $row['tanggal_pinjam']; ?></td>
                            <td class="p-4"><?= $row['tanggal_kembali'] ? $row['tanggal_kembali'] : '-'; ?></td>
                            <td class="p-4">
                                <span class="px-2 py-1 rounded text-xs font-bold <?= $row['status'] == 'Dipinjam' ? 'bg-amber-100 text-amber-800' : 'bg-green-100 text-green-800'; ?>">
                                    <?= $row['status']; ?>
                                </span>
                            </td>
                            <td class="p-4">
                                <?php if($row['status'] == 'Dipinjam'): ?>
                                    <a href="transaksi.php?kembali=<?= $row['id_peminjaman']; ?>" class="bg-emerald-600 text-white px-3 py-1 rounded text-xs font-semibold hover:bg-emerald-700">Kembalikan</a>
                                <?php else: ?>
                                    <span class="text-gray-400 text-xs">Selesai</span>
                                <?php endif; ?>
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