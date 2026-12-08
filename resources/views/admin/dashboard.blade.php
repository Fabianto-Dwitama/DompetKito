<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin - DompetKito</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif; background: #FBF9F6; color: #3B2314; }
        .admin-nav { background: #5C3419; color: #FFFFFF; padding: 16px 28px; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px; box-shadow: 0 4px 20px rgba(59, 35, 20, 0.1); }
        .brand { font-size: 20px; font-weight: 800; display: flex; align-items: center; gap: 10px; }
        .brand-logo-box { width: 34px; height: 34px; border-radius: 10px; background: #DFB88F; color: #3B2314; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 16px; }
        .brand span.kito { color: #DFB88F; }
        .badge-admin { font-size: 11px; font-weight: 700; background: #F3E6D8; color: #5C3419; padding: 3px 10px; border-radius: 99px; letter-spacing: 0.4px; text-transform: uppercase; }
        .nav-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; }
        .nav-btn { padding: 8px 14px; border-radius: 12px; font-size: 13px; font-weight: 600; font-family: inherit; text-decoration: none; border: 1px solid rgba(243,230,216,0.28); color: #F3E6D8; background: transparent; cursor: pointer; }
        .nav-btn:hover { background: rgba(255,255,255,0.1); color: #FFFFFF; }
        .nav-btn.logout { background: #7F2D2D; border-color: #9B3B3B; color: #FFFFFF; }

        .container { max-width: 1200px; margin: 28px auto; padding: 0 20px; }
        .stats-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 24px; }
        .stat-box { background: #fffdf9; border: 1px solid #e8dfd3; border-radius: 16px; padding: 18px 22px; }
        .stat-box span { font-size: 12px; color: #8a7b73; display: block; margin-bottom: 6px; }
        .stat-box strong { font-size: 24px; color: #4b2926; }

        .card { background: #fffdf9; border: 1px solid #e8dfd3; border-radius: 20px; padding: 24px; box-shadow: 0 8px 24px rgba(75,41,38,0.05); }
        .card-top { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 14px; margin-bottom: 20px; }
        .card-top h2 { margin: 0 0 4px; font-size: 20px; }
        .card-top p { margin: 0; font-size: 13px; color: #8a7b73; }
        .filter-group { display: flex; flex-wrap: wrap; gap: 10px; }
        .input-search, .select-status { padding: 10px 14px; border: 1px solid #d9cbbd; border-radius: 10px; font-family: inherit; font-size: 13px; background: #fff; color: #4b2926; }

        /* Tabel Laptop */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th { text-align: left; padding: 12px 14px; border-bottom: 2px solid #e8dfd3; color: #8a7b73; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; }
        td { padding: 14px; border-bottom: 1px solid #f0e8dd; vertical-align: middle; }
        tr:hover td { background: #faf6f0; }

        .status-pill { display: inline-block; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .status-aktif { background: #def7ec; color: #047857; }
        .status-nonaktif { background: #fde8e8; color: #b91c1c; }
        .role-pill { display: inline-block; padding: 4px 10px; border-radius: 8px; font-size: 12px; background: #f3e6d8; color: #5c3419; }

        /* Tombol Aksi Admin */
        .action-btns { display: flex; flex-wrap: wrap; gap: 6px; }
        .btn-act { padding: 6px 10px; border-radius: 8px; font-size: 12px; font-family: inherit; font-weight: bold; border: 1px solid #d9cbbd; background: #fff; color: #4b2926; cursor: pointer; }
        .btn-act:hover { background: #f5f1e9; }
        .btn-act.warn { border-color: #fde68a; background: #fffbeb; color: #b45309; }
        .btn-act.info { border-color: #bfdbfe; background: #eff6ff; color: #1d4ed8; }
        .btn-act.danger { border-color: #fecaca; background: #fef2f2; color: #dc2626; }

        /* Modal Pop-up */
        .modal-backdrop { position: fixed; inset: 0; background: rgba(35,18,16,0.55); display: none; align-items: center; justify-content: center; padding: 16px; z-index: 50; }
        .modal-backdrop.open { display: flex; }
        .modal-box { background: #fffdf9; border: 1px solid #e8dfd3; border-radius: 18px; width: 100%; max-width: 420px; padding: 24px; }
        .modal-box h3 { margin: 0 0 6px; font-size: 18px; }
        .modal-box p { margin: 0 0 16px; font-size: 13px; color: #8a7b73; }
        .m-group { margin-bottom: 14px; }
        .m-group label { display: block; font-size: 13px; font-weight: bold; margin-bottom: 6px; }
        .m-group input, .m-group select { width: 100%; padding: 10px 12px; border: 1px solid #d9cbbd; border-radius: 10px; font-family: inherit; font-size: 14px; }
        .modal-footer { display: flex; justify-content: flex-end; gap: 10px; margin-top: 18px; }

        /* Responsif HP */
        @media (max-width: 768px) {
            .admin-nav { padding: 14px 16px; }
            .stats-row { grid-template-columns: 1fr; }
            .card { padding: 16px; }
            thead { display: none; }
            table, tbody, tr, td { display: block; width: 100%; }
            tr { background: #fff; border: 1px solid #e8dfd3; border-radius: 14px; padding: 14px; margin-bottom: 14px; }
            td { border: none; padding: 6px 0; display: flex; justify-content: space-between; align-items: center; gap: 10px; }
            td::before { content: attr(data-label); font-size: 11px; font-weight: bold; color: #8a7b73; text-transform: uppercase; }
            td:last-child { flex-direction: column; align-items: stretch; border-top: 1px solid #f0e8dd; margin-top: 8px; padding-top: 12px; }
            td:last-child::before { margin-bottom: 6px; }
            .action-btns { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
            .btn-act { text-align: center; padding: 8px; }
        }
    </style>
</head>
<body>
    <header class="admin-nav">
        <div class="brand">
            <div class="brand-logo-box">D</div>
            <div>Dompet<span class="kito">Kito</span></div>
            <span class="badge-admin">Admin Panel</span>
        </div>
        <div class="nav-actions">
            <span style="font-size: 13px; color: #e4c99e;">Halo, {{ auth()->user()->name ?? 'Admin' }}</span>
            <a href="/profil" class="nav-btn">Profil Admin</a>
            <a href="/dashboard" class="nav-btn" title="Uji blokir akses halaman user">Tes Blokir User (403)</a>
            <form method="POST" action="/logout" style="margin: 0;">
                @csrf
                <button type="submit" class="nav-btn logout">Logout</button>
            </form>
        </div>
    </header>

        <main class="container">
        <!-- Ringkasan Statistik Akun -->
        <div class="stats-row">
            <div class="stat-box">
                <span>Total Pengguna Terdaftar</span>
                <strong>4 Akun</strong>
            </div>
            <div class="stat-box">
                <span>Akun Aktif</span>
                <strong style="color: #059669;">3 Aktif</strong>
            </div>
            <div class="stat-box">
                <span>Akun Dinonaktifkan</span>
                <strong style="color: #dc2626;">1 Nonaktif</strong>
            </div>
        </div>

        <!-- Kartu Daftar Pengguna -->
        <div class="card">
            <div class="card-top">
                <div>
                    <h2>Daftar Pengguna DompetKito</h2>
                    <p>Kelola akun pengguna, ubah data, nonaktifkan akses, atau reset kata sandi.</p>
                </div>
                <div class="filter-group">
                    <input type="text" id="cariUser" class="input-search" placeholder="Cari nama atau email..." onkeyup="filterUsers()">
                    <select id="filterStatus" class="select-status" onchange="filterUsers()">
                        <option value="">Semua Status</option>
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>
            </div>

            <div class="table-wrap">
                <table id="tabelUser">
                    <thead>
                        <tr>
                            <th>Nama Pengguna</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Bergabung</th>
                            <th>Aksi Admin</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr data-status="aktif">
                            <td data-label="Nama"><strong>Rei Banyu Adji</strong></td>
                            <td data-label="Email">reibanyuadji1@gmail.com</td>
                            <td data-label="Role"><span class="role-pill">User</span></td>
                            <td data-label="Status"><span class="status-pill status-aktif">Aktif</span></td>
                            <td data-label="Bergabung">01 Des 2026</td>
                            <td data-label="Aksi Admin">
                                <div class="action-btns">
                                    <button type="button" class="btn-act" onclick="bukaModalEdit('Rei Banyu Adji', 'reibanyuadji1@gmail.com', 'user')">Edit</button>
                                    <button type="button" class="btn-act warn" onclick="konfirmasiAksi('Nonaktifkan akun Rei Banyu Adji?')">Nonaktifkan</button>
                                    <button type="button" class="btn-act info" onclick="bukaModalReset('Rei Banyu Adji')">Reset Password</button>
                                    <button type="button" class="btn-act danger" onclick="konfirmasiAksi('Hapus permanen akun Rei Banyu Adji?')">Hapus</button>
                                </div>
                            </td>
                        </tr>
                        <tr data-status="aktif">
                            <td data-label="Nama"><strong>Fabianto Dwitama</strong></td>
                            <td data-label="Email">fabianto@student.ac.id</td>
                            <td data-label="Role"><span class="role-pill">Admin</span></td>
                            <td data-label="Status"><span class="status-pill status-aktif">Aktif</span></td>
                            <td data-label="Bergabung">28 Nov 2026</td>
                            <td data-label="Aksi Admin">
                                <div class="action-btns">
                                    <button type="button" class="btn-act" onclick="bukaModalEdit('Fabianto Dwitama', 'fabianto@student.ac.id', 'admin')">Edit</button>
                                    <button type="button" class="btn-act warn" onclick="konfirmasiAksi('Nonaktifkan akun Fabianto Dwitama?')">Nonaktifkan</button>
                                    <button type="button" class="btn-act info" onclick="bukaModalReset('Fabianto Dwitama')">Reset Password</button>
                                    <button type="button" class="btn-act danger" onclick="konfirmasiAksi('Hapus permanen akun Fabianto Dwitama?')">Hapus</button>
                                </div>
                            </td>
                        </tr>
                        <tr data-status="aktif">
                            <td data-label="Nama"><strong>Siti Rahmawati</strong></td>
                            <td data-label="Email">siti.rahma@student.ac.id</td>
                            <td data-label="Role"><span class="role-pill">User</span></td>
                            <td data-label="Status"><span class="status-pill status-aktif">Aktif</span></td>
                            <td data-label="Bergabung">03 Des 2026</td>
                            <td data-label="Aksi Admin">
                                <div class="action-btns">
                                    <button type="button" class="btn-act" onclick="bukaModalEdit('Siti Rahmawati', 'siti.rahma@student.ac.id', 'user')">Edit</button>
                                    <button type="button" class="btn-act warn" onclick="konfirmasiAksi('Nonaktifkan akun Siti Rahmawati?')">Nonaktifkan</button>
                                    <button type="button" class="btn-act info" onclick="bukaModalReset('Siti Rahmawati')">Reset Password</button>
                                    <button type="button" class="btn-act danger" onclick="konfirmasiAksi('Hapus permanen akun Siti Rahmawati?')">Hapus</button>
                                </div>
                            </td>
                        </tr>
                        <tr data-status="nonaktif">
                            <td data-label="Nama"><strong>Budi Santoso</strong></td>
                            <td data-label="Email">budi.santoso@student.ac.id</td>
                            <td data-label="Role"><span class="role-pill">User</span></td>
                            <td data-label="Status"><span class="status-pill status-nonaktif">Nonaktif</span></td>
                            <td data-label="Bergabung">29 Nov 2026</td>
                            <td data-label="Aksi Admin">
                                <div class="action-btns">
                                    <button type="button" class="btn-act" onclick="bukaModalEdit('Budi Santoso', 'budi.santoso@student.ac.id', 'user')">Edit</button>
                                    <button type="button" class="btn-act warn" onclick="konfirmasiAksi('Aktifkan kembali akun Budi Santoso?')">Aktifkan</button>
                                    <button type="button" class="btn-act info" onclick="bukaModalReset('Budi Santoso')">Reset Password</button>
                                    <button type="button" class="btn-act danger" onclick="konfirmasiAksi('Hapus permanen akun Budi Santoso?')">Hapus</button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

        <!-- Modal Edit Pengguna -->
    <div class="modal-backdrop" id="modalEdit">
        <div class="modal-box">
            <h3>Edit Data Pengguna</h3>
            <p>Perbarui informasi akun pengguna yang dipilih.</p>
            <form action="#" method="POST">
                @csrf
                <div class="m-group">
                    <label for="editNama">Nama Lengkap</label>
                    <input type="text" id="editNama" name="name" required>
                </div>
                <div class="m-group">
                    <label for="editEmail">Alamat Email</label>
                    <input type="email" id="editEmail" name="email" required>
                </div>
                <div class="m-group">
                    <label for="editRole">Peran (Role)</label>
                    <select id="editRole" name="role">
                        <option value="user">User (Mahasiswa)</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-act" onclick="tutupModal('modalEdit')">Batal</button>
                    <button type="submit" class="btn-act" style="background: #4b2926; color: #fffaf2; border-color: #4b2926;">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Reset Password -->
    <div class="modal-backdrop" id="modalReset">
        <div class="modal-box">
            <h3>Reset Password Pengguna</h3>
            <p id="resetDesc">Atur ulang kata sandi baru untuk pengguna ini.</p>
            <form action="#" method="POST">
                @csrf
                <div class="m-group">
                    <label for="newPass">Kata Sandi Baru</label>
                    <input type="password" id="newPass" name="password" placeholder="Minimal 8 karakter" required>
                </div>
                <div class="m-group">
                    <label for="confirmPass">Konfirmasi Kata Sandi Baru</label>
                    <input type="password" id="confirmPass" name="password_confirmation" placeholder="Ulangi kata sandi baru" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-act" onclick="tutupModal('modalReset')">Batal</button>
                    <button type="submit" class="btn-act info">Reset Password</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function bukaModalEdit(nama, email, role) {
            document.getElementById('editNama').value = nama;
            document.getElementById('editEmail').value = email;
            document.getElementById('editRole').value = role;
            document.getElementById('modalEdit').classList.add('open');
        }

        function bukaModalReset(nama) {
            document.getElementById('resetDesc').innerText = 'Masukkan kata sandi baru untuk akun ' + nama + '.';
            document.getElementById('modalReset').classList.add('open');
        }

        function tutupModal(id) {
            document.getElementById(id).classList.remove('open');
        }

        function konfirmasiAksi(pesan) {
            if (confirm(pesan)) {
                alert('Aksi berhasil dijalankan (menunggu integrasi controller backend #19).');
            }
        }

        function filterUsers() {
            const keyword = document.getElementById('cariUser').value.toLowerCase();
            const status = document.getElementById('filterStatus').value;
            const rows = document.querySelectorAll('#tabelUser tbody tr');

            rows.forEach(function(row) {
                const teks = row.innerText.toLowerCase();
                const rowStatus = row.getAttribute('data-status');
                const cocokTeks = teks.includes(keyword);
                const cocokStatus = status === '' || rowStatus === status;
                row.style.display = (cocokTeks && cocokStatus) ? '' : 'none';
            });
        }
    </script>
</body>
</html>
