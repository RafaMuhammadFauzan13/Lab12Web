<?php
$db = new Database();
$daftar = $db->getAllBarang();
$e = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8");
?>
<h2>Data Barang</h2>
<p><a href="/lab11_php_oop/barang/tambah">Tambah Barang</a></p>
<table class="barang">
    <tr>
        <th>Gambar</th>
        <th>Nama Barang</th>
        <th>Kategori</th>
        <th>Harga Beli</th>
        <th>Harga Jual</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>
    <?php if ($daftar): ?>
        <?php foreach ($daftar as $row): ?>
        <tr>
            <td>
                <?php if (!empty($row['gambar'])): ?>
                <img src="/lab11_php_oop/gambar/<?= $e($row['gambar']) ?>" alt="<?= $e($row['nama']) ?>">
                <?php endif; ?>
            </td>
            <td><?= $e($row['nama']) ?></td>
            <td><?= $e($row['kategori']) ?></td>
            <td><?= $e($row['harga_beli']) ?></td>
            <td><?= $e($row['harga_jual']) ?></td>
            <td><?= $e($row['stok']) ?></td>
            <td>
                <a href="/lab11_php_oop/barang/ubah?id=<?= (int)$row['id_barang'] ?>">Ubah</a>
                <a href="/lab11_php_oop/barang/hapus?id=<?= (int)$row['id_barang'] ?>"
                   onclick="return confirm('Hapus data ini?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="7">Belum ada data</td></tr>
    <?php endif; ?>
</table>
