<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <title>Registrasi</title>
 <link rel="stylesheet" href="./registrasi.css">
</head>

<body>

    <h2>Daftar Akun</h2>

    <form action="proses_register.php" method="POST">

        <label>Nama Lengkap</label>
        <br>

        <input
            type="text"
            name="nama"
            placeholder="Masukkan nama"
            required
        >

        <br><br>


        <label>Email</label>
        <br>

        <input
            type="email"
            name="email"
            placeholder="Masukkan email"
            required
        >

        <br><br>


        <label>Password</label>
        <br>

        <input
            type="password"
            name="password"
            placeholder="Masukkan password"
            required
        >

        <br><br>


        <label>Konfirmasi Password</label>
        <br>

        <input
            type="password"
            name="konfirmasi_password"
            placeholder="Ulangi password"
            required
        >

        <br><br>


        <button type="submit">
            Daftar
        </button>

         <div class="auth-redirect" style="margin-top: 1.5rem; text-align: center; font-size: 0.85rem; color: var(--text-muted);">
        <p>Sudah punya akun? <a href="./login.php" style="color: var(--lamp-accent); font-weight: 600; text-decoration: none;">Login di sini</a></p>
        </div>
    </form>

</body>
</html>