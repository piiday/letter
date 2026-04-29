<?php
require_once 'config.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$jenis = isset($_GET['jenis']) ? $_GET['jenis'] : 'semua';
$status = isset($_GET['status']) ? $_GET['status'] : '';
$dateFrom = isset($_GET['date_from']) ? $_GET['date_from'] : '';
$dateTo = isset($_GET['date_to']) ? $_GET['date_to'] : '';

$results = [];
$totalResults = 0;

if ($search || $status || $dateFrom || $dateTo) {
    $conditions = [];
    $unionQueries = [];

    if ($search) {
        $s = $conn->real_escape_string($search);
        $searchCond = "(no_surat LIKE '%$s%' OR perihal LIKE '%$s%'";
    }

    if ($status) {
        $st = $conn->real_escape_string($status);
        if ($search) $searchCond .= " OR status='$st')";
        else $conditions[] = "status='$st'";
    }

    if ($dateFrom) {
        $df = $conn->real_escape_string($dateFrom);
        if ($search) $searchCond .= " OR tanggal_terima>='$df' OR tanggal_surat>='$df'";
        else $conditions[] = "(tanggal_terima>='$df' OR tanggal_surat>='$df')";
    }

    if ($dateTo) {
        $dt = $conn->real_escape_string($dateTo);
        if ($search) $searchCond .= " OR tanggal_terima<='$dt' OR tanggal_surat<='$dt')";
        else $conditions[] = "(tanggal_terima<='$dt' OR tanggal_surat<='$dt')";
    }

    if ($jenis === 'semua' || $jenis === 'masuk') {
        $q = "SELECT id, no_surat, 'masuk' as jenis, tanggal_terima as tanggal, pengirim as pihak, perihal, status, foto_surat, created_at FROM surat_masuk";
        $conds = [];
        if ($search) $conds[] = "(no_surat LIKE '%$s%' OR perihal LIKE '%$s%' OR pengirim LIKE '%$s%')";
        if ($status) $conds[] = "status='$st'";
        if ($dateFrom) $conds[] = "tanggal_terima>='$df'";
        if ($dateTo) $conds[] = "tanggal_terima<='$dt'";
        if ($conds) $q .= " WHERE " . implode(" AND ", $conds);
        $unionQueries[] = $q;
    }

    if ($jenis === 'semua' || $jenis === 'keluar') {
        $q = "SELECT id, no_surat, 'keluar' as jenis, tanggal_kirim as tanggal, tujuan as pihak, perihal, status, foto_surat, created_at FROM surat_keluar";
        $conds = [];
        if ($search) $conds[] = "(no_surat LIKE '%$s%' OR perihal LIKE '%$s%' OR tujuan LIKE '%$s%')";
        if ($status) $conds[] = "status='$st'";
        if ($dateFrom) $conds[] = "tanggal_kirim>='$df'";
        if ($dateTo) $conds[] = "tanggal_kirim<='$dt'";
        if ($conds) $q .= " WHERE " . implode(" AND ", $conds);
        $unionQueries[] = $q;
    }

    if (!empty($unionQueries)) {
        $finalQuery = implode(" UNION ALL ", $unionQueries) . " ORDER BY created_at DESC";
        $result = $conn->query($finalQuery);
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $results[] = $row;
            }
            $totalResults = count($results);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cari Surat - Manajemen Surat</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="logo"><div class="logo-icon">📨</div><div><div>SuratApp</div><div class="subtitle">Manajemen Surat</div></div></div>
        </div>
        <nav class="sidebar-nav">
            <div class="nav-section"><div class="nav-section-title">Menu Utama</div>
                <a href="index.php" class="nav-item"><span class="icon">📊</span><span>Dashboard</span></a>
            </div>
            <div class="nav-section"><div class="nav-section-title">Manajemen Surat</div>
                <a href="surat_masuk.php" class="nav-item"><span class="icon">📥</span><span>Surat Masuk</span></a>
                <a href="surat_keluar.php" class="nav-item"><span class="icon">📤</span><span>Surat Keluar</span></a>
                <a href="upload.php" class="nav-item"><span class="icon">📎</span><span>Upload Surat</span></a>
            </div>
            <div class="nav-section"><div class="nav-section-title">Fitur</div>
                <a href="cari_surat.php" class="nav-item active"><span class="icon">🔍</span><span>Cari Surat</span></a>
                <a href="display_surat.php" class="nav-item"><span class="icon">👁️</span><span>Display Surat</span></a>
            </div>
        </nav>
    </aside>

    <div class="main-content">
        <header class="topbar">
            <div class="topbar-left">
                <button class="menu-toggle" onclick="document.getElementById('sidebar').classList.toggle('show')">☰</button>
                <div>
                    <div class="page-title">Cari Surat</div>
                    <div class="breadcrumb"><a href="index.php">Home</a> / Cari Surat</div>
                </div>
            </div>
            <div class="topbar-right">
                <button class="topbar-btn" title="Notifikasi">🔔<span class="notification-dot"></span></button>
                <div class="user-profile"><div class="user-avatar">AD</div><div class="user-info"><div class="user-name">Administrator</div><div class="user-role">Super Admin</div></div></div>
            </div>
        </header>

        <div class="content">
            <!-- Search Form -->
            <div class="card">
                <div class="card-header">
                    <h3>🔍 Pencarian Surat</h3>
                </div>
                <div class="card-body">
                    <form method="GET" action="">
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Kata Kunci</label>
                                <input type="text" name="search" class="form-control" value="<?= htmlspecialchars($search) ?>" placeholder="No. surat, perihal, pengirim/tujuan...">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Jenis Surat</label>
                                <select name="jenis" class="form-control">
                                    <option value="semua" <?= $jenis === 'semua' ? 'selected' : '' ?>>Semua Jenis</option>
                                    <option value="masuk" <?= $jenis === 'masuk' ? 'selected' : '' ?>>📥 Surat Masuk</option>
                                    <option value="keluar" <?= $jenis === 'keluar' ? 'selected' : '' ?>>📤 Surat Keluar</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-control">
                                    <option value="">Semua Status</option>
                                    <option value="Belum Diproses" <?= $status === 'Belum Diproses' ? 'selected' : '' ?>>Belum Diproses</option>
                                    <option value="Diproses" <?= $status === 'Diproses' ? 'selected' : '' ?>>Diproses</option>
                                    <option value="Selesai" <?= $status === 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                                    <option value="Draft" <?= $status === 'Draft' ? 'selected' : '' ?>>Draft</option>
                                    <option value="Dikirim" <?= $status === 'Dikirim' ? 'selected' : '' ?>>Dikirim</option>
                                    <option value="Diterima" <?= $status === 'Diterima' ? 'selected' : '' ?>>Diterima</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Periode Tanggal</label>
                                <div style="display:flex;gap:8px;">
                                    <input type="date" name="date_from" class="form-control" value="<?= $dateFrom ?>">
                                    <span style="align-self:center;color:var(--gray-400)">s/d</span>
                                    <input type="date" name="date_to" class="form-control" value="<?= $dateTo ?>">
                                </div>
                            </div>
                        </div>
                        <div class="btn-group">
                            <button type="submit" class="btn btn-primary">🔍 Cari</button>
                            <a href="cari_surat.php" class="btn btn-outline">🔄 Reset</a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Search Results -->
            <?php if ($search || $status || $dateFrom || $dateTo): ?>
            <div class="card">
                <div class="card-header">
                    <h3>📋 Hasil Pencarian (<?= $totalResults ?> ditemukan)</h3>
                    <button class="btn btn-outline btn-sm" onclick="printPage()">🖨️ Cetak</button>
                </div>
                <div class="card-body">
                    <?php if ($totalResults > 0): ?>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Jenis</th>
                                    <th>No. Surat</th>
                                    <th>Tanggal</th>
                                    <th>Pengirim/Tujuan</th>
                                    <th>Perihal</th>
                                    <th>Status</th>
                                    <th>Foto</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($results as $row): ?>
                                <tr>
                                    <td>
                                        <?php if ($row['jenis'] === 'masuk'): ?>
                                            <span class="badge badge-primary">📥 Masuk</span>
                                        <?php else: ?>
                                            <span class="badge badge-success">📤 Keluar</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><span class="no-surat"><?= htmlspecialchars($row['no_surat']) ?></span></td>
                                    <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                                    <td><?= htmlspecialchars($row['pihak']) ?></td>
                                    <td class="perihal"><?= htmlspecialchars($row['perihal']) ?></td>
                                    <td><span class="badge badge-<?= match($row['status']){'Selesai'=>'success','Diproses'=>'warning','Diterima'=>'success','Dikirim'=>'warning','Belum Diproses'=>'danger','Draft'=>'primary',default=>'info'} ?>"><span class="badge-dot"></span><?= $row['status'] ?></span></td>
                                    <td><?= $row['foto_surat'] ? '<span class="badge badge-success">📷</span>' : '-' ?></td>
                                    <td>
                                        <div class="action-btns">
                                            <button class="action-btn view" title="Lihat" onclick="viewSurat('<?= $row['jenis'] ?>', <?= $row['id'] ?>)">👁️</button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">🔍</div>
                        <h4>Tidak Ada Hasil</h4>
                        <p>Tidak ditemukan surat yang sesuai dengan kriteria pencarian Anda.</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- VIEW SURAT MODAL -->
    <div class="modal-overlay" id="viewSuratModal">
        <div class="modal">
            <div class="modal-header">
                <h3 id="modalTitle">Detail Surat</h3>
                <button class="modal-close" onclick="closeModal('viewSuratModal')">×</button>
            </div>
            <div class="modal-body" id="modalBody"></div>
            <div class="modal-footer">
                <button class="btn btn-outline" onclick="closeModal('viewSuratModal')">Tutup</button>
                <button class="btn btn-primary" onclick="printPage()">🖨️ Cetak</button>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
    <script>
    function viewSurat(type, id) {
        fetch('view_surat.php?type=' + type + '&id=' + id)
            .then(response => response.text())
            .then(data => {
                document.getElementById('modalTitle').textContent = type === 'masuk' ? '📥 Detail Surat Masuk' : '📤 Detail Surat Keluar';
                document.getElementById('modalBody').innerHTML = data;
                openModal('viewSuratModal');
            });
    }
    </script>
</body>
</html>