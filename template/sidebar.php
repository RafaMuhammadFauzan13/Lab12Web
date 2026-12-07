<?php $u = Auth::user(); ?>
<nav>
<?php if (Auth::check()): ?>
    <span class="nav-user">Masuk sebagai <strong><?= htmlspecialchars($u["nama"], ENT_QUOTES, "UTF-8") ?></strong></span>
    <a href="/lab11_php_oop/dashboard/index">Dashboard</a>
    <a href="/lab11_php_oop/dashboard/profil">Profil</a>
    <a href="/lab11_php_oop/barang/index">Data Barang</a>
    <a href="/lab11_php_oop/barang/tambah">Tambah Barang</a>
    <a href="/lab11_php_oop/artikel/index">Data Artikel</a>
    <a href="/lab11_php_oop/artikel/tambah">Tambah Artikel</a>
    <a href="/lab11_php_oop/kategori/index">Data Kategori</a>
    <a href="/lab11_php_oop/kategori/tambah">Tambah Kategori</a>
    <?php if (($u["role"] ?? "") === "admin"): ?>
    <a href="/lab11_php_oop/admin/kelola">Kelola Pengguna</a>
    <?php endif; ?>
    <a href="/lab11_php_oop/auth/logout">Logout</a>
<?php else: ?>
    <a href="/lab11_php_oop/auth/login">Login</a>
    <a href="/lab11_php_oop/auth/register">Registrasi</a>
    <a href="/lab11_php_oop/barang/index">Data Barang</a>
    <a href="/lab11_php_oop/artikel/index">Data Artikel</a>
    <a href="/lab11_php_oop/kategori/index">Data Kategori</a>
<?php endif; ?>
</nav>
