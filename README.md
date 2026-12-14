# LAPORAN PRAKTIKUM 12

## INTEGRASI API REST, JSON, DAN FETCH/AJAX

### Identitas Mahasiswa

| | |
|---|---|
| **Nama** | *Rafa Muhammad Fauzan* |
| **NIM** | *312510277* |
| **Kelas** | *I251C* |
| **Program Studi** | *Teknik Informatika* |
| **Mata Kuliah** | Pemrograman Web |
| **Tugas** | Praktikum 12 — Integrasi API dan Web Dinamis (REST API, JSON, HTTP Method, Fetch/AJAX) |
| **Link Repository** | *https://github.com/RafaMuhammadFauzan13/Lab12Web.git* |

---

## Pengertian Praktikum

Praktikum 12 melanjutkan base project Praktikum 10 dan 11 (PHP OOP, framework modular, serta autentikasi dan manajemen sesi) dengan menambahkan **REST API**, format **JSON**, dan **Fetch API (AJAX)**. API (*Application Programming Interface*) adalah antarmuka komunikasi antarperangkat lunak, sedangkan REST API adalah gaya perancangan API yang berbasis *resource* dan HTTP: setiap resource memiliki alamat (*endpoint*) dan dioperasikan dengan HTTP method seperti `GET`, `POST`, `PUT`/`PATCH`, dan `DELETE`. JSON (*JavaScript Object Notation*) adalah format pertukaran data berbentuk teks yang dipakai sebagai isi request dan response. Fetch API adalah fitur JavaScript untuk mengirim request HTTP secara *asynchronous* sehingga halaman dapat mengambil dan mengirim data tanpa memuat ulang seluruh halaman.

Pada praktikum ini dibuat endpoint `api/artikel.php` yang mengirim JSON murni (terpisah dari template HTML) dengan status HTTP yang sesuai. Method `GET` membaca daftar artikel dan terbuka untuk umum, sedangkan method `POST` menambah artikel, divalidasi di server, memakai *prepared statement*, dan hanya dapat dipakai pengguna yang sudah login (jika belum, server membalas `401` berupa JSON, bukan redirect HTML). Halaman demo `artikel/api-demo` memakai Fetch untuk menampilkan daftar artikel (dengan kondisi *loading*, *empty*, dan *error*) serta mengirim artikel baru tanpa reload. Fitur CRUD, routing, template, dan autentikasi dari Praktikum 10 dan 11 tetap dipertahankan.

## Tujuan Praktikum

1. Menjelaskan API, REST, endpoint, request, response, dan JSON.
2. Mengidentifikasi HTTP method `GET`, `POST`, `PUT`/`PATCH`, dan `DELETE`.
3. Membangun endpoint API sederhana pada project PHP modular.
4. Menghasilkan respons JSON dengan status HTTP yang sesuai.
5. Mengakses API menggunakan Fetch dan mengolah respons JSON.
6. Mengirim data dari browser ke server menggunakan Fetch.
7. Menerapkan validasi dan autentikasi pada endpoint yang memerlukan akses.

## Perangkat

Laptop/PC, web browser (Chrome dengan DevTools), Visual Studio Code, PHP, dan server lokal XAMPP (Apache dan MySQL/MariaDB).

## Cara Menjalankan Server Lokal

1. Buka XAMPP Control Panel lalu klik **Start** pada modul **Apache** dan **MySQL**.
2. Pastikan folder `lab11_php_oop` (project Praktikum 10 dan 11 yang sudah dilengkapi folder `api/` dan `assets/js/`) berada langsung di `htdocs`, yaitu `C:\xampp\htdocs\lab11_php_oop`. Alamat `/lab11_php_oop/` dipakai pada JavaScript Fetch, tag `<script>`, redirect `Auth.php`, dan `RewriteBase` pada `.htaccess`.
3. Pastikan database `latihan1` memiliki tabel `artikel`, `kategori`, `data_barang`, dan `users` dari praktikum sebelumnya (melalui `http://localhost/phpmyadmin/`). Praktikum 12 **tidak mengubah skema database** (lihat bagian **Perubahan Skema Database**).
4. Buka browser dan akses alamat berikut.

| Bagian | Alamat |
|---|---|
| Endpoint API (GET dan POST) | `http://localhost/lab11_php_oop/api/artikel.php` |
| Halaman demo Fetch (publik) | `http://localhost/lab11_php_oop/artikel/api-demo` |
| Login | `http://localhost/lab11_php_oop/auth/login` |
| CRUD artikel | `http://localhost/lab11_php_oop/artikel/index` |
| CRUD barang | `http://localhost/lab11_php_oop/barang/index` |
| CRUD kategori | `http://localhost/lab11_php_oop/kategori/index` |

5. Untuk menguji `POST` yang berhasil, login terlebih dahulu melalui `/auth/login`. Untuk menguji penolakan `401`, lakukan logout lalu buka lagi halaman `artikel/api-demo`.

File PHP tidak boleh dibuka dengan klik ganda (`file://`) karena tidak diproses oleh PHP.

## Perubahan Skema Database

Praktikum 12 **tidak menambah atau mengubah tabel**. API memakai tabel `artikel` yang sudah dibuat pada Praktikum 10 dengan kolom berikut.

| Kolom | Keterangan |
|---|---|
| `id_artikel` | *Primary key*, dipakai API dengan alias `id` |
| `judul` | Judul artikel |
| `id_kategori` | Kategori artikel (artikel dari API disimpan dengan nilai `NULL`) |
| `status` | Status artikel (artikel dari API disimpan dengan nilai `publish`) |
| `tag` | Tag artikel (artikel dari API disimpan kosong) |
| `isi` | Isi artikel |
| `dibuat` | Waktu pembuatan, terisi otomatis |

Respons API hanya menampilkan `id`, `judul`, dan `isi` agar data yang dikirim ke client tidak melebihi kebutuhan.

## Akun Uji

Password tidak dicantumkan pada laporan ini. Pengujian memakai akun hasil registrasi pada Praktikum 11.

| Akun | Email | Role | Dipakai untuk |
|---|---|---|---|
| Pengguna terdaftar | email pribadi (tidak dicantumkan) | `user` | Menguji `POST` yang berhasil (status 201) setelah login |
| Tanpa login | (logout) | — | Menguji `POST` yang ditolak (status 401) |

## Struktur File

```text
lab11_php_oop/                    (project Praktikum 10 dan 11)
├── .htaccess
├── config.php
├── index.php                     [DIUBAH]  + route artikel/api-demo
├── style.css
├── api/                          [BARU]
│   └── artikel.php               [BARU]    endpoint GET dan POST (JSON)
├── assets/
│   └── js/                       [BARU]
│       └── artikel-api.js        [BARU]    Fetch GET, form POST, loading/empty/error
├── class/
│   ├── Database.php              [DIUBAH]  + getAllArtikelApi(), insertArtikelApi()
│   ├── Form.php
│   └── Auth.php
├── module/
│   ├── barang/                   (dari Praktikum 10)
│   ├── artikel/
│   │   └── api-demo.php          [BARU]    halaman pemanggil API
│   ├── kategori/                 (dari Praktikum 10)
│   ├── auth/                     (dari Praktikum 11)
│   ├── dashboard/                (dari Praktikum 11)
│   └── admin/                    (dari Praktikum 11)
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
└── gambar/                       (gambar barang)
```

File praktik lainnya (folder `latihan2`, `latihan3`, `Lab10Web_pulih`, dan seterusnya) tetap ada di project dan tidak dibahas ulang pada laporan ini.

---

## Dokumentasi API

### Endpoint

Alamat dasar: `http://localhost/lab11_php_oop/api/artikel.php`. Semua respons berupa JSON dengan header `Content-Type: application/json; charset=utf-8`.

| Method | Akses | Request | Respons sukses | Respons gagal |
|---|---|---|---|---|
| `GET` | Publik | Tanpa body | `200` — `{"success":true,"data":[{"id":"3","judul":"...","isi":"..."}]}` | `500` — `{"success":false,"message":"Terjadi kesalahan pada server"}` |
| `POST` | Wajib login | Body JSON `{"judul":"...","isi":"..."}` dengan header `Content-Type: application/json` | `201` — `{"success":true,"message":"Artikel berhasil ditambahkan","id":4}` | `400` judul/isi kosong atau JSON tidak valid; `401` belum login; `500` kegagalan server |
| Selain `GET` dan `POST` | — | — | — | `405` — `{"success":false,"message":"Method tidak diizinkan"}` |

### Autentikasi

Endpoint `GET` terbuka untuk umum. Endpoint `POST` memeriksa session PHP (`$_SESSION["user"]` yang dibuat saat login pada Praktikum 11). Jika session tidak ada, server membalas status `401` dengan isi JSON `{"success":false,"message":"Silakan login terlebih dahulu"}` dan tidak melakukan redirect.

### Status HTTP yang Dipakai

| Status | Arti | Kapan muncul pada API ini |
|---|---|---|
| `200 OK` | Request berhasil | `GET` berhasil |
| `201 Created` | Data berhasil dibuat | `POST` valid setelah login |
| `400 Bad Request` | Request tidak valid | Judul/isi kosong atau body bukan JSON yang valid |
| `401 Unauthorized` | Belum terautentikasi | `POST` tanpa login |
| `405 Method Not Allowed` | Method tidak didukung | Method selain `GET` dan `POST` |
| `500 Internal Server Error` | Kesalahan di server | Database gagal atau exception lain (pesan dibuat umum, detail hanya di `error_log`) |

---

## Langkah-Langkah Pengerjaan

### 1. Memperluas Class Database untuk API Artikel

**Tujuan:** Menyediakan method publik pada class `Database` agar endpoint dapat membaca dan menyimpan artikel tanpa mengakses properti koneksi secara langsung.

**Pembahasan:** Properti koneksi pada class `Database` bersifat `protected` (`$conn`), sehingga endpoint tidak boleh memakai `$db->conn`. Sesuai anjuran modul, ditambahkan dua method publik untuk menjaga enkapsulasi. `getAllArtikelApi()` mengambil kolom yang dibutuhkan API saja dan memberi alias `id_artikel AS id`, karena tabel `artikel` memakai kolom `id_artikel` sedangkan JSON pada modul memakai `id`. `insertArtikelApi()` menyimpan artikel dengan *prepared statement* dan mengembalikan `id` artikel baru (atau `false` jika gagal). Artikel dari API disimpan dengan `id_kategori` bernilai `NULL`, `status` `publish`, dan `tag` kosong. Method CRUD artikel lama tidak diubah.

**CODING (tambahan pada `class/Database.php`):**

```php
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
```

**Keterangan:**

Kedua method dipakai oleh `api/artikel.php`: `getAllArtikelApi()` pada request `GET` dan `insertArtikelApi()` pada request `POST`.

---

### 2. Membuat Endpoint GET `api/artikel.php`

**Tujuan:** Membuat endpoint yang mengirim daftar artikel dalam format JSON.

**Pembahasan:** Dibuat direktori `api/` di root project dan file `api/artikel.php`. File ini berdiri sendiri (tidak melewati `index.php` dan template) sehingga outputnya JSON murni, tanpa HTML. Header `Content-Type: application/json; charset=utf-8` ditetapkan lebih dulu. Pada tahap ini endpoint hanya menerima `GET`; method lain dibalas `405`. Seluruh proses dibungkus `try/catch`: bila terjadi kesalahan, detail exception hanya dicatat ke `error_log` dan client menerima pesan umum dengan status `500`, sehingga informasi internal database tidak bocor. Data dikirim dengan `JSON_UNESCAPED_UNICODE`. Class `Database` sudah memuat `config.php` sendiri pada constructor, sehingga endpoint cukup memuat `class/Database.php`.

**CODING (`api/artikel.php`, tahap GET):**

```php
<?php
require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method tidak diizinkan'
    ]);
    exit;
}

try {
    $db = new Database();
    $data = $db->getAllArtikelApi();

    http_response_code(200);
    echo json_encode([
        'success' => true,
        'data'    => $data
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan pada server'
    ]);
}
```

**Hasil Browser:**

Endpoint setelah tabel `artikel` berisi dua artikel:

![JSON endpoint dengan data](images/p12_json_endpoint_data.png)

Data yang sama pada halaman Data Artikel (CRUD Praktikum 10):

![Data artikel pada halaman CRUD](images/p12_data_artikel_crud.png)

**Keterangan:**

Endpoint mengembalikan JSON valid tanpa header atau footer HTML. Saat tabel kosong, `data` berupa array kosong (`[]`), dan saat berisi, artikel diurutkan dari yang terbaru. Isi JSON sama dengan data pada halaman Data Artikel.

---

### 3. Halaman Pemanggil dan JavaScript Fetch (GET)

**Tujuan:** Mengambil data dari endpoint dengan Fetch dan menampilkannya pada halaman tanpa memuat ulang halaman.

**Pembahasan:** Dibuat halaman `module/artikel/api-demo.php` yang berisi elemen `<div id="daftar-artikel">` sebagai tempat daftar artikel, serta `assets/js/artikel-api.js` yang berisi fungsi `loadArtikel()`. Fungsi ini memakai `async/await`: menampilkan teks "Memuat data..." (*loading state*), memanggil `fetch()` ke endpoint, memeriksa `response.ok` sebelum memproses respons, membaca JSON dengan `response.json()`, lalu membuat elemen `<article>`, `<h3>`, dan `<p>` dengan `createElement()`. Teks dimasukkan memakai `textContent` (bukan `innerHTML`) sehingga karakter HTML pada data tampil sebagai teks dan tidak dieksekusi. Jika data kosong ditampilkan "Belum ada artikel." (*empty state*), dan jika terjadi kegagalan, pesan "Gagal memuat data: ..." ditampilkan pada halaman (*error state*). Route `artikel/api-demo` didaftarkan pada *whitelist* `$routes` di `index.php`. Route ini sengaja **tidak** dimasukkan ke `$protectedRoutes` karena hanya menampilkan data publik dan agar penolakan `401` pada `POST` dapat diuji dari halaman ini saat logout.

**CODING (`module/artikel/api-demo.php`, tahap GET):**

```php
<h2>Daftar Artikel dari API</h2>

<div id="daftar-artikel" aria-live="polite">
    Data akan dimuat...
</div>

<script src="/lab11_php_oop/assets/js/artikel-api.js" defer></script>
```

**CODING (`assets/js/artikel-api.js`, fungsi `loadArtikel`):**

```javascript
async function loadArtikel() {
    const container = document.getElementById('daftar-artikel');
    container.textContent = 'Memuat data...';          // loading state

    try {
        const response = await fetch('/lab11_php_oop/api/artikel.php');

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const result = await response.json();

        if (!result.success) {
            throw new Error(result.message || 'Gagal mengambil data');
        }

        container.replaceChildren();

        if (result.data.length === 0) {                 // empty state
            container.textContent = 'Belum ada artikel.';
            return;
        }

        result.data.forEach((artikel) => {
            const item = document.createElement('article');
            const judul = document.createElement('h3');
            const isi = document.createElement('p');

            judul.textContent = artikel.judul;
            isi.textContent = artikel.isi;

            item.append(judul, isi);
            container.appendChild(item);
        });
    } catch (error) {                                   // error state
        container.textContent = 'Gagal memuat data: ' + error.message;
        console.error(error);
    }
}

document.addEventListener('DOMContentLoaded', loadArtikel);
```

**CODING (tambahan pada whitelist `$routes` di `index.php`):**

```php
    "artikel/index"    => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah"   => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"     => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"    => __DIR__ . "/module/artikel/hapus.php",
    "artikel/api-demo" => __DIR__ . "/module/artikel/api-demo.php",
```

**Hasil Browser:**

Halaman demo menampilkan daftar artikel yang diambil dari API:

![Halaman api-demo menampilkan artikel](images/p12_api_demo_data.png)

Tab Network pada DevTools mencatat request `fetch` ke `artikel.php` dengan status 200:

![Network GET status 200](images/p12_network_get_200.png)

**Keterangan:**

Halaman tampil di dalam template (header, sidebar, footer) dan data berasal dari request Fetch ke `api/artikel.php`, bukan dari query PHP pada halaman. Pada tab Network terlihat `artikel-api.js` sebagai *initiator* request `fetch` tersebut.

---

### 4. Menampilkan Loading, Empty, dan Error State

**Tujuan:** Memastikan halaman memberi umpan balik pada tiga kondisi: data sedang dimuat, data kosong, dan pengambilan data gagal.

**Pembahasan:** Karena server lokal merespons dalam hitungan milidetik, teks *loading* hampir tidak terlihat. Untuk keperluan screenshot, pada blok `GET` di `api/artikel.php` ditambahkan penundaan sementara `sleep(3);` yang **dihapus kembali** setelah pengujian. *Error state* diuji dengan mengatur throttling DevTools ke **Offline** lalu memanggil `loadArtikel()` dari Console. *Empty state* terbukti dari respons `"data":[]` pada langkah 2 yang ditangani oleh kondisi `result.data.length === 0`.

**Hasil Browser:**

Loading state, teks "Memuat data..." tampil dan request `artikel.php` masih berstatus *pending*:

![Loading state](images/p12_loading.png)

Error state saat koneksi diputus (Offline), muncul pesan "Gagal memuat data: Failed to fetch" dan error `ERR_INTERNET_DISCONNECTED` pada Console:

![Error state](images/p12_error.png)

**Keterangan:**

Ketiga kondisi ditangani oleh satu fungsi `loadArtikel()`. Error jaringan menyebabkan `fetch()` melempar `TypeError: Failed to fetch`, yang ditangkap oleh blok `catch` lalu ditampilkan pada halaman.

---

### 5. Endpoint POST dengan Autentikasi

**Tujuan:** Menambahkan kemampuan menyimpan artikel baru lewat `POST` dengan validasi di server, *prepared statement*, dan pembatasan hanya untuk pengguna yang sudah login.

**Pembahasan:** File `api/artikel.php` diperbarui sehingga menangani `GET` dan `POST`. Fungsi kecil `kirimJson()` dibuat agar setiap respons memiliki pola yang sama (status HTTP, isi JSON, lalu `exit`). Untuk `POST`: (1) session dimulai bila belum aktif; (2) endpoint memeriksa `$_SESSION["user"]` (data yang disimpan `login.php` pada Praktikum 11) dan membalas `401` berupa JSON bila belum login. Endpoint tidak memakai `Auth::requireLogin()` karena method tersebut ditujukan untuk halaman HTML dan mengarahkan pengguna (redirect) ke halaman login, sedangkan API perlu merespons dengan JSON; (3) body dibaca dari `php://input` dan didekode dengan `json_decode()`, bila bukan JSON valid dibalas `400`; (4) `judul` dan `isi` di-`trim()` lalu divalidasi tidak kosong (`400` jika kosong); (5) data disimpan lewat `insertArtikelApi()` yang memakai *prepared statement*; (6) respons sukses berstatus `201` beserta `id` artikel baru. Method selain `GET` dan `POST` dibalas `405`.

**CODING (`api/artikel.php`, versi akhir):**

```php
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
```

**Keterangan:**

Pemeriksaan login dilakukan di server, bukan di JavaScript. Validasi pada atribut `required` di form hanya membantu pengguna, sedangkan validasi yang mengikat adalah validasi di `api/artikel.php`.

---

### 6. Form Fetch untuk Mengirim Data Tanpa Reload

**Tujuan:** Mengirim artikel baru dari browser ke endpoint dengan Fetch tanpa memuat ulang halaman.

**Pembahasan:** Pada `module/artikel/api-demo.php` ditambahkan form dengan kolom judul dan isi serta elemen `<p id="pesan-api">` untuk pesan hasil. Pada `assets/js/artikel-api.js` ditambahkan *event listener* `submit`: `event.preventDefault()` mencegah pengiriman form biasa, data diambil dari kolom isian, dikirim dengan `fetch()` berupa `method: 'POST'`, header `Content-Type: application/json`, dan body `JSON.stringify(payload)`. Respons dibaca dengan `response.json()`; bila `response.ok` bernilai salah, pesan dari server dilemparkan sebagai error dan ditampilkan ke pengguna. Jika berhasil, pesan sukses ditampilkan, form dikosongkan dengan `form.reset()`, lalu `loadArtikel()` dipanggil agar daftar langsung diperbarui. Kode submit berada pada file yang sama dengan `loadArtikel()` sehingga fungsi tersebut dapat dipanggil.

**CODING (tambahan pada `module/artikel/api-demo.php`, di bawah daftar artikel):**

```php
<h3>Tambah Artikel (tanpa reload)</h3>

<form id="form-artikel">
    <label for="judul">Judul</label>
    <input type="text" id="judul" required>

    <label for="isi">Isi</label>
    <textarea id="isi" required></textarea>

    <button type="submit">Simpan Artikel</button>
</form>
<p id="pesan-api" aria-live="polite"></p>
```

**CODING (tambahan pada `assets/js/artikel-api.js`, sebelum baris `DOMContentLoaded`):**

```javascript
const form = document.getElementById('form-artikel');

form.addEventListener('submit', async (event) => {
    event.preventDefault();

    const payload = {
        judul: document.getElementById('judul').value.trim(),
        isi: document.getElementById('isi').value.trim()
    };

    const pesan = document.getElementById('pesan-api');
    pesan.textContent = 'Mengirim data...';

    try {
        const response = await fetch('/lab11_php_oop/api/artikel.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || `HTTP ${response.status}`);
        }

        pesan.textContent = result.message;
        form.reset();
        await loadArtikel();   // daftar langsung diperbarui
    } catch (error) {
        pesan.textContent = 'Gagal: ' + error.message;
    }
});
```

**Hasil Browser:**

Halaman demo dengan form tambah artikel:

![Form tambah artikel pada api-demo](images/p12_form_api_demo.png)

**Keterangan:**

Form dikirim lewat Fetch sehingga halaman tidak dimuat ulang. Hasil pengiriman dibuktikan pada langkah 7.

---

### 7. Pengujian API dan Dokumentasi Network

**Tujuan:** Menguji endpoint pada skenario berhasil dan gagal serta mendokumentasikan request dan response melalui tab Network DevTools.

#### 7.1 POST valid setelah login (status 201)

Setelah login, form diisi judul `Uji POST Fetch` dan isi `Artikel ini dikirim lewat Fetch tanpa reload`, lalu **Simpan Artikel** diklik. Halaman tidak dimuat ulang, pesan sukses muncul, dan artikel baru tampil di daftar.

![POST berhasil dan daftar diperbarui](images/p12_post_201_network.png)

Tab Network mencatat dua request berurutan: `POST` berstatus **201** (dari `artikel-api.js` pada baris pengiriman form) lalu `GET` berstatus **200** (pemanggilan ulang `loadArtikel()`).

Isi request (*Payload*):

![Payload request POST](images/p12_post_payload.png)

Isi response:

![Response POST](images/p12_post_response.png)

Respons `{"success":true,"message":"Artikel berhasil ditambahkan","id":4}` menunjukkan artikel tersimpan dengan `id` 4. Bukti data tersimpan pada tabel `artikel` melalui phpMyAdmin (baris `id_artikel` 4, `id_kategori` bernilai `NULL`, `status` `publish`):

![Data tersimpan di phpMyAdmin](images/p12_phpmyadmin_artikel.png)

#### 7.2 POST tanpa judul dan isi (status 400)

Atribut `required` pada form mencegah pengiriman kolom kosong dari browser, sehingga validasi server diuji dengan memanggil `fetch()` langsung dari Console dengan body `{"judul":"","isi":""}`.

```javascript
fetch('/lab11_php_oop/api/artikel.php', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({ judul: '', isi: '' })
}).then(async r => console.log(r.status, await r.json()));
```

Hasil pada Console: `400 {success: false, message: 'Judul dan isi wajib diisi'}`.

![Console POST 400](images/p12_post_400_console.png)

Tab Network menunjukkan `POST` berstatus **400 Bad Request** dengan `Content-Type: application/json; charset=utf-8`:

![Network POST 400](images/p12_post_400_network.png)

#### 7.3 Method tidak didukung (status 405)

```javascript
fetch('/lab11_php_oop/api/artikel.php', { method: 'DELETE' })
  .then(async r => console.log(r.status, await r.json()));
```

Hasil pada Console: `405 {success: false, message: 'Method tidak diizinkan'}`.

![Console DELETE 405](images/p12_method_405_console.png)

Tab Network menunjukkan `DELETE` berstatus **405 Method Not Allowed**:

![Network DELETE 405](images/p12_method_405_network.png)

#### 7.4 Data berisi karakter HTML

Artikel dikirim lewat form dengan judul `<b>Judul tebal</b>` dan isi `<img src=x onerror=alert('XSS')>`. Pada halaman demo, kedua teks tampil apa adanya sebagai teks, tanpa huruf tebal, tanpa gambar, dan tanpa munculnya kotak `alert`, karena JavaScript memakai `textContent`.

![Karakter HTML pada api-demo tampil sebagai teks](images/p12_html_api_demo.png)

Pada halaman Data Artikel (render PHP dengan `htmlspecialchars`), judul yang sama juga tampil sebagai teks:

![Karakter HTML pada halaman Data Artikel](images/p12_html_data_artikel.png)

#### 7.5 POST tanpa login (status 401)

Setelah **Logout**, halaman `artikel/api-demo` dibuka kembali (route ini publik), form diisi judul `Uji tanpa login` dan isi `Seharusnya ditolak`, lalu dikirim. Pesan yang tampil: "Gagal: Silakan login terlebih dahulu". Sidebar menampilkan menu Login dan Registrasi, menandakan pengguna sudah logout.

![POST tanpa login ditolak](images/p12_post_401.png)

Tab Network menunjukkan `POST` berstatus **401**, dan tab Response berisi JSON (bukan halaman HTML hasil redirect):

![Network POST 401](images/p12_post_401_network.png)

Artikel uji ini tidak tersimpan ke database.

#### 7.6 Pengujian error jaringan

Hasil pengujian error state (Offline) sudah ditampilkan pada langkah 4: pesan kegagalan tampil pada halaman dan error tercatat pada Console.

**Keterangan:**

Semua skenario pengujian menghasilkan status HTTP dan isi JSON sesuai rancangan. Respons selalu berupa JSON, termasuk saat ditolak (`401`, `400`, `405`).

---

### 8. Integrasi dengan CRUD dan Autentikasi Praktikum 10–11

**Tujuan:** Memastikan fitur Praktikum 10 dan 11 tetap berjalan setelah API ditambahkan.

**Pembahasan:** Penambahan Praktikum 12 hanya berupa file baru (`api/artikel.php`, `assets/js/artikel-api.js`, `module/artikel/api-demo.php`), dua method baru pada `Database.php`, dan satu baris route pada `index.php`. Class, module CRUD, template, routing, dan autentikasi lama tidak dihapus atau diubah. Setelah API selesai, dilakukan pengecekan ulang pada halaman CRUD dan autentikasi.

**Hasil Browser:**

Halaman terproteksi (`/artikel/tambah`) saat belum login tetap dialihkan ke halaman login (Network: `tambah` berstatus 302 lalu `login` 200), dan proses logout (`logout` berstatus 302) berjalan normal:

![Pengalihan ke login dan logout](images/p12_redirect_login.png)

Data Barang:

![CRUD barang](images/p12_crud_barang.png)

Data Kategori:

![CRUD kategori](images/p12_crud_kategori.png)

Data Artikel:

![CRUD artikel](images/p12_crud_artikel.png)

**Keterangan:**

Login, logout, pembatasan route, serta halaman Data Barang, Data Artikel, dan Data Kategori tetap berfungsi. Artikel yang ditambahkan lewat API juga tampil pada halaman Data Artikel (dengan kategori `-` karena `id_kategori` bernilai `NULL`).

---

## Ringkasan Skenario Pengujian

| No | Skenario | Hasil yang diharapkan | Hasil |
|---|---|---|---|
| 1 | GET endpoint artikel | Status 200 dan JSON daftar artikel | Sesuai |
| 2 | GET saat tabel kosong | Data berupa array kosong | Sesuai |
| 3 | POST tanpa judul/isi | Status 400 dan pesan validasi | Sesuai |
| 4 | POST tanpa login | Status 401 dan JSON, bukan redirect HTML | Sesuai |
| 5 | POST valid setelah login | Status 201 dan data tersimpan | Sesuai |
| 6 | Method tidak didukung | Status 405 | Sesuai |
| 7 | Database tidak tersedia | Status 500 dengan pesan umum | Belum diuji |
| 8 | Fetch gagal jaringan | Pesan error terlihat di halaman | Sesuai |
| 9 | Data berisi karakter HTML | Ditampilkan sebagai teks, bukan dieksekusi | Sesuai |

---

## Daftar Route dan Endpoint

Route halaman dikelola oleh `index.php` melalui `PATH_INFO` dan *whitelist* `$routes`, sedangkan endpoint API diakses langsung ke file `api/artikel.php` tanpa melewati router.

| Route/Endpoint | Alamat | File | Akses |
|---|---|---|---|
| `artikel/api-demo` | `/lab11_php_oop/artikel/api-demo` | `module/artikel/api-demo.php` | Publik (halaman demo) |
| Endpoint `GET` | `/lab11_php_oop/api/artikel.php` | `api/artikel.php` | Publik |
| Endpoint `POST` | `/lab11_php_oop/api/artikel.php` | `api/artikel.php` | Wajib login (session) |
| `artikel/index` | `/lab11_php_oop/artikel/index` | `module/artikel/index.php` | Publik |
| `artikel/tambah`, `artikel/ubah`, `artikel/hapus` | `/lab11_php_oop/artikel/...` | `module/artikel/...` | Wajib login |
| `barang/...` dan `kategori/...` | `/lab11_php_oop/barang/...`, `/kategori/...` | `module/barang/...`, `module/kategori/...` | Sesuai Praktikum 10 dan 11 |

---

## Langkah Pengujian

1. Jalankan Apache dan MySQL, pastikan database `latihan1` dan tabel `artikel` tersedia.
2. Buka `/api/artikel.php` di browser dan pastikan keluaran berupa JSON murni (`{"success":true,"data":[...]}`). Saat tabel kosong, `data` berupa `[]`.
3. Buka `/artikel/api-demo` dan pastikan daftar artikel tampil dari API.
4. Buka DevTools → Network, atur throttling, lalu muat ulang untuk melihat kondisi *loading*. Atur ke **Offline** lalu panggil `loadArtikel()` dari Console untuk melihat kondisi *error*.
5. Login, isi form pada halaman demo, kirim, lalu pastikan status 201, pesan sukses, daftar diperbarui tanpa reload, dan data muncul di phpMyAdmin.
6. Dari Console, kirim `POST` dengan `judul` dan `isi` kosong, lalu pastikan status 400.
7. Dari Console, kirim request dengan method `DELETE`, lalu pastikan status 405.
8. Kirim artikel dengan judul/isi berisi tag HTML dan pastikan tampil sebagai teks.
9. Logout, buka lagi `/artikel/api-demo`, kirim form, lalu pastikan status 401 dengan respons JSON.
10. Login kembali dan uji CRUD barang, artikel, dan kategori untuk memastikan fitur Praktikum 10 dan 11 tetap berjalan.

---

## Alur Fetch Hingga Data Ditampilkan

```text
Browser membuka /lab11_php_oop/artikel/api-demo
   v
index.php (session_start, whitelist route) -> template + module/artikel/api-demo.php
   v
Browser memuat assets/js/artikel-api.js (DOMContentLoaded -> loadArtikel())
   | tampilkan "Memuat data..."
   | fetch GET /lab11_php_oop/api/artikel.php
   v
api/artikel.php
   +----> header Content-Type: application/json
   +----> Database::getAllArtikelApi()   (SELECT id_artikel AS id, judul, isi)
   +----> json_encode({success:true, data:[...]})  status 200
   v
artikel-api.js
   +----> response.ok ?  tidak -> throw Error -> tampilkan "Gagal memuat data: ..."
   +----> response.json()
   +----> data kosong ?  ya -> tampilkan "Belum ada artikel."
   +----> createElement + textContent -> tampil di #daftar-artikel

Pengiriman data (form)
   | submit -> preventDefault -> fetch POST (body JSON.stringify)
   v
api/artikel.php: belum login -> 401 | input kosong -> 400 | valid -> insert -> 201
   v
artikel-api.js: tampilkan pesan, form.reset(), loadArtikel() ulang
```

---

## Jawaban Pertanyaan Pemahaman

**1. Apa perbedaan API dan REST API?**

API adalah antarmuka umum yang memungkinkan satu perangkat lunak berkomunikasi dengan perangkat lunak lain, dan dapat berbentuk apa saja (fungsi pustaka, layanan web, dan sebagainya). REST API adalah salah satu gaya perancangan API yang berbasis *resource* dan HTTP: setiap resource punya alamat (URL), dioperasikan dengan HTTP method standar (`GET`, `POST`, `PUT`/`PATCH`, `DELETE`), bersifat *stateless*, dan umumnya bertukar data dalam format JSON. Jadi semua REST API adalah API, tetapi tidak semua API menganut gaya REST.

**2. Apa fungsi endpoint?**

Endpoint adalah alamat resource yang menerima request dari client, misalnya `GET /lab11_php_oop/api/artikel.php`. Endpoint menjadi pintu masuk yang menentukan data apa yang diminta dan operasi apa yang dilakukan (bersama dengan HTTP method), lalu mengembalikan response berupa status HTTP dan isi data.

**3. Jelaskan perbedaan GET, POST, PUT/PATCH, dan DELETE.**

`GET` membaca data tanpa mengubahnya (contoh: mengambil daftar artikel). `POST` membuat data baru (contoh: menambahkan artikel). `PUT` mengganti seluruh resource, sedangkan `PATCH` memperbarui sebagian resource (contoh: hanya mengubah judul artikel). `DELETE` menghapus data. Pada praktikum ini `GET` dan `POST` yang diimplementasikan, sedangkan `PUT`/`PATCH`/`DELETE` merupakan pengayaan yang tidak dikerjakan; method di luar `GET` dan `POST` dijawab `405`.

**4. Mengapa API sering menggunakan JSON?**

JSON berupa teks ringan yang mudah dibaca manusia dan mudah diproses mesin, tidak bergantung pada bahasa pemrograman tertentu, dan dapat merepresentasikan data bersarang (objek dan array). Pada JavaScript, JSON dapat diubah langsung menjadi objek dengan `response.json()`, dan pada PHP tersedia `json_encode()` serta `json_decode()`. Ukurannya juga lebih ringkas dibandingkan XML.

**5. Apa perbedaan request body JSON dengan form-urlencoded?**

Form-urlencoded mengirim pasangan `kunci=nilai` yang digabung dengan `&` (misalnya `judul=Halo&isi=Dunia`) dengan header `Content-Type: application/x-www-form-urlencoded`, dan PHP membacanya otomatis lewat `$_POST`. Request body JSON mengirim teks JSON (misalnya `{"judul":"Halo","isi":"Dunia"}`) dengan header `Content-Type: application/json`, mendukung struktur bersarang, dan PHP membacanya dari `php://input` lalu didekode dengan `json_decode()` (isi `$_POST` kosong untuk body JSON). Pada praktikum ini form dikirim sebagai JSON sehingga endpoint memakai `php://input`.

**6. Mengapa `response.ok` perlu diperiksa sebelum memproses Fetch?**

`fetch()` hanya menolak (*reject*) promise saat terjadi kegagalan jaringan, bukan saat server membalas status error seperti 400, 401, 404, atau 500. Tanpa memeriksa `response.ok`, respons error akan diproses seolah-olah berhasil sehingga halaman dapat menampilkan data yang salah atau terjadi error saat mengolah isinya. Dengan `if (!response.ok) throw new Error(...)`, kegagalan ditangkap oleh `catch` dan ditampilkan sebagai pesan error.

**7. Apa fungsi `JSON.stringify()` dan `response.json()`?**

`JSON.stringify()` mengubah objek JavaScript menjadi teks JSON yang dapat dikirim sebagai body request (contoh: `JSON.stringify({judul, isi})`). `response.json()` membaca body response dan mengurainya (*parse*) dari teks JSON menjadi objek JavaScript yang dapat dipakai, dan mengembalikan promise sehingga dipakai dengan `await`. Keduanya berlawanan arah: objek menjadi teks saat mengirim, dan teks menjadi objek saat menerima.

**8. Mengapa POST harus divalidasi di server?**

Validasi di JavaScript atau atribut `required` hanya membantu kenyamanan pengguna dan dapat dilewati, misalnya dengan memanggil `fetch()` langsung dari Console atau memakai Postman. Pada pengujian praktikum ini, form menolak kolom kosong, tetapi request kosong yang dikirim dari Console tetap sampai ke server dan ditolak dengan status 400 karena adanya validasi server. Server adalah satu-satunya pihak yang dapat dipercaya untuk memastikan data yang masuk ke database sah.

**9. Mengapa API berbasis session cookie perlu mempertimbangkan CSRF?**

Browser otomatis menyertakan cookie session pada setiap request ke domain yang sama, termasuk request yang dipicu dari situs lain. Jika pengguna sedang login lalu membuka situs jahat, situs tersebut dapat memicu request `POST` ke endpoint dan server akan menganggapnya sebagai permintaan sah dari pengguna. Itulah serangan CSRF (*Cross-Site Request Forgery*). Pencegahannya antara lain token CSRF pada setiap request yang mengubah data, atribut cookie `SameSite`, dan pemeriksaan header `Origin`. Perlindungan ini belum diimplementasikan pada praktikum ini (lihat Kesimpulan).

**10. Apa perbedaan status 401, 403, 404, dan 500?**

`401 Unauthorized` berarti pengguna belum terautentikasi (belum login), seperti pada `POST` tanpa login pada API ini. `403 Forbidden` berarti pengguna sudah dikenali tetapi tidak berhak mengakses resource tersebut (misalnya role `user` membuka route admin pada Praktikum 11). `404 Not Found` berarti resource atau alamat tidak ditemukan. `500 Internal Server Error` berarti terjadi kesalahan di sisi server, misalnya database tidak tersedia atau terjadi exception yang tidak tertangani.

---

## Kendala dan Cara Mengatasinya

| No | Kendala | Penyebab | Cara mengatasi |
|---|---|---|---|
| 1 | Query contoh pada modul (`SELECT id, judul, isi FROM artikel`) tidak cocok dengan tabel. | Tabel `artikel` pada project memakai kolom `id_artikel` (bukan `id`) dan memiliki kolom tambahan `id_kategori`, `status`, `tag`, dan `dibuat`. | Dibuat method khusus `getAllArtikelApi()` dengan alias `id_artikel AS id`, dan `insertArtikelApi()` yang mengisi kolom `status` dan `tag` dengan nilai bawaan serta `id_kategori` bernilai `NULL`. |
| 2 | Endpoint tidak dapat memakai `$db->conn->query(...)` seperti contoh modul. | Properti `$conn` pada class `Database` bersifat `protected`. | Ditambahkan method publik pada `Database.php` sehingga enkapsulasi class tetap terjaga, sesuai anjuran modul. |
| 3 | Alamat pada modul memakai `/Lab10Web/...`, sedangkan project berada di folder `lab11_php_oop`. | Folder project berbeda dengan contoh pada modul. | Seluruh alamat pada `fetch()`, tag `<script>`, dan pengujian diganti menjadi `/lab11_php_oop/...`. |
| 4 | Endpoint API tidak boleh mengalihkan ke halaman login seperti halaman biasa. | `Auth::requireLogin()` dirancang untuk halaman HTML dan melakukan redirect, sedangkan modul mengharuskan `401` berupa JSON. | Endpoint memeriksa `$_SESSION["user"]` langsung dan membalas `401` dengan JSON. Halaman `artikel/api-demo` dibuat publik agar penolakan `401` dapat diuji saat logout. |
| 5 | Teks "Memuat data..." tidak terlihat pada screenshot loading. | Server lokal merespons dalam hitungan milidetik, dan throttling Slow 4G saja belum cukup. | Ditambahkan `sleep(3);` sementara pada blok `GET` untuk screenshot, lalu baris tersebut dihapus kembali. |
| 6 | Mengaktifkan Offline lalu me-refresh halaman membuat halaman tidak bisa dimuat sama sekali. | Refresh juga membutuhkan koneksi untuk memuat halaman itu sendiri. | Halaman dimuat normal terlebih dahulu, throttling diatur ke Offline, lalu `loadArtikel()` dipanggil dari Console sehingga hanya request Fetch yang gagal. |
| 7 | Skenario `POST` dengan judul/isi kosong tidak dapat diuji lewat form. | Atribut `required` pada form menahan pengiriman kolom kosong di browser. | Request dikirim langsung lewat `fetch()` di Console dengan body kosong sehingga validasi server dapat dibuktikan (status 400). |

## Kesimpulan

Berdasarkan Praktikum 12, dapat disimpulkan bahwa REST API sederhana dapat ditambahkan pada base project Praktikum 10 dan 11 tanpa mengubah struktur modularnya: cukup menambahkan folder `api/` dengan endpoint `artikel.php`, JavaScript Fetch pada `assets/js/`, satu halaman pemanggil (`artikel/api-demo`), satu route pada `index.php`, serta dua method pada class `Database`. Endpoint mengirim JSON murni dengan status HTTP yang sesuai (200, 201, 400, 401, 405, 500), memakai *prepared statement*, memvalidasi input di server, menyembunyikan detail kesalahan dari client, dan membatasi `POST` hanya untuk pengguna yang sudah login melalui session Praktikum 11. Di sisi browser, Fetch dapat mengambil dan mengirim data tanpa memuat ulang halaman, dengan penanganan kondisi *loading*, *empty*, dan *error*, serta pemeriksaan `response.ok` sebelum respons diproses. Data ditampilkan dengan `textContent` sehingga karakter HTML tidak dieksekusi.

Seluruh skenario yang diuji berjalan sesuai harapan, dan CRUD serta autentikasi Praktikum 10 dan 11 tetap berfungsi. Beberapa hal masih dapat dikembangkan: pengayaan `PUT`/`PATCH` dan `DELETE` belum diimplementasikan; endpoint tulis berbasis cookie session belum dilindungi token CSRF; belum ada otorisasi berdasarkan role pada `POST`; skenario database tidak tersedia (status 500) belum diuji; dan artikel dari API masih disimpan tanpa kategori (`id_kategori` bernilai `NULL`) sehingga dapat dikembangkan agar kategori dapat dipilih pada form.

## Dokumentasi

Screenshot hasil browser diletakkan setelah penjelasan masing-masing langkah di folder `images/`. Pastikan nama file gambar sama dengan yang tertulis di README ini, semua gambar sudah ada di repository, data pribadi pada screenshot (misalnya email) sudah dikaburkan atau memakai data contoh, dan repository berstatus **Public** sebelum link dikumpulkan.
