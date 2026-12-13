<?php

require_once "../config.php";

wajib_admin();


/* =========================
   FILTER DAN PAGINATION
========================= */

$filter = $_GET["filter"] ?? "semua";

if (!in_array($filter, ["semua", "masuk", "keluar"], true)) {
    $filter = "semua";
}

$batas = 25;

$halaman = isset($_GET["halaman"])
    ? max(1, (int) $_GET["halaman"])
    : 1;


/* =========================
   HITUNG TOTAL TRANSAKSI
========================= */

if ($filter === "masuk" || $filter === "keluar") {

    $stmt_total = $conn->prepare("
        SELECT COUNT(*) AS total
        FROM transaksi
        WHERE jenis = ?
    ");

    $stmt_total->bind_param("s", $filter);
    $stmt_total->execute();

    $result_total = $stmt_total->get_result();

} else {

    $result_total = $conn->query("
        SELECT COUNT(*) AS total
        FROM transaksi
    ");

}

$data_total = $result_total->fetch_assoc();
$total_data = (int) $data_total["total"];

$total_halaman = (int) ceil($total_data / $batas);

if ($total_halaman > 0 && $halaman > $total_halaman) {
    $halaman = $total_halaman;
}

$offset = ($halaman - 1) * $batas;


/* =========================
   AMBIL DATA PER HALAMAN
========================= */

if ($filter === "masuk" || $filter === "keluar") {

    $stmt = $conn->prepare("
        SELECT *
        FROM transaksi
        WHERE jenis = ?
        ORDER BY tanggal DESC, id DESC
        LIMIT ? OFFSET ?
    ");

    $stmt->bind_param("sii", $filter, $batas, $offset);
    $stmt->execute();

    $transaksi = $stmt->get_result();

} else {

    $stmt = $conn->prepare("
        SELECT *
        FROM transaksi
        ORDER BY tanggal DESC, id DESC
        LIMIT ? OFFSET ?
    ");

    $stmt->bind_param("ii", $batas, $offset);
    $stmt->execute();

    $transaksi = $stmt->get_result();

}

$mulai_data = $total_data > 0 ? $offset + 1 : 0;
$sampai_data = min($offset + $batas, $total_data);

$url_filter = $filter !== "semua"
    ? "&filter=" . urlencode($filter)
    : "";

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Riwayat Transaksi - Masjid Raya Desa Bunga Tanjung
    </title>


    <!-- Google Font -->

    <link
        href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Poppins:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >


    <!-- Font Awesome -->

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    >


    <style>

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }


        body {

            font-family: 'Poppins', sans-serif;

            background: #f5f7f5;

            color: #26332d;
        }


        /* ==========================
           HEADER
        ========================== */

        .header {

            background:
                linear-gradient(
                    135deg,
                    #073b2a,
                    #07553b,
                    #0b7652
                );

            color: white;

            padding: 24px 20px;
        }


        .header-inner {

            max-width: 1150px;

            margin: auto;

            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 20px;
        }


        .brand {

            display: flex;

            align-items: center;

            gap: 12px;
        }


        .brand-icon {

            width: 46px;
            height: 46px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 12px;

            background: rgba(212,175,55,.15);

            border: 1px solid rgba(212,175,55,.35);

            color: #e6c65c;

            font-size: 20px;
        }


        .brand h1 {

            font-family: 'Amiri', serif;

            font-size: 24px;

            margin: 0;
        }


        .brand p {

            color: #cce7dc;

            font-size: 9px;

            margin-top: 1px;
        }


        .back {

            display: inline-flex;

            align-items: center;

            gap: 7px;

            padding: 9px 13px;

            border-radius: 9px;

            background: rgba(255,255,255,.1);

            border: 1px solid rgba(255,255,255,.2);

            color: white;

            text-decoration: none;

            font-size: 10px;

            transition: .3s;
        }


        .back:hover {

            background: rgba(255,255,255,.18);

            color: white;
        }


        /* ==========================
           CONTENT
        ========================== */

        .container {

            max-width: 1150px;

            margin: 30px auto;

            padding: 0 20px 40px;
        }


        /* ==========================
           PAGE TITLE
        ========================== */

        .page-title {

            margin-bottom: 20px;
        }


        .page-title h2 {

            color: #07553b;

            font-size: 20px;

            margin-bottom: 4px;
        }


        .page-title p {

            color: #929c96;

            font-size: 10px;
        }


        /* ==========================
           FILTER
        ========================== */

        .filter-box {

            background: white;

            border: 1px solid #e9eeeb;

            border-radius: 15px;

            padding: 15px;

            margin-bottom: 18px;

            display: flex;

            align-items: center;

            gap: 8px;

            flex-wrap: wrap;

            box-shadow:
                0 6px 18px rgba(0,0,0,.04);
        }


        .filter-label {

            color: #697770;

            font-size: 10px;

            font-weight: 600;

            margin-right: 5px;
        }


        .filter {

            display: inline-flex;

            align-items: center;

            gap: 6px;

            padding: 8px 12px;

            border-radius: 8px;

            text-decoration: none;

            font-size: 9px;

            font-weight: 600;

            border: 1px solid #dfe5e1;

            color: #697770;

            background: white;

            transition: .25s;
        }


        .filter:hover {

            border-color: #07553b;

            color: #07553b;
        }


        .filter.active {

            background: #07553b;

            border-color: #07553b;

            color: white;
        }


        .filter.masuk.active {

            background: #08734e;

            border-color: #08734e;
        }


        .filter.keluar.active {

            background: #b44949;

            border-color: #b44949;
        }


        /* ==========================
           TABLE BOX
        ========================== */

        .table-box {

            background: white;

            padding: 25px;

            border-radius: 18px;

            border: 1px solid #e9eeeb;

            box-shadow:
                0 8px 24px rgba(0,0,0,.055);
        }


        .table-header {

            display: flex;

            align-items: center;

            justify-content: space-between;

            margin-bottom: 18px;
        }


        .table-header h3 {

            color: #07553b;

            font-size: 16px;
        }


        .total {

            color: #929c96;

            font-size: 9px;
        }


        /* ==========================
           TABLE
        ========================== */

        .table-wrapper {

            overflow-x: auto;

            border: 1px solid #e9eeeb;

            border-radius: 11px;
        }


        table {

            width: 100%;

            min-width: 750px;

            border-collapse: collapse;
        }


        th {

            background: #07553b;

            color: white;

            padding: 12px 14px;

            text-align: left;

            font-size: 10px;

            font-weight: 600;
        }


        td {

            padding: 12px 14px;

            border-bottom: 1px solid #edf0ed;

            font-size: 11px;

            color: #5d6a64;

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
        }


        .keterangan {

            color: #35443c;

            font-weight: 500;
        }


        /* ==========================
           BADGE
        ========================== */

        .badge {

            display: inline-flex;

            align-items: center;

            gap: 5px;

            padding: 5px 9px;

            border-radius: 20px;

            font-size: 9px;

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


        .masuk {

            color: #08734e;
        }


        .keluar {

            color: #b44949;
        }


        /* ==========================
           EMPTY
        ========================== */

        .empty {

            text-align: center;

            padding: 45px !important;

            color: #929c96;
        }


        .empty i {

            display: block;

            font-size: 28px;

            color: #c5cec9;

            margin-bottom: 10px;
        }


        /* ==========================
           FOOTER
        ========================== */

        footer {

            text-align: center;

            padding: 25px 20px;

            color: #929c96;

            font-size: 9px;
        }


        footer i {

            color: #d4af37;

            margin-right: 4px;
        }


        footer strong {

            color: #07553b;
        }




        /* ==========================
           PAGINATION
        ========================== */

        .pagination-area {

            display: flex;

            align-items: center;

            justify-content: space-between;

            flex-wrap: wrap;

            gap: 15px;

            margin-top: 20px;
        }


        .pagination-info {

            color: #929c96;

            font-size: 10px;
        }


        .pagination-info strong {

            color: #07553b;

            font-weight: 600;
        }


        .pagination-custom {

            display: flex;

            align-items: center;

            justify-content: center;

            gap: 5px;

            list-style: none;

            padding: 0;

            margin: 0;

            flex-wrap: wrap;
        }


        .pagination-custom li a {

            min-width: 34px;

            height: 34px;

            padding: 0 10px;

            display: inline-flex;

            align-items: center;

            justify-content: center;

            gap: 6px;

            border: 1px solid #dfe5e1;

            border-radius: 8px;

            background: white;

            color: #53615a;

            text-decoration: none;

            font-size: 10px;

            font-weight: 600;

            transition: .25s;
        }


        .pagination-custom li a:hover {

            background: #07553b;

            border-color: #07553b;

            color: white;
        }


        .pagination-custom li.active a {

            background: #07553b;

            border-color: #07553b;

            color: white;
        }


        .pagination-custom li.disabled a {

            opacity: .4;

            pointer-events: none;

            cursor: not-allowed;
        }


        .pagination-custom li.dots {

            color: #929c96;

            padding: 0 3px;

            font-size: 12px;
        }

        /* ==========================
           MOBILE
        ========================== */

        @media (max-width: 600px) {

            .header-inner {

                flex-direction: column;

                align-items: flex-start;
            }


            .back {

                width: 100%;

                justify-content: center;
            }


            .container {

                padding-left: 15px;

                padding-right: 15px;
            }


            .table-box {

                padding: 18px;
            }


            .filter-box {

                align-items: flex-start;
            }

        }



        @media (max-width: 600px) {

            .pagination-area {

                flex-direction: column;

                align-items: center;

            }

            .pagination-custom li a {

                min-width: 32px;

                height: 32px;

                padding: 0 8px;

            }

        }

    </style>

</head>


<body>


<!-- HEADER -->

<header class="header">

    <div class="header-inner">


        <div class="brand">

            <div class="brand-icon">

                <i class="fas fa-mosque"></i>

            </div>


            <div>

                <h1>
                    Riwayat Transaksi
                </h1>

                <p>
                    Masjid Raya Desa Bunga Tanjung
                </p>

            </div>

        </div>


        <a
            href="dashboard.php"
            class="back"
        >

            <i class="fas fa-arrow-left"></i>

            Kembali ke Dashboard

        </a>


    </div>

</header>


<!-- CONTENT -->

<main class="container">


    <div class="page-title">

        <h2>
            Riwayat Keuangan Masjid
        </h2>

        <p>
            Daftar seluruh pemasukan dan pengeluaran masjid.
        </p>

    </div>


    <!-- FILTER -->

    <div class="filter-box">


        <span class="filter-label">

            <i class="fas fa-filter"></i>

            Filter:

        </span>


        <a
            href="riwayat.php"
            class="filter <?= $filter === 'semua' ? 'active' : ''; ?>"
        >

            <i class="fas fa-list"></i>

            Semua

        </a>


        <a
            href="riwayat.php?filter=masuk"
            class="filter masuk <?= $filter === 'masuk' ? 'active' : ''; ?>"
        >

            <i class="fas fa-arrow-down"></i>

            Uang Masuk

        </a>


        <a
            href="riwayat.php?filter=keluar"
            class="filter keluar <?= $filter === 'keluar' ? 'active' : ''; ?>"
        >

            <i class="fas fa-arrow-up"></i>

            Uang Keluar

        </a>


    </div>


    <!-- TABLE -->

    <section class="table-box">


        <div class="table-header">

            <h3>

                <i class="fas fa-receipt"></i>

                Data Transaksi

            </h3>


            <span class="total">

                <?= $total_data; ?> transaksi

            </span>

        </div>


        <div class="table-wrapper">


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

                        <th>
                            Aksi
                        </th>

                    </tr>

                </thead>


                <tbody>


                <?php if ($transaksi->num_rows > 0): ?>


                    <?php while ($data = $transaksi->fetch_assoc()): ?>


                        <tr>


                            <td class="tanggal">

                                <i class="far fa-calendar-alt"></i>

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


                            <td>

                                <div
                                    style="
                                        display:flex;
                                        gap:5px;
                                    "
                                >


                                    <a
                                        href="edit.php?id=<?= $data["id"]; ?>"
                                        style="
                                            display:inline-flex;
                                            align-items:center;
                                            gap:5px;
                                            padding:6px 9px;
                                            background:#f4ead0;
                                            color:#97751b;
                                            border-radius:7px;
                                            text-decoration:none;
                                            font-size:9px;
                                            font-weight:600;
                                        "
                                    >

                                        <i class="fas fa-pen"></i>

                                        Edit

                                    </a>


                                    <form
                                        method="POST"
                                        action="hapus.php"
                                        onsubmit="return confirm('Yakin ingin menghapus transaksi ini?');"
                                    >

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= $data["id"]; ?>"
                                        >


                                        <button
                                            type="submit"
                                            style="
                                                display:inline-flex;
                                                align-items:center;
                                                gap:5px;
                                                padding:6px 9px;
                                                border:none;
                                                background:#faeaea;
                                                color:#b44949;
                                                border-radius:7px;
                                                font-size:9px;
                                                font-weight:600;
                                                cursor:pointer;
                                            "
                                        >

                                            <i class="fas fa-trash"></i>

                                            Hapus

                                        </button>

                                    </form>


                                </div>

                            </td>


                        </tr>


                    <?php endwhile; ?>


                <?php else: ?>


                    <tr>

                        <td
                            colspan="5"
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


        <!-- =========================
             PAGINATION
        ========================= -->

        <div class="pagination-area">

            <div class="pagination-info">

                Menampilkan
                <strong><?= $mulai_data; ?></strong>
                -
                <strong><?= $sampai_data; ?></strong>
                dari
                <strong><?= $total_data; ?></strong>
                transaksi

            </div>

            <?php if ($total_halaman > 1): ?>

                <?php
                $url_halaman = "riwayat.php?halaman=";
                $url_halaman .= "%d" . $url_filter;

                $awal_halaman = max(1, $halaman - 2);
                $akhir_halaman = min($total_halaman, $halaman + 2);
                ?>

                <nav aria-label="Navigasi halaman transaksi">

                    <ul class="pagination-custom">

                        <!-- Tombol sebelumnya -->

                        <li class="<?= $halaman <= 1 ? 'disabled' : ''; ?>">

                            <a href="<?= sprintf($url_halaman, max(1, $halaman - 1)); ?>">
                                <i class="fas fa-chevron-left"></i>
                                <span>Sebelumnya</span>
                            </a>

                        </li>


                        <!-- Halaman pertama -->

                        <?php if ($awal_halaman > 1): ?>

                            <li>
                                <a href="<?= sprintf($url_halaman, 1); ?>">1</a>
                            </li>

                            <?php if ($awal_halaman > 2): ?>
                                <li class="dots"><span>...</span></li>
                            <?php endif; ?>

                        <?php endif; ?>


                        <!-- Nomor halaman sekitar halaman aktif -->

                        <?php for ($i = $awal_halaman; $i <= $akhir_halaman; $i++): ?>

                            <li class="<?= $halaman == $i ? 'active' : ''; ?>">

                                <a href="<?= sprintf($url_halaman, $i); ?>">
                                    <?= $i; ?>
                                </a>

                            </li>

                        <?php endfor; ?>


                        <!-- Halaman terakhir -->

                        <?php if ($akhir_halaman < $total_halaman): ?>

                            <?php if ($akhir_halaman < $total_halaman - 1): ?>
                                <li class="dots"><span>...</span></li>
                            <?php endif; ?>

                            <li>
                                <a href="<?= sprintf($url_halaman, $total_halaman); ?>">
                                    <?= $total_halaman; ?>
                                </a>
                            </li>

                        <?php endif; ?>


                        <!-- Tombol berikutnya -->

                        <li class="<?= $halaman >= $total_halaman ? 'disabled' : ''; ?>">

                            <a href="<?= sprintf($url_halaman, min($total_halaman, $halaman + 1)); ?>">
                                <span>Berikutnya</span>
                                <i class="fas fa-chevron-right"></i>
                            </a>

                        </li>

                    </ul>

                </nav>

            <?php endif; ?>

        </div>


    </section>


</main>


<footer>

    <i class="fas fa-mosque"></i>

    Sistem Informasi Keuangan
    <strong>
        Masjid Raya Desa Bunga Tanjung
    </strong>

    <br>

    Developed by
    <strong>
        Ebin Diarta Pratama
    </strong>

</footer>


</body>

</html>