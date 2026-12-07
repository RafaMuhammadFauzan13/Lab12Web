<?php
$user = Auth::user();
$e = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8");
?>
<h2>Profil Pengguna</h2>
<table>
    <tr><th>Nama</th><td><?= $e($user["nama"]) ?></td></tr>
    <tr><th>Email</th><td><?= $e($user["email"]) ?></td></tr>
    <tr><th>Role</th><td><?= $e($user["role"]) ?></td></tr>
</table>
<p><a href="/lab11_php_oop/dashboard/index">Kembali ke Dashboard</a></p>
