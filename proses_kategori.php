<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once "koneksi.php";

$user_id = $_SESSION["user_id"];

$nama_kategori = trim($_POST["nama_kategori"]);

if ($nama_kategori == "") {
    header("Location: kategori.php");
    exit;
}

$sql = "INSERT INTO kategori
        (user_id, nama_kategori)
        VALUES (?, ?)";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "is",
    $user_id,
    $nama_kategori
);

mysqli_stmt_execute($stmt);

header("Location: kategori.php");
exit;
?>