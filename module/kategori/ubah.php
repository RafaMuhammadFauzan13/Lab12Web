<?php
$id = (int)($_GET["id"] ?? 0);
$db = new Database();
$kategori = $db->getKategori($id);

if (!$kategori) {
    http_response_code(404);
    echo "<h2>Data tidak tersedia</h2>";
    echo '<p><a href="/lab11_php_oop/kategori/index">Kembali</a></p>';
    return;
}

$errors = [];
$nama = $kategori["nama_kategori"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama_kategori"] ?? "");
    if ($nama === "") {
        $errors[] = "Nama kategori wajib diisi.";
    } elseif (strlen($nama) > 50) {
        $errors[] = "Nama kategori maksimal 50 karakter.";
    }

    if (!$errors) {
        try {
            if ($db->updateKategori($id, $nama)) {
                header("Location: /lab11_php_oop/kategori/index");
                exit;
            }
            $errors[] = "Data gagal diubah.";
        } catch (mysqli_sql_exception $ex) {
            if ($ex->getCode() === 1062) {
                $errors[] = "Nama kategori sudah ada.";
            } else {
                error_log($ex->getMessage());
                $errors[] = "Terjadi kesalahan saat mengubah data.";
            }
        }
    }
}

$form = new Form("/lab11_php_oop/kategori/ubah?id=" . $id, "Simpan");
$form->addField("nama_kategori", "Nama Kategori", "text", [], $nama, true);
?>
<h2>Ubah Kategori</h2>
<?php if ($errors): ?>
<ul class="error">
    <?php foreach ($errors as $err): ?>
    <li><?= htmlspecialchars($err, ENT_QUOTES, "UTF-8") ?></li>
    <?php endforeach; ?>
</ul>
<?php endif; ?>
<?php $form->displayForm(); ?>
