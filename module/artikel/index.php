<?php
$db = new Database();
$daftar = $db->getAllArtikel();
$e = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8");
?>
<h2>Data Artikel</h2>
<p><a href="/lab11_php_oop/artikel/tambah">Tambah Artikel</a></p>
<table>
    <tr>
        <th>Judul</th>
        <th>Kategori</th>
        <th>Status</th>
        <th>Tag</th>
        <th>Dibuat</th>
        <th>Aksi</th>
    </tr>
    <?php if ($daftar): ?>
        <?php foreach ($daftar as $row): ?>
        <tr>
            <td><?= $e($row['judul']) ?></td>
            <td><?= $row['nama_kategori'] !== null ? $e($row['nama_kategori']) : '-' ?></td>
            <td><?= $e($row['status']) ?></td>
            <td><?= $e($row['tag']) ?></td>
            <td><?= $e($row['dibuat']) ?></td>
            <td>
                <a href="/lab11_php_oop/artikel/ubah?id=<?= (int)$row['id_artikel'] ?>">Ubah</a>
                <form method="post" action="/lab11_php_oop/artikel/hapus"
                      onsubmit="return confirm('Hapus artikel ini?')">
                    <input type="hidden" name="id" value="<?= (int)$row['id_artikel'] ?>">
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="6">Belum ada artikel</td></tr>
    <?php endif; ?>
</table>
