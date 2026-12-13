
<?php
require_once "config.php";

/* TOTAL PEMASUKAN */
$result_masuk = $conn->query("
    SELECT COALESCE(SUM(jumlah), 0) AS total
    FROM transaksi
    WHERE jenis = 'masuk'
");

$total_masuk = $result_masuk->fetch_assoc()["total"];

/* TOTAL PENGELUARAN */
$result_keluar = $conn->query("
    SELECT COALESCE(SUM(jumlah), 0) AS total
    FROM transaksi
    WHERE jenis = 'keluar'
");

$total_keluar = $result_keluar->fetch_assoc()["total"];

/* TOTAL SALDO */
$total_saldo = $total_masuk - $total_keluar;
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Masjid Raya | Sistem Informasi Keuangan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --green-dark: #082c23;
            --green: #0b5941;
            --green-light: #147858;
            --gold: #d8b65c;
            --gold-light: #f3df9b;
            --background: #f5f7f3;
            --text: #25372f;
            --muted: #84918a;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--background);
            color: var(--text);
            overflow-x: hidden;
        }

        /* ==============================
           HERO SECTION
        ============================== */

        .hero {
            position: relative;
            min-height: 440px;
            padding: 25px 7% 125px;
            overflow: hidden;
            background:
                radial-gradient(circle at 85% 20%, rgba(216,182,92,.15), transparent 25%),
                radial-gradient(circle at 10% 90%, rgba(32,135,99,.25), transparent 30%),
                linear-gradient(125deg, #061f19, #0a4835 55%, #0b6346);
            color: white;
        }

        .hero::before {
            content: "";
            position: absolute;
            width: 500px;
            height: 500px;
            border: 1px solid rgba(255,255,255,.07);
            border-radius: 50%;
            top: -260px;
            right: -100px;
            box-shadow:
                0 0 0 35px rgba(255,255,255,.018),
                0 0 0 70px rgba(255,255,255,.015);
        }

        .hero::after {
            content: "۞";
            position: absolute;
            right: 7%;
            bottom: -115px;
            font-size: 330px;
            color: rgba(255,255,255,.035);
            pointer-events: none;
        }

        .navbar-custom {
            position: relative;
            z-index: 5;
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1250px;
            margin: auto;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: white;
            text-decoration: none;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            border: 1px solid rgba(243,223,155,.5);
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gold-light);
            background: rgba(255,255,255,.07);
            font-size: 20px;
        }

        .brand-name {
            font-weight: 800;
            font-size: 15px;
            letter-spacing: .3px;
        }

        .brand-sub {
            font-size: 10px;
            color: #c0d8cb;
            margin-top: 2px;
        }

        .admin-btn {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 11px 19px;
            color: white;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            border: 1px solid rgba(255,255,255,.25);
            border-radius: 10px;
            background: rgba(255,255,255,.08);
            transition: .3s;
        }

        .admin-btn:hover {
            background: var(--gold);
            color: var(--green-dark);
            border-color: var(--gold);
            transform: translateY(-2px);
        }

        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
            max-width: 800px;
            margin: 75px auto 0;
        }

        .hero-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 15px;
            border: 1px solid rgba(243,223,155,.35);
            border-radius: 30px;
            background: rgba(255,255,255,.06);
            color: var(--gold-light);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 22px;
        }

        .hero h1 {
            font-family: 'Amiri', serif;
            font-size: clamp(35px, 5vw, 57px);
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 12px;
        }

        .hero-description {
            color: #c4ddd1;
            font-size: 13px;
            line-height: 1.9;
        }

        .hero-divider {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 12px;
            margin-top: 25px;
        }

        .hero-divider span {
            width: 55px;
            height: 1px;
            background: var(--gold);
        }

        .hero-divider i {
            color: var(--gold);
            font-size: 11px;
        }

        /* ==============================
           MAIN CONTENT
        ============================== */

        .main-content {
            max-width: 1120px;
            padding: 0 25px 60px;
            margin: -75px auto 0;
            position: relative;
            z-index: 10;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 0 0 17px;
        }

        .section-heading h3 {
            font-size: 15px;
            font-weight: 800;
            margin: 0;
            color: #294238;
        }

        .section-heading p {
            font-size: 11px;
            color: var(--muted);
            margin: 5px 0 0;
        }

        .live-status {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 10px;
            font-weight: 700;
            color: #16845b;
            background: #e5f5eb;
            padding: 8px 12px;
            border-radius: 30px;
        }

        .live-dot {
            width: 7px;
            height: 7px;
            background: #20a66c;
            border-radius: 50%;
            box-shadow: 0 0 0 4px rgba(32,166,108,.12);
        }

        /* ==============================
           SALDO CARD
        ============================== */

        .balance-card {
            position: relative;
            overflow: hidden;
            padding: 35px 40px;
            border-radius: 20px;
            background:
                radial-gradient(circle at 90% 10%, rgba(216,182,92,.17), transparent 28%),
                linear-gradient(120deg, #082e24, #0d6045);
            color: white;
            box-shadow: 0 15px 35px rgba(8,55,38,.16);
            margin-bottom: 32px;
        }

        .balance-card::after {
            content: "۞";
            position: absolute;
            right: 35px;
            top: -55px;
            font-size: 230px;
            color: rgba(255,255,255,.045);
            pointer-events: none;
        }

        .balance-content {
            position: relative;
            z-index: 2;
        }

        .balance-top {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #c3dbcf;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: .7px;
        }

        .balance-top i {
            color: var(--gold-light);
        }

        .balance-amount {
            font-size: clamp(28px, 4vw, 42px);
            font-weight: 800;
            letter-spacing: -.8px;
            margin: 16px 0 10px;
            overflow-wrap: anywhere;
        }

        .balance-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .balance-note {
            font-size: 11px;
            color: #b4d0c1;
        }

        .balance-decoration {
            color: var(--gold-light);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        /* ==============================
           STATISTICS
        ============================== */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 32px;
        }

        .stat-card {
            position: relative;
            overflow: hidden;
            padding: 25px;
            border-radius: 17px;
            background: white;
            border: 1px solid #e9eee9;
            box-shadow: 0 5px 20px rgba(26,55,39,.035);
            transition: .3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 13px 28px rgba(26,55,39,.09);
        }

        .stat-card::after {
            content: "";
            position: absolute;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            right: -40px;
            bottom: -45px;
            background: currentColor;
            opacity: .035;
        }

        .stat-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 23px;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
        }

        .income .stat-icon {
            color: #078457;
            background: #e7f6ed;
        }

        .expense .stat-icon {
            color: #d15c59;
            background: #fff0ed;
        }

        .stat-tag {
            font-size: 10px;
            font-weight: 700;
            padding: 6px 10px;
            border-radius: 30px;
        }

        .income .stat-tag {
            color: #078457;
            background: #e7f6ed;
        }

        .expense .stat-tag {
            color: #d15c59;
            background: #fff0ed;
        }

        .stat-title {
            color: #89958d;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .stat-amount {
            font-size: clamp(19px, 2.5vw, 27px);
            font-weight: 800;
            overflow-wrap: anywhere;
            letter-spacing: -.5px;
        }

        .income .stat-amount {
            color: #087b51;
        }

        .expense .stat-amount {
            color: #c74e4e;
        }

        .stat-description {
            margin-top: 9px;
            color: #a1aaa4;
            font-size: 10px;
        }

        /* ==============================
           HISTORY CARD
        ============================== */

        .history-card {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            background: white;
            padding: 25px 28px;
            border-radius: 17px;
            border: 1px solid #e9eee9;
            box-shadow: 0 5px 20px rgba(26,55,39,.035);
            transition: .3s;
        }

        .history-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .history-icon {
            width: 53px;
            height: 53px;
            border-radius: 15px;
            background: #f8f1df;
            color: #a9872e;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .history-info h4 {
            font-size: 14px;
            font-weight: 800;
            color: #30453a;
            margin-bottom: 6px;
        }

        .history-info p {
            font-size: 11px;
            color: #9aa49d;
            margin: 0;
            line-height: 1.6;
        }

        .history-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 11px;
            padding: 13px 20px;
            background: var(--green);
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
            transition: .3s;
        }

        .history-btn:hover {
            background: var(--green-light);
            color: white;
            transform: translateX(3px);
        }

        .history-btn i {
            transition: .3s;
        }

        .history-btn:hover i {
            transform: translateX(4px);
        }

        /* ==============================
           FOOTER
        ============================== */

        footer {
            background: #082a21;
            color: #a9c3b5;
            padding: 38px 20px 25px;
            text-align: center;
            margin-top: 10px;
        }

        .footer-icon {
            width: 43px;
            height: 43px;
            margin: 0 auto 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(216,182,92,.4);
            color: var(--gold);
            border-radius: 13px;
            font-size: 19px;
        }

        .footer-title {
            font-family: 'Amiri', serif;
            color: white;
            font-size: 20px;
            font-weight: 700;
        }

        .footer-description {
            font-size: 10px;
            color: #8fa99a;
            margin-top: 5px;
        }

        .footer-divider {
            width: 45px;
            height: 1px;
            background: var(--gold);
            margin: 20px auto;
        }

        .developer {
            font-size: 11px;
            color: #9cb4a5;
        }

        .developer strong {
            color: var(--gold-light);
        }

        .copyright {
            font-size: 9px;
            color: #718e7e;
            margin-top: 18px;
        }

        /* ==============================
           RESPONSIVE
        ============================== */

        @media (max-width: 768px) {
            .hero {
                padding: 22px 20px 115px;
                min-height: 400px;
            }

            .hero-content {
                margin-top: 75px;
            }

            .hero h1 {
                font-size: 38px;
            }

            .main-content {
                padding: 0 16px 40px;
            }

            .balance-card {
                padding: 28px 24px;
            }

            .balance-card::after {
                right: -40px;
                font-size: 170px;
            }

            .stats-grid {
                gap: 13px;
            }

            .stat-card {
                padding: 20px 16px;
            }

            .history-card {
                padding: 22px;
            }
        }

        @media (max-width: 520px) {
            .brand-name {
                font-size: 12px;
            }

            .brand-sub {
                font-size: 9px;
            }

            .brand-icon {
                width: 38px;
                height: 38px;
            }

            .admin-btn {
                padding: 10px 12px;
                font-size: 10px;
            }

            .hero {
                min-height: 375px;
            }

            .hero-content {
                margin-top: 65px;
            }

            .hero h1 {
                font-size: 34px;
            }

            .hero-description {
                font-size: 11px;
            }

            .section-heading h3 {
                font-size: 13px;
            }

            .live-status {
                font-size: 9px;
                padding: 7px 9px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .stat-card {
                padding: 22px;
            }

            .stat-header {
                margin-bottom: 16px;
            }

            .balance-amount {
                font-size: 27px;
            }

            .balance-bottom {
                align-items: flex-start;
                flex-direction: column;
            }

            .history-card {
                flex-direction: column;
                align-items: stretch;
            }

            .history-btn {
                width: 100%;
            }

            .history-info h4 {
                font-size: 13px;
            }
        }
    </style>
</head>

<body>

    <!-- HERO -->
    <header class="hero">

        <nav class="navbar-custom">

            <a href="index.php" class="brand">
                <div class="brand-icon">
                    <i class="fas fa-mosque"></i>
                </div>

                <div>
                    <div class="brand-name">MASJID RAYA</div>
                    <div class="brand-sub">Bunga Tanjung</div>
                </div>
            </a>

            <a href="login.php" class="admin-btn">
                <i class="fas fa-user-shield"></i>
                Login Admin
            </a>

        </nav>

        <div class="hero-content">

            <div class="hero-label">
                <i class="fas fa-star"></i>
                Sistem Informasi Keuangan
            </div>

            <h1>Masjid Raya Desa<br>Bunga Tanjung</h1>

            <p class="hero-description">
                Transparansi dan keterbukaan pengelolaan keuangan masjid.<br>
                Bersama menjaga amanah umat.
            </p>

            <div class="hero-divider">
                <span></span>
                <i class="fas fa-mosque"></i>
                <span></span>
            </div>

        </div>

    </header>


    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- SECTION HEADING -->
        <div class="section-heading">

            <div>
                <h3>Ringkasan Keuangan</h3>
                <p>Informasi kondisi keuangan masjid</p>
            </div>

            <div class="live-status">
                <span class="live-dot"></span>
                Data Keuangan
            </div>

        </div>


        <!-- SALDO -->
        <section class="balance-card">

            <div class="balance-content">

                <div class="balance-top">
                    <i class="fas fa-wallet"></i>
                    TOTAL SALDO MASJID
                </div>

                <div class="balance-amount">
                    <?= rupiah($total_saldo); ?>
                </div>

                <div class="balance-bottom">

                    <div class="balance-note">
                        Saldo bersih berdasarkan seluruh pemasukan dan pengeluaran.
                    </div>

                    <div class="balance-decoration">
                        <i class="fas fa-shield-heart"></i>
                        AMANAH UMAT
                    </div>

                </div>

            </div>

        </section>


        <!-- STATISTIK -->
        <div class="section-heading">

            <div>
                <h3>Statistik Keuangan</h3>
                <p>Akumulasi dana masuk dan keluar</p>
            </div>

        </div>

        <section class="stats-grid">

            <!-- PEMASUKAN -->
            <div class="stat-card income">

                <div class="stat-header">

                    <div class="stat-icon">
                        <i class="fas fa-hand-holding-heart"></i>
                    </div>

                    <span class="stat-tag">
                        <i class="fas fa-arrow-trend-up"></i>
                        PEMASUKAN
                    </span>

                </div>

                <div class="stat-title">
                    Total Pemasukan
                </div>

                <div class="stat-amount">
                    <?= rupiah($total_masuk); ?>
                </div>

                <div class="stat-description">
                    <i class="fas fa-circle-check"></i>
                    Seluruh dana yang diterima masjid
                </div>

            </div>


            <!-- PENGELUARAN -->
            <div class="stat-card expense">

                <div class="stat-header">

                    <div class="stat-icon">
                        <i class="fas fa-money-bill-transfer"></i>
                    </div>

                    <span class="stat-tag">
                        <i class="fas fa-arrow-trend-down"></i>
                        PENGELUARAN
                    </span>

                </div>

                <div class="stat-title">
                    Total Pengeluaran
                </div>

                <div class="stat-amount">
                    <?= rupiah($total_keluar); ?>
                </div>

                <div class="stat-description">
                    <i class="fas fa-receipt"></i>
                    Seluruh dana yang digunakan masjid
                </div>

            </div>

        </section>


        <!-- RIWAYAT -->
        <div class="section-heading">

            <div>
                <h3>Informasi Transaksi</h3>
                <p>Akses laporan keuangan masjid</p>
            </div>

        </div>

        <section class="history-card">

            <div class="history-left">

                <div class="history-icon">
                    <i class="fas fa-file-invoice-dollar"></i>
                </div>

                <div class="history-info">

                    <h4>Riwayat Transaksi</h4>

                    <p>
                        Lihat detail pemasukan dan pengeluaran
                        yang tercatat dalam sistem.
                    </p>

                </div>

            </div>

            <a href="riwayat.php" class="history-btn">

                Lihat Riwayat

                <i class="fas fa-arrow-right"></i>

            </a>

        </section>

    </main>


    <!-- FOOTER -->
    <footer>

        <div class="footer-icon">
            <i class="fas fa-mosque"></i>
        </div>

        <div class="footer-title">
            Masjid Raya Desa Bunga Tanjung
        </div>

        <div class="footer-description">
            Sistem Informasi Keuangan Masjid
        </div>

        <div class="footer-divider"></div>

        <div class="developer">
            <i class="fas fa-code"></i>
            Developed with care by
            <strong>Ebin Diarta Pratama</strong>
        </div>

        <div class="copyright">
            &copy; <?= date("Y"); ?> Masjid Raya Desa Bunga Tanjung.
            All Rights Reserved.
        </div>

    </footer>

</body>
</html>
