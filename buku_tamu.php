<?php
// ==========================================
// BUKU TAMU DIGITAL STITEK BONTANG
// Self-processing form dengan validasi sederhana
// ==========================================

// Variabel untuk menyimpan pesan error dan data yang sudah divalidasi
$errors = [];
$nama = $email = $pesan = "";
$dataTersimpan = false;

// Cek apakah form sudah disubmit (method POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Ambil data dari form, hilangkan spasi di awal/akhir
    $nama  = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pesan = trim($_POST['pesan'] ?? '');

    // ---------- VALIDASI SEDERHANA ----------
    // Cek apakah ada kolom yang kosong
    if (empty($nama)) {
        $errors[] = "Nama Lengkap tidak boleh kosong.";
    }
    if (empty($email)) {
        $errors[] = "Alamat Email tidak boleh kosong.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Validasi tambahan: format email harus benar
        $errors[] = "Format Alamat Email tidak valid.";
    }
    if (empty($pesan)) {
        $errors[] = "Pesan/Komentar tidak boleh kosong.";
    }

    // Jika tidak ada error, data dianggap valid
    if (empty($errors)) {
        $dataTersimpan = true;

        // Bersihkan data sebelum ditampilkan, mencegah XSS sederhana
        $namaAman  = htmlspecialchars($nama, ENT_QUOTES, 'UTF-8');
        $emailAman = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
        $pesanAman = htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8');
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Buku Tamu Digital STITEK Bontang</title>
<style>
    * {
        box-sizing: border-box;
    }

    body {
        font-family: 'Segoe UI', Arial, sans-serif;
        background: linear-gradient(135deg, #eef2f7, #dfe9f3);
        margin: 0;
        padding: 40px 20px;
        display: flex;
        justify-content: center;
    }

    .container {
        width: 100%;
        max-width: 600px;
    }

    header {
        text-align: center;
        margin-bottom: 30px;
    }

    header h1 {
        color: #1a3c6e;
        margin-bottom: 5px;
        font-size: 26px;
    }

    header p {
        color: #6b7a8f;
        margin: 0;
        font-size: 14px;
    }

    .card {
        background: #ffffff;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        margin-bottom: 25px;
    }

    .card h2 {
        margin-top: 0;
        color: #1a3c6e;
        font-size: 18px;
        border-bottom: 2px solid #eef2f7;
        padding-bottom: 10px;
    }

    label {
        display: block;
        margin-top: 15px;
        margin-bottom: 6px;
        font-weight: 600;
        color: #333;
        font-size: 14px;
    }

    input[type="text"],
    input[type="email"],
    textarea {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #cfd8e3;
        border-radius: 8px;
        font-size: 14px;
        font-family: inherit;
        transition: border 0.2s;
    }

    input[type="text"]:focus,
    input[type="email"]:focus,
    textarea:focus {
        outline: none;
        border-color: #1a3c6e;
    }

    textarea {
        resize: vertical;
        min-height: 100px;
    }

    button {
        margin-top: 20px;
        width: 100%;
        padding: 12px;
        background: #1a3c6e;
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s;
    }

    button:hover {
        background: #14305a;
    }

    .alert {
        padding: 14px 16px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .alert-error {
        background: #fdecea;
        color: #b3261e;
        border: 1px solid #f5c2bd;
    }

    .alert-error ul {
        margin: 5px 0 0 20px;
        padding: 0;
    }

    .alert-success {
        background: #e8f5e9;
        color: #256029;
        border: 1px solid #b7dfb9;
    }

    .result-item {
        margin-bottom: 12px;
    }

    .result-item span.label {
        display: block;
        font-size: 12px;
        text-transform: uppercase;
        color: #8a97a8;
        letter-spacing: 0.5px;
    }

    .result-item span.value {
        font-size: 15px;
        color: #222;
    }

    footer {
        text-align: center;
        font-size: 12px;
        color: #9aa5b1;
        margin-top: 20px;
    }
</style>
</head>
<body>

<div class="container">

    <header>
        <h1>📖 Buku Tamu Digital STITEK Bontang</h1>
        <p>Silakan tinggalkan pesan, kesan, atau komentar Anda di bawah ini</p>
    </header>

    <div class="card">
        <h2>Form Isi Buku Tamu</h2>

        <?php if (!empty($errors)) : ?>
            <div class="alert alert-error">
                <strong>Gagal mengirim pesan, mohon periksa kembali:</strong>
                <ul>
                    <?php foreach ($errors as $error) : ?>
                        <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if ($dataTersimpan) : ?>
            <div class="alert alert-success">
                ✅ Terima kasih! Pesan Anda berhasil dikirim.
            </div>
        <?php endif; ?>

        <!-- Form self-processing: action dikosongkan supaya submit ke halaman ini sendiri -->
        <form action="" method="POST">

            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap Anda"
                   value="<?php echo htmlspecialchars($nama, ENT_QUOTES, 'UTF-8'); ?>">

            <label for="email">Alamat Email</label>
            <input type="email" id="email" name="email" placeholder="contoh@email.com"
                   value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>">

            <label for="pesan">Pesan / Komentar</label>
            <textarea id="pesan" name="pesan" placeholder="Tulis pesan atau kesan Anda di sini..."><?php echo htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8'); ?></textarea>

            <button type="submit">Kirim Pesan</button>
        </form>
    </div>

    <?php if ($dataTersimpan) : ?>
        <div class="card">
            <h2>Data yang Baru Dikirim</h2>

            <div class="result-item">
                <span class="label">Nama Lengkap</span>
                <span class="value"><?php echo $namaAman; ?></span>
            </div>

            <div class="result-item">
                <span class="label">Alamat Email</span>
                <span class="value"><?php echo $emailAman; ?></span>
            </div>

            <div class="result-item">
                <span class="label">Pesan / Komentar</span>
                <span class="value"><?php echo nl2br($pesanAman); ?></span>
            </div>
        </div>
    <?php endif; ?>

    <footer>
        &copy; <?php echo date("Y"); ?> Buku Tamu Digital &mdash; STITEK Bontang
    </footer>

</div>

</body>
</html>