<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sistem Manajemen Blog (CMS)</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: Arial, sans-serif;
      background: #f3f4f6;
      color: #1f2937;
    }

    .header {
      background: #1e3a5f;
      color: #fff;
      padding: 24px 26px;
    }
    .header h1 {
      font-size: 26px;
      margin-bottom: 6px;
    }
    .header p {
      font-size: 14px;
      opacity: 0.95;
    }

    .wrapper {
      display: flex;
      min-height: calc(100vh - 100px);
    }

    .sidebar {
      width: 280px;
      background: #ececec;
      border-right: 1px solid #d1d5db;
      padding: 24px 16px;
      flex-shrink: 0;
    }
    .sidebar h3 {
      font-size: 16px;
      margin-bottom: 20px;
      color: #4b5563;
      font-weight: bold;
    }
    .menu-btn {
      display: block;
      width: 100%;
      text-align: left;
      padding: 16px 16px;
      border: none;
      border-radius: 10px;
      background: transparent;
      font-size: 16px;
      cursor: pointer;
      margin-bottom: 12px;
      transition: 0.2s;
      color: #111827;
    }
    .menu-btn:hover {
      background: #dbe7d8;
    }
    .menu-btn.active {
      background: #dcead9;
      color: #2f6d32;
      font-weight: bold;
    }

    .content {
      flex: 1;
      padding: 28px;
      overflow-x: auto;
    }

    .card {
      background: #fff;
      border-radius: 18px;
      padding: 28px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.06);
      min-height: 420px;
    }

    .section-header {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      gap: 16px;
      margin-bottom: 24px;
      flex-wrap: wrap;
    }

    .section-title h2 {
      color: #1e3a5f;
      font-size: 24px;
      margin-bottom: 8px;
    }
    .section-title p {
      color: #6b7280;
      font-size: 14px;
    }

    .btn {
      border: none;
      cursor: pointer;
      padding: 12px 20px;
      border-radius: 10px;
      font-weight: bold;
      font-size: 14px;
      transition: 0.2s;
    }
    .btn-green { background: #4caf50; color: #fff; }
    .btn-green:hover { background: #449d48; }

    .btn-blue { background: #1e73be; color: #fff; }
    .btn-blue:hover { background: #175e9d; }

    .btn-red { background: #c0392b; color: #fff; }
    .btn-red:hover { background: #a93226; }

    .btn-gray { background: #9e9e9e; color: #fff; }
    .btn-gray:hover { background: #8a8a8a; }

    table {
      width: 100%;
      border-collapse: collapse;
      min-width: 760px;
    }

    thead {
      background: #e5e7eb;
    }

    th, td {
      padding: 14px 16px;
      border-bottom: 1px solid #e5e7eb;
      text-align: left;
      vertical-align: middle;
    }

    th {
      font-size: 15px;
      color: #1f2937;
      font-weight: bold;
    }

    td {
      font-size: 15px;
      color: #374151;
    }

    .text-center { text-align: center; }
    .text-muted { color: #6b7280; }

    .foto-thumb {
      width: 64px;
      height: 64px;
      border-radius: 8px;
      object-fit: cover;
      background: #f3f4f6;
      border: 1px solid #e5e7eb;
    }

    .gambar-thumb {
      width: 90px;
      height: 60px;
      border-radius: 8px;
      object-fit: cover;
      background: #f3f4f6;
      border: 1px solid #e5e7eb;
    }

    .aksi-wrap {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
    }

    .btn-sm {
      padding: 8px 14px;
      font-size: 13px;
      border-radius: 8px;
    }

    .password-badge {
      display: inline-block;
      background: #f3f4f6;
      border-radius: 8px;
      padding: 8px 14px;
      font-weight: bold;
      letter-spacing: 1px;
    }

    .modal {
      display: none;
      position: fixed;
      inset: 0;
      z-index: 9999;
      background: rgba(0,0,0,0.45);
      justify-content: center;
      align-items: center;
      padding: 18px;
    }

    .modal.show {
      display: flex;
    }

    .modal-box {
      background: #fff;
      width: 100%;
      max-width: 650px;
      max-height: 92vh;
      overflow-y: auto;
      border-radius: 22px;
      padding: 28px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.2);
      position: relative;
    }

    .modal-box h3 {
      color: #1e3a5f;
      font-size: 22px;
      margin-bottom: 22px;
    }

    .form-group {
      margin-bottom: 18px;
    }

    .form-group label {
      display: block;
      margin-bottom: 8px;
      font-weight: bold;
      color: #374151;
      font-size: 15px;
    }

    .form-control {
      width: 100%;
      padding: 13px 14px;
      border: 1px solid #d1d5db;
      border-radius: 12px;
      font-size: 15px;
      outline: none;
    }

    .form-control:focus {
      border-color: #1e73be;
      box-shadow: 0 0 0 2px rgba(30,115,190,0.1);
    }

    textarea.form-control {
      min-height: 130px;
      resize: vertical;
    }

    .preview-img {
      width: 90px;
      height: 90px;
      object-fit: cover;
      border-radius: 10px;
      border: 1px solid #d1d5db;
      background: #f3f4f6;
      display: block;
      margin-bottom: 10px;
    }

    .modal-actions {
      display: flex;
      justify-content: flex-end;
      gap: 10px;
      margin-top: 10px;
      flex-wrap: wrap;
    }

    .alert-box {
      display: none;
      margin-top: 10px;
      margin-bottom: 12px;
      padding: 12px 14px;
      border-radius: 10px;
      font-size: 14px;
      line-height: 1.5;
      white-space: pre-wrap;
      word-break: break-word;
    }

    .alert-error {
      background: #fde2e2;
      color: #c62828;
    }

    .alert-success {
      background: #e6f6e8;
      color: #256029;
    }

    .loading-row {
      text-align: center;
      color: #6b7280;
      font-style: italic;
      padding: 20px;
    }

    @media (max-width: 900px) {
      .wrapper { flex-direction: column; }
      .sidebar { width: 100%; }
      .content { padding: 18px; }
      .card { padding: 18px; }
      .modal-box { padding: 20px; }
    }
  </style>
</head>
<body>

  <div class="header">
    <h1>Sistem Manajemen Blog (CMS)</h1>
    <p>UTS Pemrograman Web - PHP, MySQL, JavaScript (Fetch API)</p>
  </div>

  <div class="wrapper">
    <aside class="sidebar">
      <h3>MENU UTAMA</h3>
      <button class="menu-btn active" id="btnMenuPenulis" type="button">Kelola Penulis</button>
      <button class="menu-btn" id="btnMenuArtikel" type="button">Kelola Artikel</button>
      <button class="menu-btn" id="btnMenuKategori" type="button">Kelola Kategori Artikel</button>
    </aside>

    <main class="content">
      <div class="card" id="contentArea"></div>
    </main>
  </div>

  <!-- MODAL PENULIS -->
  <div class="modal" id="modalPenulis">
    <div class="modal-box">
      <h3 id="modalPenulisTitle">Tambah Penulis</h3>

      <div class="alert-box alert-error" id="alertPenulis"></div>

      <form id="formPenulis" enctype="multipart/form-data">
        <input type="hidden" name="id_penulis" id="penulis_id_penulis">

        <div class="form-group">
          <label for="penulis_nama_penulis">Nama Penulis</label>
          <input type="text" class="form-control" id="penulis_nama_penulis" name="nama_penulis" required>
        </div>

        <div class="form-group">
          <label for="penulis_username">Username</label>
          <input type="text" class="form-control" id="penulis_username" name="username" required>
        </div>

        <div class="form-group">
          <label for="penulis_password">Password</label>
          <input type="text" class="form-control" id="penulis_password" name="password" required>
        </div>

        <div class="form-group" id="wrapPreviewPenulis" style="display:none;">
          <label>Foto Saat Ini</label>
          <img src="" alt="Foto Penulis" id="previewFotoPenulis" class="preview-img">
        </div>

        <div class="form-group">
          <label for="penulis_foto">Foto Penulis (opsional)</label>
          <input type="file" class="form-control" id="penulis_foto" name="foto_penulis" accept=".jpg,.jpeg,.png,.webp">
        </div>

        <div class="modal-actions">
          <button type="button" class="btn btn-gray" id="btnBatalPenulis">Batal</button>
          <button type="submit" class="btn btn-green" id="btnSubmitPenulis">Simpan</button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL KATEGORI -->
  <div class="modal" id="modalKategori">
    <div class="modal-box">
      <h3 id="modalKategoriTitle">Tambah Kategori</h3>

      <div class="alert-box alert-error" id="alertKategori"></div>

      <form id="formKategori">
        <input type="hidden" name="id_kategori" id="kategori_id_kategori">

        <div class="form-group">
          <label for="kategori_nama_kategori">Nama Kategori</label>
          <input type="text" class="form-control" id="kategori_nama_kategori" name="nama_kategori" required>
        </div>

        <div class="form-group">
          <label for="kategori_keterangan">Keterangan</label>
          <textarea class="form-control" id="kategori_keterangan" name="keterangan" required></textarea>
        </div>

        <div class="modal-actions">
          <button type="button" class="btn btn-gray" id="btnBatalKategori">Batal</button>
          <button type="submit" class="btn btn-green" id="btnSubmitKategori">Simpan</button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL ARTIKEL -->
  <div class="modal" id="modalArtikel">
    <div class="modal-box">
      <h3 id="modalArtikelTitle">Tambah Artikel</h3>

      <div class="alert-box alert-error" id="alertArtikel"></div>

      <form id="formArtikel" enctype="multipart/form-data">
        <input type="hidden" name="id_artikel" id="artikel_id_artikel">

        <div class="form-group">
          <label for="artikel_judul">Judul Artikel</label>
          <input type="text" class="form-control" id="artikel_judul" name="judul" required>
        </div>

        <div class="form-group">
          <label for="artikel_id_penulis">Penulis</label>
          <select class="form-control" id="artikel_id_penulis" name="id_penulis" required></select>
        </div>

        <div class="form-group">
          <label for="artikel_id_kategori">Kategori</label>
          <select class="form-control" id="artikel_id_kategori" name="id_kategori" required></select>
        </div>

        <div class="form-group">
          <label for="artikel_isi">Isi Artikel</label>
          <textarea class="form-control" id="artikel_isi" name="isi_artikel" required></textarea>
        </div>

        <div class="form-group" id="wrapPreviewArtikel" style="display:none;">
          <label>Gambar Saat Ini</label>
          <img src="" alt="Gambar Artikel" id="previewGambarArtikel" class="preview-img">
        </div>

        <div class="form-group">
          <label for="artikel_gambar">Gambar Artikel (opsional saat edit)</label>
          <input type="file" class="form-control" id="artikel_gambar" name="gambar" accept=".jpg,.jpeg,.png,.webp">
        </div>

        <div class="modal-actions">
          <button type="button" class="btn btn-gray" id="btnBatalArtikel">Batal</button>
          <button type="submit" class="btn btn-green" id="btnSubmitArtikel">Simpan</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    const contentArea = document.getElementById('contentArea');

    const btnMenuPenulis = document.getElementById('btnMenuPenulis');
    const btnMenuArtikel = document.getElementById('btnMenuArtikel');
    const btnMenuKategori = document.getElementById('btnMenuKategori');

    const modalPenulis = document.getElementById('modalPenulis');
    const modalKategori = document.getElementById('modalKategori');
    const modalArtikel = document.getElementById('modalArtikel');

    const formPenulis = document.getElementById('formPenulis');
    const formKategori = document.getElementById('formKategori');
    const formArtikel = document.getElementById('formArtikel');

    const alertPenulis = document.getElementById('alertPenulis');
    const alertKategori = document.getElementById('alertKategori');
    const alertArtikel = document.getElementById('alertArtikel');

    let currentSection = 'penulis';
    let modePenulis = 'tambah';
    let modeKategori = 'tambah';
    let modeArtikel = 'tambah';

    function setActiveMenu(activeBtn) {
      [btnMenuPenulis, btnMenuArtikel, btnMenuKategori].forEach(btn => btn.classList.remove('active'));
      activeBtn.classList.add('active');
    }

    function showModal(modal) {
      modal.classList.add('show');
      document.body.style.overflow = 'hidden';
    }

    function closeModal(modal) {
      modal.classList.remove('show');
      if (![modalPenulis, modalKategori, modalArtikel].some(m => m.classList.contains('show'))) {
        document.body.style.overflow = '';
      }
    }

    function closeAllModals() {
      [modalPenulis, modalKategori, modalArtikel].forEach(m => m.classList.remove('show'));
      document.body.style.overflow = '';
    }

    function showAlert(el, msg, type = 'error') {
      el.className = 'alert-box ' + (type === 'success' ? 'alert-success' : 'alert-error');
      el.style.display = 'block';
      el.textContent = msg;
    }

    function hideAlert(el) {
      el.style.display = 'none';
      el.textContent = '';
    }

    function safeJsonParse(text) {
      try {
        return JSON.parse(text);
      } catch (e) {
        console.error('JSON parse error:', text);
        return null;
      }
    }

    function escapeHtml(text) {
      if (text === null || text === undefined) return '';
      return String(text)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
    }

    function fotoPenulisPath(namaFile) {
      if (!namaFile || String(namaFile).trim() === '') {
        return 'uploads_penulis/default.png';
      }

      namaFile = String(namaFile).trim();

      if (namaFile.startsWith('uploads_penulis/')) {
        return namaFile;
      }

      return 'uploads_penulis/' + namaFile;
    }

    function gambarArtikelPath(namaFile) {
      if (!namaFile || String(namaFile).trim() === '') {
        return 'uploads_artikel/default.png';
      }

      namaFile = String(namaFile).trim();

      if (namaFile.startsWith('uploads_artikel/')) {
        return namaFile;
      }

      return 'uploads_artikel/' + namaFile;
    }

    async function fetchText(url, options = {}) {
      const res = await fetch(url, options);
      return await res.text();
    }

    // =========================
    // SECTION PENULIS
    // =========================
    async function loadPenulis() {
      currentSection = 'penulis';
      setActiveMenu(btnMenuPenulis);

      contentArea.innerHTML = `
        <div class="section-header">
          <div class="section-title">
            <h2>Data Penulis</h2>
            <p>Kelola data penulis blog secara asynchronous.</p>
          </div>
          <button class="btn btn-green" id="btnTambahPenulis" type="button">+ Tambah Penulis</button>
        </div>

        <div style="overflow-x:auto;">
          <table>
            <thead>
              <tr>
                <th>FOTO</th>
                <th>NAMA</th>
                <th>USERNAME</th>
                <th>PASSWORD</th>
                <th>AKSI</th>
              </tr>
            </thead>
            <tbody id="tbodyPenulis">
              <tr>
                <td colspan="5" class="loading-row">Memuat data penulis...</td>
              </tr>
            </tbody>
          </table>
        </div>
      `;

      const btnTambahPenulis = document.getElementById('btnTambahPenulis');
      if (btnTambahPenulis) {
        btnTambahPenulis.addEventListener('click', openTambahPenulisModal);
      }

      const tbody = document.getElementById('tbodyPenulis');

      try {
        const text = await fetchText('ambil_penulis.php');
        const data = safeJsonParse(text);

        if (!Array.isArray(data)) {
          tbody.innerHTML = `<tr><td colspan="5" class="loading-row" style="color:#c62828;">Gagal memuat data penulis (format JSON tidak valid).</td></tr>`;
          return;
        }

        if (data.length === 0) {
          tbody.innerHTML = `<tr><td colspan="5" class="loading-row">Belum ada data penulis.</td></tr>`;
          return;
        }

        tbody.innerHTML = data.map(item => {
          const id = item.id_penulis ?? '';
          const nama = item.nama_penulis ?? '-';
          const username = item.username ?? '-';
          const foto = item.foto ?? 'default.png';

          return `
            <tr>
              <td><img src="${escapeHtml(fotoPenulisPath(foto))}" class="foto-thumb" alt="foto"></td>
              <td>${escapeHtml(nama)}</td>
              <td>${escapeHtml(username)}</td>
              <td><span class="password-badge">••••••••</span></td>
              <td>
                <div class="aksi-wrap">
                  <button class="btn btn-blue btn-sm btn-edit-penulis" data-id="${id}" type="button">Edit</button>
                  <button class="btn btn-red btn-sm btn-hapus-penulis" data-id="${id}" type="button">Hapus</button>
                </div>
              </td>
            </tr>
          `;
        }).join('');

        document.querySelectorAll('.btn-edit-penulis').forEach(btn => {
          btn.addEventListener('click', () => openEditPenulisModal(btn.dataset.id));
        });

        document.querySelectorAll('.btn-hapus-penulis').forEach(btn => {
          btn.addEventListener('click', () => hapusPenulis(btn.dataset.id));
        });

      } catch (err) {
        console.error(err);
        tbody.innerHTML = `<tr><td colspan="5" class="loading-row" style="color:#c62828;">Terjadi kesalahan saat memuat data penulis.</td></tr>`;
      }
    }

    function openTambahPenulisModal() {
      modePenulis = 'tambah';
      document.getElementById('modalPenulisTitle').textContent = 'Tambah Penulis';
      document.getElementById('btnSubmitPenulis').textContent = 'Simpan';
      formPenulis.reset();
      hideAlert(alertPenulis);

      document.getElementById('penulis_id_penulis').value = '';
      document.getElementById('penulis_password').required = true;

      document.getElementById('wrapPreviewPenulis').style.display = 'none';
      document.getElementById('previewFotoPenulis').src = '';

      showModal(modalPenulis);
    }

    async function openEditPenulisModal(id) {
      modePenulis = 'edit';
      document.getElementById('modalPenulisTitle').textContent = 'Edit Penulis';
      document.getElementById('btnSubmitPenulis').textContent = 'Update';
      formPenulis.reset();
      hideAlert(alertPenulis);

      try {
        const text = await fetchText('ambil_satu_penulis.php?id=' + encodeURIComponent(id));
        const res = safeJsonParse(text);

        if (!res) {
          showAlert(alertPenulis, 'Response server tidak valid: ' + text);
          showModal(modalPenulis);
          return;
        }

        if (res.status !== 'success' || !res.data) {
          showAlert(alertPenulis, res.message || 'Gagal mengambil data penulis.');
          showModal(modalPenulis);
          return;
        }

        const d = res.data;

        document.getElementById('penulis_id_penulis').value = d.id_penulis ?? '';
        document.getElementById('penulis_nama_penulis').value = d.nama_penulis ?? '';
        document.getElementById('penulis_username').value = d.username ?? '';
        document.getElementById('penulis_password').value = '';
        document.getElementById('penulis_password').required = false;

        const foto = d.foto ?? 'default.png';
        document.getElementById('wrapPreviewPenulis').style.display = 'block';
        document.getElementById('previewFotoPenulis').src = fotoPenulisPath(foto);

        showModal(modalPenulis);

      } catch (err) {
        console.error(err);
        showAlert(alertPenulis, 'Terjadi kesalahan saat mengambil data penulis.');
        showModal(modalPenulis);
      }
    }

    formPenulis.addEventListener('submit', async function(e) {
      e.preventDefault();
      hideAlert(alertPenulis);

      const formData = new FormData(formPenulis);
      const url = modePenulis === 'tambah' ? 'simpan_penulis.php' : 'update_penulis.php';

      try {
        const text = await fetchText(url, {
          method: 'POST',
          body: formData
        });

        const res = safeJsonParse(text);

        if (!res) {
          showAlert(alertPenulis, 'Response server tidak valid: ' + text);
          return;
        }

        if (res.status === 'success') {
          closeModal(modalPenulis);
          await loadPenulis();
        } else {
          showAlert(alertPenulis, res.message || 'Terjadi kesalahan saat menyimpan data.');
        }

      } catch (err) {
        console.error(err);
        showAlert(alertPenulis, 'Terjadi kesalahan jaringan/server.');
      }
    });

    async function hapusPenulis(id) {
      if (!confirm('Yakin ingin menghapus data penulis ini?')) return;

      const formData = new FormData();
      formData.append('id_penulis', id);

      try {
        const text = await fetchText('hapus_penulis.php', {
          method: 'POST',
          body: formData
        });

        const res = safeJsonParse(text);

        if (!res) {
          alert('Response server tidak valid: ' + text);
          return;
        }

        if (res.status === 'success') {
          await loadPenulis();
        } else {
          alert(res.message || 'Gagal menghapus data penulis.');
        }

      } catch (err) {
        console.error(err);
        alert('Terjadi kesalahan saat menghapus data penulis.');
      }
    }

    // =========================
    // SECTION KATEGORI
    // =========================
    async function loadKategori() {
      currentSection = 'kategori';
      setActiveMenu(btnMenuKategori);

      contentArea.innerHTML = `
        <div class="section-header">
          <div class="section-title">
            <h2>Data Kategori Artikel</h2>
            <p>Kelola kategori artikel secara asynchronous.</p>
          </div>
          <button class="btn btn-green" id="btnTambahKategori" type="button">+ Tambah Kategori</button>
        </div>

        <div style="overflow-x:auto;">
          <table>
            <thead>
              <tr>
                <th>ID</th>
                <th>NAMA KATEGORI</th>
                <th>KETERANGAN</th>
                <th>AKSI</th>
              </tr>
            </thead>
            <tbody id="tbodyKategori">
              <tr>
                <td colspan="4" class="loading-row">Memuat data kategori...</td>
              </tr>
            </tbody>
          </table>
        </div>
      `;

      const btnTambahKategori = document.getElementById('btnTambahKategori');
      if (btnTambahKategori) {
        btnTambahKategori.addEventListener('click', openTambahKategoriModal);
      }

      const tbody = document.getElementById('tbodyKategori');

      try {
        const text = await fetchText('ambil_kategori.php');
        const data = safeJsonParse(text);

        if (!Array.isArray(data)) {
          tbody.innerHTML = `<tr><td colspan="4" class="loading-row" style="color:#c62828;">Gagal memuat data kategori (format JSON tidak valid).</td></tr>`;
          return;
        }

        if (data.length === 0) {
          tbody.innerHTML = `<tr><td colspan="4" class="loading-row">Belum ada data kategori.</td></tr>`;
          return;
        }

        tbody.innerHTML = data.map(item => {
          const id = item.id_kategori ?? '';
          const nama = item.nama_kategori ?? '-';
          const ket = (item.keterangan && String(item.keterangan).trim() !== '') ? item.keterangan : '-';

          return `
            <tr>
              <td>${escapeHtml(id)}</td>
              <td>${escapeHtml(nama)}</td>
              <td>${escapeHtml(ket)}</td>
              <td>
                <div class="aksi-wrap">
                  <button class="btn btn-blue btn-sm btn-edit-kategori" data-id="${id}" type="button">Edit</button>
                  <button class="btn btn-red btn-sm btn-hapus-kategori" data-id="${id}" type="button">Hapus</button>
                </div>
              </td>
            </tr>
          `;
        }).join('');

        document.querySelectorAll('.btn-edit-kategori').forEach(btn => {
          btn.addEventListener('click', () => openEditKategoriModal(btn.dataset.id));
        });

        document.querySelectorAll('.btn-hapus-kategori').forEach(btn => {
          btn.addEventListener('click', () => hapusKategori(btn.dataset.id));
        });

      } catch (err) {
        console.error(err);
        tbody.innerHTML = `<tr><td colspan="4" class="loading-row" style="color:#c62828;">Terjadi kesalahan saat memuat data kategori.</td></tr>`;
      }
    }

    function openTambahKategoriModal() {
      modeKategori = 'tambah';
      document.getElementById('modalKategoriTitle').textContent = 'Tambah Kategori';
      document.getElementById('btnSubmitKategori').textContent = 'Simpan';
      formKategori.reset();
      hideAlert(alertKategori);
      document.getElementById('kategori_id_kategori').value = '';
      showModal(modalKategori);
    }

    async function openEditKategoriModal(id) {
      modeKategori = 'edit';
      document.getElementById('modalKategoriTitle').textContent = 'Edit Kategori';
      document.getElementById('btnSubmitKategori').textContent = 'Update';
      formKategori.reset();
      hideAlert(alertKategori);

      try {
        const text = await fetchText('ambil_satu_kategori.php?id=' + encodeURIComponent(id));
        const res = safeJsonParse(text);

        if (!res) {
          showAlert(alertKategori, 'Response server tidak valid: ' + text);
          showModal(modalKategori);
          return;
        }

        if (res.status !== 'success' || !res.data) {
          showAlert(alertKategori, res.message || 'Gagal mengambil data kategori.');
          showModal(modalKategori);
          return;
        }

        const d = res.data;

        document.getElementById('kategori_id_kategori').value = d.id_kategori ?? '';
        document.getElementById('kategori_nama_kategori').value = d.nama_kategori ?? '';
        document.getElementById('kategori_keterangan').value = d.keterangan ?? '';

        showModal(modalKategori);

      } catch (err) {
        console.error(err);
        showAlert(alertKategori, 'Terjadi kesalahan saat mengambil data kategori.');
        showModal(modalKategori);
      }
    }

    formKategori.addEventListener('submit', async function(e) {
      e.preventDefault();
      hideAlert(alertKategori);

      const formData = new FormData(formKategori);
      const url = (modeKategori === 'edit') ? 'update_kategori.php' : 'simpan_kategori.php';

      try {
        const text = await fetchText(url, {
          method: 'POST',
          body: formData
        });

        const res = safeJsonParse(text);

        if (!res) {
          showAlert(alertKategori, 'Response server tidak valid: ' + text);
          return;
        }

        if (res.status === 'success') {
          closeModal(modalKategori);
          await loadKategori();
        } else {
          showAlert(alertKategori, res.message || 'Terjadi kesalahan saat menyimpan kategori.');
        }

      } catch (err) {
        console.error(err);
        showAlert(alertKategori, 'Server error saat menyimpan kategori.');
      }
    });

    async function hapusKategori(id) {
      if (!confirm('Yakin ingin menghapus kategori ini?')) return;

      const formData = new FormData();
      formData.append('id_kategori', id);

      try {
        const text = await fetchText('hapus_kategori.php', {
          method: 'POST',
          body: formData
        });

        const res = safeJsonParse(text);

        if (!res) {
          alert('Response server tidak valid: ' + text);
          return;
        }

        if (res.status === 'success') {
          await loadKategori();
        } else {
          alert(res.message || 'Gagal menghapus kategori.');
        }

      } catch (err) {
        console.error(err);
        alert('Server error saat menghapus kategori.');
      }
    }

    // =========================
    // DROPDOWN
    // =========================
    async function loadDropdownPenulis(selected = '') {
      const select = document.getElementById('artikel_id_penulis');
      if (!select) return;

      select.innerHTML = `<option value="">Memuat data penulis...</option>`;

      try {
        const text = await fetchText('ambil_penulis_dropdown.php');
        const data = safeJsonParse(text);

        if (!Array.isArray(data)) {
          select.innerHTML = `<option value="">Gagal memuat penulis</option>`;
          return;
        }

        let options = `<option value="">-- Pilih Penulis --</option>`;
        data.forEach(item => {
          const id = item.id_penulis ?? item.id ?? '';
          const nama = item.nama_penulis ?? item.nama_lengkap ?? '-';
          const isSelected = String(selected) === String(id) ? 'selected' : '';
          options += `<option value="${escapeHtml(id)}" ${isSelected}>${escapeHtml(nama)}</option>`;
        });

        select.innerHTML = options;

      } catch (err) {
        console.error(err);
        select.innerHTML = `<option value="">Gagal memuat penulis</option>`;
      }
    }

    async function loadDropdownKategori(selected = '') {
      const select = document.getElementById('artikel_id_kategori');
      if (!select) return;

      select.innerHTML = `<option value="">Memuat data kategori...</option>`;

      try {
        const text = await fetchText('ambil_kategori_dropdown.php');
        const data = safeJsonParse(text);

        if (!Array.isArray(data)) {
          select.innerHTML = `<option value="">Gagal memuat kategori</option>`;
          return;
        }

        let options = `<option value="">-- Pilih Kategori --</option>`;
        data.forEach(item => {
          const id = item.id_kategori ?? item.id ?? '';
          const nama = item.nama_kategori ?? '-';
          const isSelected = String(selected) === String(id) ? 'selected' : '';
          options += `<option value="${escapeHtml(id)}" ${isSelected}>${escapeHtml(nama)}</option>`;
        });

        select.innerHTML = options;

      } catch (err) {
        console.error(err);
        select.innerHTML = `<option value="">Gagal memuat kategori</option>`;
      }
    }

    // =========================
    // SECTION ARTIKEL
    // =========================
    async function loadArtikel() {
      currentSection = 'artikel';
      setActiveMenu(btnMenuArtikel);

      contentArea.innerHTML = `
        <div class="section-header">
          <div class="section-title">
            <h2>Data Artikel</h2>
            <p>Kelola artikel blog secara asynchronous.</p>
          </div>
          <button class="btn btn-green" id="btnTambahArtikel" type="button">+ Tambah Artikel</button>
        </div>

        <div style="overflow-x:auto;">
          <table>
            <thead>
              <tr>
                <th>GAMBAR</th>
                <th>JUDUL</th>
                <th>PENULIS</th>
                <th>KATEGORI</th>
                <th>TANGGAL</th>
                <th>AKSI</th>
              </tr>
            </thead>
            <tbody id="tbodyArtikel">
              <tr>
                <td colspan="6" class="loading-row">Memuat data artikel...</td>
              </tr>
            </tbody>
          </table>
        </div>
      `;

      const btnTambahArtikel = document.getElementById('btnTambahArtikel');
      if (btnTambahArtikel) {
        btnTambahArtikel.addEventListener('click', openTambahArtikelModal);
      }

      const tbody = document.getElementById('tbodyArtikel');

      try {
        const text = await fetchText('ambil_artikel.php');
        const data = safeJsonParse(text);

        if (!Array.isArray(data)) {
          tbody.innerHTML = `<tr><td colspan="6" class="loading-row" style="color:#c62828;">Gagal memuat data artikel (format JSON tidak valid).</td></tr>`;
          return;
        }

        if (data.length === 0) {
          tbody.innerHTML = `<tr><td colspan="6" class="loading-row">Belum ada data artikel.</td></tr>`;
          return;
        }

        tbody.innerHTML = data.map(item => {
          const id = item.id_artikel ?? item.id ?? '';
          const judul = item.judul ?? item.judul_artikel ?? '-';
          const penulis = item.nama_penulis ?? item.penulis ?? '-';
          const kategori = item.nama_kategori ?? item.kategori ?? '-';
          const tanggal = item.tanggal ?? '-';
          const gambar = item.gambar ?? '';

          return `
            <tr>
              <td><img src="${escapeHtml(gambarArtikelPath(gambar))}" class="gambar-thumb" alt="gambar"></td>
              <td>${escapeHtml(judul)}</td>
              <td>${escapeHtml(penulis)}</td>
              <td>${escapeHtml(kategori)}</td>
              <td>${escapeHtml(tanggal)}</td>
              <td>
                <div class="aksi-wrap">
                  <button class="btn btn-blue btn-sm btn-edit-artikel" data-id="${id}" type="button">Edit</button>
                  <button class="btn btn-red btn-sm btn-hapus-artikel" data-id="${id}" type="button">Hapus</button>
                </div>
              </td>
            </tr>
          `;
        }).join('');

        document.querySelectorAll('.btn-edit-artikel').forEach(btn => {
          btn.addEventListener('click', () => openEditArtikelModal(btn.dataset.id));
        });

        document.querySelectorAll('.btn-hapus-artikel').forEach(btn => {
          btn.addEventListener('click', () => hapusArtikel(btn.dataset.id));
        });

      } catch (err) {
        console.error(err);
        tbody.innerHTML = `<tr><td colspan="6" class="loading-row" style="color:#c62828;">Terjadi kesalahan saat memuat data artikel.</td></tr>`;
      }
    }

    async function openTambahArtikelModal() {
      modeArtikel = 'tambah';
      document.getElementById('modalArtikelTitle').textContent = 'Tambah Artikel';
      document.getElementById('btnSubmitArtikel').textContent = 'Simpan';
      formArtikel.reset();
      hideAlert(alertArtikel);

      document.getElementById('artikel_id_artikel').value = '';
      document.getElementById('wrapPreviewArtikel').style.display = 'none';
      document.getElementById('previewGambarArtikel').src = '';

      await loadDropdownPenulis('');
      await loadDropdownKategori('');

      showModal(modalArtikel);
    }

    async function openEditArtikelModal(id) {
      modeArtikel = 'edit';
      document.getElementById('modalArtikelTitle').textContent = 'Edit Artikel';
      document.getElementById('btnSubmitArtikel').textContent = 'Update';
      formArtikel.reset();
      hideAlert(alertArtikel);

      try {
        const text = await fetchText('ambil_satu_artikel.php?id=' + encodeURIComponent(id));
        const res = safeJsonParse(text);

        if (!res) {
          showAlert(alertArtikel, 'Response server tidak valid: ' + text);
          showModal(modalArtikel);
          return;
        }

        if (res.status !== 'success' || !res.data) {
          showAlert(alertArtikel, res.message || 'Gagal mengambil data artikel.');
          showModal(modalArtikel);
          return;
        }

        const d = res.data;

        document.getElementById('artikel_id_artikel').value = d.id_artikel ?? '';
        document.getElementById('artikel_judul').value = d.judul ?? d.judul_artikel ?? '';
        document.getElementById('artikel_isi').value = d.isi_artikel ?? '';

        await loadDropdownPenulis(d.id_penulis ?? '');
        await loadDropdownKategori(d.id_kategori ?? '');

        if (d.gambar && String(d.gambar).trim() !== '') {
          document.getElementById('wrapPreviewArtikel').style.display = 'block';
          document.getElementById('previewGambarArtikel').src = gambarArtikelPath(d.gambar);
        } else {
          document.getElementById('wrapPreviewArtikel').style.display = 'none';
          document.getElementById('previewGambarArtikel').src = '';
        }

        showModal(modalArtikel);

      } catch (err) {
        console.error(err);
        showAlert(alertArtikel, 'Terjadi kesalahan saat mengambil data artikel.');
        showModal(modalArtikel);
      }
    }

    formArtikel.addEventListener('submit', async function(e) {
      e.preventDefault();
      hideAlert(alertArtikel);

      const formData = new FormData(formArtikel);
      const url = (modeArtikel === 'edit') ? 'update_artikel.php' : 'simpan_artikel.php';

      try {
        const text = await fetchText(url, {
          method: 'POST',
          body: formData
        });

        const res = safeJsonParse(text);

        if (!res) {
          showAlert(alertArtikel, 'Response server tidak valid: ' + text);
          return;
        }

        if (res.status === 'success') {
          closeModal(modalArtikel);
          await loadArtikel();
        } else {
          showAlert(alertArtikel, res.message || 'Terjadi kesalahan saat menyimpan artikel.');
        }

      } catch (err) {
        console.error(err);
        showAlert(alertArtikel, 'Server error saat menyimpan artikel.');
      }
    });

    async function hapusArtikel(id) {
      if (!confirm('Yakin ingin menghapus artikel ini?')) return;

      const formData = new FormData();
      formData.append('id_artikel', id);

      try {
        const text = await fetchText('hapus_artikel.php', {
          method: 'POST',
          body: formData
        });

        const res = safeJsonParse(text);

        if (!res) {
          alert('Response server tidak valid: ' + text);
          return;
        }

        if (res.status === 'success') {
          await loadArtikel();
        } else {
          alert(res.message || 'Gagal menghapus artikel.');
        }

      } catch (err) {
        console.error(err);
        alert('Server error saat menghapus artikel.');
      }
    }

    // =========================
    // CLOSE MODAL EVENTS
    // =========================
    document.getElementById('btnBatalPenulis').addEventListener('click', () => closeModal(modalPenulis));
    document.getElementById('btnBatalKategori').addEventListener('click', () => closeModal(modalKategori));
    document.getElementById('btnBatalArtikel').addEventListener('click', () => closeModal(modalArtikel));

    [modalPenulis, modalKategori, modalArtikel].forEach(modal => {
      modal.addEventListener('click', function(e) {
        if (e.target === modal) closeModal(modal);
      });
    });

    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') closeAllModals();
    });

    // =========================
    // MENU EVENTS
    // =========================
    btnMenuPenulis.addEventListener('click', loadPenulis);
    btnMenuKategori.addEventListener('click', loadKategori);
    btnMenuArtikel.addEventListener('click', loadArtikel);

    // =========================
    // INIT
    // =========================
    window.addEventListener('DOMContentLoaded', function() {
      loadPenulis();
    });
  </script>

</body>
</html>