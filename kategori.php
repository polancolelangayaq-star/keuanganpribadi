<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once "koneksi.php";

$user_id = $_SESSION["user_id"];

// Ambil kategori milik user yang sedang login
$sql = "SELECT *
        FROM kategori
        WHERE user_id = ?
        ORDER BY nama_kategori ASC";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $user_id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Kategori - Catatan Keuangan</title>

    <!-- Hubungkan CSS -->
    <link rel="stylesheet" href="kategori.css">

</head>

<body>

<div class="container">

    <!-- HEADER -->
    <div class="header">

        <div>
            <h1>📁 Daftar Kategori</h1>

            <p>
                Kelola kategori transaksi keuangan Anda
            </p>
        </div>

        <a href="dashboard.php" class="btn-back">
            ← Dashboard
        </a>

    </div>


    <!-- FORM TAMBAH KATEGORI -->

    <div class="form-box">

        <h2>Tambah Kategori</h2>

        <form action="proses_kategori.php" method="POST">

            <div class="form-group">

                <label for="nama_kategori">
                    Nama Kategori
                </label>

                <input
                    type="text"
                    id="nama_kategori"
                    name="nama_kategori"
                    placeholder="Contoh: Makanan"
                    required
                >

            </div>

            <button type="submit">
                + Tambah Kategori
            </button>

        </form>

    </div>


    <!-- DAFTAR KATEGORI -->

    <div class="table-box">

        <h2>Daftar Kategori</h2>

        <table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Kategori</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        <?php
        $no = 1;

        if (mysqli_num_rows($result) > 0):
            while ($kategori = mysqli_fetch_assoc($result)):
        ?>

        <tr>
            <td><?= $no++; ?></td>

            <td>
                <?= htmlspecialchars($kategori["nama_kategori"]); ?>
            </td>

            <td>
                <a
                    href="hapus_kategori.php?id=<?= $kategori["id"]; ?>"
                    onclick="return confirm('Yakin ingin menghapus kategori ini?');"
                    class="btn-hapus"
                >
                    Hapus
                </a>
            </td>
        </tr>

        <?php
            endwhile;
        else:
        ?>

        <tr>
            <td colspan="3">Belum ada kategori.</td>
        </tr>

        <?php endif; ?>
    </tbody>
</table>

    </div>

</div>

</body>
</html>