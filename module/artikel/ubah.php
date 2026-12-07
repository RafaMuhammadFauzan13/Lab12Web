<?php
require_once __DIR__ . '/helper.php';

$id = (int)($_GET["id"] ?? 0);
$db = new Database();
$artikel = $db->getArtikel($id);

if (!$artikel) {
    http_response_code(404);
    echo "<h2>Data tidak tersedia</h2>";
    echo '<p><a href="/lab11_php_oop/artikel/index">Kembali</a></p>';
    return;
}

$opsiKategori = opsiKategori($db);
$errors = [];
$old = [
    "judul" => $artikel["judul"],
    "id_kategori" => (string)$artikel["id_kategori"],
    "status" => $artikel["status"],
    "tag" => (string)$artikel["tag"],
    "isi" => $artikel["isi"]
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach ($old as $k => $v) {
        $old[$k] = trim($_POST[$k] ?? "");
    }
    $errors = validasiArtikel($old, $opsiKategori);

    if (!$errors) {
        if ($db->updateArtikel($id, $old["judul"], (int)$old["id_kategori"], $old["status"],
                $old["tag"], $old["isi"])) {
            header("Location: /lab11_php_oop/artikel/index");
            exit;
        }
        $errors[] = "Data gagal diubah.";
    }
}

$form = bentukFormArtikel("/lab11_php_oop/artikel/ubah?id=" . $id, $opsiKategori, $old);
?>
<h2>Ubah Artikel</h2>
<?php tampilkanErrorArtikel($errors); ?>
<?php $form->displayForm(); ?>
