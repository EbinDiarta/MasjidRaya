<?php

require_once "../config.php";

wajib_admin();

/* =========================
   TOTAL UANG MASUK
========================= */

$result_masuk = $conn->query("
    SELECT COALESCE(SUM(jumlah), 0) AS total
    FROM transaksi
    WHERE jenis = 'masuk'
");

$total_masuk = $result_masuk->fetch_assoc()["total"];


/* =========================
   TOTAL UANG KELUAR
========================= */

$result_keluar = $conn->query("
    SELECT COALESCE(SUM(jumlah), 0) AS total
    FROM transaksi
    WHERE jenis = 'keluar'
");

$total_keluar = $result_keluar->fetch_assoc()["total"];


/* =========================
   TOTAL SALDO
========================= */

$total_saldo = $total_masuk - $total_keluar;

$username = $_SESSION["username"] ?? "Administrator";

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard Admin - Masjid Raya Desa Bunga Tanjung</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

/* =========================
   GLOBAL
========================= */

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

:root {
    --primary: #087f5b;
    --primary-dark: #064e3b;
    --gold: #d6ad60;
    --background: #f5f7f2;
    --text: #263b32;
}

body {
    font-family: 'DM Sans', sans-serif;
    background: var(--background);
    color: var(--text);
    min-height: 100vh;
    overflow-x: hidden;
}

a {
    text-decoration: none;
}

/* =========================
   HEADER
========================= */
.header {
    position: relative;
    overflow: hidden;

    background:
        radial-gradient(
            circle at 90% 20%,
            rgba(214,173,96,.13),
            transparent 28%
        ),
        linear-gradient(
            125deg,
            #064e3b,
            #075b40,
            #087f5b
        );

    color: white;
    padding: 28px 25px 100px;
}

.header::before {
    content: "۞";
    position: absolute;
    right: 4%;
    top: -110px;
    font-size: 350px;
    color: rgba(255,255,255,.035);
    pointer-events: none;
}

.header::after {
    content: "";
    position: absolute;
    width: 420px;
    height: 420px;
    border: 1px solid rgba(214,173,96,.13);
    border-radius: 50%;
    right: -170px;
    bottom: -290px;
}

.header-inner {
    position: relative;
    z-index: 2;
    max-width: 1200px;
    margin: auto;

    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
}

/* BRAND */

.brand {
    display: flex;
    align-items: center;
    gap: 15px;
}

.brand-icon {
    width: 58px;
    height: 58px;
    flex-shrink: 0;

    display: flex;
    justify-content: center;
    align-items: center;

    border-radius: 17px;
    background: rgba(214,173,96,.15);
    border: 1px solid rgba(214,173,96,.45);

    color: #f0d28b;
    font-size: 25px;
}

.brand-text h1 {
    font-family: 'Amiri', serif;
    font-size: 27px;
    line-height: 1.2;
    color: white;
}

.brand-text p {
    margin-top: 5px;
    font-size: 11px;
    color: #c9e5d8;
    letter-spacing: .3px;
}

/* ADMIN */

.admin-area {
    display: flex;
    align-items: center;
    gap: 12px;
}

.admin-user {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 9px 14px;

    background: rgba(255,255,255,.09);
    border: 1px solid rgba(255,255,255,.14);
    border-radius: 12px;
}

.admin-avatar {
    width: 34px;
    height: 34px;

    display: flex;
    justify-content: center;
    align-items: center;

    border-radius: 50%;
    background: rgba(214,173,96,.2);
    color: #f0d28b;
}

.admin-info small {
    display: block;
    font-size: 9px;
    color: #b9d8ca;
    margin-bottom: 3px;
}

.admin-info strong {
    display: block;
    font-size: 12px;
    color: white;
}

.logout {
    display: flex;
    align-items: center;
    gap: 8px;

    padding: 12px 15px;

    background: rgba(255,255,255,.09);
    border: 1px solid rgba(255,255,255,.17);

    color: white;
    border-radius: 11px;
    font-size: 11px;
    font-weight: 600;
    transition: .3s;
}

.logout:hover {
    background: #b44949;
    border-color: #b44949;
    transform: translateY(-2px);
}

/* =========================
   MAIN
========================= */

.container {
    max-width: 1200px;
    margin: -58px auto 0;
    padding: 0 25px 45px;
    position: relative;
    z-index: 5;
}

/* WELCOME */

.welcome {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 25px;
}

.welcome h2 {
    color: #a7cabd;
    font-size: 15px;
    font-weight: 800;
}

.welcome p {
    color: #698674;
    font-size: 11px;
    margin-top: 5px;
}

.welcome-label {
    display: inline-flex;
    align-items: center;
    gap: 7px;

    background: white;
    border: 1px solid #e7eee8;
    border-radius: 30px;

    padding: 9px 14px;

    font-size: 10px;
    font-weight: 700;
    color: var(--primary);
}

.welcome-label i {
    color: #d6ad60;
}

/* =========================
   STATISTIC CARDS
========================= */

.cards {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
    margin-bottom: 28px;
}

.card {
    position: relative;
    overflow: hidden;

    background: white;
    border: 1px solid #e9eee9;
    border-radius: 19px;
    padding: 24px;

    box-shadow: 0 7px 25px rgba(26,65,43,.045);
    transition: .3s;
}

.card:hover {
    transform: translateY(-4px);
    box-shadow: 0 13px 30px rgba(26,65,43,.09);
}

.card::after {
    content: "";
    position: absolute;

    width: 130px;
    height: 130px;

    border-radius: 50%;
    right: -65px;
    bottom: -75px;

    background: rgba(8,127,91,.035);
}

.card-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 22px;
}

.card-title {
    font-size: 11px;
    color: #7c8981;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .6px;
}

.card-icon {
    width: 46px;
    height: 46px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 14px;
    font-size: 18px;
}

.icon-saldo {
    background: #f8f1df;
    color: #aa852b;
}

.icon-masuk {
    background: #e5f5eb;
    color: #087f5b;
}

.icon-keluar {
    background: #fceaea;
    color: #c04d4d;
}

.nominal {
    position: relative;
    z-index: 1;

    font-size: clamp(19px, 2vw, 25px);
    font-weight: 800;
    letter-spacing: -.5px;
    overflow-wrap: anywhere;
}

.saldo {
    color: #075b40;
}

.masuk {
    color: #087f5b;
}

.keluar {
    color: #b44949;
}

.card-description {
    margin-top: 9px;
    color: #a0aaa4;
    font-size: 10px;
}

.card-description i {
    margin-right: 5px;
    font-size: 9px;
}

/* =========================
   ACTION
========================= */

.section-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 14px;
}

.section-heading h2 {
    font-size: 15px;
    font-weight: 800;
    color: #164a35;
}

.section-heading p {
    margin-top: 4px;
    font-size: 10px;
    color: #929e96;
}

.actions {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 16px;
    margin-bottom: 28px;
}

.action {
    position: relative;
    overflow: hidden;

    display: flex;
    justify-content: space-between;
    align-items: center;

    padding: 22px;
    border-radius: 17px;
    color: white;
    transition: .3s;
}

.action:hover {
    color: white;
    transform: translateY(-4px);
}

.action::after {
    content: "";
    position: absolute;

    width: 130px;
    height: 130px;

    border: 1px solid rgba(255,255,255,.12);
    border-radius: 50%;

    right: -45px;
    top: -65px;
}

.action-masuk {
    background: linear-gradient(120deg, #08734e, #0a9868);
    box-shadow: 0 8px 20px rgba(8,127,91,.13);
}

.action-keluar {
    background: linear-gradient(120deg, #a53e3e, #cb5959);
    box-shadow: 0 8px 20px rgba(180,73,73,.12);
}

.action-content {
    position: relative;
    z-index: 1;

    display: flex;
    align-items: center;
    gap: 14px;
}

.action-icon {
    width: 48px;
    height: 48px;

    display: flex;
    justify-content: center;
    align-items: center;

    border-radius: 14px;
    background: rgba(255,255,255,.15);
    font-size: 20px;
}

.action-text strong {
    display: block;
    font-size: 13px;
    margin-bottom: 5px;
}

.action-text span {
    display: block;
    font-size: 10px;
    color: rgba(255,255,255,.78);
}

.action-arrow {
    position: relative;
    z-index: 1;
    font-size: 13px;
    color: rgba(255,255,255,.8);
    transition: .3s;
}

.action:hover .action-arrow {
    transform: translateX(5px);
}

/* =========================
   HISTORY CARD
========================= */

.history-card {
    background: white;
    border: 1px solid #e8eee8;
    border-radius: 18px;
    padding: 21px 23px;

    display: flex;
    align-items: center;
    gap: 15px;

    margin-bottom: 28px;

    box-shadow: 0 7px 25px rgba(26,65,43,.045);
    transition: .3s;
}

.history-card:hover {
    box-shadow: 0 12px 30px rgba(26,65,43,.08);
}

.history-icon {
    width: 50px;
    height: 50px;
    flex-shrink: 0;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 14px;
    background: #e8f5ed;
    color: #087f5b;
    font-size: 19px;
}

.history-content {
    flex: 1;
}

.history-content h2 {
    color: #174c37;
    font-size: 14px;
    margin-bottom: 5px;
}

.history-content p {
    color: #929d95;
    font-size: 10px;
}

.history-button {
    display: inline-flex;
    align-items: center;
    gap: 9px;

    padding: 12px 17px;

    border-radius: 10px;
    background: #075b40;
    color: white;

    font-size: 10px;
    font-weight: 700;
    transition: .3s;
}

.history-button:hover {
    background: #087f5b;
    color: white;
    transform: translateX(2px);
}

/* =========================
   ISLAMIC VERSE
========================= */

.reminder-card {
    position: relative;
    overflow: hidden;

    padding: 38px 30px;

    border-radius: 22px;

    background:
        radial-gradient(
            circle at 90% 10%,
            rgba(214,173,96,.17),
            transparent 30%
        ),
        linear-gradient(
            130deg,
            #06432f,
            #087653
        );

    color: white;

    box-shadow: 0 12px 30px rgba(6,78,59,.12);
}

.reminder-card::before {
    content: "۞";

    position: absolute;
    right: 15px;
    top: -65px;

    font-size: 240px;
    color: rgba(255,255,255,.045);

    pointer-events: none;
}

.reminder-card::after {
    content: "";

    position: absolute;

    width: 230px;
    height: 230px;

    border: 1px solid rgba(214,173,96,.17);
    border-radius: 50%;

    right: -100px;
    bottom: -145px;

    pointer-events: none;
}

.reminder-content {
    position: relative;
    z-index: 2;

    max-width: 900px;
    margin: auto;
    text-align: center;
}

.reminder-label {
    display: inline-flex;
    align-items: center;
    gap: 8px;

    padding: 8px 15px;

    border: 1px solid rgba(214,173,96,.35);
    background: rgba(214,173,96,.12);

    color: #f2d99c;
    border-radius: 30px;

    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
}

.reminder-title {
    margin: 20px 0 10px;

    font-family: 'Playfair Display', serif;
    font-size: 24px;
    color: white;
}

.reminder-subtitle {
    color: #c5dfd0;
    font-size: 11px;
}

.reminder-arabic {
    font-family: 'Amiri', serif;

    font-size: clamp(29px, 4vw, 40px);
    line-height: 2.1;

    color: #f5dfa9;
    direction: rtl;

    margin: 25px auto;
}

.reminder-divider {
    width: 55px;
    height: 2px;

    background: #d6ad60;
    margin: 22px auto;
}

.reminder-translation {
    max-width: 760px;
    margin: auto;

    font-size: 13px;
    line-height: 2.1;

    color: #e2eee7;
}

.reminder-source {
    display: inline-block;

    margin-top: 24px;
    padding: 10px 19px;

    border-radius: 30px;

    background: rgba(255,255,255,.10);
    border: 1px solid rgba(255,255,255,.15);

    color: #f2d99c;

    font-size: 11px;
    font-weight: 700;
}

.reminder-footer {
    margin-top: 20px;
    color: #c5dfd0;
    font-size: 11px;
    font-style: italic;
    line-height: 1.8;
}

/* =========================
   FOOTER
========================= */

footer {
    text-align: center;
    padding: 30px 20px;

    color: #96a29a;
    font-size: 10px;
    line-height: 2;
}

footer i {
    color: #d6ad60;
    margin-right: 5px;
}

footer strong {
    color: #075b40;
}

/* =========================
   RESPONSIVE
========================= */

@media (max-width: 850px) {

    .header-inner {
        align-items: flex-start;
        flex-direction: column;
    }

    .admin-area {
        width: 100%;
        justify-content: space-between;
    }

    .cards {
        grid-template-columns: 1fr;
        gap: 13px;
    }

    .card {
        padding: 21px;
    }

    .nominal {
        font-size: 23px;
    }

}

@media (max-width: 600px) {

    .header {
        padding: 22px 17px 90px;
    }

    .brand-icon {
        width: 49px;
        height: 49px;
        font-size: 21px;
    }

    .brand-text h1 {
        font-size: 23px;
    }

    .brand-text p {
        font-size: 9px;
    }

    .container {
        padding-left: 15px;
        padding-right: 15px;
    }

    .welcome {
        align-items: flex-start;
        flex-direction: column;
    }

    .welcome h2 {
        font-size: 10px;
    }

    .actions {
        grid-template-columns: 1fr;
        gap: 12px;
    }

    .action {
        padding: 18px;
    }

    .history-card {
        flex-wrap: wrap;
        padding: 18px;
    }

    .history-content {
        min-width: 0;
    }

    .history-button {
        width: 100%;
        justify-content: center;
    }

    .admin-user {
        flex: 1;
        min-width: 0;
    }

    .admin-info strong {
        overflow-wrap: anywhere;
    }

    .logout {
        padding: 11px;
    }

    .reminder-card {
        padding: 28px 18px;
    }

    .reminder-title {
        font-size: 21px;
    }

    .reminder-arabic {
        font-size: 29px;
    }

    .reminder-translation {
        font-size: 11px;
    }

}

</style>

</head>

<body>

<!-- =========================
     HEADER
========================= -->

<header class="header">

    <div class="header-inner">

        <div class="brand">

            <div class="brand-icon">
                <i class="fa-solid fa-mosque"></i>
            </div>

            <div class="brand-text">

                <h1>Dashboard Admin</h1>

                <p>
                    Masjid Raya Desa Bunga Tanjung
                </p>

            </div>

        </div>


        <div class="admin-area">

            <div class="admin-user">

                <div class="admin-avatar">
                    <i class="fa-solid fa-user"></i>
                </div>

                <div class="admin-info">

                    <small>Administrator</small>

                    <strong>
                        <?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?>
                    </strong>

                </div>

            </div>

            <a href="../logout.php" class="logout">

                <i class="fa-solid fa-right-from-bracket"></i>

                Logout

            </a>

        </div>

    </div>

</header>


<!-- =========================
     MAIN CONTENT
========================= -->

<main class="container">


    <!-- WELCOME -->

    <section class="welcome">

        <div>

            <h2>
                Ahlan wa Sahlan! </br>
                Selamat datang di Dashboard Keuangan Masjid Raya Desa Bunga Tanjung. Kelola amanah dan pantau transparansi dana umat dengan mudah.
            </h2>


        </div>

        <div class="welcome-label">

            <i class="fa-solid fa-shield-heart"></i>

            Sistem Keuangan Masjid

        </div>

    </section>


    <!-- =========================
         STATISTIK KEUANGAN
    ========================= -->

    <section class="cards">


        <!-- SALDO -->

        <div class="card">

            <div class="card-top">

                <span class="card-title">
                    Total Saldo
                </span>

                <div class="card-icon icon-saldo">
                    <i class="fa-solid fa-wallet"></i>
                </div>

            </div>

            <div class="nominal saldo">
                <?= rupiah($total_saldo); ?>
            </div>

            <div class="card-description">

                <i class="fa-solid fa-circle-check"></i>

                Saldo keuangan masjid saat ini

            </div>

        </div>


        <!-- UANG MASUK -->

        <div class="card">

            <div class="card-top">

                <span class="card-title">
                    Total Uang Masuk
                </span>

                <div class="card-icon icon-masuk">
                    <i class="fa-solid fa-arrow-down"></i>
                </div>

            </div>

            <div class="nominal masuk">
                <?= rupiah($total_masuk); ?>
            </div>

            <div class="card-description">

                <i class="fa-solid fa-circle-arrow-down"></i>

                Akumulasi seluruh pemasukan

            </div>

        </div>


        <!-- UANG KELUAR -->

        <div class="card">

            <div class="card-top">

                <span class="card-title">
                    Total Uang Keluar
                </span>

                <div class="card-icon icon-keluar">
                    <i class="fa-solid fa-arrow-up"></i>
                </div>

            </div>

            <div class="nominal keluar">
                <?= rupiah($total_keluar); ?>
            </div>

            <div class="card-description">

                <i class="fa-solid fa-circle-arrow-up"></i>

                Akumulasi seluruh pengeluaran

            </div>

        </div>


    </section>


    <!-- =========================
         KELOLA TRANSAKSI
    ========================= -->

    <section>

        <div class="section-heading">

            <div>

                <h2>Kelola Transaksi</h2>

                <p>
                    Pilih aktivitas keuangan yang ingin dilakukan.
                </p>

            </div>

        </div>


        <div class="actions">


            <!-- UANG MASUK -->

            <a
                href="tambah.php?jenis=masuk"
                class="action action-masuk"
            >

                <div class="action-content">

                    <div class="action-icon">
                        <i class="fa-solid fa-hand-holding-heart"></i>
                    </div>

                    <div class="action-text">

                        <strong>Tambah Uang Masuk</strong>

                        <span>
                            Catat donasi dan pemasukan masjid
                        </span>

                    </div>

                </div>

                <i class="fa-solid fa-arrow-right action-arrow"></i>

            </a>


            <!-- UANG KELUAR -->

            <a
                href="tambah.php?jenis=keluar"
                class="action action-keluar"
            >

                <div class="action-content">

                    <div class="action-icon">
                        <i class="fa-solid fa-money-bill-transfer"></i>
                    </div>

                    <div class="action-text">

                        <strong>Tambah Uang Keluar</strong>

                        <span>
                            Catat pengeluaran dana masjid
                        </span>

                    </div>

                </div>

                <i class="fa-solid fa-arrow-right action-arrow"></i>

            </a>


        </div>

    </section>


    <!-- =========================
         RIWAYAT TRANSAKSI
    ========================= -->

    <section class="history-card">

        <div class="history-icon">
            <i class="fa-solid fa-receipt"></i>
        </div>

        <div class="history-content">

            <h2>Riwayat Transaksi</h2>

            <p>
                Lihat dan kelola seluruh transaksi keuangan masjid.
            </p>

        </div>

        <a href="riwayat.php" class="history-button">

            Lihat Riwayat

            <i class="fa-solid fa-arrow-right"></i>

        </a>

        <a href="cetakpdf.php" class="history-button">

            Cetak Laporan

            <i class="fa-solid fa-file-pdf"></i>

        </a>

    </section>


    <!-- =========================
         PENGINGAT AL-QURAN
    ========================= -->

    <section class="reminder-card">

        <div class="reminder-content">

            <div class="reminder-label">

                <i class="fa-solid fa-book-open"></i>

                Pengingat Islami

            </div>


            <h2 class="reminder-title">

                Amanah dan Kejujuran

            </h2>


            <p class="reminder-subtitle">

                Menjaga amanah merupakan tanggung jawab setiap manusia.

            </p>


            <!-- AYAT ARAB -->

            <div class="reminder-arabic">

                إِنَّ اللّٰهَ يَأْمُرُكُمْ أَنْ تُؤَدُّوا الْأَمَانَاتِ إِلَىٰ أَهْلِهَا ۙ وَإِذَا حَكَمْتُمْ بَيْنَ النَّاسِ أَنْ تَحْكُمُوا بِالْعَدْلِ

            </div>


            <div class="reminder-divider"></div>


            <!-- TERJEMAHAN -->

            <p class="reminder-translation">

                "Sesungguhnya Allah menyuruh kamu menyampaikan
                amanat kepada yang berhak menerimanya, dan apabila
                kamu menetapkan hukum di antara manusia hendaknya
                kamu menetapkannya dengan adil. Sesungguhnya Allah
                sebaik-baik yang memberi pengajaran kepadamu.
                Sungguh, Allah Maha Mendengar, Maha Melihat."

            </p>


            <!-- SUMBER -->

            <div class="reminder-source">

                <i class="fa-solid fa-book-quran"></i>

                QS. An-Nisa' Ayat 58

            </div>


            <p class="reminder-footer">

                "Kepercayaan adalah amanah, kejujuran adalah kewajiban."

            </p>

        </div>

    </section>


</main>


<!-- =========================
     FOOTER
========================= -->

<footer>

    <i class="fa-solid fa-mosque"></i>

    Sistem Informasi Keuangan

    <strong>
        Masjid Raya Desa Bunga Tanjung
    </strong>

    <br>

    Mengelola Amanah, Menjaga Kepercayaan.

    <br>

    Developed by

    <strong>
        Ebin Diarta Pratama
    </strong>

</footer>


</body>

</html>