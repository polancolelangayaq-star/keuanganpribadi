```php
<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once "koneksi.php";


$user_id = $_SESSION["user_id"];

$id = $_GET["id"] ?? 0;


/* Hapus hanya transaksi milik user yang login */

$sql = "DELETE FROM transaksi
        WHERE id = ?
        AND user_id = ?";


$stmt = mysqli_prepare($conn, $sql);


mysqli_stmt_bind_param(
    $stmt,
    "ii",
    $id,
    $user_id
);


mysqli_stmt_execute($stmt);


mysqli_stmt_close($stmt);

mysqli_close($conn);


header("Location: transaksi.php");

exit;

?>
```

