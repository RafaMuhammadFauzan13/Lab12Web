<?php
require_once __DIR__ . '/helper.php';

$id = (int)($_GET["id"] ?? 0);
$db = new Database();
$barang = $db->getBarang($id);

if (!$barang) {
    http_response_code(404);
    echo "<h2>Data tidak tersedia</h2>";
    echo '<p><a href="/lab11_php_oop/barang/index">Kembali</a></p>';
    return;
}

$errors = [];
$old = [
    "nama" => $barang["nama"], "kategori" => $barang["kategori"],
    "harga_jual" => $barang["harga_jual"], "harga_beli" => $barang["harga_beli"],
    "stok" => $barang["stok"]
];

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
        if ($db->updateBarang($id, $old["kategori"], $old["nama"], $gambar,
                (int)$old["harga_beli"], (int)$old["harga_jual"], (int)$old["stok"])) {
            header("Location: /lab11_php_oop/barang/index");
            exit;
        }
        $errors[] = "Data gagal diubah.";
    }
}

$form = new Form("/lab11_php_oop/barang/ubah?id=" . $id, "Simpan", true);
$form->addField("nama", "Nama Barang", "text", [], $old["nama"]);
$form->addField("kategori", "Kategori", "select", kategoriBarang(), $old["kategori"]);
$form->addField("harga_jual", "Harga Jual", "text", [], $old["harga_jual"]);
$form->addField("harga_beli", "Harga Beli", "text", [], $old["harga_beli"]);
$form->addField("stok", "Stok", "text", [], $old["stok"]);
$form->addField("file_gambar", "File Gambar", "file");
?>
<h2>Ubah Barang</h2>
<?php tampilkanError($errors); ?>
<?php if (!empty($barang["gambar"])): ?>
<p>Gambar saat ini:<br>
<img src="/lab11_php_oop/gambar/<?= htmlspecialchars($barang["gambar"], ENT_QUOTES, "UTF-8") ?>" alt="gambar barang"></p>
<?php endif; ?>
<?php $form->displayForm(); ?>
