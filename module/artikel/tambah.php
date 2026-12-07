<?php
require_once __DIR__ . '/helper.php';

$db = new Database();
$opsiKategori = opsiKategori($db);
$errors = [];
$old = ["judul" => "", "id_kategori" => "", "status" => "draft", "tag" => "", "isi" => ""];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach ($old as $k => $v) {
        $old[$k] = trim($_POST[$k] ?? "");
    }
    $errors = validasiArtikel($old, $opsiKategori);

    if (!$errors) {
        if ($db->insertArtikel($old["judul"], (int)$old["id_kategori"], $old["status"],
                $old["tag"], $old["isi"])) {
            header("Location: /lab11_php_oop/artikel/index");
            exit;
        }
        $errors[] = "Data gagal disimpan.";
    }
}

$form = bentukFormArtikel("/lab11_php_oop/artikel/tambah", $opsiKategori, $old);
?>
<h2>Tambah Artikel</h2>
<?php if (count($opsiKategori) === 1): ?>
<p class="error">Belum ada kategori. <a href="/lab11_php_oop/kategori/tambah">Tambah kategori</a> terlebih dahulu.</p>
<?php endif; ?>
<?php tampilkanErrorArtikel($errors); ?>
<?php $form->displayForm(); ?>
