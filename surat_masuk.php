<?php
require_once 'config.php';

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_masuk'])) {
    $no_surat = $conn->real_escape_string($_POST['no_surat']);
    $tanggal_terima = $conn->real_escape_string($_POST['tanggal_terima']);
    $tanggal_surat = $conn->real_escape_string($_POST['tanggal_surat']);
    $pengirim = $conn->real_escape_string($_POST['pengirim']);
    $perihal = $conn->real_escape_string($_POST['perihal']);
    $ringkasan = $conn->real_escape_string($_POST['ringkasan']);
    $status = $conn->real_escape_string($_POST['status']);

    // Handle file upload
    $foto_surat = '';
    if (isset($_FILES['foto_surat']) && $_FILES['foto_surat']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'pdf'];
        $ext = strtolower(pathinfo($_FILES['foto_surat']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $filename = 'SM_' . time() . '_' . uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['foto_surat']['tmp_name'], UPLOAD_DIR . $filename);
            $foto_surat = $filename;
        }
    }

    if (isset($_POST['edit_id']) && $_POST['edit_id'] > 0) {
        $edit_id = (int)$_POST['edit_id'];
        $sql = "UPDATE surat_masuk SET no_surat='$no_surat', tanggal_terima='$tanggal_terima',
                tanggal_surat='$tanggal_surat', pengirim='$pengirim', perihal='$perihal',
                ringkasan='$ringkasan', status='$status'";
        if ($foto_surat) $sql .= ", foto_surat='$foto_surat'";
        $sql .= " WHERE id=$edit_id";
    } else {
        $sql = "INSERT INTO surat_masuk (no_surat, tanggal_terima, tanggal_surat, pengirim, perihal, ringkasan, status, foto_surat)
                VALUES ('$no_surat', '$tanggal_terima', '$tanggal_surat', '$pengirim', '$perihal', '$ringkasan', '$status', '$foto_surat')";
    }

    if ($conn->query($sql)) {
        header("Location: surat_masuk.php?msg=" . (isset($_POST['edit_id']) ? "updated" : "success"));
        exit;
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    // Delete photo file
    $result = $conn->query("SELECT foto_surat FROM surat_masuk WHERE id=$id");
    if ($result && $row = $result->fetch_assoc()) {
        if ($row['foto_surat'] && file_exists(UPLOAD_DIR . $row['foto_surat'])) {
            unlink(UPLOAD_DIR . $row['foto_surat']);
        }
    }
    $conn->query("DELETE FROM surat_masuk WHERE id=$id");
    header("Location: surat_masuk.php?msg=deleted");
    exit;
}

// Edit mode
$editData = null;
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $result = $conn->query("SELECT * FROM surat_masuk WHERE id=$editId");
    $editData = $result->fetch_assoc();
}

// Pagination
$perPage = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $perPage;

// Filter
$filter = isset($_GET['filter']) ? $_GET['filter'] : '';
$whereClause = '';
if ($filter) {
    $filter = $conn->real_escape_string($filter);
    $whereClause = "WHERE no_surat LIKE '%$filter%' OR pengirim LIKE '%$filter%' OR perihal LIKE '%$filter%'";
}

$totalResult = $conn->query("SELECT COUNT(*) as total FROM surat_masuk $whereClause");
$total = $totalResult->fetch_assoc()['total'];
$totalPages = ceil($total / $perPage);

$suratMasuk = $conn->query("SELECT * FROM surat_masuk $whereClause ORDER BY created_at DESC LIMIT $perPage OFFSET $offset");
$page = 'surat_masuk';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Masuk - Manajemen Surat</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="logo">
                <div class="logo-icon">📨</div>
                <div><div>SuratApp</div><div class="subtitle">Manajemen Surat</div></div>
            </div>
        </div>
        <nav class="sidebar-nav">
            <div class="nav-section">
                <div class="nav-section-title">Menu Utama</div>
                <a href="index.php" class="nav-item"><span class="icon">📊</span><span>Dashboard</span></a>
            </div>
            <div class="nav-section">
                <div class="nav-section-title">Manajemen Surat</div>
                <a href="surat_masuk.php" class="nav-item active"><span class="icon">📥</span><span>Surat Masuk</span></a>
                <a href="surat_keluar.php" class="nav-item"><span class="icon">📤</span><span>Surat Keluar</span></a>
                <a href="upload.php" class="nav-item"><span class="icon">📎</span><span>Upload Surat</span></a>
            </div>
            <div class="nav-section">
                <div class="nav-section-title">Fitur</div>
                <a href="cari_surat.php" class="nav-item"><span class="icon">🔍</span><span>Cari Surat</span></a>
                <a href="display_surat.php" class="nav-item"><span class="icon">👁️</span><span>Display Surat</span></a>
            </div>
        </nav>
    </aside>

    <div class="main-content">
        <header class="topbar">
            <div class="topbar-left">
                <button class="menu-toggle" onclick="document.getElementById('sidebar').classList.toggle('show')">☰</button>
                <div>
                    <div class="page-title">Surat Masuk</div>
                    <div class="breadcrumb"><a href="index.php">Home</a> / Surat Masuk</div>
                </div>
            </div>
            <div class="topbar-right">
                <button class="topbar-btn" title="Notifikasi">🔔<span class="notification-dot"></span></button>
                <div class="user-profile">
                    <div class="user-avatar">AD</div>
                    <div class="user-info">
                        <div class="user-name">Administrator</div>
                        <div class="user-role">Super Admin</div>
                    </div>
                </div>
            </div>
        </header>

        <div class="content">
            <?php if (isset($_GET['msg'])): ?>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const msg = '<?= $_GET['msg'] ?>';
                    if (msg === 'success') showToast('Surat masuk berhasil ditambahkan!');
                    else if (msg === 'updated') showToast('Surat masuk berhasil diperbarui!');
                    else if (msg === 'deleted') showToast('Surat masuk berhasil dihapus!', 'error');
                });
            </script>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    <h3>📥 Data Surat Masuk (<?= $total ?> total)</h3>
                    <div class="btn-group">
                        <div class="search-box">
                            <span class="search-icon">🔍</span>
                            <input type="text" id="searchInput" placeholder="Cari surat...">
                        </div>
                        <button class="btn btn-primary" onclick="openModal('addMasukModal')">+ Tambah Surat</button>
                        <button class="btn btn-outline" onclick="printPage()">🖨️ Cetak</button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="dataTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>No. Surat</th>
                                    <th>Tgl Terima</th>
                                    <th>Tgl Surat</th>
                                    <th>Pengirim</th>
                                    <th>Perihal</th>
                                    <th>Status</th>
                                    <th>Foto</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = $offset + 1; while($row = $suratMasuk->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><span class="no-surat"><?= htmlspecialchars($row['no_surat']) ?></span></td>
                                    <td><?= date('d/m/Y', strtotime($row['tanggal_terima'])) ?></td>
                                    <td><?= date('d/m/Y', strtotime($row['tanggal_surat'])) ?></td>
                                    <td><?= htmlspecialchars($row['pengirim']) ?></td>
                                    <td class="perihal"><?= htmlspecialchars($row['perihal']) ?></td>
                                    <td>
                                        <span class="badge badge-<?= match($row['status']){'Selesai'=>'success','Diproses'=>'warning',default=>'danger'} ?>">
                                            <span class="badge-dot"></span><?= $row['status'] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($row['foto_surat']): ?>
                                            <span class="badge badge-success">📷 Ada</span>
                                        <?php else: ?>
                                            <span class="badge badge-info">Tidak</span>
                                        <?php endif; ?>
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

                    <?php if ($totalPages > 1): ?>
                    <div class="pagination">
                        <a class="page-link <?= $page <= 1 ? 'disabled' : '' ?>" href="?page=<?= $page-1 ?><?= $filter ? '&filter='.$filter : '' ?>">←</a>
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <a class="page-link <?= $i == $page ? 'active' : '' ?>" href="?page=<?= $i ?><?= $filter ? '&filter='.$filter : '' ?>"><?= $i ?></a>
                        <?php endfor; ?>
                        <a class="page-link <?= $page >= $totalPages ? 'disabled' : '' ?>" href="?page=<?= $page+1 ?><?= $filter ? '&filter='.$filter : '' ?>">→</a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- ADD/EDIT MODAL -->
    <div class="modal-overlay" id="addMasukModal">
        <div class="modal">
            <div class="modal-header">
                <h3><?= $editData ? '✏️ Edit Surat Masuk' : '📥 Tambah Surat Masuk' ?></h3>
                <button class="modal-close" onclick="closeModal('addMasukModal'); window.location='surat_masuk.php'">×</button>
            </div>
            <form method="POST" enctype="multipart/form-data" class="needs-validation">
                <div class="modal-body">
                    <input type="hidden" name="edit_id" value="<?= $editData['id'] ?? '' ?>">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">No. Surat <span class="required">*</span></label>
                            <input type="text" name="no_surat" class="form-control" required
                                   value="<?= htmlspecialchars($editData['no_surat'] ?? '') ?>"
                                   placeholder="Contoh: SM/001/2024">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Status <span class="required">*</span></label>
                            <select name="status" class="form-control" required>
                                <option value="Belum Diproses" <?= ($editData['status'] ?? '') == 'Belum Diproses' ? 'selected' : '' ?>>Belum Diproses</option>
                                <option value="Diproses" <?= ($editData['status'] ?? '') == 'Diproses' ? 'selected' : '' ?>>Diproses</option>
                                <option value="Selesai" <?= ($editData['status'] ?? '') == 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Tanggal Terima <span class="required">*</span></label>
                            <input type="date" name="tanggal_terima" class="form-control" required
                                   value="<?= $editData['tanggal_terima'] ?? '' ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Tanggal Surat <span class="required">*</span></label>
                            <input type="date" name="tanggal_surat" class="form-control" required
                                   value="<?= $editData['tanggal_surat'] ?? '' ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Pengirim <span class="required">*</span></label>
                        <input type="text" name="pengirim" class="form-control" required
                               value="<?= htmlspecialchars($editData['pengirim'] ?? '') ?>"
                               placeholder="Nama pengirim surat">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Perihal <span class="required">*</span></label>
                        <input type="text" name="perihal" class="form-control" required
                               value="<?= htmlspecialchars($editData['perihal'] ?? '') ?>"
                               placeholder="Perihal surat">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Ringkasan</label>
                        <textarea name="ringkasan" class="form-control" rows="3"
                                  placeholder="Ringkasan isi surat..."><?= htmlspecialchars($editData['ringkasan'] ?? '') ?></textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Upload Foto Surat</label>
                        <div class="upload-area">
                            <div class="upload-icon">📷</div>
                            <div class="upload-text">Klik atau drag & drop foto surat</div>
                            <div class="upload-hint">Format: JPG, PNG, PDF (Maks. 5MB)</div>
                            <input type="file" name="foto_surat" accept="image/*,.pdf">
                        </div>
                        <?php if ($editData && $editData['foto_surat']): ?>
                        <div class="preview-container">
                            <div class="preview-item">
                                <img src="uploads/<?= htmlspecialchars($editData['foto_surat']) ?>" alt="Foto Surat">
                            </div>
                        </div>
                        <p class="form-hint">Foto saat ini: <?= htmlspecialchars($editData['foto_surat']) ?></p>
                        <?php endif; ?>
                        <div class="preview-container"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline" onclick="closeModal('addMasukModal'); window.location='surat_masuk.php'">Batal</button>
                    <button type="submit" name="save_masuk" class="btn btn-primary">💾 Simpan</button>
                </div>
            </form>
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
    // Auto open modal if editing
    <?php if ($editData): ?>
    document.addEventListener('DOMContentLoaded', function() {
        openModal('addMasukModal');
    });
    <?php endif; ?>

    function viewSurat(type, id) {
        fetch('view_surat.php?type=' + type + '&id=' + id)
            .then(response => response.text())
            .then(data => {
                document.getElementById('modalTitle').textContent = '📥 Detail Surat Masuk';
                document.getElementById('modalBody').innerHTML = data;
                openModal('viewSuratModal');
            })
            .catch(error => {
                document.getElementById('modalBody').innerHTML = '<p style="color:var(--danger)">Gagal memuat data.</p>';
                openModal('viewSuratModal');
            });
    }
    </script>
</body>
</html>