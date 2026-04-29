<?php
require_once 'config.php';

$type = $_GET['type'] ?? '';
$id = (int)($_GET['id'] ?? 0);

if ($type === 'masuk') {
    $result = $conn->query("SELECT * FROM surat_masuk WHERE id=$id");
} else {
    $result = $conn->query("SELECT * FROM surat_keluar WHERE id=$id");
}

if ($result && $row = $result->fetch_assoc()):
?>
<div class="view-surat-detail">
    <div class="view-row">
        <div class="view-label">No. Surat</div>
        <div class="view-value"><strong><?= htmlspecialchars($row['no_surat']) ?></strong></div>
    </div>

    <?php if ($type === 'masuk'): ?>
    <div class="view-row">
        <div class="view-label">Tanggal Terima</div>
        <div class="view-value"><?= date('d F Y', strtotime($row['tanggal_terima'])) ?></div>
    </div>
    <div class="view-row">
        <div class="view-label">Pengirim</div>
        <div class="view-value"><?= htmlspecialchars($row['pengirim']) ?></div>
    </div>
    <?php else: ?>
    <div class="view-row">
        <div class="view-label">Tanggal Kirim</div>
        <div class="view-value"><?= date('d F Y', strtotime($row['tanggal_kirim'])) ?></div>
    </div>
    <div class="view-row">
        <div class="view-label">Tujuan</div>
        <div class="view-value"><?= htmlspecialchars($row['tujuan']) ?></div>
    </div>
    <?php endif; ?>

    <div class="view-row">
        <div class="view-label">Tanggal Surat</div>
        <div class="view-value"><?= date('d F Y', strtotime($row['tanggal_surat'])) ?></div>
    </div>
    <div class="view-row">
        <div class="view-label">Perihal</div>
        <div class="view-value"><strong><?= htmlspecialchars($row['perihal']) ?></strong></div>
    </div>
    <div class="view-row">
        <div class="view-label">Status</div>
        <div class="view-value">
            <span class="badge badge-<?= match($row['status']){
                'Selesai'=>'success','Diproses'=>'warning','Diterima'=>'success',
                'Dikirim'=>'warning','Belum Diproses'=>'danger','Draft'=>'primary',
                default=>'info'
            } ?>">
                <span class="badge-dot"></span><?= $row['status'] ?>
            </span>
        </div>
    </div>
    <div class="view-row">
        <div class="view-label">Ringkasan</div>
        <div class="view-value"><?= nl2br(htmlspecialchars($row['ringkasan'] ?? '-')) ?></div>
    </div>
    <div class="view-row">
        <div class="view-label">Diinput Pada</div>
        <div class="view-value"><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></div>
    </div>
</div>

<div class="surat-photo-container">
    <?php if ($row['foto_surat'] && file_exists(UPLOAD_DIR . $row['foto_surat'])): ?>
        <?php
        $ext = strtolower(pathinfo($row['foto_surat'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])):
        ?>
            <img src="uploads/<?= htmlspecialchars($row['foto_surat']) ?>" alt="Foto Surat <?= htmlspecialchars($row['no_surat']) ?>">
        <?php elseif ($ext === 'pdf'): ?>
            <iframe src="uploads/<?= htmlspecialchars($row['foto_surat']) ?>" style="width:100%;height:500px;border:1px solid var(--gray-200);border-radius:var(--radius-lg);"></iframe>
        <?php endif; ?>
    <?php else: ?>
        <div class="no-photo">
            <div style="font-size:48px;margin-bottom:12px;">📷</div>
            <div>Tidak ada foto surat</div>
        </div>
    <?php endif; ?>
</div>

<?php else: ?>
<p style="color:var(--danger);text-align:center;padding:40px;">Data surat tidak ditemukan.</p>
<?php endif; ?>