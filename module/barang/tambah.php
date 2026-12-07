<?php
require_once __DIR__ . '/helper.php';

$errors = [];
$old = ["nama" => "", "kategori" => "Komputer", "harga_jual" => "", "harga_beli" => "", "stok" => ""];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach ($old as $k => $v) {
        $old[$k] = trim($_POST[$k] ?? "");
    }
    $errors = validasiBarang($old);
    $gambar = null;
    if (!$errors) {
        $gambar = uploadGambar($_FILES["file_gambar"] ?? null, $errors);
    }
    if (!$errors) {
        $db = new Database();
        if ($db->insertBarang($old["kategori"], $old["nama"], $gambar,
                (int)$old["harga_beli"], (int)$old["harga_jual"], (int)$old["stok"])) {
            header("Location: /lab11_php_oop/barang/index");
            exit;
        }
        $errors[] = "Data gagal disimpan.";
    }
}

$form = new Form("/lab11_php_oop/barang/tambah", "Simpan", true);
$form->addField("nama", "Nama Barang", "text", [], $old["nama"]);
$form->addField("kategori", "Kategori", "select", kategoriBarang(), $old["kategori"]);
$form->addField("harga_jual", "Harga Jual", "text", [], $old["harga_jual"]);
$form->addField("harga_beli", "Harga Beli", "text", [], $old["harga_beli"]);
$form->addField("stok", "Stok", "text", [], $old["stok"]);
$form->addField("file_gambar", "File Gambar", "file");
?>
<h2>Tambah Barang</h2>
<?php tampilkanError($errors); ?>
<?php $form->displayForm(); ?>
