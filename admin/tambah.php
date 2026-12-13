<?php

require_once "../config.php";

wajib_admin();

$jenis = $_GET["jenis"] ?? "masuk";

if (!in_array($jenis, ["masuk", "keluar"], true)) {
    $jenis = "masuk";
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $tanggal = $_POST["tanggal"] ?? "";
    $keterangan = trim($_POST["keterangan"] ?? "");
    $jumlah = $_POST["jumlah"] ?? "";

    if ($tanggal === "") {
        $error = "Tanggal wajib diisi.";
    } elseif ($keterangan === "") {
        $error = "Keterangan wajib diisi.";
    } elseif (!is_numeric($jumlah) || $jumlah <= 0) {
        $error = "Jumlah harus lebih besar dari 0.";
    } else {

        $jumlah = (float)$jumlah;

        $stmt = $conn->prepare("
            INSERT INTO transaksi
            (tanggal, jenis, keterangan, jumlah)
            VALUES (?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "sssd",
            $tanggal,
            $jenis,
            $keterangan,
            $jumlah
        );

        if ($stmt->execute()) {
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Gagal menyimpan transaksi.";
        }

        $stmt->close();
    }
}

$isMasuk = $jenis === "masuk";

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Tambah Transaksi | Keuangan Masjid</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

:root {
    --primary: #087f5b;
    --primary-dark: #065f46;
    --gold: #d6ad60;
    --background: #f5f7f2;
    --text: #263b32;
    --muted: #84938b;
}

body {
    font-family: 'DM Sans', sans-serif;
    background: var(--background);
    min-height: 100vh;
    color: var(--text);
    padding: 35px 20px;
    position: relative;
    overflow-x: hidden;
}

body::before {
    content: "";
    position: fixed;
    width: 450px;
    height: 450px;
    border: 1px solid rgba(8,127,91,.08);
    border-radius: 50%;
    top: -200px;
    right: -150px;
    pointer-events: none;
}

body::after {
    content: "";
    position: fixed;
    width: 350px;
    height: 350px;
    border: 1px solid rgba(8,127,91,.08);
    border-radius: 50%;
    bottom: -180px;
    left: -100px;
    pointer-events: none;
}

.container {
    max-width: 650px;
    margin: auto;
    position: relative;
    z-index: 1;
}

/* Header */

.top-header {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 30px;
}

.logo {
    width: 55px;
    height: 55px;
    background: linear-gradient(145deg, #087f5b, #064e3b);
    border-radius: 16px;
    display: flex;
    justify-content: center;
    align-items: center;
    color: white;
    font-size: 25px;
    box-shadow: 0 8px 20px rgba(6,95,70,.2);
}

.header-text h2 {
    font-size: 17px;
    font-weight: 800;
    color: #064e3b;
}

.header-text p {
    font-size: 12px;
    color: var(--muted);
    margin-top: 4px;
}

/* Main Card */

.main-card {
    background: #fff;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 15px 50px rgba(22,70,49,.08);
    border: 1px solid #e9eee9;
}

.card-header {
    background: linear-gradient(135deg, #065f46, #087f5b);
    padding: 35px;
    color: white;
    position: relative;
    overflow: hidden;
}

.card-header::before {
    content: "۞";
    position: absolute;
    font-size: 180px;
    color: rgba(255,255,255,.06);
    right: 5px;
    top: -65px;
}

.header-content {
    position: relative;
    z-index: 1;
}

.badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 7px 13px;
    background: rgba(255,255,255,.14);
    border: 1px solid rgba(255,255,255,.2);
    border-radius: 30px;
    font-size: 11px;
    font-weight: 700;
    margin-bottom: 17px;
    letter-spacing: .5px;
}

.card-header h1 {
    font-family: 'Playfair Display', serif;
    font-size: 29px;
    margin-bottom: 9px;
}

.card-header p {
    font-size: 13px;
    color: rgba(255,255,255,.78);
    line-height: 1.6;
}

/* Form */

.form-content {
    padding: 35px;
}

.error {
    background: #fff1f0;
    border: 1px solid #fecaca;
    color: #b91c1c;
    padding: 14px 16px;
    border-radius: 12px;
    margin-bottom: 22px;
    font-size: 13px;
    display: flex;
    gap: 10px;
    align-items: center;
}

.form-group {
    margin-bottom: 23px;
}

.form-group label {
    display: block;
    font-size: 13px;
    font-weight: 700;
    color: #34483d;
    margin-bottom: 10px;
}

.input-wrapper {
    position: relative;
}

.input-wrapper i {
    position: absolute;
    left: 16px;
    top: 50%;
    transform: translateY(-50%);
    color: #8a9b91;
    font-size: 15px;
    pointer-events: none;
}

input {
    width: 100%;
    height: 52px;
    border: 1px solid #e1e9e2;
    border-radius: 12px;
    padding: 0 15px 0 45px;
    background: #fafcf9;
    font-family: 'DM Sans', sans-serif;
    font-size: 14px;
    color: #263b32;
    outline: none;
    transition: .25s;
}

input:focus {
    background: white;
    border-color: var(--primary);
    box-shadow: 0 0 0 4px rgba(8,127,91,.08);
}

input::placeholder {
    color: #aab5ae;
}

/* Amount */

.amount-box {
    position: relative;
}

.amount-box .currency {
    position: absolute;
    left: 16px;
    top: 50%;
    transform: translateY(-50%);
    font-weight: 800;
    color: var(--primary);
    font-size: 14px;
    z-index: 1;
}

.amount-box input {
    padding-left: 48px;
    font-size: 17px;
    font-weight: 700;
}

/* Buttons */

.button-group {
    display: flex;
    gap: 12px;
    margin-top: 30px;
}

.btn {
    flex: 1;
    border: none;
    padding: 15px;
    border-radius: 12px;
    text-decoration: none;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 9px;
    font-family: 'DM Sans', sans-serif;
    font-size: 13px;
    font-weight: 800;
    cursor: pointer;
    transition: .25s;
}

.btn-save {
    background: linear-gradient(135deg, #087f5b, #065f46);
    color: white;
    box-shadow: 0 7px 15px rgba(8,127,91,.18);
}

.btn-save:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 22px rgba(8,127,91,.25);
}

.btn-back {
    background: #f0f3ef;
    color: #52645a;
}

.btn-back:hover {
    background: #e5ebe5;
}

/* Footer */

.footer {
    text-align: center;
    margin-top: 25px;
    color: #94a39a;
    font-size: 11px;
    line-height: 1.8;
}

.footer i {
    color: var(--gold);
    margin-right: 4px;
}

/* Responsive */

@media(max-width: 500px) {

    body {
        padding: 20px 13px;
    }

    .card-header {
        padding: 27px 23px;
    }

    .card-header h1 {
        font-size: 24px;
    }

    .form-content {
        padding: 25px 20px;
    }

    .button-group {
        flex-direction: column;
    }

    .btn {
        width: 100%;
    }

}

</style>

</head>

<body>

<div class="container">

    <div class="top-header">

        <div class="logo">
            <i class="fa-solid fa-mosque"></i>
        </div>

        <div class="header-text">
            <h2>KEUANGAN MASJID</h2>
            <p>Sistem Informasi Pengelolaan Dana Masjid</p>
        </div>

    </div>

    <div class="main-card">

        <div class="card-header">

            <div class="header-content">

                <div class="badge">
                    <i class="fa-solid fa-file-invoice-dollar"></i>
                    ADMINISTRASI KEUANGAN
                </div>

                <h1>
                    <?= $isMasuk ? "Tambah Uang Masuk" : "Tambah Uang Keluar"; ?>
                </h1>

                <p>
                    <?= $isMasuk
                        ? "Catat setiap dana yang diterima masjid dengan transparan dan teratur."
                        : "Catat setiap pengeluaran dana masjid secara teliti dan bertanggung jawab."; ?>
                </p>

            </div>

        </div>

        <div class="form-content">

            <?php if ($error !== ""): ?>

                <div class="error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <?= htmlspecialchars($error); ?>
                </div>

            <?php endif; ?>

            <form method="POST">

                <div class="form-group">

                    <label>Tanggal Transaksi</label>

                    <div class="input-wrapper">

                        <i class="fa-regular fa-calendar"></i>

                        <input
                            type="date"
                            name="tanggal"
                            value="<?= htmlspecialchars($_POST["tanggal"] ?? date("Y-m-d")); ?>"
                            required
                        >

                    </div>

                </div>

                <div class="form-group">

                    <label>Keterangan Transaksi</label>

                    <div class="input-wrapper">

                        <i class="fa-solid fa-pen-to-square"></i>

                        <input
                            type="text"
                            name="keterangan"
                            maxlength="255"
                            placeholder="Contoh: Donasi Jamaah"
                            value="<?= htmlspecialchars($_POST["keterangan"] ?? ""); ?>"
                            required
                        >

                    </div>

                </div>

                <div class="form-group">

                    <label>Jumlah Transaksi</label>

                    <div class="amount-box">

                        <span class="currency">Rp</span>

                        <input
                            type="number"
                            name="jumlah"
                            min="0.01"
                            step="0.01"
                            placeholder="500000"
                            value="<?= htmlspecialchars($_POST["jumlah"] ?? ""); ?>"
                            required
                        >

                    </div>

                </div>

                <div class="button-group">

                    <button type="submit" class="btn btn-save">
                        <i class="fa-solid fa-floppy-disk"></i>
                        SIMPAN TRANSAKSI
                    </button>

                    <a href="dashboard.php" class="btn btn-back">
                        <i class="fa-solid fa-arrow-left"></i>
                        KEMBALI
                    </a>

                </div>

            </form>

        </div>

    </div>

    <div class="footer">

        <i class="fa-solid fa-moon"></i>

        Mengelola Amanah, Menjaga Kepercayaan

        <br>

        Sistem Informasi Keuangan Masjid

    </div>

</div>

</body>
</html>