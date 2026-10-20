<?php

session_start();

require_once "koneksi.php";


// Hanya menerima metode POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: lupa_password.php");
    exit;
}


// Ambil email
$email = trim($_POST["email"] ?? "");


// Validasi email
if ($email === "") {
    header(
        "Location: lupa_password.php?error="
        . urlencode("Email wajib diisi.")
    );
    exit;
}


if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header(
        "Location: lupa_password.php?error="
        . urlencode("Format email tidak valid.")
    );
    exit;
}


/*
|--------------------------------------------------------------------------
| Cari user berdasarkan email
|--------------------------------------------------------------------------
*/

$sql = "
    SELECT id, nama, email
    FROM users
    WHERE email = ?
    LIMIT 1
";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Query database gagal.");
}

mysqli_stmt_bind_param(
    $stmt,
    "s",
    $email
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$user = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);


/*
|--------------------------------------------------------------------------
| Jika email tidak ditemukan
|--------------------------------------------------------------------------
*/

if (!$user) {

    header(
        "Location: lupa_password.php?error="
        . urlencode("Email tidak ditemukan.")
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| Membuat token reset
|--------------------------------------------------------------------------
*/

$token = bin2hex(random_bytes(32));


/*
|--------------------------------------------------------------------------
| Token berlaku selama 1 jam
|--------------------------------------------------------------------------
*/

$expiry = date(
    "Y-m-d H:i:s",
    time() + 3600
);


/*
|--------------------------------------------------------------------------
| Simpan token ke database
|--------------------------------------------------------------------------
*/

$sql = "
    UPDATE users
    SET
        reset_token = ?,
        reset_token_expires = ?
    WHERE id = ?
";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Query database gagal.");
}

mysqli_stmt_bind_param(
    $stmt,
    "ssi",
    $token,
    $expiry,
    $user["id"]
);

if (!mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    die("Gagal menyimpan token reset.");
}

mysqli_stmt_close($stmt);


/*
|--------------------------------------------------------------------------
| Buat link reset password
|--------------------------------------------------------------------------
|
| Sesuaikan nama folder project kamu.
|
*/

$reset_link =
    "http://localhost/catatan_keuangan/reset_password.php?token="
    . urlencode($token);

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Reset Password</title>

    <link rel="stylesheet" href="./login.css">

</head>

<body>

<div class="login-container">

    <div class="login-right" style="width: 100%;">

        <div class="login-box">

            <h2>Link Reset Password 🔐</h2>

            <p class="login-subtitle">
                Permintaan reset password berhasil.
            </p>

            <div
                style="
                    background: #dcfce7;
                    color: #166534;
                    padding: 15px;
                    border-radius: 8px;
                    margin-bottom: 20px;
                "
            >
                Email ditemukan.
                Silakan gunakan link berikut untuk
                membuat password baru.
            </div>


            <p>
                <strong>Link Reset:</strong>
            </p>


            <div
                style="
                    background: #f3f4f6;
                    padding: 12px;
                    border-radius: 8px;
                    word-break: break-all;
                    margin-bottom: 20px;
                "
            >
                <a href="<?= htmlspecialchars($reset_link) ?>">
                    <?= htmlspecialchars($reset_link) ?>
                </a>
            </div>


            <p style="font-size: 14px; color: #666;">
                Link ini berlaku selama 1 jam.
            </p>


            <a
                href="<?= htmlspecialchars($reset_link) ?>"
                class="login-button"
                style="
                    display: block;
                    text-align: center;
                    text-decoration: none;
                    margin-top: 20px;
                "
            >
                Reset Password
            </a>


            <div class="register-text">

                <a href="login.php">
                    ← Kembali ke Login
                </a>

            </div>

        </div>

    </div>

</div>

</body>
</html>

<?php
mysqli_close($conn);
?>
```
