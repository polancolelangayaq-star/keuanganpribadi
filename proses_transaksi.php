```php
<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once "koneksi.php";


/* Ambil user yang sedang login */

$user_id = $_SESSION["user_id"];


/* Ambil data dari form */

$jenis = $_POST["jenis"] ?? "";
$tanggal = $_POST["tanggal"] ?? "";
$kategori = trim($_POST["kategori"] ?? "");
$keterangan = trim($_POST["keterangan"] ?? "");
$jumlah = $_POST["jumlah"] ?? 0;


/* Validasi */

if (
    $jenis == "" ||
    $tanggal == "" ||
    $kategori == "" ||
    $jumlah <= 0
) {

    die("Data transaksi belum lengkap.");

}


/* Simpan ke database */

$sql = "INSERT INTO transaksi
        (user_id, tanggal, kategori, keterangan, jumlah, jenis)
        VALUES (?, ?, ?, ?, ?, ?)";


$stmt = mysqli_prepare($conn, $sql);


mysqli_stmt_bind_param(
    $stmt,
    "isssds",
    $user_id,
    $tanggal,
    $kategori,
    $keterangan,
    $jumlah,
    $jenis
);


/* Jalankan */

if (mysqli_stmt_execute($stmt)) {

    header("Location: transaksi.php");

    exit;

} else {

    echo "Transaksi gagal disimpan: "
         . mysqli_error($conn);

}


mysqli_stmt_close($stmt);

mysqli_close($conn);

?>
```
