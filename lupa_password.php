<?php
session_start();

// Jika sudah login, arahkan ke dashboard
if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Lupa Password - Catatan Keuangan Pribadi</title>

    <link rel="stylesheet" href="./login.css">
</head>

<body>

<div class="login-container">

    <!-- BAGIAN KIRI -->
    <div class="login-left">

        <div class="logo">
            💰
        </div>

        <h1>
            Kelola Keuangan<br>
            Lebih Teratur
        </h1>

        <p>
            Catat dan pantau keuangan pribadi Anda
            dengan mudah menggunakan aplikasi
            Catatan Keuangan Pribadi.
        </p>

        <div class="features">

            <div class="feature">
                <span>✓</span>
                <p>Catat pemasukan dan pengeluaran</p>
            </div>

            <div class="feature">
                <span>✓</span>
                <p>Kelola kategori transaksi</p>
            </div>

            <div class="feature">
                <span>✓</span>
                <p>Pantau kondisi keuangan</p>
            </div>

            <div class="feature">
                <span>✓</span>
                <p>Laporan keuangan yang mudah dipahami</p>
            </div>

        </div>

    </div>


    <!-- BAGIAN KANAN -->
    <div class="login-right">

        <div class="login-box">

            <h2>Lupa Password 🔑</h2>

            <p class="login-subtitle">
                Masukkan email yang terdaftar
                pada akun Anda.
            </p>

            <?php if (isset($_GET["error"])): ?>

                <div
                    style="
                        color: #b91c1c;
                        background: #fee2e2;
                        padding: 10px;
                        border-radius: 8px;
                        margin-bottom: 15px;
                    "
                >
                    <?= htmlspecialchars($_GET["error"]) ?>
                </div>

            <?php endif; ?>


            <form
                action="proses_lupa_password.php"
                method="POST"
            >

                <div class="form-group">

                    <label for="email">
                        Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Masukkan email Anda"
                        required
                    >

                </div>


                <button
                    type="submit"
                    class="login-button"
                >
                    Kirim Link Reset
                </button>

            </form>


            <div class="register-text">

                <a href="login.php">
                    ← Kembali ke Login
                </a>

            </div>


            <div class="security">
                🔒 Data Anda dilindungi dengan sistem keamanan.
            </div>

        </div>

    </div>

</div>

</body>
</html>
```
