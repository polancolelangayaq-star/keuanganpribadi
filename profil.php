<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once "koneksi.php";

$user_id = (int) $_SESSION["user_id"];
$sukses = "";
$gagal = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $aksi = $_POST["aksi"] ?? "";

    if ($aksi === "update_akun") {
        $nama_input = trim($_POST["nama"] ?? "");
        $email_input = trim($_POST["email"] ?? "");

        if ($nama_input === "" || $email_input === "") {
            $gagal = "Nama lengkap dan email tidak boleh kosong.";
        } elseif (!filter_var($email_input, FILTER_VALIDATE_EMAIL)) {
            $gagal = "Format email tidak valid.";
        } else {
            $stmt = mysqli_prepare($conn, "UPDATE users SET nama = ?, email = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "ssi", $nama_input, $email_input, $user_id);
            if (mysqli_stmt_execute($stmt)) {
                $_SESSION["nama"] = $nama_input;
                $_SESSION["email"] = $email_input;
                $sukses = "Informasi akun berhasil disimpan.";
            } else {
                $gagal = "Gagal memperbarui informasi akun.";
            }
        }
    } elseif ($aksi === "ganti_password") {
        $pass_baru = $_POST["password_baru"] ?? "";
        $pass_konfirmasi = $_POST["password_konfirmasi"] ?? "";

        if (strlen($pass_baru) < 6) {
            $gagal = "Password baru minimal 6 karakter.";
        } elseif ($pass_baru !== $pass_konfirmasi) {
            $gagal = "Konfirmasi password baru tidak cocok.";
        } else {
            $hash_baru = password_hash($pass_baru, PASSWORD_DEFAULT);
            $stmt_pw = mysqli_prepare($conn, "UPDATE users SET password = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt_pw, "si", $hash_baru, $user_id);
            if (mysqli_stmt_execute($stmt_pw)) {
                $sukses = "Password berhasil diperbarui.";
            } else {
                $gagal = "Gagal mengganti password.";
            }
        }
    }
}

$nama_tampil = $_SESSION["nama"] ?? "Pengguna";
$email_tampil = $_SESSION["email"] ?? "";

$stmt_get = mysqli_prepare($conn, "SELECT nama, email FROM users WHERE id = ? LIMIT 1");
mysqli_stmt_bind_param($stmt_get, "i", $user_id);
mysqli_stmt_execute($stmt_get);
$res_get = mysqli_stmt_get_result($stmt_get);
if ($u = mysqli_fetch_assoc($res_get)) {
    $nama_tampil = $u["nama"] ?? $nama_tampil;
    $email_tampil = $u["email"] ?? $email_tampil;
}

$inisial = strtoupper(mb_substr($nama_tampil, 0, 1, "UTF-8") ?: "U");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Akun - Catatan Keuangan</title>
    <link rel="stylesheet" href="profil.css">
</head>
<body>
<div class="profile-wrapper">
    <div class="top-bar">
        <h1>Pengaturan Profil</h1>
        <div class="nav-pills">
            <a href="dashboard.php">Dashboard</a>
            <a href="transaksi.php">Transaksi</a>
            <a href="kategori.php">Kategori</a>
            <a href="laporan.php">Laporan</a>
            <a href="logout.php" class="logout-pill">Logout</a>
        </div>
    </div>

    <?php if ($sukses !== ""): ?>
        <div class="notif ok"><?= htmlspecialchars($sukses); ?></div>
    <?php endif; ?>
    <?php if ($gagal !== ""): ?>
        <div class="notif err"><?= htmlspecialchars($gagal); ?></div>
    <?php endif; ?>

    <div class="profile-grid">
        <aside class="identity-card">
            <div class="avatar-circle"><?= htmlspecialchars($inisial); ?></div>
            <h2><?= htmlspecialchars($nama_tampil); ?></h2>
            <p class="email-text"><?= htmlspecialchars($email_tampil); ?></p>
            <div class="meta-box">
                <div><strong>ID Pengguna:</strong> #<?= $user_id; ?></div>
                <div><strong>Status Sesi:</strong> Aktif</div>
            </div>
        </aside>

        <div class="settings-stack">
            <section class="settings-card">
                <h3>Ubah Data Akun</h3>
                <form method="POST">
                    <input type="hidden" name="aksi" value="update_akun">
                    <div class="input-group">
                        <label for="nama">Nama Lengkap</label>
                        <input type="text" id="nama" name="nama" value="<?= htmlspecialchars($nama_tampil); ?>" required>
                    </div>
                    <div class="input-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="<?= htmlspecialchars($email_tampil); ?>" required>
                    </div>
                    <button type="submit" class="btn-primary">Simpan Profil</button>
                </form>
            </section>
        </div>
    </div>
</div>
</body>
</html>