<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once "koneksi.php";

$user_id = $_SESSION["user_id"];
$nama = htmlspecialchars($_SESSION["nama"]);


/* =========================================
   MENGAMBIL DATA KATEGORI
   ========================================= */

$sql_kategori = "SELECT id, nama_kategori
                 FROM kategori
                 WHERE user_id = ?
                 ORDER BY nama_kategori ASC";

$stmt_kategori = mysqli_prepare($conn, $sql_kategori);

mysqli_stmt_bind_param(
    $stmt_kategori,
    "i",
    $user_id
);

mysqli_stmt_execute($stmt_kategori);

$result_kategori = mysqli_stmt_get_result($stmt_kategori);


/* =========================================
   MENGAMBIL DATA TRANSAKSI
   ========================================= */

$sql = "SELECT *
        FROM transaksi
        WHERE user_id = ?
        ORDER BY tanggal DESC, id DESC";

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

    <title>Transaksi - Catatan Keuangan</title>

    <link rel="stylesheet" href="./transaksi.css">

</head>

<body>

<div class="container">


    <!-- HEADER -->

    <header class="header">

        <div>

            <h1>
                💳 Transaksi
            </h1>

            <p>
                Kelola pemasukan dan pengeluaran Anda
            </p>

        </div>


        <div class="header-right">

            <span>
                👤 <?= $nama; ?>
            </span>

            <a href="dashboard.php">
                Dashboard
            </a>

            <a href="logout.php"
               class="logout">
                Logout
            </a>

        </div>

    </header>


    <!-- FORM TAMBAH TRANSAKSI -->

    <section class="form-section">

        <h2>
            Tambah Transaksi
        </h2>

        <form action="proses_transaksi.php"
              method="POST">


            <!-- JENIS -->

            <div class="form-group">

                <label for="jenis">
                    Jenis Transaksi
                </label>

                <select id="jenis"
                        name="jenis"
                        required>

                    <option value="">
                        -- Pilih Jenis --
                    </option>

                    <option value="pemasukan">
                        Pemasukan
                    </option>

                    <option value="pengeluaran">
                        Pengeluaran
                    </option>

                </select>

            </div>


            <!-- TANGGAL -->

            <div class="form-group">

                <label for="tanggal">
                    Tanggal
                </label>

                <input type="date"
                       id="tanggal"
                       name="tanggal"
                       required>

            </div>


            <!-- KATEGORI -->

            <div class="form-group">

                <label for="kategori">
                    Kategori
                </label>

                <select id="kategori"
                        name="kategori"
                        required>

                    <option value="">
                        -- Pilih Kategori --
                    </option>

                    <?php

                    if (mysqli_num_rows($result_kategori) > 0):

                        while ($kategori = mysqli_fetch_assoc($result_kategori)):

                    ?>

                        <option value="<?= htmlspecialchars($kategori["nama_kategori"]); ?>">

                            <?= htmlspecialchars($kategori["nama_kategori"]); ?>

                        </option>

                    <?php

                        endwhile;

                    else:

                    ?>

                        <option value="">
                            Belum ada kategori
                        </option>

                    <?php endif; ?>

                </select>

            </div>


            <!-- KETERANGAN -->

            <div class="form-group">

                <label for="keterangan">
                    Keterangan
                </label>

                <input type="text"
                       id="keterangan"
                       name="keterangan"
                       placeholder="Contoh: Gaji bulan September">

            </div>


            <!-- JUMLAH -->

            <div class="form-group">

                <label for="jumlah">
                    Jumlah
                </label>

                <input type="number"
                       id="jumlah"
                       name="jumlah"
                       placeholder="Masukkan jumlah"
                       min="1"
                       required>

            </div>


            <button type="submit"
                    class="button-save">

                + Simpan Transaksi

            </button>

        </form>

    </section>


    <!-- DAFTAR TRANSAKSI -->

    <section class="table-section">

        <div class="table-header">

            <div>

                <h2>
                    Daftar Transaksi
                </h2>

                <p>
                    Semua transaksi akun Anda
                </p>

            </div>

        </div>


        <div class="table-wrapper">

            <table>

                <thead>

                    <tr>

                        <th>
                            No
                        </th>

                        <th>
                            Tanggal
                        </th>

                        <th>
                            Kategori
                        </th>

                        <th>
                            Keterangan
                        </th>

                        <th>
                            Jenis
                        </th>

                        <th>
                            Jumlah
                        </th>

                        <th>
                            Aksi
                        </th>

                    </tr>

                </thead>


                <tbody>

                <?php

                $no = 1;

                if (mysqli_num_rows($result) > 0):

                    while ($row = mysqli_fetch_assoc($result)):

                ?>

                    <tr>

                        <td>
                            <?= $no++; ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row["tanggal"]); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row["kategori"]); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row["keterangan"]); ?>
                        </td>

                        <td>

                            <?php if ($row["jenis"] == "pemasukan"): ?>

                                <span class="badge income">
                                    Pemasukan
                                </span>

                            <?php else: ?>

                                <span class="badge expense">
                                    Pengeluaran
                                </span>

                            <?php endif; ?>

                        </td>

                        <td class="amount">

                            Rp

                            <?= number_format(
                                $row["jumlah"],
                                0,
                                ",",
                                "."
                            ); ?>

                        </td>

                        <td>

                            <a href="hapus_transaksi.php?id=<?= $row["id"]; ?>"
                               class="delete"
                               onclick="return confirm('Yakin ingin menghapus transaksi ini?');">

                                Hapus

                            </a>

                        </td>

                    </tr>

                <?php

                    endwhile;

                else:

                ?>

                    <tr>

                        <td colspan="7"
                            class="empty">

                            Belum ada transaksi.

                        </td>

                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>


</div>

</body>

</html>


<?php

mysqli_stmt_close($stmt_kategori);
mysqli_stmt_close($stmt);
mysqli_close($conn);

?>