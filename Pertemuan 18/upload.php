<?php
$pesan = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_FILES['berkas'])) {
        $error = $_FILES['berkas']['error'];

        if ($error === UPLOAD_ERR_OK) {
            $namaFile = basename($_FILES['berkas']['name']);
            $tujuan = __DIR__ . '/uploads/' . $namaFile;

            if (move_uploaded_file($_FILES['berkas']['tmp_name'], $tujuan)) {
                $pesan = "Upload berhasil! Disimpan di uploads/$namaFile";
            } else {
                $pesan = "Gagal memindahkan file ke folder uploads.";
            }
        } elseif ($error === UPLOAD_ERR_INI_SIZE || $error === UPLOAD_ERR_FORM_SIZE) {
            $pesan = "Gagal upload: ukuran file melebihi batas upload_max_filesize / post_max_size di php.ini.";
        } else {
            $pesan = "Upload gagal (kode error: $error).";
        }
    } else {
        $pesan = "Ukuran file melebihi post_max_size di php.ini.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Upload File - P18</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 650px; margin: 30px auto; padding: 0 20px; }
        .box { background: #f8fafc; border: 1px solid #cbd5e1; padding: 14px; border-radius: 8px; margin-bottom: 16px; }
        .msg { padding: 10px; background: #e0f2fe; border-left: 4px solid #0284c7; margin-bottom: 16px; }
        code { background: #e2e8f0; padding: 2px 5px; border-radius: 4px; }
    </style>
</head>
<body>
    <h2>Simulasi Upload File (P18)</h2>

    <div class="box">
        <strong>Batas PHP Server Saat Ini:</strong>
        <ul>
            <li><code>upload_max_filesize</code> = <?php echo ini_get('upload_max_filesize'); ?></li>
            <li><code>post_max_size</code> = <?php echo ini_get('post_max_size'); ?></li>
        </ul>
        <p><strong>Solusi di php.ini (contoh 80 MB):</strong><br>
        <code>upload_max_filesize = 80M</code><br>
        <code>post_max_size = 80M</code><br>
        Simpan lalu restart Apache.</p>
    </div>

    <?php if ($pesan !== ""): ?>
        <div class="msg"><?php echo htmlspecialchars($pesan); ?></div>
    <?php endif; ?>

    <form action="" method="post" enctype="multipart/form-data">
        <input type="file" name="berkas" required><br><br>
        <button type="submit">Upload</button>
    </form>
</body>
</html>
