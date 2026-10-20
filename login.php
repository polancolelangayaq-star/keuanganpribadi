<?php
session_start();

// Jika sudah login, arahkan ke dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Catatan Keuangan Pribadi</title>

    <!-- Hubungkan CSS -->
    <link rel="stylesheet" href="./login.css">
</head>

<body>

<div class="login-container">

    <!-- BAGIAN KIRI -->
    <div class="login-left">

        <div class="logo">
            💰
        </div>

        <h1>Kelola Keuangan<br>Lebih Teratur</h1>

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

            <h2>Selamat Datang 👋</h2>

            <p class="login-subtitle">
                Silakan masuk ke akun Anda
            </p>

            <!-- Form Login -->
            <form action="proses_login.php" method="POST">

                <!-- Email -->
                <div class="form-group">
                    <label for="email">Email</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Masukkan email Anda"
                        required
                    >
                </div>


                <!-- Password -->
                <div class="form-group">

                    <div class="password-label">
                        <label for="password">Password</label>

                        <a href="lupa_password.php">
                            Lupa password?
                        </a>
                    </div>

                    <div class="password-box">

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan password"
                            required
                        >

                        <button
                            type="button"
                            class="show-password"
                            onclick="togglePassword()"
                        >
                            👁
                        </button>

                    </div>

                </div>


                <!-- Tombol Login -->
                <button type="submit" class="login-button">
                    Masuk
                </button>

            </form>


            <!-- Register -->
            <div class="register-text">

                Belum memiliki akun?

                <a href="registrasi.php">
                    Daftar sekarang
                </a>

            </div>


            <!-- Security -->
            <div class="security">

                🔒 Data Anda dilindungi dengan sistem keamanan.

            </div>

        </div>

    </div>

</div>


<!-- JavaScript untuk melihat password -->
<script>

function togglePassword() {

    const password = document.getElementById("password");

    if (password.type === "password") {

        password.type = "text";

    } else {

        password.type = "password";

    }

}

</script>

</body>
</html>