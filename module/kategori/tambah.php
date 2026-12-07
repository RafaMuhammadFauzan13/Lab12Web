<?php
$errors = [];
$nama = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama_kategori"] ?? "");
    if ($nama === "") {
        $errors[] = "Nama kategori wajib diisi.";
    } elseif (strlen($nama) > 50) {
        $errors[] = "Nama kategori maksimal 50 karakter.";
    }

    if (!$errors) {
        $db = new Database();
        try {
            if ($db->insertKategori($nama)) {
                header("Location: /lab11_php_oop/kategori/index");
                exit;
            }
            $errors[] = "Data gagal disimpan.";
        } catch (mysqli_sql_exception $ex) {
            if ($ex->getCode() === 1062) {
                $errors[] = "Nama kategori sudah ada.";
            } else {
                error_log($ex->getMessage());
                $errors[] = "Terjadi kesalahan saat menyimpan data.";
            }
        }
    }
}

$form = new Form("/lab11_php_oop/kategori/tambah", "Simpan");
$form->addField("nama_kategori", "Nama Kategori", "text", [], $nama, true);
?>
<h2>Tambah Kategori</h2>
<?php if ($errors): ?>
<ul class="error">
    <?php foreach ($errors as $err): ?>
    <li><?= htmlspecialchars($err, ENT_QUOTES, "UTF-8") ?></li>
    <?php endforeach; ?>
</ul>
<?php endif; ?>
<?php $form->displayForm(); ?>
