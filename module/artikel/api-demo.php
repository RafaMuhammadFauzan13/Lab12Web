<h2>Daftar Artikel dari API</h2>

<div id="daftar-artikel" aria-live="polite">
    Data akan dimuat...
</div>

<h3>Tambah Artikel (tanpa reload)</h3>

<form id="form-artikel">
    <label for="judul">Judul</label>
    <input type="text" id="judul" required>

    <label for="isi">Isi</label>
    <textarea id="isi" required></textarea>

    <button type="submit">Simpan Artikel</button>
</form>
<p id="pesan-api" aria-live="polite"></p>

<script src="/lab11_php_oop/assets/js/artikel-api.js" defer></script>