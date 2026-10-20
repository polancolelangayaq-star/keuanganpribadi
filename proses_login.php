<?php

session_start();

require_once "koneksi.php";

$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";

if ($email == "" || $password == "") {
    die("Email dan password wajib diisi.");
}

/* Cari user berdasarkan email */
$sql = "SELECT id, nama, email, password 
        FROM users 
        WHERE email = ? 
        LIMIT 1";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$user = mysqli_fetch_assoc($result);

/* Cek email dan password */
if ($user && password_verify($password, $user["password"])) {

    /* Buat session baru */
    session_regenerate_id(true);

    $_SESSION["user_id"] = $user["id"];
    $_SESSION["nama"] = $user["nama"];
    $_SESSION["email"] = $user["email"];

    /* Masuk ke dashboard */
    header("Location: dashboard.php");
    exit;

} else {

    echo "Email atau password salah.";
}

mysqli_stmt_close($stmt);
mysqli_close($conn);

?>