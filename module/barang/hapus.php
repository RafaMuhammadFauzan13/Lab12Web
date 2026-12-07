<?php
$id = (int)($_GET["id"] ?? 0);
$db = new Database();
$db->deleteBarang($id);
header("Location: /lab11_php_oop/barang/index");
exit;
