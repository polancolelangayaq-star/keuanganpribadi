<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once "koneksi.php";

$user_id = $_SESSION["user_id"];

if (!isset($_GET["id"])) {
    header("Location: kategori.php");
    exit;
}

$id = $_GET["id"];

$sql = "DELETE FROM kategori
        WHERE id = ?
        AND user_id = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "ii", $id, $user_id);

mysqli_stmt_execute($stmt);

mysqli_stmt_close($stmt);

header("Location: kategori.php");
exit;

?>