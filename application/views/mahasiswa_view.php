<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard – Sistem Kampus</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f4f8;
            color: #333;
        }

        /* ── NAVBAR ── */
        .navbar {
            background: linear-gradient(135deg, #1e3a5f, #2980b9);
            padding: 0 28px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }

        .navbar-brand {
            color: white;
            font-size: 17px;
            font-weight: 700;
            letter-spacing: 0.3px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .navbar-brand svg { width:22px; height:22px; fill:white; }

        .navbar-right {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .navbar-user {
            color: rgba(255,255,255,0.85);
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .navbar-user svg { width:18px; height:18px; fill:rgba(255,255,255,0.7); }

        .btn-logout {
            background: rgba(255,255,255,0.18);
            color: white;
            border: 1px solid rgba(255,255,255,0.35);
            padding: 6px 14px;
            border-radius: 6px;
            font-size: 13px;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.2s;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .btn-logout:hover { background: rgba(255,255,255,0.28); }
        .btn-logout svg { width:15px; height:15px; fill:white; }

        /* ── MAIN ── */
        .container {
            max-width: 960px;
            margin: 32px auto;
            padding: 0 20px;
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .page-header h2 {
            font-size: 20px;
            color: #1e3a5f;
            font-weight: 700;
        }

        .page-header p { color: #888; font-size: 13px; margin-top: 2px; }

        .btn-tambah {
            background: linear-gradient(135deg, #1e3a5f, #2980b9);
            color: white;
            text-decoration: none;
            padding: 9px 18px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: opacity 0.2s;
        }

        .btn-tambah:hover { opacity: 0.88; }
        .btn-tambah svg { width:16px; height:16px; fill:white; }

        /* ── TABLE ── */
        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.07);
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: linear-gradient(135deg, #1e3a5f, #2980b9);
            color: white;
        }

        thead th {
            padding: 13px 16px;
            font-size: 13px;
            font-weight: 600;
            text-align: left;
            letter-spacing: 0.3px;
        }

        tbody tr { border-bottom: 1px solid #f0f0f0; }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: #f7fafd; }

        tbody td {
            padding: 12px 16px;
            font-size: 14px;
            color: #444;
        }

        .badge-jurusan {
            background: #e8f4fd;
            color: #2980b9;
            padding: 3px 8px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .action-links { display: flex; gap: 10px; }

        .btn-edit, .btn-hapus {
            padding: 5px 12px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            transition: opacity 0.2s;
        }

        .btn-edit  { background: #fff3cd; color: #856404; }
        .btn-hapus { background: #f8d7da; color: #721c24; }
        .btn-edit:hover, .btn-hapus:hover { opacity: 0.75; }
        .btn-edit svg, .btn-hapus svg { width:13px; height:13px; }
        .btn-edit svg { fill: #856404; }
        .btn-hapus svg { fill: #721c24; }

        .empty-row td {
            text-align: center;
            padding: 40px;
            color: #aaa;
            font-size: 14px;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="navbar-brand">
        <!-- School icon -->
        <svg viewBox="0 0 24 24"><path d="M5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82zM12 3L1 9l11 6 9-4.91V17h2V9L12 3z"/></svg>
        Sistem Informasi Kampus
    </div>
    <div class="navbar-right">
        <div class="navbar-user">
            <svg viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
            <?= htmlspecialchars($this->session->userdata('nama') ?: $this->session->userdata('username')) ?>
        </div>
        <a href="<?= base_url('auth/logout') ?>" class="btn-logout">
            <svg viewBox="0 0 24 24"><path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z"/></svg>
            Logout
        </a>
    </div>
</nav>

<!-- CONTENT -->
<div class="container">
    <div class="page-header">
        <div>
            <h2>Data Mahasiswa</h2>
            <p>Daftar seluruh mahasiswa yang terdaftar</p>
        </div>
        <a href="<?= base_url('mahasiswa/tambah') ?>" class="btn-tambah">
            <svg viewBox="0 0 24 24"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
            Tambah Mahasiswa
        </a>
    </div>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>NIM</th>
                    <th>Jurusan</th>
                    <th>Email</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($mahasiswa)): ?>
                    <tr class="empty-row"><td colspan="6">Belum ada data mahasiswa.</td></tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($mahasiswa as $m): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($m->nama) ?></td>
                        <td><?= htmlspecialchars($m->nim) ?></td>
                        <td><span class="badge-jurusan"><?= htmlspecialchars($m->jurusan) ?></span></td>
                        <td><?= htmlspecialchars($m->email) ?></td>
                        <td>
                            <div class="action-links">
                                <a href="<?= base_url('mahasiswa/edit/'.$m->id) ?>" class="btn-edit">
                                    <svg viewBox="0 0 24 24"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34a1 1 0 0 0-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                                    Edit
                                </a>
                                <a href="<?= base_url('mahasiswa/hapus/'.$m->id) ?>"
                                   class="btn-hapus"
                                   onclick="return confirm('Yakin ingin menghapus data ini?')">
                                    <svg viewBox="0 0 24 24"><path d="M6 19c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/></svg>
                                    Hapus
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
