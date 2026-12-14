<?php
class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';
        $this->conn = new mysqli(
            $config["host"], $config["username"],
            $config["password"], $config["db_name"]
        );
        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }
        $this->conn->set_charset("utf8mb4");
    }

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    /* ---------- Contoh dari modul (tabel users, Latihan 3) ---------- */

    public function getAllUsers()
    {
        $result = $this->conn->query("SELECT id, nama, email FROM users");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertUser($nama, $email)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email) VALUES (?, ?)"
        );
        $stmt->bind_param("ss", $nama, $email);
        return $stmt->execute();
    }

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    /* ---------- CRUD data_barang (dari Praktikum 8) ---------- */

    public function getAllBarang()
    {
        $result = $this->conn->query("SELECT * FROM data_barang");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getBarang($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM data_barang WHERE id_barang = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ?: null;
    }

    public function insertBarang($kategori, $nama, $gambar, $harga_beli, $harga_jual, $stok)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO data_barang (kategori, nama, gambar, harga_beli, harga_jual, stok)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("sssiii", $kategori, $nama, $gambar, $harga_beli, $harga_jual, $stok);
        return $stmt->execute();
    }

    // Jika $gambar null, kolom gambar tidak diubah (gambar lama dipertahankan)
    public function updateBarang($id, $kategori, $nama, $gambar, $harga_beli, $harga_jual, $stok)
    {
        if ($gambar !== null) {
            $stmt = $this->conn->prepare(
                "UPDATE data_barang SET nama=?, kategori=?, harga_jual=?, harga_beli=?, stok=?, gambar=?
                 WHERE id_barang=?"
            );
            $stmt->bind_param("ssiiisi", $nama, $kategori, $harga_jual, $harga_beli, $stok, $gambar, $id);
        } else {
            $stmt = $this->conn->prepare(
                "UPDATE data_barang SET nama=?, kategori=?, harga_jual=?, harga_beli=?, stok=?
                 WHERE id_barang=?"
            );
            $stmt->bind_param("ssiiii", $nama, $kategori, $harga_jual, $harga_beli, $stok, $id);
        }
        return $stmt->execute();
    }

    public function deleteBarang($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM data_barang WHERE id_barang = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    /* ---------- Kategori (Pengayaan D) ---------- */

    public function getAllKategori()
    {
        $result = $this->conn->query("SELECT * FROM kategori ORDER BY id_kategori");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getKategori($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM kategori WHERE id_kategori = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ?: null;
    }

    public function insertKategori($nama)
    {
        $stmt = $this->conn->prepare("INSERT INTO kategori (nama_kategori) VALUES (?)");
        $stmt->bind_param("s", $nama);
        return $stmt->execute();
    }

    public function updateKategori($id, $nama)
    {
        $stmt = $this->conn->prepare("UPDATE kategori SET nama_kategori = ? WHERE id_kategori = ?");
        $stmt->bind_param("si", $nama, $id);
        return $stmt->execute();
    }

    public function deleteKategori($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM kategori WHERE id_kategori = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    /* ---------- Artikel (Pengayaan C) ---------- */

    public function getAllArtikel()
    {
        $result = $this->conn->query(
            "SELECT a.*, k.nama_kategori
             FROM artikel a
             LEFT JOIN kategori k ON a.id_kategori = k.id_kategori
             ORDER BY a.id_artikel DESC"
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getArtikel($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM artikel WHERE id_artikel = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ?: null;
    }

    public function insertArtikel($judul, $id_kategori, $status, $tag, $isi)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO artikel (judul, id_kategori, status, tag, isi) VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("sisss", $judul, $id_kategori, $status, $tag, $isi);
        return $stmt->execute();
    }

    public function updateArtikel($id, $judul, $id_kategori, $status, $tag, $isi)
    {
        $stmt = $this->conn->prepare(
            "UPDATE artikel SET judul = ?, id_kategori = ?, status = ?, tag = ?, isi = ?
             WHERE id_artikel = ?"
        );
        $stmt->bind_param("sisssi", $judul, $id_kategori, $status, $tag, $isi, $id);
        return $stmt->execute();
    }

    public function deleteArtikel($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM artikel WHERE id_artikel = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    /* ---------- API Artikel (Praktikum 12) ---------- */

    // Hanya kolom yang dibutuhkan API; id_artikel dialiaskan menjadi id
    public function getAllArtikelApi()
    {
        $result = $this->conn->query(
            "SELECT id_artikel AS id, judul, isi
             FROM artikel
             ORDER BY id_artikel DESC"
        );
        if ($result === false) {
            throw new RuntimeException("Query artikel gagal: " . $this->conn->error);
        }
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Mengembalikan id artikel baru, atau false jika gagal
    public function insertArtikelApi($judul, $isi, $id_kategori = null, $status = 'publish', $tag = '')
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO artikel (judul, id_kategori, status, tag, isi) VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("sisss", $judul, $id_kategori, $status, $tag, $isi);
        if (!$stmt->execute()) {
            return false;
        }
        return $stmt->insert_id;
    }

    /* ---------- Autentikasi (Praktikum 11) ---------- */

    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role
             FROM users WHERE email = ? LIMIT 1"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user";
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
        return $stmt->execute();
    }

    // Daftar pengguna tanpa password_hash (untuk halaman admin)
    public function getAllUsersWithRole()
    {
        $result = $this->conn->query("SELECT id, nama, email, role FROM users ORDER BY id");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function close()
    {
        $this->conn->close();
    }
}
?>
