<?php
$db = new Database();
$daftar = $db->getAllKategori();
$e = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8");
?>
<h2>Data Kategori</h2>
<p><a href="/lab11_php_oop/kategori/tambah">Tambah Kategori</a></p>
<table>
    <tr><th>ID</th><th>Nama Kategori</th><th>Aksi</th></tr>
    <?php if ($daftar): ?>
        <?php foreach ($daftar as $row): ?>
        <tr>
            <td><?= (int)$row['id_kategori'] ?></td>
            <td><?= $e($row['nama_kategori']) ?></td>
            <td>
                <a href="/lab11_php_oop/kategori/ubah?id=<?= (int)$row['id_kategori'] ?>">Ubah</a>
                <form method="post" action="/lab11_php_oop/kategori/hapus"
                      onsubmit="return confirm('Hapus kategori ini? Artikel di kategori ini akan menjadi tanpa kategori.')">
                    <input type="hidden" name="id" value="<?= (int)$row['id_kategori'] ?>">
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="3">Belum ada kategori</td></tr>
    <?php endif; ?>
</table>
