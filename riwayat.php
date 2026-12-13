<?php
require_once "config.php";

/* =========================
   DEFAULT: SEMUA TRANSAKSI
========================= */

$riwayat = $conn->query("
    SELECT *
    FROM transaksi
    ORDER BY tanggal DESC, id DESC
");


/* =========================
   FILTER TRANSAKSI
========================= */

if (isset($_GET['filter'])) {

    $filter = $_GET['filter'];

    if ($filter === 'masuk' || $filter === 'keluar') {

        $stmt = $conn->prepare("
            SELECT *
            FROM transaksi
            WHERE jenis = ?
            ORDER BY tanggal DESC, id DESC
        ");

        $stmt->bind_param("s", $filter);
        $stmt->execute();

        $riwayat = $stmt->get_result();
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Riwayat Transaksi - Masjid Raya Desa Bunga Tanjung</title>

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Font Awesome -->
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    >

    <!-- Google Font -->
    <link
        href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Poppins:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;

            font-family: 'Poppins', sans-serif;

            background: #f7f8f5;

            color: #26332d;
        }


        /* ==========================
           HEADER
        ========================== */

        .hero {

            position: relative;

            overflow: hidden;

            background:
                linear-gradient(
                    135deg,
                    #073b2a,
                    #0b5d42
                );

            color: white;

            padding: 42px 20px 90px;

            text-align: center;
        }


        .hero::before {

            content: "☾";

            position: absolute;

            font-size: 180px;

            color: rgba(255,255,255,.035);

            top: -70px;

            left: -20px;

            transform: rotate(-20deg);
        }


        .hero::after {

            content: "✦";

            position: absolute;

            font-size: 180px;

            color: rgba(212,175,55,.06);

            right: -20px;

            bottom: -100px;
        }


        .hero-content {

            position: relative;

            z-index: 2;

            max-width: 900px;

            margin: auto;
        }


        .mosque-icon {

            width: 65px;
            height: 65px;

            margin: 0 auto 15px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 50%;

            background: rgba(212,175,55,.15);

            border: 1px solid rgba(212,175,55,.45);

            color: #e6c65c;

            font-size: 28px;
        }


        .hero h1 {

            margin: 0;

            font-family: 'Amiri', serif;

            font-size: 32px;

            font-weight: 700;
        }


        .hero p {

            margin: 5px 0 0;

            color: #d9eee5;

            font-size: 13px;
        }


        .gold-line {

            width: 70px;

            height: 3px;

            margin: 18px auto 0;

            background: #d4af37;

            border-radius: 10px;
        }


        /* ==========================
           CONTENT
        ========================== */

        .content {

            max-width: 1100px;

            margin: -55px auto 0;

            padding: 0 20px 40px;

            position: relative;

            z-index: 5;
        }


        /* ==========================
           TRANSACTION CARD
        ========================== */

        .transaction-card {

            background: white;

            border-radius: 20px;

            padding: 28px;

            border-top: 4px solid #d4af37;

            box-shadow:
                0 10px 30px rgba(0,0,0,.08);
        }


        /* ==========================
           TITLE
        ========================== */

        .title-area {

            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 20px;

            margin-bottom: 25px;
        }


        .title-left {

            display: flex;

            align-items: center;

            gap: 14px;
        }


        .title-icon {

            width: 48px;
            height: 48px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 12px;

            background: #f7f1dd;

            color: #a48218;

            font-size: 19px;
        }


        .title-left h2 {

            margin: 0;

            color: #07553b;

            font-size: 19px;

            font-weight: 700;
        }


        .title-left p {

            margin: 3px 0 0;

            color: #9aa49f;

            font-size: 11px;
        }


        .back-btn {

            display: inline-flex;

            align-items: center;

            gap: 7px;

            padding: 9px 15px;

            border: 1px solid #dce3df;

            border-radius: 9px;

            color: #52615a;

            background: white;

            text-decoration: none;

            font-size: 12px;

            font-weight: 500;

            transition: .3s;
        }


        .back-btn:hover {

            background: #07553b;

            border-color: #07553b;

            color: white;
        }


        /* ==========================
           FILTER
        ========================== */

        .filter-area {

            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 15px;

            margin-bottom: 22px;

            padding: 14px;

            background: #f8faf9;

            border: 1px solid #edf0ed;

            border-radius: 12px;
        }


        .filter-label {

            display: flex;

            align-items: center;

            gap: 8px;

            color: #63716a;

            font-size: 12px;

            font-weight: 500;
        }


        .filter-buttons {

            display: flex;

            gap: 8px;

            flex-wrap: wrap;
        }


        .filter-btn {

            display: inline-flex;

            align-items: center;

            gap: 6px;

            padding: 8px 14px;

            border-radius: 8px;

            text-decoration: none;

            font-size: 11px;

            font-weight: 600;

            transition: .25s;
        }


        .filter-all {

            color: #53615a;

            border: 1px solid #d9dfdc;

            background: white;
        }


        .filter-all:hover {

            background: #07553b;

            border-color: #07553b;

            color: white;
        }


        .filter-in {

            color: #08734e;

            border: 1px solid #bde2d0;

            background: #f0faf5;
        }


        .filter-in:hover {

            background: #08734e;

            color: white;
        }


        .filter-out {

            color: #b44949;

            border: 1px solid #efd0d0;

            background: #fff7f7;
        }


        .filter-out:hover {

            background: #b44949;

            color: white;
        }


        /* ==========================
           TABLE
        ========================== */

        .table-container {

            overflow-x: auto;

            border: 1px solid #e8ece9;

            border-radius: 12px;
        }


        table {

            width: 100%;

            border-collapse: collapse;

            min-width: 650px;
        }


        thead th {

            background: #07553b;

            color: white;

            padding: 14px 16px;

            text-align: left;

            font-size: 11px;

            font-weight: 600;

            white-space: nowrap;
        }


        tbody td {

            padding: 14px 16px;

            border-bottom: 1px solid #edf0ed;

            font-size: 12px;

            color: #53615a;

            vertical-align: middle;
        }


        tbody tr:last-child td {

            border-bottom: none;
        }


        tbody tr:hover {

            background: #f8fbf9;
        }


        .tanggal {

            white-space: nowrap;

            color: #697770;
        }


        .keterangan {

            color: #35443c;

            font-weight: 500;
        }


        .badge {

            display: inline-flex;

            align-items: center;

            gap: 6px;

            padding: 6px 10px;

            border-radius: 20px;

            font-size: 10px;

            font-weight: 600;
        }


        .badge-masuk {

            background: #e6f5ed;

            color: #08734e;
        }


        .badge-keluar {

            background: #faeaea;

            color: #b44949;
        }


        .jumlah {

            font-weight: 700;

            white-space: nowrap;
        }


        .jumlah.masuk {

            color: #08734e;
        }


        .jumlah.keluar {

            color: #b44949;
        }


        /* ==========================
           EMPTY
        ========================== */

        .empty {

            text-align: center;

            padding: 45px 20px !important;

            color: #9aa49f !important;
        }


        .empty i {

            display: block;

            font-size: 30px;

            margin-bottom: 10px;

            color: #c6cec9;
        }


        /* ==========================
           FOOTER
        ========================== */

        footer {

            text-align: center;

            padding: 30px 20px;

            color: #929c96;

            font-size: 11px;
        }


        footer i {

            color: #d4af37;

            margin-right: 5px;
        }


        footer strong {

            color: #07553b;
        }


        /* ==========================
           MOBILE
        ========================== */

        @media (max-width: 700px) {

            .hero {

                padding: 35px 20px 85px;
            }


            .hero h1 {

                font-size: 26px;
            }


            .hero p {

                font-size: 11px;
            }


            .content {

                margin-top: -50px;
            }


            .transaction-card {

                padding: 20px;
            }


            .title-area {

                align-items: flex-start;

                flex-direction: column;
            }


            .back-btn {

                width: 100%;

                justify-content: center;
            }


            .filter-area {

                align-items: flex-start;

                flex-direction: column;
            }


            .filter-buttons {

                width: 100%;
            }


            .filter-btn {

                flex: 1;

                justify-content: center;
            }

        }


        @media (max-width: 450px) {

            .title-left h2 {

                font-size: 17px;
            }


            .filter-buttons {

                display: grid;

                grid-template-columns: repeat(3, 1fr);
            }


            .filter-btn {

                padding: 8px 5px;

                font-size: 10px;
            }

        }

    </style>

</head>

<body>


<!-- ==========================
     HEADER
========================== -->

<header class="hero">

    <div class="hero-content">

        <div class="mosque-icon">

            <i class="fas fa-mosque"></i>

        </div>


        <h1>
            Masjid Raya Desa Bunga Tanjung
        </h1>


        <p>
            Sistem Informasi Keuangan Masjid
        </p>


        <div class="gold-line"></div>

    </div>

</header>


<!-- ==========================
     CONTENT
========================== -->

<main class="content">


    <section class="transaction-card">


        <!-- JUDUL -->

        <div class="title-area">


            <div class="title-left">

                <div class="title-icon">

                    <i class="fas fa-file-invoice"></i>

                </div>


                <div>

                    <h2>
                        Riwayat Transaksi
                    </h2>

                    <p>
                        Daftar pemasukan dan pengeluaran masjid
                    </p>

                </div>

            </div>


            <a
                href="index.php"
                class="back-btn"
            >

                <i class="fas fa-arrow-left"></i>

                Kembali

            </a>

        </div>


        <!-- ==========================
             FILTER
        ========================== -->

        <div class="filter-area">


            <div class="filter-label">

                <i class="fas fa-filter"></i>

                Filter transaksi

            </div>


            <div class="filter-buttons">


                <a
                    href="riwayat.php"
                    class="filter-btn filter-all"
                >

                    <i class="fas fa-list"></i>

                    Semua

                </a>


                <a
                    href="riwayat.php?filter=masuk"
                    class="filter-btn filter-in"
                >

                    <i class="fas fa-arrow-down"></i>

                    Masuk

                </a>


                <a
                    href="riwayat.php?filter=keluar"
                    class="filter-btn filter-out"
                >

                    <i class="fas fa-arrow-up"></i>

                    Keluar

                </a>


            </div>

        </div>


        <!-- ==========================
             TABLE
        ========================== -->

        <div class="table-container">

            <table>

                <thead>

                    <tr>

                        <th>
                            Tanggal
                        </th>

                        <th>
                            Keterangan
                        </th>

                        <th>
                            Jenis
                        </th>

                        <th>
                            Jumlah
                        </th>

                    </tr>

                </thead>


                <tbody>


                <?php if ($riwayat->num_rows > 0): ?>


                    <?php while ($data = $riwayat->fetch_assoc()): ?>


                        <tr>


                            <td class="tanggal">

                                <i class="far fa-calendar-alt me-1"></i>

                                <?= htmlspecialchars($data["tanggal"]); ?>

                            </td>


                            <td class="keterangan">

                                <?= htmlspecialchars($data["keterangan"]); ?>

                            </td>


                            <td>


                                <?php if ($data["jenis"] === "masuk"): ?>


                                    <span class="badge badge-masuk">

                                        <i class="fas fa-arrow-down"></i>

                                        Masuk

                                    </span>


                                <?php else: ?>


                                    <span class="badge badge-keluar">

                                        <i class="fas fa-arrow-up"></i>

                                        Keluar

                                    </span>


                                <?php endif; ?>


                            </td>


                            <td
                                class="jumlah <?= $data["jenis"] === "masuk" ? "masuk" : "keluar"; ?>"
                            >

                                <?= rupiah($data["jumlah"]); ?>

                            </td>


                        </tr>


                    <?php endwhile; ?>


                <?php else: ?>


                    <tr>

                        <td
                            colspan="4"
                            class="empty"
                        >

                            <i class="fas fa-receipt"></i>

                            Belum ada transaksi.

                        </td>

                    </tr>


                <?php endif; ?>


                </tbody>

            </table>

        </div>


    </section>


</main>


<!-- ==========================
     FOOTER
========================== -->

<footer>

    <i class="fas fa-mosque"></i>

    Sistem Informasi Keuangan
    <strong>Masjid Raya Desa Bunga Tanjung</strong>

    <br>

    Developed by
    <strong>Ebin Diarta Pratama</strong>

</footer>


</body>

</html>