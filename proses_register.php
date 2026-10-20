<?php

// ==================================================
// HUBUNGKAN DENGAN DATABASE
// ==================================================

require_once "koneksi.php";


// ==================================================
// MENGAMBIL DATA DARI REGISTER.PHP
// ==================================================

$nama = trim($_POST["nama"] ?? "");

$email = trim($_POST["email"] ?? "");

$password = $_POST["password"] ?? "";

$konfirmasi_password = $_POST["konfirmasi_password"] ?? "";


// ==================================================
// VALIDASI NAMA
// ==================================================

if ($nama == "") {

    die("Nama wajib diisi.");

}


// ==================================================
// VALIDASI EMAIL
// ==================================================

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    die("Format email tidak valid.");

}


// ==================================================
// VALIDASI PASSWORD
// ==================================================

if (strlen($password) < 8) {

    die("Password minimal 8 karakter.");

}


// ==================================================
// CEK KONFIRMASI PASSWORD
// ==================================================

if ($password !== $konfirmasi_password) {

    die("Password dan konfirmasi password tidak sama.");

}


// ==================================================
// CEK EMAIL DUPLIKAT
// ==================================================

$sql = "SELECT id FROM users WHERE email = ? LIMIT 1";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "s",
    $email
);

mysqli_stmt_execute($stmt);

mysqli_stmt_store_result($stmt);


if (mysqli_stmt_num_rows($stmt) > 0) {

    die("Email sudah terdaftar.");

}

mysqli_stmt_close($stmt);


// ==================================================
// HASH PASSWORD
// ==================================================

$password_hash = password_hash(
    $password,
    PASSWORD_DEFAULT
);


// ==================================================
// SIMPAN DATA KE DATABASE
// ==================================================

$sql = "
    INSERT INTO users
    (nama, email, password)
    VALUES (?, ?, ?)
";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "sss",
    $nama,
    $email,
    $password_hash
);


// ==================================================
// JALANKAN QUERY
// ==================================================

if (mysqli_stmt_execute($stmt)) {

    echo "Registrasi berhasil!";

    echo "<br><br>";

    echo '<a href="login.php">Login sekarang</a>';

} else {

    echo "Registrasi gagal.";

}


// Tutup koneksi
mysqli_stmt_close($stmt);

mysqli_close($conn);

?>