<?php
require_once 'config.php';

// Get counts
$resultMasuk = $conn->query("SELECT COUNT(*) as total FROM surat_masuk");
$totalMasuk = $resultMasuk->fetch_assoc()['total'];

$resultKeluar = $conn->query("SELECT COUNT(*) as total FROM surat_keluar");
$totalKeluar = $resultMasuk->fetch_assoc()['total'];
$totalKeluar = $conn->query("SELECT COUNT(*) as total FROM surat_keluar")->fetch_assoc()['total'];

$resultBelum = $conn->query("SELECT COUNT(*) as total FROM surat_masuk WHERE status='Belum Diproses'");
$totalBelum = $resultBelum->fetch_assoc()['total'];

$resultSelesai = $conn->query("SELECT COUNT(*) as total FROM surat_masuk WHERE status='Selesai'");
$totalSelesai = $resultSelesai->fetch_assoc()['total'];

// Recent surat masuk
$recentMasuk = $conn->query("SELECT * FROM surat_masuk ORDER BY created_at DESC LIMIT 5");
$recentKeluar = $conn->query("SELECT * FROM surat_keluar ORDER BY created_at DESC LIMIT 5");

$page = 'dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Manajemen Surat</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="logo">
                <div class="logo-icon">📨</div>
                <div>
                    <div>SuratApp</div>
                    <div class="subtitle">Manajemen Surat</div>
                </div>
            </div>
        </div>
        <nav class="sidebar-nav">
            <div class="nav-section">
                <div class="nav-section-title">Menu Utama</div>
                <a href="index.php" class="nav-item active">
                    <span class="icon">📊</span>
                    <span>Dashboard</span>
                </a>
            </div>
            <div class="nav-section">
                <div class="nav-section-title">Manajemen Surat</div>
                <a href="surat_masuk.php" class="nav-item">
                    <span class="icon">📥</span>
                    <span>Surat Masuk</span>
                    <span class="badge"><?= $totalMasuk ?></span>
                </a>
                <a href="surat_keluar.php" class="nav-item">
                    <span class="icon">📤</span>
                    <span>Surat Keluar</span>
                    <span class="badge" style="background:var(--success)"><?= $totalKeluar ?></span>
                </a>
                <a href="upload.php" class="nav-item">
                    <span class="icon">📎</span>
                    <span>Upload Surat</span>
                </a>
            </div>
            <div class="nav-section">
                <div class="nav-section-title">Fitur</div>
                <a href="cari_surat.php" class="nav-item">
                    <span class="icon">🔍</span>
                    <span>Cari Surat</span>
                </a>
                <a href="display_surat.php" class="nav-item">
                    <span class="icon">👁️</span>
                    <span>Display Surat</span>
                </a>
            </div>
        </nav>
    </aside>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <!-- TOP BAR -->
        <header class="topbar">
            <div class="topbar-left">
                <button class="menu-toggle" onclick="document.getElementById('sidebar').classList.toggle('show')">☰</button>
                <div>
                    <div class="page-title">Dashboard</div>
                    <div class="breadcrumb"><a href="index.php">Home</a> / Dashboard</div>
                </div>
            </div>
            <div class="topbar-right">
                <button class="topbar-btn" title="Notifikasi">
                    🔔
                    <span class="notification-dot"></span>
                </button>
                <div class="user-profile">
                    <div class="user-avatar">AD</div>
                    <div class="user-info">
                        <div class="user-name">Administrator</div>
                        <div class="user-role">Super Admin</div>
                    </div>
                </div>
            </div>
        </header>

        <!-- CONTENT -->
        <div class="content">
            <!-- STATS -->
            <div class="stats-grid">
                <div class="stat-card blue">
                    <div class="stat-header">
                        <div class="stat-icon">📥</div>
                        <span class="stat-trend up">↑ 12%</span>
                    </div>
                    <div class="stat-value"><?= $totalMasuk ?></div>
                    <div class="stat-label">Total Surat Masuk</div>
                </div>
                <div class="stat-card green">
                    <div class="stat-header">
                        <div class="stat-icon">📤</div>
                        <span class="stat-trend up">↑ 8%</span>
                    </div>
                    <div class="stat-value"><?= $totalKeluar ?></div>
                    <div class="stat-label">Total Surat Keluar</div>
                </div>
                <div class="stat-card orange">
                    <div class="stat-header">
                        <div class="stat-icon">⏳</div>
                        <span class="stat-trend down">↓ 3%</span>
                    </div>
                    <div class="stat-value"><?= $totalBelum ?></div>
                    <div class="stat-label">Belum Diproses</div>
                </div>
                <div class="stat-card red">
                    <div class="stat-header">
                        <div class="stat-icon">✅</div>
                        <span class="stat-trend up">↑ 15%</span>
                    </div>
                    <div class="stat-value"><?= $totalSelesai ?></div>
                    <div class="stat-label">Selesai Diproses</div>
                </div>
            </div>

            <!-- RECENT SURAT MASUK -->
            <div class="card">
                <div class="card-header">
                    <h3>📥 Surat Masuk Terbaru</h3>
                    <a href="surat_masuk.php" class="btn btn-outline btn-sm">Lihat Semua →</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>No. Surat</th>
                                    <th>Tanggal Terima</th>
                                    <th>Pengirim</th>
                                    <th>Perihal</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = $recentMasuk->fetch_assoc()): ?>
                                <tr>
                                    <td><span class="no-surat"><?= htmlspecialchars($row['no_surat']) ?></span></td>
                                    <td><?= date('d/m/Y', strtotime($row['tanggal_terima'])) ?></td>
                                    <td><?= htmlspecialchars($row['pengirim']) ?></td>
                                    <td class="perihal"><?= htmlspecialchars($row['perihal']) ?></td>
                                    <td>
                                        <?php
                                            $badgeClass = match($row['status']) {
                                                'Selesai' => 'success',
                                                'Diproses' => 'warning',
                                                default => 'danger'
                                            };
                                        ?>
                                        <span class="badge badge-<?= $badgeClass ?>">
                                            <span class="badge-dot"></span>
                                            <?= $row['status'] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-btns">
                                            <button class="action-btn view" title="Lihat" onclick="viewSurat('masuk', <?= $row['id'] ?>)">👁️</button>
                                            <a href="surat_masuk.php?edit=<?= $row['id'] ?>" class="action-btn edit" title="Edit">✏️</a>
                                            <button class="action-btn delete" title="Hapus" onclick="confirmDelete(<?= $row['id'] ?>, 'masuk')">🗑️</button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- RECENT SURAT KELUAR -->
            <div class="card">
                <div class="card-header">
                    <h3>📤 Surat Keluar Terbaru</h3>
                    <a href="surat_keluar.php" class="btn btn-outline btn-sm">Lihat Semua →</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>No. Surat</th>
                                    <th>Tanggal Kirim</th>
                                    <th>Tujuan</th>
                                    <th>Perihal</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = $recentKeluar->fetch_assoc()): ?>
                                <tr>
                                    <td><span class="no-surat"><?= htmlspecialchars($row['no_surat']) ?></span></td>
                                    <td><?= date('d/m/Y', strtotime($row['tanggal_kirim'])) ?></td>
                                    <td><?= htmlspecialchars($row['tujuan']) ?></td>
                                    <td class="perihal"><?= htmlspecialchars($row['perihal']) ?></td>
                                    <td>
                                        <?php
                                            $badgeClass = match($row['status']) {
                                                'Diterima' => 'success',
                                                'Dikirim' => 'warning',
                                                default => 'primary'
                                            };
                                        ?>
                                        <span class="badge badge-<?= $badgeClass ?>">
                                            <span class="badge-dot"></span>
                                            <?= $row['status'] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-btns">
                                            <button class="action-btn view" title="Lihat" onclick="viewSurat('keluar', <?= $row['id'] ?>)">👁️</button>
                                            <a href="surat_keluar.php?edit=<?= $row['id'] ?>" class="action-btn edit" title="Edit">✏️</a>
                                            <button class="action-btn delete" title="Hapus" onclick="confirmDelete(<?= $row['id'] ?>, 'keluar')">🗑️</button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- VIEW SURAT MODAL -->
    <div class="modal-overlay" id="viewSuratModal">
        <div class="modal">
            <div class="modal-header">
                <h3 id="modalTitle">Detail Surat</h3>
                <button class="modal-close" onclick="closeModal('viewSuratModal')">×</button>
            </div>
            <div class="modal-body" id="modalBody">
                <!-- Content loaded via AJAX -->
            </div>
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
            })
            .catch(error => {
                document.getElementById('modalBody').innerHTML = '<p style="color:var(--danger)">Gagal memuat data surat.</p>';
                openModal('viewSuratModal');
            });
    }
    </script>
</body>
</html>