<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once "koneksi.php";

$user_id = (int) $_SESSION["user_id"];
$nama = htmlspecialchars($_SESSION["nama"] ?? "Pengguna");

$tgl_mulai = $_GET["tgl_mulai"] ?? "";
$tgl_selesai = $_GET["tgl_selesai"] ?? "";
$jenis = $_GET["jenis"] ?? "semua";
$cari = trim($_GET["cari"] ?? "");

$where = "WHERE user_id = ?";
$types = "i";
$params = [$user_id];

if ($tgl_mulai !== "" && $tgl_selesai !== "") {
    $where .= " AND tanggal BETWEEN ? AND ?";
    $types .= "ss";
    $params[] = $tgl_mulai;
    $params[] = $tgl_selesai;
} elseif ($tgl_mulai !== "") {
    $where .= " AND tanggal >= ?";
    $types .= "s";
    $params[] = $tgl_mulai;
} elseif ($tgl_selesai !== "") {
    $where .= " AND tanggal <= ?";
    $types .= "s";
    $params[] = $tgl_selesai;
}

if (in_array($jenis, ["pemasukan", "pengeluaran"], true)) {
    $where .= " AND jenis = ?";
    $types .= "s";
    $params[] = $jenis;
}

if ($cari !== "") {
    $where .= " AND keterangan LIKE ?";
    $types .= "s";
    $params[] = "%" . $cari . "%";
}

$sql_sum = "SELECT
                COALESCE(SUM(CASE WHEN jenis = 'pemasukan' THEN jumlah ELSE 0 END), 0) AS masuk,
                COALESCE(SUM(CASE WHEN jenis = 'pengeluaran' THEN jumlah ELSE 0 END), 0) AS keluar
            FROM transaksi
            $where";
$stmt_sum = mysqli_prepare($conn, $sql_sum);
mysqli_stmt_bind_param($stmt_sum, $types, ...$params);
mysqli_stmt_execute($stmt_sum);
$sum_row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_sum));

$masuk = (float) ($sum_row["masuk"] ?? 0);
$keluar = (float) ($sum_row["keluar"] ?? 0);
$selisih = $masuk - $keluar;

$total_arus = $masuk + $keluar;
$persen_masuk = $total_arus > 0 ? round(($masuk / $total_arus) * 100, 1) : 0;
$persen_keluar = $total_arus > 0 ? round(($keluar / $total_arus) * 100, 1) : 0;

$sql_list = "SELECT * FROM transaksi $where ORDER BY tanggal DESC, id DESC";
$stmt_list = mysqli_prepare($conn, $sql_list);
mysqli_stmt_bind_param($stmt_list, $types, ...$params);
mysqli_stmt_execute($stmt_list);
$rows = mysqli_stmt_get_result($stmt_list);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan - <?= $nama; ?></title>
    <link rel="stylesheet" href="laporan.css">
</head>
<body>
<div class="report-page">
    <header class="report-header">
        <div>
            <h1>Laporan Arus Kas</h1>
            <p>Akun: <?= $nama; ?> &bull; Dicetak: <?= date("d M Y"); ?></p>
        </div>
        <div class="header-actions">
            <a href="dashboard.php" class="btn-nav">Dashboard</a>
            <a href="transaksi.php" class="btn-nav">Transaksi</a>
            <a href="profil.php" class="btn-nav">Profil</a>
            <button type="button" class="btn-print" onclick="window.print()">Cetak / PDF</button>
        </div>
    </header>

    <section class="summary-strip">
        <div class="summary-box in">
            <span>Total Pemasukan</span>
            <strong>Rp <?= number_format($masuk, 0, ",", "."); ?></strong>
        </div>
        <div class="summary-box out">
            <span>Total Pengeluaran</span>
            <strong>Rp <?= number_format($keluar, 0, ",", "."); ?></strong>
        </div>
        <div class="summary-box">
            <span>Selisih Bersih</span>
            <strong>Rp <?= number_format($selisih, 0, ",", "."); ?></strong>
        </div>
    </section>

    <section class="ratio-card">
        <div class="ratio-labels">
            <span>Pemasukan: <?= $persen_masuk; ?>%</span>
            <span>Pengeluaran: <?= $persen_keluar; ?>%</span>
        </div>
        <div class="ratio-bar">
            <div class="ratio-fill-in" style="width: <?= $persen_masuk; ?>%;"></div>
            <div class="ratio-fill-out" style="width: <?= $persen_keluar; ?>%;"></div>
        </div>
    </section>

    <section class="filter-panel">
        <form method="GET" class="filter-grid">
            <div class="field">
                <label for="tgl_mulai">Tanggal Awal</label>
                <input type="date" id="tgl_mulai" name="tgl_mulai" value="<?= htmlspecialchars($tgl_mulai); ?>">
            </div>
            <div class="field">
                <label for="tgl_selesai">Tanggal Akhir</label>
                <input type="date" id="tgl_selesai" name="tgl_selesai" value="<?= htmlspecialchars($tgl_selesai); ?>">
            </div>
            <div class="field">
                <label for="jenis">Jenis Transaksi</label>
                <select id="jenis" name="jenis">
                    <option value="semua" <?= $jenis === "semua" ? "selected" : ""; ?>>Semua</option>
                    <option value="pemasukan" <?= $jenis === "pemasukan" ? "selected" : ""; ?>>Pemasukan</option>
                    <option value="pengeluaran" <?= $jenis === "pengeluaran" ? "selected" : ""; ?>>Pengeluaran</option>
                </select>
            </div>
            <div class="field">
                <label for="cari">Cari Keterangan</label>
                <input type="text" id="cari" name="cari" placeholder="Contoh: Gaji, Makan..." value="<?= htmlspecialchars($cari); ?>">
            </div>
            <button type="submit" class="btn-apply">Filter</button>
            <a href="laporan.php" class="btn-clear">Reset</a>
        </form>
    </section>

    <section class="ledger-card">
        <h2>Buku Besar Transaksi</h2>
        <table class="ledger-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Tanggal</th>
                    <th>Jenis</th>
                    <th>Keterangan</th>
                    <th class="amount-right">Nominal</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($rows) > 0): ?>
                    <?php $no = 1; ?>
                    <?php while ($r = mysqli_fetch_assoc($rows)): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($r["tanggal"] ?? "-"); ?></td>
                            <td>
                                <span class="tag tag-<?= htmlspecialchars($r["jenis"] ?? ""); ?>">
                                    <?= ucfirst(htmlspecialchars($r["jenis"] ?? "-")); ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($r["keterangan"] ?? "-"); ?></td>
                            <td class="amount-right">Rp <?= number_format((float) ($r["jumlah"] ?? 0), 0, ",", "."); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align:center; color:#64748b;">Belum ada catatan transaksi yang sesuai.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </section>
</div>
</body>
</html>