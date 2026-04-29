<?php
require_once 'config.php';

$error = '';
$success = '';

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Ambil & sanitasi input
    $jenis      = $_POST['jenis'] ?? '';
    $no_surat   = trim($_POST['no_surat'] ?? '');
    $tanggal    = $_POST['tanggal'] ?? '';
    $pihak      = trim($_POST['pihak'] ?? ''); // pengirim / tujuan
    $perihal    = trim($_POST['perihal'] ?? '');
    $ringkasan  = trim($_POST['ringkasan'] ?? '');

    // 2. Validasi form dasar
    if (empty($jenis) || !in_array($jenis, ['masuk', 'keluar'])) {
        $error = "Jenis surat tidak valid.";
    } elseif (empty($no_surat) || empty($tanggal) || empty($pihak) || empty($perihal)) {
        $error = "Harap isi semua field yang wajib diisi.";
    } elseif (!isset($_FILES['foto_surat']) || $_FILES['foto_surat']['error'] !== UPLOAD_ERR_OK) {
        $error = "Gagal mengupload file. Pastikan file dipilih dan ukuran sesuai.";
    } else {
        // 3. Validasi File
        $file       = $_FILES['foto_surat'];
        $allowedMime = ['image/jpeg', 'image/jpg', 'image/png', 'application/pdf'];
        $maxSize    = 5 * 1024 * 1024; // 5MB

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mime, $allowedMime)) {
            $error = "Format file tidak didukung. Gunakan JPG, PNG, atau PDF.";
        } elseif ($file['size'] > $maxSize) {
            $error = "Ukuran file melebihi batas maksimal 5MB.";
        } else {
            // 4. Generate nama file aman
            $ext = match ($mime) {
                'image/jpeg', 'image/jpg' => 'jpg',
                'image/png'               => 'png',
                'application/pdf'         => 'pdf'
            };
            $prefix   = strtoupper($jenis === 'masuk' ? 'SM' : 'SK');
            $filename = $prefix . '_' . date('Ymd') . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
            $target   = UPLOAD_DIR . $filename;

            // 5. Pindahkan file
            if (move_uploaded_file($file['tmp_name'], $target)) {
                // 6. Simpan ke database (Prepared Statement)
                $table = $jenis === 'masuk' ? 'surat_masuk' : 'surat_keluar';
                $status = $jenis === 'masuk' ? 'Belum Diproses' : 'Draft';

                $stmt = $conn->prepare("INSERT INTO $table (no_surat, tanggal_terima, tanggal_surat, pengirim, perihal, ringkasan, status, foto_surat) 
                                        VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                
                // Mapping field (surat_keluar pakai 'tujuan' di kolom ke-4, tapi kita sesuaikan dengan query di atas)
                // Untuk simplicity & keamanan, kita pakai query terpisah
                if ($jenis === 'masuk') {
                    $stmt = $conn->prepare("INSERT INTO surat_masuk (no_surat, tanggal_terima, tanggal_surat, pengirim, perihal, ringkasan, status, foto_surat) 
                                            VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                } else {
                    $stmt = $conn->prepare("INSERT INTO surat_keluar (no_surat, tanggal_kirim, tanggal_surat, tujuan, perihal, ringkasan, status, foto_surat) 
                                            VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                }

                $stmt->bind_param("ssssssss", $no_surat, $tanggal, $tanggal, $pihak, $perihal, $ringkasan, $status, $filename);

                if ($stmt->execute()) {
                    $success = "✅ Surat berhasil diupload dan tersimpan di database!";
                    // Reset form setelah sukses
                    $_POST = [];
                    $no_surat = $tanggal = $pihak = $perihal = $ringkasan = '';
                } else {
                    $error = "❌ Gagal menyimpan data: " . $stmt->error;
                    @unlink($target); // Hapus file jika DB gagal
                }
                $stmt->close();
            } else {
                $error = "❌ Gagal memindahkan file ke server.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Surat - Manajemen Surat</title>
    <style>
        :root {
            --primary: #2563eb; --primary-dark: #1d4ed8; --gray-100: #f1f5f9; --gray-200: #e2e8f0;
            --gray-500: #64748b; --gray-700: #334155; --danger: #dc2626; --success: #16a34a;
            --radius: 10px; --shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', system-ui, sans-serif; }
        body { background: var(--gray-100); color: var(--gray-700); padding: 40px 20px; }
        .container { max-width: 750px; margin: 0 auto; background: #fff; padding: 30px; border-radius: var(--radius); box-shadow: var(--shadow); }
        h2 { margin-bottom: 20px; color: var(--gray-700); border-bottom: 2px solid var(--gray-200); padding-bottom: 10px; }
        
        .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; font-weight: 500; }
        .alert-success { background: #dcfce7; color: var(--success); border-left: 4px solid var(--success); }
        .alert-error { background: #fee2e2; color: var(--danger); border-left: 4px solid var(--danger); }

        .form-group { margin-bottom: 18px; }
        .form-label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 14px; }
        .form-control { width: 100%; padding: 10px 14px; border: 1px solid var(--gray-200); border-radius: 8px; font-size: 14px; transition: 0.2s; }
        .form-control:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(37,99,235,0.15); }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        @media(max-width:600px) { .form-row { grid-template-columns: 1fr; } }

        .upload-area {
            border: 2px dashed var(--gray-200); border-radius: var(--radius); padding: 30px;
            text-align: center; cursor: pointer; transition: 0.2s; background: #fafafa; position: relative;
        }
        .upload-area:hover, .upload-area.dragover { border-color: var(--primary); background: #eff6ff; }
        .upload-area input[type="file"] { position: absolute; inset: 0; opacity: 0; cursor: pointer; }
        .upload-icon { font-size: 32px; margin-bottom: 8px; color: var(--gray-500); }
        .upload-text { font-weight: 600; margin-bottom: 4px; }
        .upload-hint { font-size: 12px; color: var(--gray-500); }

        .preview-container { margin-top: 12px; display: flex; flex-wrap: wrap; gap: 10px; }
        .preview-item { width: 100px; height: 100px; border-radius: 8px; overflow: hidden; position: relative; border: 1px solid var(--gray-200); }
        .preview-item img { width: 100%; height: 100%; object-fit: cover; }
        .preview-item .remove { position: absolute; top: 4px; right: 4px; background: var(--danger); color: #fff; border: none; width: 20px; height: 20px; border-radius: 50%; cursor: pointer; font-size: 12px; display: flex; align-items: center; justify-content: center; }

        .btn { display: inline-flex; align-items: center; gap: 6px; padding: 10px 20px; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: 0.2s; font-size: 14px; }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-reset { background: var(--gray-200); color: var(--gray-700); }
        .btn-reset:hover { background: #cbd5e1; }
        .btn-group { display: flex; gap: 10px; margin-top: 10px; }
    </style>
</head>
<body>

<div class="container">
    <h2>📤 Upload Surat Masuk / Keluar</h2>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" id="uploadForm">
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Jenis Surat <span style="color:var(--danger)">*</span></label>
                <select name="jenis" id="jenisSelect" class="form-control" required>
                    <option value="">-- Pilih Jenis --</option>
                    <option value="masuk" <?= (($_POST['jenis'] ?? '') == 'masuk') ? 'selected' : '' ?>>📥 Surat Masuk</option>
                    <option value="keluar" <?= (($_POST['jenis'] ?? '') == 'keluar') ? 'selected' : '' ?>>📤 Surat Keluar</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">No. Surat <span style="color:var(--danger)">*</span></label>
                <input type="text" name="no_surat" class="form-control" value="<?= htmlspecialchars($_POST['no_surat'] ?? '') ?>" placeholder="Contoh: SM/001/2024" required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label" id="pihakLabel">Pengirim <span style="color:var(--danger)">*</span></label>
                <input type="text" name="pihak" class="form-control" value="<?= htmlspecialchars($_POST['pihak'] ?? '') ?>" placeholder="Nama instansi/pengirim" required>
            </div>
            <div class="form-group">
                <label class="form-label">Tanggal Surat <span style="color:var(--danger)">*</span></label>
                <input type="date" name="tanggal" class="form-control" value="<?= $_POST['tanggal'] ?? date('Y-m-d') ?>" required>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Perihal <span style="color:var(--danger)">*</span></label>
            <input type="text" name="perihal" class="form-control" value="<?= htmlspecialchars($_POST['perihal'] ?? '') ?>" placeholder="Judul/Perihal surat" required>
        </div>

        <div class="form-group">
            <label class="form-label">Ringkasan</label>
            <textarea name="ringkasan" class="form-control" rows="3" placeholder="Isi ringkas surat..."><?= htmlspecialchars($_POST['ringkasan'] ?? '') ?></textarea>
        </div>

        <div class="form-group">
            <label class="form-label">Upload File Surat <span style="color:var(--danger)">*</span></label>
            <div class="upload-area" id="dropArea">
                <div class="upload-icon">📁</div>
                <div class="upload-text">Drag & Drop atau Klik untuk pilih file</div>
                <div class="upload-hint">Format: JPG, PNG, PDF | Maks: 5MB</div>
                <input type="file" name="foto_surat" id="fileInput" accept="image/jpeg,image/png,image/jpg,application/pdf" required>
            </div>
            <div class="preview-container" id="previewContainer"></div>
        </div>

        <div class="btn-group">
            <button type="submit" class="btn btn-primary">💾 Upload & Simpan</button>
            <button type="reset" class="btn btn-reset" onclick="resetPreview()">🔄 Reset</button>
        </div>
    </form>
</div>

<script>
    // Dynamic Label
    const jenisSelect = document.getElementById('jenisSelect');
    const pihakLabel  = document.getElementById('pihakLabel');
    jenisSelect.addEventListener('change', () => {
        pihakLabel.innerHTML = jenisSelect.value === 'masuk' 
            ? 'Pengirim <span style="color:var(--danger)">*</span>' 
            : 'Tujuan <span style="color:var(--danger)">*</span>';
    });

    // Drag & Drop Visual
    const dropArea = document.getElementById('dropArea');
    const fileInput = document.getElementById('fileInput');
    ['dragenter', 'dragover'].forEach(e => dropArea.addEventListener(e, e => { e.preventDefault(); dropArea.classList.add('dragover'); }));
    ['dragleave', 'drop'].forEach(e => dropArea.addEventListener(e, e => { e.preventDefault(); dropArea.classList.remove('dragover'); }));
    dropArea.addEventListener('drop', e => {
        fileInput.files = e.dataTransfer.files;
        handleFileSelect(e.dataTransfer.files);
    });

    // Preview Handler
    fileInput.addEventListener('change', () => handleFileSelect(fileInput.files));

    function handleFileSelect(files) {
        const container = document.getElementById('previewContainer');
        container.innerHTML = '';
        if (files.length === 0) return;

        const file = files[0];
        const isValid = file.type.match(/image\/(jpeg|jpg|png)|application\/pdf/);
        if (!isValid) {
            alert('Format file tidak didukung. Gunakan JPG, PNG, atau PDF.');
            fileInput.value = '';
            return;
        }
        if (file.size > 5 * 1024 * 1024) {
            alert('Ukuran file melebihi 5MB.');
            fileInput.value = '';
            return;
        }

        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = e => {
                container.innerHTML = `
                    <div class="preview-item">
                        <img src="${e.target.result}" alt="Preview">
                        <button type="button" class="remove" onclick="clearFile()">×</button>
                    </div>`;
            };
            reader.readAsDataURL(file);
        } else {
            container.innerHTML = `
                <div class="preview-item" style="display:flex;align-items:center;justify-content:center;background:#f1f5f9;">
                    <span style="font-size:24px;">📄</span>
                    <button type="button" class="remove" onclick="clearFile()">×</button>
                </div>
                <div style="margin-top:8px;font-size:13px;color:#64748b;">${file.name}</div>`;
        }
    }

    function clearFile() {
        fileInput.value = '';
        document.getElementById('previewContainer').innerHTML = '';
    }

    function resetPreview() {
        clearFile();
        setTimeout(() => lokasiSelect.dispatchEvent(new Event('change')), 0);
    }
</script>
</body>
</html>