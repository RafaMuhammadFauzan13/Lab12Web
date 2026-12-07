<?php
// Akses dibatasi role admin oleh router (Auth::requireRole("admin") pada index.php)
$db = new Database();
$daftar = $db->getAllUsersWithRole();
$e = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8");
?>
<h2>Kelola Pengguna</h2>
<table>
    <tr><th>ID</th><th>Nama</th><th>Email</th><th>Role</th></tr>
    <?php foreach ($daftar as $u): ?>
    <tr>
        <td><?= (int)$u["id"] ?></td>
        <td><?= $e($u["nama"]) ?></td>
        <td><?= $e($u["email"]) ?></td>
        <td><?= $e($u["role"]) ?></td>
    </tr>
    <?php endforeach; ?>
</table>
