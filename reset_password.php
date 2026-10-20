<?php

session_start();

require_once "koneksi.php";


/*
|--------------------------------------------------------------------------
| Ambil token
|--------------------------------------------------------------------------
*/

$token = $_GET["token"] ?? $_POST["token"] ?? "";

$token = trim($token);


/*
|--------------------------------------------------------------------------
| Token harus tersedia
|--------------------------------------------------------------------------
*/

if ($token === "") {
    die("Token reset password tidak ditemukan.");
}


/*
|--------------------------------------------------------------------------
| Jika form password dikirim
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $password = $_POST["password"] ?? "";
    $password_confirm = $_POST["password_confirm"] ?? "";


    /*
    |--------------------------------------------------------------------------
    | Validasi password
    |--------------------------------------------------------------------------
    */

    if ($password === "" || $password_confirm === "") {
        die("Password wajib diisi.");
    }


    if (strlen($password) < 6) {
        die("Password minimal 6 karakter.");
    }


    if ($password !== $password_confirm) {
        die("Konfirmasi password tidak cocok.");
    }


    /*
    |--------------------------------------------------------------------------
    | Cari token yang masih berlaku
    |--------------------------------------------------------------------------
    */

    $sql = "
        SELECT id
        FROM users
        WHERE reset_token = ?
        AND reset_token_expires > NOW()
        LIMIT 1
    ";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        die("Query database gagal.");
    }

    mysqli_stmt_bind_param(
        $stmt,
        "s",
        $token
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $user = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);


    /*
    |--------------------------------------------------------------------------
    | Token tidak valid
    |--------------------------------------------------------------------------
    */

    if (!$user) {
        die("Token tidak valid atau sudah kedaluwarsa.");
    }


    /*
    |--------------------------------------------------------------------------
    | Hash password baru
    |--------------------------------------------------------------------------
    */

    $password_hash = password_hash(
        $password,
        PASSWORD_DEFAULT
    );


    /*
    |--------------------------------------------------------------------------
    | Update password
    |--------------------------------------------------------------------------
    |
    | Token juga dihapus agar tidak bisa digunakan
    | kembali.
    |
    */

    $sql = "
        UPDATE users
        SET
            password = ?,
            reset_token = NULL,
            reset_token_expires = NULL
        WHERE id = ?
    ";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        die("Query database gagal.");
    }

    mysqli_stmt_bind_param(
        $stmt,
        "si",
        $password_hash,
        $user["id"]
    );


    if (mysqli_stmt_execute($stmt)) {

        mysqli_stmt_close($stmt);
        mysqli_close($conn);

        ?>

        <!DOCTYPE html>
        <html lang="id">

        <head>

            <meta charset="UTF-8">

            <meta
                name="viewport"
                content="width=device-width, initial-scale=1.0"
            >

            <title>Password Berhasil Diubah</title>

            <link
                rel="stylesheet"
                href="./login.css"
            >

        </head>

        <body>

        <div class="login-container">

            <div
                class="login-right"
                style="width: 100%;"
            >

                <div class="login-box">

                    <h2>Password Berhasil! ✅</h2>

                    <p class="login-subtitle">
                        Password Anda berhasil diubah.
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
                        Sekarang Anda dapat masuk
                        menggunakan password baru.
                    </div>

                    <a
                        href="login.php"
                        class="login-button"
                        style="
                            display: block;
                            text-align: center;
                            text-decoration: none;
                        "
                    >
                        Login Sekarang
                    </a>

                </div>

            </div>

        </div>

        </body>
        </html>

        <?php

        exit;

    } else {

        mysqli_stmt_close($stmt);

        die("Gagal mengubah password.");
    }
}


/*
|--------------------------------------------------------------------------
| Cek token sebelum menampilkan form
|--------------------------------------------------------------------------
*/

$sql = "
    SELECT id
    FROM users
    WHERE reset_token = ?
    AND reset_token_expires > NOW()
    LIMIT 1
";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Query database gagal.");
}

mysqli_stmt_bind_param(
    $stmt,
    "s",
    $token
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$user = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);


if (!$user) {
    die("Token tidak valid atau sudah kedaluwarsa.");
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Buat Password Baru</title>

    <link
        rel="stylesheet"
        href="./login.css"
    >

</head>

<body>

<div class="login-container">

    <div
        class="login-right"
        style="width: 100%;"
    >

        <div class="login-box">

            <h2>Buat Password Baru 🔐</h2>

            <p class="login-subtitle">
                Silakan masukkan password baru Anda.
            </p>


            <form
                action="reset_password.php"
                method="POST"
            >

                <input
                    type="hidden"
                    name="token"
                    value="<?= htmlspecialchars($token) ?>"
                >


                <div class="form-group">

                    <label for="password">
                        Password Baru
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password baru"
                        minlength="6"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="password_confirm">
                        Konfirmasi Password
                    </label>

                    <input
                        type="password"
                        id="password_confirm"
                        name="password_confirm"
                        placeholder="Ulangi password baru"
                        minlength="6"
                        required
                    >

                </div>


                <button
                    type="submit"
                    class="login-button"
                >
                    Simpan Password
                </button>

            </form>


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
