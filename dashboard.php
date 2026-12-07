<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once "koneksi.php";

$nama = htmlspecialchars($_SESSION["nama"]);
$email = htmlspecialchars($_SESSION["email"]);

$user_id = $_SESSION["user_id"];

// Total pemasukan
$sql_pemasukan = "SELECT COALESCE(SUM(jumlah), 0) AS total
                  FROM transaksi
                  WHERE user_id = ?
                  AND jenis = 'pemasukan'";

$stmt_pemasukan = mysqli_prepare($conn, $sql_pemasukan);
mysqli_stmt_bind_param($stmt_pemasukan, "i", $user_id);
mysqli_stmt_execute($stmt_pemasukan);

$result_pemasukan = mysqli_stmt_get_result($stmt_pemasukan);
$data_pemasukan = mysqli_fetch_assoc($result_pemasukan);

$total_pemasukan = $data_pemasukan["total"];

// Total pengeluaran
$sql_pengeluaran = "SELECT COALESCE(SUM(jumlah), 0) AS total
                    FROM transaksi
                    WHERE user_id = ?
                    AND jenis = 'pengeluaran'";

$stmt_pengeluaran = mysqli_prepare($conn, $sql_pengeluaran);
mysqli_stmt_bind_param($stmt_pengeluaran, "i", $user_id);
mysqli_stmt_execute($stmt_pengeluaran);

$result_pengeluaran = mysqli_stmt_get_result($stmt_pengeluaran);
$data_pengeluaran = mysqli_fetch_assoc($result_pengeluaran);

$total_pengeluaran = $data_pengeluaran["total"];

// Saldo
$saldo = $total_pemasukan - $total_pengeluaran;
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard - Catatan Keuangan</title>

    <!-- Hubungkan CSS -->
    <link rel="stylesheet" href="dashboard.css">

</head>

<body>

<div class="dashboard">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="logo">
            💰 Catatan Keuangan
        </div>

        <nav class="menu">

            <a href="dashboard.php">
                🏠 Dashboard
            </a>

            <a href="transaksi.php">
                💳 Transaksi
            </a>

            <a href="kategori.php">
                📁 Kategori
            </a>

            <a href="laporan.php">
                📊 Laporan
            </a>

            <a href="profil.php">
                👤 Profil
            </a>

        </nav>

    </aside>


    <!-- KONTEN UTAMA -->
    <main class="content">

        <!-- TOPBAR -->
        <div class="topbar">

            <div class="user-info">

                <strong>
                    <?= $nama; ?>
                </strong>

                <small>
                    <?= $email; ?>
                </small>

            </div>

            <a href="logout.php" class="logout">
                Logout
            </a>

        </div>


        <!-- WELCOME -->
        <section class="welcome">

            <h1>
                Selamat Datang, <?= $nama; ?>! 👋
            </h1>

            <p>
                Kelola dan pantau kondisi keuangan pribadi Anda.
            </p>

        </section>


        <!-- CARD KEUANGAN -->
        <section class="cards">

            <div class="card income">

                <div class="card-icon">
                    💰
                </div>

                <div>
                    <h3>Total Pemasukan</h3>
                    <p>Rp <?= number_format($total_pemasukan, 0, ',', '.'); ?></p>
                </div>

            </div>


            <div class="card expense">

                <div class="card-icon">
                    💸
                </div>

                <div>
                    <h3>Total Pengeluaran</h3>
                    <p>Rp <?= number_format($total_pengeluaran, 0, ',', '.'); ?></p>
                </div>

            </div>

             <div class="card balance">

                <div class="card-icon">
                    💵
                </div>

                <div>
                    <h3>Saldo</h3>
                    <p>Rp <?= number_format($saldo, 0, ',', '.'); ?>  </p>
                </div>

            </div>

        </section>
</body>
</html>

        <!-- TRANSAKSI -->