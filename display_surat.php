<?php
require_once 'config.php';

// Display all letters in a visual grid
$jenis = isset($_GET['jenis']) ? $_GET['jenis'] : 'semua';

$suratMasuk = [];
$suratKeluar = [];

if ($jenis === 'semua' || $jenis === 'masuk') {
    $result = $conn->query("SELECT * FROM surat_masuk ORDER BY created_at DESC");
    while ($row = $result->fetch_assoc()) $suratMasuk[] = $row;
}

if ($jenis === 'semua' || $jenis === 'keluar') {
    $result = $conn->query("SELECT * FROM surat_keluar ORDER BY created_at DESC");
    while ($row = $result->fetch_assoc()) $suratKeluar[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display Surat - Manajemen Surat</title>
    <link rel="stylesheet" href="style.css">
    <style>
    .surat-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 20px;
    }
    .surat-card {
        background: var(--white);
        border-radius: var(--radius-lg);
        border: 1px solid var(--gray-200);
        overflow: hidden;
        transition: var(--transition);
        cursor: pointer;
    }
    .surat-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-lg);
    }
    .surat-card-image {
        height: 160px;
        background: var(--gray-100);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        position: relative;
    }
    .surat-card-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .surat-card-image .no-image {
        font-size: 48px;
        color: var(--gray-300);
    }
    .surat-card-image .jenis-badge {
        position: absolute;
        top: 10px;
        left: 10px;
    }
    .surat-card-content {
        padding: 16px;
    }
    .surat-card-content .no-surat {
        font-size: 13px;
        margin-bottom: 6px;
    }
    .surat-card-content .perihal {
        font-size: 14px;
        font-weight: 700;
        color: var(--gray-800);
        margin-bottom: 8px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .surat-card-content .meta {
        font-size: 12px;
        color: var(--gray-500);
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .surat-card-footer {
        padding: 12px 16px;
        border-top: 1px solid var(--gray-100);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .filter-tabs {
        display: flex;
        gap: 8px;
        margin-bottom: 24px;
    }
    .filter-tab {
        padding: 8px 20px;
        border-radius: 20px;
        border: 1px solid var(--gray-300);
        background: var(--white);
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
        text-decoration: none;
        color: var(--gray-600);
    }
    .filter-tab:hover {
        background: var(--gray-100);
    }
    .filter-tab.active {
        background: var(--primary);
        color: var(--white);
        border-color: var(--primary);
    }
    </style>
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
                <a href="cari_surat.php" class="nav-item"><span class="icon">🔍</span><span>Cari Surat</span></a>
                <a href="display_surat.php" class="nav-item active"><span class="icon">👁️</span><span>Display Surat</span></a>
            </div>
        </nav>
    </aside>

    <div class="main-content">
        <header class="topbar">
            <div class="topbar-left">
                <button class="menu-toggle" onclick="document.getElementById('sidebar').classList.toggle('show')">☰</button>
                <div>
                    <div class="page-title">Display Surat</div>
                    <div class="breadcrumb"><a href="index.php">Home</a> / Display Surat</div>
                </div>
            </div>
            <div class="topbar-right">
                <button class="topbar-btn" title="Notifikasi">🔔<span class="notification-dot"></span></button>
                <div class="user-profile"><div class="user-avatar">AD</div><div class="user-info"><div class="user-name">Administrator</div><div class="user-role">Super Admin</div></div></div>
            </div>
        </header>

        <div class="content">
            <div class="filter-tabs">
                <a href="display_surat.php?jenis=semua" class="filter-tab <?= $jenis === 'semua' ? 'active' : '' ?>">📋 Semua (<?= count($suratMasuk) + count($suratKeluar) ?>)</a>
                <a href="display_surat.php?jenis=masuk" class="filter-tab <?= $jenis === 'masuk' ? 'active' : '' ?>">📥 Surat Masuk (<?= count($suratMasuk) ?>)</a>
                <a href="display_surat.php?jenis=keluar" class="filter-tab <?= $jenis === 'keluar' ? 'active' : '' ?>">📤 Surat Keluar (<?= count($suratKeluar) ?>)</a>
            </div>

            <?php if (count($suratMasuk) + count($suratKeluar) > 0): ?>
            <div class="surat-grid">
                <?php
                // Combine and sort
                $allSurat = [];
                foreach ($suratMasuk as $s) { $s['jenis'] = 'masuk'; $allSurat[] = $s; }
                foreach ($suratKeluar as $s) { $s['jenis'] = 'keluar'; $allSurat[] = $s; }
                usort($allSurat, function($a, $b) { return strtotime($b['created_at']) - strtotime($a['created_at']); });

                foreach ($allSurat as $surat):
                ?>
                <div class="surat-card" onclick="viewSurat('<?= $surat['jenis'] ?>', <?= $surat['id'] ?>)">
                    <div class="surat-card-image">
                        <?php if ($surat['foto_surat'] && file_exists(UPLOAD_DIR . $surat['foto_surat'])): ?>
                            <?php
                            $ext = strtolower(pathinfo($surat['foto_surat'], PATHINFO_EXTENSION));
                            if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])):
                            ?>
                                <img src="uploads/<?= htmlspecialchars($surat['foto_surat']) ?>" alt="Foto Surat">
                            <?php else: ?>
                                <span class="no-image">📄</span>
                            <?php endif; ?>
                        <?php else: ?>
                            <span class="no-image">📨</span>
                        <?php endif; ?>
                        <span class="jenis-badge badge <?= $surat['jenis'] === 'masuk' ? 'badge-primary' : 'badge-success' ?>">
                            <?= $surat['jenis'] === 'masuk' ? '📥 Masuk' : '📤 Keluar' ?>
                        </span>
                    </div>
                    <div class="surat-card-content">
                        <div class="no-surat"><?= htmlspecialchars($surat['no_surat']) ?></div>
                        <div class="perihal"><?= htmlspecialchars($surat['perihal']) ?></div>
                        <div class="meta">
                            <span><?= $surat['jenis'] === 'masuk' ? '📤 ' . htmlspecialchars($surat['pengirim']) : '📥 ' . htmlspecialchars($surat['tujuan']) ?></span>
                            <span>📅 <?= date('d/m/Y', strtotime($surat['jenis'] === 'masuk' ? $surat['tanggal_terima'] : $surat['tanggal_kirim'])) ?></span>
                        </div>
                    </div>
                    <div class="surat-card-footer">
                        <span class="badge badge-<?= match($surat['status']){'Selesai'=>'success','Diproses'=>'warning','Diterima'=>'success','Dikirim'=>'warning','Belum Diproses'=>'danger','Draft'=>'primary',default=>'info'} ?>">
                            <span class="badge-dot"></span><?= $surat['status'] ?>
                        </span>
                        <span style="font-size:12px;color:var(--gray-400);">Klik untuk detail →</span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div class="card">
                <div class="card-body">
                    <div class="empty-state">
                        <div class="empty-icon">📨</div>
                        <h4>Belum Ada Surat</h4>
                        <p>Surat yang telah diinput akan ditampilkan di sini dalam tampilan grid.</p>
                        <a href="surat_masuk.php" class="btn btn-primary">+ Tambah Surat Masuk</a>
                        <a href="surat_keluar.php" class="btn btn-success">+ Tambah Surat Keluar</a>
                    </div>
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