<?php
require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');

// Helper kecil agar respons seragam
function kirimJson(int $status, array $body): void
{
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_UNICODE);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

if (!in_array($method, ['GET', 'POST'], true)) {
    kirimJson(405, ['success' => false, 'message' => 'Method tidak diizinkan']);
}

try {
    $db = new Database();

    // ---------- GET: daftar artikel (publik) ----------
    if ($method === 'GET') {
        kirimJson(200, [
            'success' => true,
            'data'    => $db->getAllArtikelApi()
        ]);
    }

    // ---------- POST: tambah artikel (wajib login) ----------
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    if (!isset($_SESSION['user'])) {
        kirimJson(401, ['success' => false, 'message' => 'Silakan login terlebih dahulu']);
    }

    $input = json_decode(file_get_contents('php://input'), true);
    if (!is_array($input)) {
        kirimJson(400, ['success' => false, 'message' => 'Format JSON tidak valid']);
    }

    $judul = trim($input['judul'] ?? '');
    $isi   = trim($input['isi'] ?? '');

    if ($judul === '' || $isi === '') {
        kirimJson(400, ['success' => false, 'message' => 'Judul dan isi wajib diisi']);
    }

    $idBaru = $db->insertArtikelApi($judul, $isi);
    if ($idBaru === false) {
        kirimJson(500, ['success' => false, 'message' => 'Gagal menyimpan artikel']);
    }

    kirimJson(201, [
        'success' => true,
        'message' => 'Artikel berhasil ditambahkan',
        'id'      => $idBaru
    ]);
} catch (Throwable $e) {
    error_log($e->getMessage());
    kirimJson(500, ['success' => false, 'message' => 'Terjadi kesalahan pada server']);
}