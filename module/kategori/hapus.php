<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = (int)($_POST["id"] ?? 0);
    $db = new Database();
    $db->deleteKategori($id);
}
header("Location: /lab11_php_oop/kategori/index");
exit;
