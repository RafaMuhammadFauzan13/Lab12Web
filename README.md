# LAPORAN PRAKTIKUM 11

## AUTENTIKASI DAN MANAJEMEN SESI PHP

### Identitas Mahasiswa

| | |
|---|---|
| **Nama** | *Rafa Muhammad Fauzan* |
| **NIM** | *312510277* |
| **Kelas** | *I251C* |
| **Program Studi** | *Teknik Informatika* |
| **Mata Kuliah** | Pemrograman Web |
| **Tugas** | Praktikum 11 — Autentikasi dan Manajemen Sesi PHP |
| **Link Repository** | *https://github.com/RafaMuhammadFauzan13/Lab11Web.git* |

---

## Pengertian Praktikum

Praktikum 11 melanjutkan base project Praktikum 10 (PHP OOP dan Framework Modular) dengan menambahkan fitur **autentikasi** dan **manajemen sesi**. Autentikasi adalah proses memastikan identitas pengguna, sedangkan otorisasi menentukan hak akses pengguna setelah identitasnya diketahui. Pada praktikum ini dibuat registrasi pengguna dengan *password hash* (`password_hash()`), login dengan verifikasi (`password_verify()`), pengelolaan *session* PHP (termasuk `session_regenerate_id(true)` setelah login), logout yang menghapus data session dan cookie session, pembatasan akses route berdasarkan status login, serta pembatasan berdasarkan *role* (hak akses). Seluruh fitur diintegrasikan ke kerangka Praktikum 10: class `Database`, front controller `index.php` dengan routing *whitelist*, direktori `module`, dan template header/sidebar/footer. Fitur baru berupa class `Auth`, modul `auth`, modul `dashboard`, dan modul `admin`, sedangkan CRUD barang, artikel, dan kategori dari Praktikum 10 tetap dipertahankan.

## Tujuan Praktikum

1. Memahami autentikasi, otorisasi, session, dan cookie.
2. Mengembangkan registrasi pengguna dengan password hash.
3. Mengimplementasikan login, logout, dan verifikasi password.
4. Mengelola session PHP dan membatasi akses route berdasarkan status login dan role.
5. Mengintegrasikan fitur autentikasi dengan `Database`, router, module, dan template Praktikum 10.

## Perangkat

Laptop/PC, web browser, Visual Studio Code, PHP, dan server lokal XAMPP (Apache dan MySQL/MariaDB).

## Cara Menjalankan Server Lokal

1. Buka XAMPP Control Panel lalu klik **Start** pada modul **Apache** dan **MySQL**.
2. Salin folder `lab11_php_oop` (salinan project Praktikum 10 yang sudah dilengkapi fitur autentikasi) ke `htdocs` sehingga lokasinya menjadi `C:\xampp\htdocs\lab11_php_oop`. Folder **harus langsung berada di `htdocs`** karena tautan antarhalaman, redirect pada `Auth.php`, dan `RewriteBase` pada `.htaccess` memakai alamat `/lab11_php_oop/`.
3. Siapkan database melalui phpMyAdmin (`http://localhost/phpmyadmin/`):
   - Database `latihan1` dengan tabel `data_barang`, `kategori`, dan `artikel` dari Praktikum 8 dan 10.
   - Pada database `latihan1`, buka tab **SQL**, lalu jalankan isi file `praktikum11.sql` **satu kali** untuk membuat tabel `users` yang baru (lihat bagian **Perubahan Skema Database**).
4. Buka browser dan akses alamat berikut.

| Bagian | Alamat |
|---|---|
| Registrasi | `http://localhost/lab11_php_oop/auth/register` |
| Login | `http://localhost/lab11_php_oop/auth/login` |
| Dashboard (wajib login) | `http://localhost/lab11_php_oop/dashboard/index` |
| Profil (wajib login) | `http://localhost/lab11_php_oop/dashboard/profil` |
| Kelola Pengguna (khusus admin) | `http://localhost/lab11_php_oop/admin/kelola` |
| CRUD barang | `http://localhost/lab11_php_oop/barang/index` |
| CRUD artikel | `http://localhost/lab11_php_oop/artikel/index` |
| CRUD kategori | `http://localhost/lab11_php_oop/kategori/index` |

5. Fitur URL ringkas membutuhkan `mod_rewrite` aktif dan `AllowOverride All` pada Apache. Jika URL ringkas tidak terbaca, alamat `http://localhost/lab11_php_oop/index.php/auth/login` dapat dipakai untuk memeriksa apakah masalahnya ada pada konfigurasi Apache.

File PHP tidak boleh dibuka dengan klik ganda (`file://`) karena tidak diproses oleh PHP.

## Perubahan Skema Database

Praktikum 11 memerlukan tabel `users` dengan struktur akhir minimum berikut.

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | `INT` | *Primary key*, `AUTO_INCREMENT` |
| `nama` | `VARCHAR(100)` | Nama pengguna, wajib diisi |
| `email` | `VARCHAR(120)` | Email pengguna, bersifat `UNIQUE` |
| `password_hash` | `VARCHAR(255)` | Hasil `password_hash()`, bukan password asli |
| `role` | `VARCHAR(20)` | Hak akses, default `user` |

Pada database `latihan1` sudah ada tabel `users` dari Praktikum 9 dengan kolom `username` dan `password`, sehingga tidak dapat langsung diubah dengan `ALTER TABLE` seperti contoh pada modul. Tabel lama diamankan dengan mengganti namanya menjadi `users_lab9`, lalu tabel `users` yang baru dibuat. Data tabel lama tidak hilang.

## Akun Uji

Password tidak dicantumkan pada laporan ini. Password dibuat sendiri saat registrasi dan minimal 8 karakter.

| Akun | Email | Role | Cara membuat |
|---|---|---|---|
| Pengguna biasa | email pribadi (tidak dicantumkan) | `user` | Registrasi melalui form |
| Admin uji | `admin@contoh.com` | `admin` | Registrasi melalui form, lalu role diubah lewat phpMyAdmin |

Form registrasi publik tidak menyediakan pilihan role, dan method `registerUser()` selalu menyimpan role `user`. Role `admin` hanya dapat diberikan lewat database.

## Struktur File

```text
lab11_php_oop/                    (salinan project Praktikum 10)
├── .htaccess                     (RewriteBase diubah menjadi /lab11_php_oop/)
├── config.php                    (konfigurasi koneksi, database latihan1)
├── index.php                     [DIUBAH]  session_start, Auth, route baru, route terproteksi
├── praktikum11.sql               [BARU]    tabel users (id, nama, email, password_hash, role)
├── style.css                     [DIUBAH]  gaya form login/registrasi dan pesan
├── class/
│   ├── Database.php              [DIUBAH]  + findUserByEmail(), registerUser(), getAllUsersWithRole()
│   ├── Form.php
│   └── Auth.php                  [BARU]
├── module/
│   ├── barang/                   (dari Praktikum 10)
│   ├── artikel/                  (dari Praktikum 10)
│   ├── kategori/                 (dari Praktikum 10)
│   ├── auth/                     [BARU]
│   │   ├── register.php
│   │   ├── login.php
│   │   └── logout.php
│   ├── dashboard/                [BARU]
│   │   ├── index.php
│   │   └── profil.php
│   └── admin/                    [BARU]
│       └── kelola.php
├── template/
│   ├── header.php
│   ├── sidebar.php               [DIUBAH]  menu menyesuaikan status login dan role
│   └── footer.php
└── gambar/                       (gambar barang)
```

File praktik Praktikum 10 lainnya (`mobil.php`, `form_input.php`, folder `latihan2`, `latihan3`, dan seterusnya) tetap ada di salinan project dan tidak dibahas ulang pada laporan ini.

---

## Langkah-Langkah Pengerjaan

### 1. Persiapan Database — Tabel `users`

**Tujuan:** Menyiapkan tabel `users` yang memiliki kolom `password_hash` dan `role` untuk menyimpan akun pengguna.

**Pembahasan:** Modul meminta penambahan kolom `password_hash` dan `role` pada tabel `users`. Karena tabel `users` di database `latihan1` berasal dari Praktikum 9 (kolom `username` dan `password`) dan strukturnya berbeda, tabel lama diganti namanya menjadi `users_lab9`, kemudian dibuat tabel `users` baru dengan struktur akhir minimum: `id` (primary key), `nama`, `email` (unique), `password_hash` (varchar 255), dan `role` (varchar 20, default `user`). Kolom `password_hash` memakai `VARCHAR(255)` agar cukup menampung hash dari `PASSWORD_DEFAULT`, dan indeks `UNIQUE` pada `email` mencegah dua akun memakai email yang sama.

**CODING (`praktikum11.sql`):**

```sql
USE latihan1;

-- Tabel users lama (Praktikum 9: kolom username dan password) tidak cocok dengan
-- skema modul Praktikum 11, jadi diamankan dulu dengan mengganti namanya.
-- Untuk mengembalikan: RENAME TABLE users TO users_baru, users_lab9 TO users;
RENAME TABLE users TO users_lab9;

-- Struktur akhir minimum menurut modul: id, nama, email (unique), password_hash, role
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB;
```

**Hasil Browser:**

Tabel `users` dan `users_lab9` pada database `latihan1`, serta isi tabel `users` yang masih kosong:

![Tabel users kosong](images/p11_tabel_users_kosong.png)

Struktur tabel `users`:

![Struktur tabel users](images/p11_struktur_tabel.png)

**Keterangan:**

Tabel `users` yang baru memiliki kolom `id`, `nama`, `email`, `password_hash`, dan `role`. Tabel lama tersimpan dengan aman pada `users_lab9`.

---

### 2. Memperluas Class Database

**Tujuan:** Menambahkan method pencarian akun dan pendaftaran akun pada class `Database` tanpa mengganti method Praktikum 10.

**Pembahasan:** Ke dalam class `Database` ditambahkan `findUserByEmail()` yang mengambil satu pengguna berdasarkan email, `registerUser()` yang menyimpan akun baru, dan `getAllUsersWithRole()` (tambahan untuk halaman admin) yang menampilkan daftar pengguna tanpa kolom `password_hash`. Seluruhnya memakai *prepared statement*: query dikirim dengan tanda `?`, lalu nilai diikat dengan `bind_param()`. `registerUser()` selalu menetapkan role `user`, sehingga pengguna yang mendaftar lewat form tidak dapat memilih role. Constructor, koneksi, `config.php`, dan method CRUD lama tidak diubah.

**CODING (tambahan pada `class/Database.php`):**

```php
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
```

**Keterangan:**

Method ini dipakai oleh modul registrasi (`findUserByEmail()` untuk memeriksa email yang sudah terdaftar dan `registerUser()` untuk menyimpan), modul login (`findUserByEmail()`), dan halaman admin (`getAllUsersWithRole()`).

---

### 3. Membuat Class Auth

**Tujuan:** Memusatkan pemeriksaan status login dan role pada satu class.

**Pembahasan:** Class `Auth` berisi method statis: `check()` memeriksa apakah ada `$_SESSION["user"]`, `user()` mengembalikan data pengguna yang sedang login, `requireLogin()` mengalihkan pengguna yang belum login ke halaman login, dan `requireRole()` membatasi akses berdasarkan role dengan menampilkan status HTTP 403 jika role tidak sesuai. Class ini mengasumsikan session sudah dimulai oleh `index.php`.

**CODING (`class/Auth.php`):**

```php
<?php
class Auth
{
    public static function check()
    {
        return isset($_SESSION["user"]);
    }

    public static function user()
    {
        return $_SESSION["user"] ?? null;
    }

    public static function requireLogin()
    {
        if (!self::check()) {
            header("Location: /lab11_php_oop/auth/login");
            exit;
        }
    }

    public static function requireRole($role)
    {
        self::requireLogin();
        if (($_SESSION["user"]["role"] ?? "") !== $role) {
            http_response_code(403);
            exit("403 - Anda tidak memiliki hak akses.");
        }
    }
}
?>
```

**Keterangan:**

Dengan class ini, pemeriksaan akses cukup dipanggil dari router (`Auth::requireLogin()` dan `Auth::requireRole()`), sedangkan template dan modul memakai `Auth::check()` dan `Auth::user()`.

---

### 4. Memperbarui Front Controller dan Routing

**Tujuan:** Memulai session, memuat `Auth.php`, mendaftarkan route autentikasi pada *whitelist*, dan melindungi route tertentu.

**Pembahasan:** `session_start()` dipanggil paling awal pada `index.php` (setelah `ob_start()`), sebelum template menghasilkan output, sehingga session tersedia di setiap request dan tidak muncul kesalahan *headers already sent*. File `Auth.php` dimuat bersama `Database.php` dan `Form.php`. Pada `$routes` ditambahkan `auth/register`, `auth/login`, `auth/logout`, `dashboard/index`, `dashboard/profil`, dan `admin/kelola`. Daftar `$protectedRoutes` berisi route yang wajib login, yaitu dashboard, profil, halaman kelola, serta seluruh route tambah, ubah, dan hapus pada modul barang, artikel, dan kategori. Daftar `$adminRoutes` berisi route yang hanya boleh dibuka role admin. Pemeriksaan dilakukan di sisi server sebelum template dimuat, dan router tetap memakai *whitelist* tanpa membentuk path file dari input URL. Halaman daftar data (`barang/index`, `artikel/index`, `kategori/index`) tetap dapat dibuka tanpa login.

**CODING (`index.php`):**

```php
<?php
// Output di-buffer agar header("Location: ...") di modul tetap bisa dipakai
// meskipun template/header.php sudah dimuat lebih dulu.
ob_start();
session_start();

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";

$path = $_SERVER["PATH_INFO"] ?? "/barang/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));
$module = $segments[0] ?? "barang";
$page = $segments[1] ?? "index";
$routeKey = $module . "/" . $page;

// Whitelist route
$routes = [
    "barang/index"    => __DIR__ . "/module/barang/index.php",
    "barang/tambah"   => __DIR__ . "/module/barang/tambah.php",
    "barang/ubah"     => __DIR__ . "/module/barang/ubah.php",
    "barang/hapus"    => __DIR__ . "/module/barang/hapus.php",

    "artikel/index"   => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah"  => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"    => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"   => __DIR__ . "/module/artikel/hapus.php",

    "kategori/index"  => __DIR__ . "/module/kategori/index.php",
    "kategori/tambah" => __DIR__ . "/module/kategori/tambah.php",
    "kategori/ubah"   => __DIR__ . "/module/kategori/ubah.php",
    "kategori/hapus"  => __DIR__ . "/module/kategori/hapus.php",

    "auth/register"   => __DIR__ . "/module/auth/register.php",
    "auth/login"      => __DIR__ . "/module/auth/login.php",
    "auth/logout"     => __DIR__ . "/module/auth/logout.php",

    "dashboard/index" => __DIR__ . "/module/dashboard/index.php",
    "dashboard/profil" => __DIR__ . "/module/dashboard/profil.php",

    "admin/kelola"    => __DIR__ . "/module/admin/kelola.php"
];

// Route yang wajib login
$protectedRoutes = [
    "dashboard/index",
    "dashboard/profil",
    "barang/tambah", "barang/ubah", "barang/hapus",
    "artikel/tambah", "artikel/ubah", "artikel/hapus",
    "kategori/tambah", "kategori/ubah", "kategori/hapus",
    "admin/kelola"
];

// Route yang hanya boleh dibuka role admin
$adminRoutes = [
    "admin/kelola"
];

if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}
if (in_array($routeKey, $adminRoutes, true)) {
    Auth::requireRole("admin");
}

include __DIR__ . "/template/header.php";
if (isset($routes[$routeKey])) {
    try {
        require $routes[$routeKey];
    } catch (mysqli_sql_exception $e) {
        error_log($e->getMessage());
        echo "<p class=\"error\">Terjadi kesalahan pada database.</p>";
    } catch (RuntimeException $e) {
        echo "<p class=\"error\">" . htmlspecialchars($e->getMessage(), ENT_QUOTES, "UTF-8") . "</p>";
    }
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}
include __DIR__ . "/template/footer.php";
ob_end_flush();
?>
```

**CODING (`.htaccess`):**

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /lab11_php_oop/
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^(.*)$ index.php/$1 [QSA,L]
</IfModule>
```

**Keterangan:**

Router memeriksa `$routeKey` terhadap `$protectedRoutes` dan `$adminRoutes` sebelum memuat template. Pengguna yang belum login diarahkan ke `/lab11_php_oop/auth/login`, sedangkan pengguna dengan role yang tidak sesuai menerima respons 403.

---

### 5. Membuat Modul Registrasi

**Tujuan:** Membuat form registrasi yang memvalidasi data dan menyimpan password dalam bentuk hash.

**Pembahasan:** Form menerima nama, email, password, dan konfirmasi password. Validasi sisi server berurutan: nama dan email harus valid (`filter_var()`), password minimal 8 karakter, dan konfirmasi harus sama. Jika lolos, program memeriksa apakah email sudah terdaftar lewat `findUserByEmail()`. Jika belum, password di-hash dengan `password_hash($password, PASSWORD_DEFAULT)` lalu disimpan lewat `registerUser()`. Password asli tidak pernah disimpan. Atribut HTML `required`, `minlength`, dan `type="email"` membantu pemeriksaan di browser, tetapi validasi server tetap dilakukan. Pesan kesalahan dan nilai nama serta email dipertahankan pada form, dan seluruh keluaran dilewatkan `htmlspecialchars()`.

**CODING (`module/auth/register.php`):**

```php
<?php
$pesan = "";
$sukses = false;
$nama = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $konfirmasi = $_POST["konfirmasi"] ?? "";

    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Nama dan email yang valid wajib diisi.";
    } elseif (strlen($password) < 8) {
        $pesan = "Password minimal 8 karakter.";
    } elseif ($password !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak sama.";
    } else {
        try {
            $db = new Database();
            if ($db->findUserByEmail($email)) {
                $pesan = "Email sudah terdaftar.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                if ($db->registerUser($nama, $email, $hash)) {
                    $pesan = "Registrasi berhasil. Silakan login.";
                    $sukses = true;
                    $nama = "";
                    $email = "";
                } else {
                    $pesan = "Registrasi gagal.";
                }
            }
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan pada proses registrasi.";
        }
    }
}
?>
<h2>Registrasi Pengguna</h2>
<?php if ($pesan !== ""): ?>
<p class="<?= $sukses ? 'sukses' : 'error' ?>"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
<?php endif; ?>
<form method="post" class="auth">
    <label>Nama</label>
    <input type="text" name="nama" value="<?= htmlspecialchars($nama, ENT_QUOTES, "UTF-8") ?>" required>
    <label>Email</label>
    <input type="email" name="email" value="<?= htmlspecialchars($email, ENT_QUOTES, "UTF-8") ?>" required>
    <label>Password</label>
    <input type="password" name="password" minlength="8" required>
    <label>Konfirmasi Password</label>
    <input type="password" name="konfirmasi" minlength="8" required>
    <br>
    <button type="submit">Daftar</button>
</form>
<p class="auth-link"><a href="/lab11_php_oop/auth/login">Sudah punya akun? Login</a></p>
```

**Hasil Browser:**

Form registrasi (skenario 1):

![Form registrasi](images/p11_register_form.png)

Email tidak valid (skenario 2):

![Email tidak valid](images/p11_register_email_invalid.png)

Password kurang dari 8 karakter (skenario 3):

![Password pendek](images/p11_register_pass_pendek.png)

Konfirmasi password tidak sama:

![Konfirmasi tidak sama](images/p11_register_konfirmasi.png)

Registrasi valid (skenario 5):

![Registrasi berhasil](images/p11_register_berhasil.png)

Email sudah digunakan (skenario 4):

![Email sudah terdaftar](images/p11_register_duplikat.png)

Hash password di database (pengujian hash):

![Hash password](images/p11_hash_password.png)

**Keterangan:**

Data kosong atau email tanpa `@` ditolak, password kurang dari 8 karakter ditolak, konfirmasi yang berbeda menghasilkan "Konfirmasi password tidak sama.", dan email yang sudah ada menghasilkan "Email sudah terdaftar." Registrasi valid menghasilkan "Registrasi berhasil. Silakan login." Pada tabel `users`, kolom `password_hash` berisi hash berawalan `$2y$10$`, bukan password asli, dan kolom `role` bernilai `user`.

---

### 6. Membuat Modul Login

**Tujuan:** Memverifikasi email dan password lalu membuat session untuk pengguna yang berhasil login.

**Pembahasan:** Login mengambil pengguna berdasarkan email lewat `findUserByEmail()`, lalu memeriksa password dengan `password_verify($password, $user["password_hash"])`. Jika benar, `session_regenerate_id(true)` dipanggil untuk mengganti ID session (mencegah *session fixation*), kemudian data `id`, `nama`, `email`, dan `role` disimpan pada `$_SESSION["user"]` dan pengguna diarahkan ke dashboard. Password dan `password_hash` tidak disimpan pada session. Jika email tidak ditemukan atau password salah, pesan yang sama ditampilkan ("Email atau password tidak sesuai.") sehingga aplikasi tidak membocorkan apakah suatu email terdaftar.

**CODING (`module/auth/login.php`):**

```php
<?php
$pesan = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    try {
        $db = new Database();
        $user = $db->findUserByEmail($email);

        if ($user && password_verify($password, $user["password_hash"])) {
            session_regenerate_id(true);
            $_SESSION["user"] = [
                "id" => (int) $user["id"],
                "nama" => $user["nama"],
                "email" => $user["email"],
                "role" => $user["role"]
            ];
            header("Location: /lab11_php_oop/dashboard/index");
            exit;
        } else {
            $pesan = "Email atau password tidak sesuai.";
        }
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $pesan = "Terjadi kesalahan saat login.";
    }
}
?>
<h2>Login</h2>
<?php if ($pesan !== ""): ?>
<p class="error"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
<?php endif; ?>
<form method="post" class="auth">
    <label>Email</label>
    <input type="email" name="email" value="<?= htmlspecialchars($email, ENT_QUOTES, "UTF-8") ?>" required>
    <label>Password</label>
    <input type="password" name="password" required>
    <br>
    <button type="submit">Login</button>
</form>
<p class="auth-link"><a href="/lab11_php_oop/auth/register">Belum punya akun? Registrasi</a></p>
```

**Hasil Browser:**

Login dengan password salah (skenario 6):

![Login password salah](images/p11_login_salah.png)

**Keterangan:**

Login dengan password yang salah ditolak dengan pesan umum dan pengguna tetap berada di halaman login. Login dengan data yang benar menghasilkan session dan membuka dashboard (lihat langkah berikutnya).

---

### 7. Dashboard Terproteksi, Profil, dan Logout

**Tujuan:** Membuat halaman yang hanya dapat dibuka setelah login, menampilkan data dari session, dan mengakhiri session saat logout.

**Pembahasan:** `module/dashboard/index.php` mengambil data pengguna dari `Auth::user()` dan menampilkan nama, email, dan role dengan `htmlspecialchars()`. Halaman profil (`module/dashboard/profil.php`) menampilkan data yang sama dalam bentuk tabel. Keduanya terdaftar pada `$protectedRoutes`, sehingga pengguna yang belum login dialihkan ke halaman login. Pada `logout.php`, `$_SESSION` dikosongkan, cookie session dihapus dengan `setcookie()` yang waktunya sudah lewat, lalu `session_destroy()` dipanggil dan pengguna diarahkan ke login.

**CODING (`module/dashboard/index.php`):**

```php
<?php $user = Auth::user(); ?>
<h2>Dashboard</h2>
<p>Selamat datang,
<?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?>.</p>
<p>Email: <?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></p>
<p>Role: <?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?></p>
<p>
    <a href="/lab11_php_oop/dashboard/profil">Profil</a>
    <a href="/lab11_php_oop/auth/logout">Logout</a>
</p>
```

**CODING (`module/dashboard/profil.php`):**

```php
<?php
$user = Auth::user();
$e = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8");
?>
<h2>Profil Pengguna</h2>
<table>
    <tr><th>Nama</th><td><?= $e($user["nama"]) ?></td></tr>
    <tr><th>Email</th><td><?= $e($user["email"]) ?></td></tr>
    <tr><th>Role</th><td><?= $e($user["role"]) ?></td></tr>
</table>
<p><a href="/lab11_php_oop/dashboard/index">Kembali ke Dashboard</a></p>
```

**CODING (`module/auth/logout.php`):**

```php
<?php
$_SESSION = [];
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(), "",
        time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
session_destroy();
header("Location: /lab11_php_oop/auth/login");
exit;
```

**Hasil Browser:**

Login benar, dashboard terbuka (skenario 7):

![Dashboard](images/p11_dashboard.png)

Status login tetap aktif setelah halaman dimuat ulang dengan F5 dan cookie session (skenario 9):

![Cookie session](images/p11_cookie_session.png)

Halaman profil:

![Profil](images/p11_profil.png)

Logout lalu akses dashboard (skenario 10):

![Logout dan akses dashboard](images/p11_logout_akses.png)

**Keterangan:**

Setelah login, dashboard menampilkan nama, email, dan role pengguna, dan sidebar berubah menjadi menu pengguna yang sudah login. Setelah halaman dimuat ulang (F5), pengguna tetap berada di dashboard karena browser mengirim cookie `PHPSESSID` dan server menemukan data session. Setelah **Logout**, membuka `dashboard/index` dijawab dengan status 302 dan pengguna dialihkan kembali ke halaman login, yang menunjukkan session sudah berakhir.

---

### 8. Menyesuaikan Navigasi Template

**Tujuan:** Menampilkan menu sesuai status login dan role pengguna.

**Pembahasan:** `template/sidebar.php` memakai `Auth::check()` dan `Auth::user()`. Pengguna yang belum login melihat menu Login, Registrasi, serta daftar data barang, artikel, dan kategori. Pengguna yang sudah login melihat nama pengguna, Dashboard, Profil, menu CRUD (tambah dan daftar), dan Logout. Menu **Kelola Pengguna** hanya tampil bagi role `admin`. Menyembunyikan menu hanya mengatur tampilan: pembatasan akses sebenarnya tetap dilakukan oleh router pada setiap route terlindungi. File `Auth.php` sudah dimuat oleh `index.php` sebelum sidebar disertakan.

**CODING (`template/sidebar.php`):**

```php
<?php $u = Auth::user(); ?>
<nav>
<?php if (Auth::check()): ?>
    <span class="nav-user">Masuk sebagai <strong><?= htmlspecialchars($u["nama"], ENT_QUOTES, "UTF-8") ?></strong></span>
    <a href="/lab11_php_oop/dashboard/index">Dashboard</a>
    <a href="/lab11_php_oop/dashboard/profil">Profil</a>
    <a href="/lab11_php_oop/barang/index">Data Barang</a>
    <a href="/lab11_php_oop/barang/tambah">Tambah Barang</a>
    <a href="/lab11_php_oop/artikel/index">Data Artikel</a>
    <a href="/lab11_php_oop/artikel/tambah">Tambah Artikel</a>
    <a href="/lab11_php_oop/kategori/index">Data Kategori</a>
    <a href="/lab11_php_oop/kategori/tambah">Tambah Kategori</a>
    <?php if (($u["role"] ?? "") === "admin"): ?>
    <a href="/lab11_php_oop/admin/kelola">Kelola Pengguna</a>
    <?php endif; ?>
    <a href="/lab11_php_oop/auth/logout">Logout</a>
<?php else: ?>
    <a href="/lab11_php_oop/auth/login">Login</a>
    <a href="/lab11_php_oop/auth/register">Registrasi</a>
    <a href="/lab11_php_oop/barang/index">Data Barang</a>
    <a href="/lab11_php_oop/artikel/index">Data Artikel</a>
    <a href="/lab11_php_oop/kategori/index">Data Kategori</a>
<?php endif; ?>
</nav>
```

**CODING (tambahan pada `style.css`):**

```css
.sukses {
    color: #2e7d32;
}
.nav-user {
    font-size: 13px;
    color: #555;
    padding: 4px 10px 8px;
    border-bottom: 1px solid #eee;
    margin-bottom: 4px;
}
form.auth label {
    display: block;
    margin: 12px 0 4px;
}
form.auth input {
    width: 260px;
    padding: 6px;
}
form.auth button {
    margin-top: 14px;
}
main > p.auth-link > a {
    background: none;
    color: #2b5fd9;
    padding: 0;
}
th {
    white-space: nowrap;
}
```

**Hasil Browser:**

Sidebar sebelum login terlihat pada screenshot form registrasi dan login (menu Login dan Registrasi), sedangkan sidebar setelah login terlihat pada screenshot dashboard dan profil pada langkah 7.

**Keterangan:**

Menu berubah sesuai status login. Pada form login dan registrasi, kelas CSS `auth` dan `auth-link` dipakai agar tampilan form dan tautan sesuai gaya aplikasi.

---

### 9. Pembatasan Akses Route dan Integrasi dengan CRUD Praktikum 10

**Tujuan:** Memastikan route terlindungi tidak dapat dibuka tanpa login, route yang tidak terdaftar menghasilkan 404, dan CRUD Praktikum 10 tetap berjalan.

**Pembahasan:** Route tambah, ubah, dan hapus pada barang, artikel, dan kategori dimasukkan ke `$protectedRoutes`, sedangkan halaman daftar data tetap publik. Kode modul CRUD tidak diubah sehingga struktur modular, class `Form`, class `Database`, template, dan routing Praktikum 10 tetap dipakai. Route yang tidak ada pada *whitelist* tetap menghasilkan halaman 404.

**Hasil Browser:**

Akses tanpa login ke halaman yang dilindungi (skenario 8):

![Akses tanpa login](images/p11_akses_tanpa_login.png)

Route tidak terdaftar (skenario 11):

![Route tidak terdaftar](images/p11_404.png)

CRUD Praktikum 10 setelah login:

![Form tambah barang setelah login](images/p11_crud_form.png)

![Hasil tambah barang](images/p11_crud_hasil.png)

**Keterangan:**

Membuka `barang/tambah` tanpa login dijawab dengan status 302 dan pengguna dialihkan ke halaman login. Alamat `auth/rahasia` menghasilkan "404 - Modul atau halaman tidak ditemukan". Setelah login, form tambah barang dapat dibuka dan data tersimpan seperti pada Praktikum 10, sehingga CRUD lama tetap berjalan.

---

### 10. Hak Akses (Role) — Route Admin

**Tujuan:** Membatasi satu route pengelolaan hanya untuk role `admin` dan memastikan pengguna tidak dapat memilih role admin saat registrasi publik.

**Pembahasan:** Route `admin/kelola` didaftarkan pada whitelist dan pada `$adminRoutes`, sehingga router memanggil `Auth::requireRole("admin")` sebelum halaman dimuat. Pengguna dengan role `user` menerima respons 403 ("403 - Anda tidak memiliki hak akses."), dan pengguna yang belum login dialihkan ke login. Halaman `module/admin/kelola.php` menampilkan daftar pengguna (id, nama, email, role) tanpa `password_hash`. Form registrasi tidak memiliki pilihan role, dan `registerUser()` selalu menyimpan role `user`; akun admin dibuat dengan mendaftar seperti biasa lalu mengubah role lewat phpMyAdmin.

**CODING (`module/admin/kelola.php`):**

```php
<?php
// Akses dibatasi role admin oleh router (Auth::requireRole("admin") pada index.php)
$db = new Database();
$daftar = $db->getAllUsersWithRole();
$e = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8");
?>
<h2>Kelola Pengguna</h2>
<table>
    <tr><th>ID</th><th>Nama</th><th>Email</th><th>Role</th></tr>
    <?php foreach ($daftar as $u): ?>
    <tr>
        <td><?= (int)$u["id"] ?></td>
        <td><?= $e($u["nama"]) ?></td>
        <td><?= $e($u["email"]) ?></td>
        <td><?= $e($u["role"]) ?></td>
    </tr>
    <?php endforeach; ?>
</table>
```

**CODING (mengubah role akun uji lewat phpMyAdmin):**

```sql
UPDATE users SET role = 'admin'
WHERE email = 'admin@contoh.com';
```

**Hasil Browser:**

Role `user` membuka route admin (skenario 12):

![Role user ke route admin](images/p11_403.png)

Membuat akun admin uji:

![Registrasi akun admin uji](images/p11_admin_register_form.png)

![Registrasi admin berhasil](images/p11_admin_register_berhasil.png)

Mengubah role lewat phpMyAdmin:

![Update role admin](images/p11_admin_update_sql.png)

![Tabel users dengan admin](images/p11_admin_tabel_users.png)

Login sebagai admin dan membuka halaman kelola:

![Dashboard admin](images/p11_admin_dashboard.png)

![Kelola pengguna](images/p11_admin_kelola.png)

**Keterangan:**

Akun dengan role `user` ditolak dengan pesan 403 saat membuka `admin/kelola`, sedangkan akun `admin` dapat membuka halaman itu dan melihat daftar pengguna. Menu **Kelola Pengguna** hanya muncul pada sidebar admin, dan walaupun menu disembunyikan, pembatasan sebenarnya tetap dilakukan oleh router di sisi server.

---

### 11. Struktur Direktori Akhir

**Tujuan:** Memperlihatkan struktur project setelah penambahan fitur autentikasi.

**Hasil Browser:**

![Struktur direktori](images/p11_struktur_direktori.jpeg)

**Keterangan:**

Struktur Praktikum 10 dipertahankan, dengan tambahan `class/Auth.php`, `module/auth/`, `module/dashboard/`, `module/admin/`, dan `praktikum11.sql`.

---

## Ringkasan Skenario Pengujian

| No | Skenario | Hasil yang diharapkan | Hasil |
|---|---|---|---|
| 1 | Akses `/auth/register` | Form registrasi tampil | Sesuai |
| 2 | Registrasi data kosong atau email tidak valid | Validasi menolak data | Sesuai |
| 3 | Password kurang dari 8 karakter | Registrasi ditolak | Sesuai |
| 4 | Email sudah digunakan | Pesan "Email sudah terdaftar." | Sesuai |
| 5 | Registrasi valid | Data tersimpan, password berupa hash | Sesuai |
| 6 | Login password salah | Ditolak dengan pesan umum | Sesuai |
| 7 | Login benar | Session dibuat, dashboard terbuka | Sesuai |
| 8 | Akses dashboard atau halaman terproteksi tanpa login | Dialihkan ke login | Sesuai |
| 9 | Refresh dashboard | Status login tetap aktif | Sesuai |
| 10 | Logout lalu akses dashboard | Session berakhir, akses ditolak | Sesuai |
| 11 | Akses route tak terdaftar | Router menampilkan 404 | Sesuai |
| 12 | Role `user` membuka route admin | Server menolak dengan 403 | Sesuai |

---

## Daftar Route

Seluruh route dikelola oleh `index.php` melalui `PATH_INFO` dan *whitelist* `$routes`. Route default (tanpa path) adalah `barang/index`. Alamat yang tidak terdaftar menghasilkan halaman 404.

| Route | Alamat | File | Akses |
|---|---|---|---|
| `auth/register` | `/lab11_php_oop/auth/register` | `module/auth/register.php` | Publik |
| `auth/login` | `/lab11_php_oop/auth/login` | `module/auth/login.php` | Publik |
| `auth/logout` | `/lab11_php_oop/auth/logout` | `module/auth/logout.php` | Publik (mengakhiri session) |
| `dashboard/index` | `/lab11_php_oop/dashboard/index` | `module/dashboard/index.php` | Wajib login |
| `dashboard/profil` | `/lab11_php_oop/dashboard/profil` | `module/dashboard/profil.php` | Wajib login |
| `admin/kelola` | `/lab11_php_oop/admin/kelola` | `module/admin/kelola.php` | Wajib login dan role `admin` |
| `barang/index` | `/lab11_php_oop/barang/index` | `module/barang/index.php` | Publik |
| `barang/tambah`, `barang/ubah`, `barang/hapus` | `/lab11_php_oop/barang/...` | `module/barang/...` | Wajib login |
| `artikel/index` | `/lab11_php_oop/artikel/index` | `module/artikel/index.php` | Publik |
| `artikel/tambah`, `artikel/ubah`, `artikel/hapus` | `/lab11_php_oop/artikel/...` | `module/artikel/...` | Wajib login |
| `kategori/index` | `/lab11_php_oop/kategori/index` | `module/kategori/index.php` | Publik |
| `kategori/tambah`, `kategori/ubah`, `kategori/hapus` | `/lab11_php_oop/kategori/...` | `module/kategori/...` | Wajib login |
| selain di atas | | | Halaman 404 |

---

## Langkah Pengujian

1. Jalankan Apache dan MySQL, lalu jalankan `praktikum11.sql` pada database `latihan1`.
2. Buka `/auth/register`. Uji data kosong atau email tanpa `@`, password kurang dari 8 karakter, dan konfirmasi password yang berbeda.
3. Daftarkan akun uji, lalu daftarkan lagi dengan email yang sama untuk menguji pesan "Email sudah terdaftar."
4. Buka tabel `users` di phpMyAdmin dan pastikan kolom `password_hash` berisi hash (`$2y$...`), bukan password asli.
5. Buka `/auth/login`. Uji password salah, lalu login dengan data yang benar dan pastikan dashboard terbuka.
6. Muat ulang dashboard dengan F5 dan pastikan status login tetap aktif.
7. Klik **Logout**, lalu buka `/dashboard/index` dan pastikan dialihkan ke login.
8. Saat belum login, buka `/barang/tambah` dan pastikan dialihkan ke login.
9. Buka `/auth/rahasia` dan pastikan muncul 404.
10. Login sebagai role `user`, lalu buka `/admin/kelola` dan pastikan muncul 403.
11. Ubah role akun uji menjadi `admin` melalui phpMyAdmin, login ulang, lalu pastikan menu **Kelola Pengguna** muncul dan `/admin/kelola` dapat dibuka.
12. Setelah login, uji CRUD barang, artikel, dan kategori untuk memastikan fitur Praktikum 10 tetap berjalan.

---

## Alur Login Hingga Dashboard

```text
Browser
   | POST /lab11_php_oop/auth/login (email, password)
   v
Apache + .htaccess  ->  index.php (session_start, Auth, whitelist route)
   v
module/auth/login.php
   +----> Database::findUserByEmail($email)   (prepared statement)
   +----> password_verify($password, $user["password_hash"])
   |         salah  -> pesan "Email atau password tidak sesuai."
   |         benar  -> session_regenerate_id(true)
   |                   $_SESSION["user"] = id, nama, email, role
   |                   header("Location: .../dashboard/index")
   v
Request berikutnya (cookie PHPSESSID ikut terkirim)
   v
index.php -> dashboard/index ada di $protectedRoutes -> Auth::requireLogin() lolos
   v
template/header.php + sidebar.php + module/dashboard/index.php + footer.php
   v
Response HTML dashboard ke Browser
```

---

## Jawaban Pertanyaan Pemahaman

**1. Apa perbedaan autentikasi dan otorisasi?**

Autentikasi adalah proses memastikan identitas pengguna, misalnya dengan memeriksa email dan password saat login. Otorisasi adalah penentuan hak akses setelah identitas diketahui, misalnya hanya pengguna yang sudah login yang boleh membuka dashboard dan hanya role `admin` yang boleh membuka `admin/kelola`. Autentikasi menjawab "siapa kamu", sedangkan otorisasi menjawab "apa yang boleh kamu lakukan".

**2. Mengapa password tidak boleh disimpan sebagai teks biasa?**

Jika database bocor atau dibaca pihak yang tidak berhak, semua password langsung terbaca dan dapat dipakai untuk masuk, bahkan pada layanan lain karena banyak orang memakai password yang sama. Password juga terlihat oleh siapa pun yang mengakses database, misalnya administrator. Dengan menyimpan hash, password asli tidak dapat dibaca kembali dari database.

**3. Apa perbedaan `password_hash()` dan `password_verify()`?**

`password_hash()` mengubah password menjadi hash satu arah (dengan *salt* acak dan algoritma `PASSWORD_DEFAULT`) yang disimpan di database saat registrasi. `password_verify()` memeriksa apakah password yang diketik pengguna cocok dengan hash yang tersimpan, dan dipakai saat login. Hash tidak dapat dibalik menjadi password asli, sehingga pemeriksaan dilakukan dengan membandingkan, bukan dengan mendekripsi.

**4. Apa fungsi `session_start()` dan mengapa dipanggil sebelum output?**

`session_start()` memulai atau melanjutkan session: PHP membuat ID session (atau membaca ID dari cookie `PHPSESSID`) dan memuat `$_SESSION`. Fungsi ini mengirim header cookie ke browser, sedangkan header HTTP hanya dapat dikirim sebelum ada output. Jika dipanggil setelah output, muncul kesalahan *headers already sent* dan session tidak bekerja, karena itu `session_start()` diletakkan di awal `index.php` sebelum template menghasilkan HTML.

**5. Mengapa `session_regenerate_id(true)` dipanggil setelah login?**

Untuk mengganti ID session dengan yang baru dan menghapus ID lama. Hal ini mencegah serangan *session fixation*, yaitu penyerang memaksa korban memakai ID session yang sudah diketahui penyerang lalu menunggu korban login. Setelah ID diganti, ID lama tidak berguna lagi. Parameter `true` menghapus file session lama.

**6. Data apa yang layak disimpan ke session?**

Data identitas dan hak akses yang dibutuhkan untuk request berikutnya dan tidak sensitif, yaitu `id`, `nama`, `email`, dan `role`. Password dan `password_hash` tidak boleh disimpan di session. Data yang sering berubah atau besar sebaiknya diambil dari database saat dibutuhkan.

**7. Mengapa route dashboard harus diperiksa di sisi server?**

Karena pengguna dapat membuka URL mana pun secara langsung, sedangkan pemeriksaan di sisi klien (JavaScript atau tampilan menu) dapat dilewati atau diubah. Hanya pemeriksaan di server, yaitu `Auth::requireLogin()` pada router, yang dapat dipercaya, karena server memeriksa session yang tidak dapat dipalsukan oleh pengguna.

**8. Apa perbedaan menyembunyikan menu dan membatasi akses route?**

Menyembunyikan menu hanya mengatur tampilan: tautan tidak terlihat, tetapi halamannya tetap dapat dibuka bila alamatnya diketik langsung. Membatasi akses route berarti server menolak permintaan ke route tersebut bila pengguna belum login atau rolenya tidak sesuai. Pada praktikum ini keduanya dipakai: menu **Kelola Pengguna** hanya tampil bagi admin, dan router tetap mengembalikan 403 bagi role `user` yang membuka `admin/kelola`.

**9. Mengapa role tidak boleh dipilih bebas saat registrasi publik?**

Jika role dapat dipilih, siapa pun dapat mendaftar sebagai `admin` dan memperoleh hak akses penuh (eskalasi hak akses). Karena itu form registrasi tidak memiliki pilihan role, dan `registerUser()` selalu menyimpan `user`. Role `admin` hanya diberikan oleh pihak yang berwenang melalui database.

**10. Jelaskan alur login hingga dashboard ditampilkan.**

(1) Pengguna mengirim email dan password lewat form login dengan metode POST. (2) Apache meneruskan request ke `index.php`, yang memulai session dan memilih route `auth/login` dari *whitelist*. (3) `login.php` mencari akun dengan `findUserByEmail()` memakai prepared statement. (4) `password_verify()` membandingkan password dengan `password_hash` di database; jika salah, tampil pesan umum "Email atau password tidak sesuai." (5) Jika benar, `session_regenerate_id(true)` dipanggil, data pengguna disimpan pada `$_SESSION["user"]`, dan pengguna diarahkan ke `dashboard/index`. (6) Pada request berikutnya, browser mengirim cookie `PHPSESSID`, router memanggil `Auth::requireLogin()` karena `dashboard/index` ada di `$protectedRoutes`, lalu memuat template dan modul dashboard yang menampilkan nama, email, dan role dari session.

---

## Kendala dan Cara Mengatasinya

| No | Kendala | Penyebab | Cara mengatasi |
|---|---|---|---|
| 1 | Perintah `ALTER TABLE users` pada modul tidak dapat dipakai karena struktur tabel tidak cocok. | Tabel `users` di database `latihan1` berasal dari Praktikum 9 dengan kolom `username` dan `password`, sedangkan modul membutuhkan `nama`, `email`, `password_hash`, dan `role`. | Tabel lama diganti namanya menjadi `users_lab9` (`RENAME TABLE`), lalu tabel `users` baru dibuat dengan struktur sesuai modul lewat `praktikum11.sql`. |
| 2 | Setelah folder project diduplikasi menjadi `lab11_php_oop`, tautan dan redirect masih mengarah ke `/lab10_php_oop/`. | Alamat `/lab10_php_oop/` tertulis langsung pada menu, tautan, redirect di `Auth.php`, dan `RewriteBase` pada `.htaccess`. | Memakai fitur **Cari dan Ganti di Semua File** (Ctrl+Shift+H) di VS Code untuk mengganti `lab10_php_oop` menjadi `lab11_php_oop`, lalu memeriksa `RewriteBase` pada `.htaccess`. |
| 3 | Form registrasi tidak menyediakan pilihan role sehingga akun admin tidak dapat dibuat lewat form. | Role sengaja tidak dapat dipilih saat registrasi publik agar tidak terjadi eskalasi hak akses. | Akun didaftarkan seperti biasa, lalu role diubah menjadi `admin` lewat phpMyAdmin dengan `UPDATE users SET role = 'admin' WHERE email = ...`. |

## Kesimpulan

Berdasarkan Praktikum 11, dapat disimpulkan bahwa fitur autentikasi dapat ditambahkan ke base project Praktikum 10 tanpa mengubah struktur modularnya: cukup menambahkan class `Auth`, modul `auth`, `dashboard`, dan `admin`, memperluas class `Database` dengan dua method utama, serta memperbarui router dan sidebar. Password disimpan dalam bentuk hash dengan `password_hash()` dan diverifikasi dengan `password_verify()`, sehingga password asli tidak pernah tersimpan. Session dibuat saat login (dengan `session_regenerate_id(true)` untuk mencegah *session fixation*) dan dihapus saat logout bersama cookie session-nya.

Pembatasan akses dilakukan di sisi server pada router lewat `$protectedRoutes` dan `$adminRoutes`, sehingga halaman terlindungi tidak dapat dibuka tanpa login dan route admin hanya dapat dibuka role `admin`, sementara menu yang disembunyikan hanya mengatur tampilan. Seluruh skenario pengujian berjalan sesuai harapan dan CRUD Praktikum 10 tetap berfungsi. Beberapa hal masih dapat dikembangkan: logout dan penghapusan barang masih memakai tautan biasa (GET), sebaiknya diganti metode POST dengan token CSRF; belum ada batas percobaan login atau fitur lupa password; dan role admin masih diatur lewat phpMyAdmin sehingga dapat dibuatkan halaman pengelolaan role.

## Dokumentasi

Screenshot hasil browser diletakkan setelah penjelasan masing-masing langkah di folder `images/`. Pastikan nama file gambar sama dengan yang tertulis di README ini, semua gambar sudah ada di repository, data pribadi pada screenshot (misalnya email) sudah dikaburkan atau memakai data contoh, dan repository berstatus **Public** sebelum link dikumpulkan.
