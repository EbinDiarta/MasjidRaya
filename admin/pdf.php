
<?php
require_once "../config.php";

wajib_admin();

/* =========================================
   KONFIGURASI LOGO
========================================= */

$logoMasjid = "https://i.ibb.co.com/JWMj1PCS/Whats-App-Image-2026-01-20-at-15-15-58.jpg";

/* =========================================
   VALIDASI TANGGAL
========================================= */

function tanggalValid($tanggal) {
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
        return false;
    }

    $bagian = explode("-", $tanggal);

    return checkdate(
        (int)$bagian[1],
        (int)$bagian[2],
        (int)$bagian[0]
    );
}

function rupiahPDF($angka) {
    return "Rp " . number_format((float)$angka, 0, ",", ".");
}

function tanggalIndonesia($tanggal) {
    $bulan = [
        1 => "Januari", "Februari", "Maret", "April",
        "Mei", "Juni", "Juli", "Agustus",
        "September", "Oktober", "November", "Desember"
    ];

    $pecah = explode("-", $tanggal);

    return (int)$pecah[2] . " " .
           $bulan[(int)$pecah[1]] . " " .
           $pecah[0];
}

/* =========================================
   AMBIL PERIODE LAPORAN
========================================= */

$awal  = $_GET['awal'] ?? "";
$akhir = $_GET['akhir'] ?? "";

$dataTransaksi = [];

$totalMasuk = 0;
$totalKeluar = 0;
$totalSaldo = 0;

$error = "";

if (!tanggalValid($awal) || !tanggalValid($akhir)) {
    $error = "Tanggal laporan tidak valid.";
} elseif ($awal > $akhir) {
    $error = "Tanggal awal tidak boleh melebihi tanggal akhir.";
} else {

    $sql = "
        SELECT *
        FROM transaksi
        WHERE tanggal BETWEEN '$awal' AND '$akhir'
        ORDER BY tanggal ASC, id ASC
    ";

    $result = $conn->query($sql);

    if (!$result) {
        $error = "Gagal mengambil data transaksi: " . $conn->error;
    } else {

        while ($row = $result->fetch_assoc()) {

            $jenis = strtolower(trim($row['jenis'] ?? ''));

            $keterangan = $row['keterangan']
                ?? $row['deskripsi']
                ?? '-';

            $jumlah = (float)($row['jumlah'] ?? 0);

            if ($jenis === "masuk") {
                $totalMasuk += $jumlah;
            } elseif ($jenis === "keluar") {
                $totalKeluar += $jumlah;
            }

            $dataTransaksi[] = [
                "tanggal" => $row['tanggal'] ?? "",
                "jenis" => $jenis,
                "jumlah" => $jumlah,
                "keterangan" => $keterangan
            ];
        }
    }
}

$totalSaldo = $totalMasuk - $totalKeluar;

$dataPDF = [
    "logo" => $logoMasjid,
    "awal" => $awal,
    "akhir" => $akhir,
    "transaksi" => $dataTransaksi,
    "totalMasuk" => $totalMasuk,
    "totalKeluar" => $totalKeluar,
    "totalSaldo" => $totalSaldo
];

?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Cetak Laporan Keuangan Masjid</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    background: #eef2ef;
    font-family: 'Poppins', sans-serif;
    color: #26352c;
    padding: 30px 15px;
}

.container {
    max-width: 1000px;
    margin: auto;
}

.toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 22px;
    flex-wrap: wrap;
}

.toolbar h2 {
    font-size: 19px;
    font-weight: 700;
    color: #174c35;
}

.actions {
    display: flex;
    gap: 9px;
    flex-wrap: wrap;
}

.btn {
    border: none;
    border-radius: 9px;
    padding: 11px 17px;
    font-family: inherit;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: .2s;
}

.btn:hover {
    transform: translateY(-2px);
}

.btn-back {
    background: #e0e9e3;
    color: #24583d;
}

.btn-print {
    background: #245b40;
    color: white;
}

.btn-pdf {
    background: #b58b3d;
    color: white;
}

.btn:disabled {
    opacity: .6;
    cursor: wait;
    transform: none;
}

.paper {
    background: #fff;
    padding: 45px 48px;
    border-radius: 5px;
    box-shadow: 0 8px 35px rgba(0,0,0,.08);
}

/* KOP SURAT */

.kop {
    display: flex;
    align-items: center;
    gap: 22px;
    padding-bottom: 19px;
    border-bottom: 3px solid #1c593d;
    position: relative;
}

.kop::after {
    content: "";
    position: absolute;
    bottom: -7px;
    left: 0;
    width: 100%;
    border-bottom: 1px solid #c6a45c;
}

/* LOGO BULAT */

.kop-logo {
    width: 105px;
    height: 105px;
    min-width: 105px;
    border-radius: 50%;
    overflow: hidden;
    border: 4px double #bd984b;
    padding: 0;
    background: #fff;
    box-shadow: 0 3px 12px rgba(0,0,0,.12);
}

.kop-logo img {
    width: 100%;
    height: 100%;
    display: block;
    object-fit: cover;
    border-radius: 50%;
}

.kop-text {
    flex: 1;
    text-align: center;
    padding-right: 100px;
}

.kop-text h3 {
    font-size: 15px;
    color: #9b7938;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
}

.kop-text h1 {
    font-family: 'Playfair Display', serif;
    font-size: 25px;
    line-height: 1.3;
    color: #174c35;
    margin: 4px 0;
}

.kop-text p {
    color: #666;
    font-size: 11px;
}

.judul-laporan {
    text-align: center;
    margin: 35px 0 22px;
}

.judul-laporan h2 {
    font-size: 19px;
    color: #174c35;
    font-weight: 800;
    letter-spacing: .5px;
}

.judul-laporan p {
    font-size: 12px;
    color: #777;
    margin-top: 5px;
}

/* RINGKASAN */

.summary {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 13px;
    margin: 25px 0;
}

.summary-card {
    border: 1px solid #e6eae7;
    border-radius: 10px;
    padding: 15px;
    background: #fbfcfb;
}

.summary-card span {
    font-size: 10px;
    color: #777;
    display: block;
    margin-bottom: 7px;
}

.summary-card strong {
    font-size: 15px;
    color: #24583d;
}

.summary-card.expense strong {
    color: #b34c4c;
}

.summary-card.balance strong {
    color: #a27b31;
}

/* TABEL */

.table-title {
    font-size: 14px;
    color: #174c35;
    font-weight: 700;
    margin: 25px 0 12px;
}

table {
    width: 100%;
    border-collapse: collapse;
    font-size: 11px;
}

thead {
    background: #20563d;
    color: white;
}

th {
    padding: 12px 10px;
    text-align: left;
    font-weight: 600;
}

td {
    padding: 11px 10px;
    border-bottom: 1px solid #e8ece9;
    color: #444;
}

tbody tr:nth-child(even) {
    background: #f7faf8;
}

.text-center {
    text-align: center;
}

.text-right {
    text-align: right;
}

.badge {
    padding: 4px 9px;
    border-radius: 20px;
    font-size: 9px;
    font-weight: 700;
}

.badge-masuk {
    color: #247447;
    background: #e3f3e9;
}

.badge-keluar {
    color: #b34545;
    background: #fbe8e8;
}

/* TANDA TANGAN */

.signature {
    width: 230px;
    margin-left: auto;
    margin-top: 40px;
    text-align: center;
    font-size: 11px;
    line-height: 1.8;
}

.signature .space {
    height: 65px;
}

.signature strong {
    color: #174c35;
    text-decoration: underline;
}

.footer {
    text-align: center;
    margin-top: 35px;
    border-top: 1px solid #e5e9e6;
    padding-top: 12px;
    color: #999;
    font-size: 9px;
}

.alert {
    background: #fff0ef;
    border: 1px solid #f0c4c1;
    color: #a33d37;
    padding: 15px;
    border-radius: 9px;
    margin-bottom: 20px;
    font-size: 13px;
}

/* RESPONSIVE */

@media(max-width: 650px) {
    body {
        padding: 15px 8px;
    }

    .paper {
        padding: 22px 15px;
    }

    .kop {
        gap: 10px;
    }

    .kop-logo {
        width: 72px;
        height: 72px;
        min-width: 72px;
    }

    .kop-text {
        padding-right: 0;
    }

    .kop-text h3 {
        font-size: 9px;
        letter-spacing: 1px;
    }

    .kop-text h1 {
        font-size: 16px;
    }

    .kop-text p {
        font-size: 8px;
    }

    .summary {
        grid-template-columns: 1fr;
    }

    .summary-card {
        padding: 11px;
    }

    .summary-card strong {
        font-size: 13px;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    table {
        min-width: 550px;
    }

    .toolbar h2 {
        font-size: 16px;
    }
}

/* CETAK */

@media print {
    @page {
        size: A4 portrait;
        margin: 15mm;
    }

    body {
        padding: 0;
        background: white;
    }

    .container {
        max-width: 100%;
    }

    .toolbar {
        display: none !important;
    }

    .paper {
        box-shadow: none;
        border-radius: 0;
        padding: 0;
    }

    .summary-card,
    table,
    tr,
    .signature {
        break-inside: avoid;
    }
}
</style>
</head>

<body>

<div class="container">

    <div class="toolbar">

        <h2>
            <i class="fa-solid fa-file-invoice"></i>
            Preview Laporan Keuangan
        </h2>

        <div class="actions">

            <a href="cetakpdf.php" class="btn btn-back">
                <i class="fa-solid fa-arrow-left"></i>
                Kembali
            </a>

            <button onclick="window.print()" class="btn btn-print">
                <i class="fa-solid fa-print"></i>
                Cetak
            </button>

            <button onclick="downloadPDF()" id="downloadButton" class="btn btn-pdf">
                <i class="fa-solid fa-file-pdf"></i>
                Download PDF
            </button>

        </div>

    </div>

    <?php if ($error): ?>

        <div class="alert">
            <i class="fa-solid fa-circle-exclamation"></i>
            <?= htmlspecialchars($error) ?>
        </div>

    <?php else: ?>

    <div class="paper" id="laporan">

        <!-- KOP SURAT -->

        <div class="kop">

            <div class="kop-logo">
                <img
                    src="<?= htmlspecialchars($logoMasjid) ?>"
                    alt="Logo Masjid"
                >
            </div>

            <div class="kop-text">

                
                <h1>Masjid Raya Desa Bunga Tanjung</h1>
                
                <h3>KEC.TANAH COGOK KAB.KERINCI JAMBI</h3>

                <span>Email: mesjidrayabt@gmail.com</span>

            </div>

        </div>

        <!-- JUDUL -->

        <div class="judul-laporan">

            <h2>LAPORAN KEUANGAN MASJID</h2>

            <p>
                Periode
                <?= htmlspecialchars(tanggalIndonesia($awal)) ?>
                -
                <?= htmlspecialchars(tanggalIndonesia($akhir)) ?>
            </p>

        </div>

        <!-- RINGKASAN -->

        <div class="summary">

            <div class="summary-card">

                <span>
                    <i class="fa-solid fa-arrow-trend-up"></i>
                    TOTAL UANG MASUK
                </span>

                <strong>
                    <?= rupiahPDF($totalMasuk) ?>
                </strong>

            </div>

            <div class="summary-card expense">

                <span>
                    <i class="fa-solid fa-arrow-trend-down"></i>
                    TOTAL UANG KELUAR
                </span>

                <strong>
                    <?= rupiahPDF($totalKeluar) ?>
                </strong>

            </div>

            <div class="summary-card balance">

                <span>
                    <i class="fa-solid fa-wallet"></i>
                    TOTAL SALDO
                </span>

                <strong>
                    <?= rupiahPDF($totalSaldo) ?>
                </strong>

            </div>

        </div>

        <!-- TABEL TRANSAKSI -->

        <h3 class="table-title">
            Rincian Transaksi
        </h3>

        <div class="table-wrapper">

            <table>

                <thead>

                    <tr>
                        <th width="7%">No</th>
                        <th width="18%">Tanggal</th>
                        <th width="17%">Jenis</th>
                        <th>Keterangan</th>
                        <th width="22%" class="text-right">Jumlah</th>
                    </tr>

                </thead>

                <tbody>

                    <?php if (count($dataTransaksi) > 0): ?>

                        <?php foreach ($dataTransaksi as $index => $item): ?>

                        <tr>

                            <td class="text-center">
                                <?= $index + 1 ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    date("d-m-Y", strtotime($item['tanggal']))
                                ) ?>
                            </td>

                            <td>

                                <?php if ($item['jenis'] === "masuk"): ?>

                                    <span class="badge badge-masuk">
                                        Masuk
                                    </span>

                                <?php else: ?>

                                    <span class="badge badge-keluar">
                                        Keluar
                                    </span>

                                <?php endif; ?>

                            </td>

                            <td>
                                <?= htmlspecialchars($item['keterangan']) ?>
                            </td>

                            <td class="text-right">
                                <?= rupiahPDF($item['jumlah']) ?>
                            </td>

                        </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="5" class="text-center">
                                Tidak ada transaksi pada periode ini.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <!-- TANDA TANGAN -->

        <div class="signature">

            <p>
                Bunga Tanjung,
                <?= date("d-m-Y") ?>
            </p>

            <p>Bendahara Masjid</p>

            <div class="space"></div>

            <strong>
                ........................................
            </strong>

        </div>

        <div class="footer">

            Laporan Keuangan Masjid Raya Desa Bunga Tanjung

        </div>

    </div>

    <?php endif; ?>

</div>

<script>

/* =========================================
   DATA PHP KE JAVASCRIPT
========================================= */

const dataPDF = <?= json_encode(
    $dataPDF,
    JSON_UNESCAPED_UNICODE |
    JSON_HEX_TAG |
    JSON_HEX_APOS |
    JSON_HEX_QUOT |
    JSON_HEX_AMP
) ?>;

/* =========================================
   FORMAT RUPIAH
========================================= */

function formatRupiah(angka) {
    return "Rp " + Number(angka).toLocaleString("id-ID");
}

/* =========================================
   KONVERSI LOGO MENJADI PNG BULAT
========================================= */

function buatLogoBulat() {

    return new Promise((resolve, reject) => {

        const img = new Image();

        img.crossOrigin = "anonymous";

        img.onload = function() {

            try {

                const ukuran = 500;

                const canvas = document.createElement("canvas");

                canvas.width = ukuran;
                canvas.height = ukuran;

                const ctx = canvas.getContext("2d");

                const sisi = Math.min(img.width, img.height);

                const sx = (img.width - sisi) / 2;
                const sy = (img.height - sisi) / 2;

                ctx.save();

                ctx.beginPath();
                ctx.arc(
                    ukuran / 2,
                    ukuran / 2,
                    ukuran / 2,
                    0,
                    Math.PI * 2
                );

                ctx.closePath();
                ctx.clip();

                ctx.drawImage(
                    img,
                    sx,
                    sy,
                    sisi,
                    sisi,
                    0,
                    0,
                    ukuran,
                    ukuran
                );

                ctx.restore();

                /* Bingkai emas */

                ctx.beginPath();

                ctx.arc(
                    ukuran / 2,
                    ukuran / 2,
                    245,
                    0,
                    Math.PI * 2
                );

                ctx.lineWidth = 9;
                ctx.strokeStyle = "#bd984b";
                ctx.stroke();

                resolve(canvas.toDataURL("image/png"));

            } catch (error) {

                reject(error);

            }

        };

        img.onerror = function() {
            reject(new Error("Logo tidak dapat dimuat."));
        };

        img.src = dataPDF.logo;

    });

}

/* =========================================
   DOWNLOAD PDF
========================================= */

async function downloadPDF() {

    const tombol = document.getElementById("downloadButton");

    tombol.disabled = true;

    tombol.innerHTML = `
        <i class="fa-solid fa-spinner fa-spin"></i>
        Menyiapkan PDF...
    `;

    try {

        const { jsPDF } = window.jspdf;

        const doc = new jsPDF({
            orientation: "portrait",
            unit: "mm",
            format: "a4"
        });

        const lebar = doc.internal.pageSize.getWidth();

        /* WARNA */

        const hijau = [28, 82, 56];
        const emas = [189, 152, 75];
        const abu = [100, 100, 100];

        /* LOGO */

        try {

            const logoData = await buatLogoBulat();

            doc.addImage(
                logoData,
                "PNG",
                15,
                11,
                27,
                27
            );

        } catch (error) {

            console.warn("Logo tidak berhasil dimasukkan:", error);

            /* Logo cadangan jika gambar tidak dapat diakses */

            doc.setDrawColor(...emas);
            doc.setLineWidth(1);

            doc.circle(28.5, 24.5, 13);

            doc.setFont("helvetica", "bold");
            doc.setFontSize(9);
            doc.setTextColor(...hijau);

            doc.text("MASJID", 28.5, 25, {
                align: "center"
            });

        }

        /* KOP SURAT */

        doc.setTextColor(...emas);
        doc.setFont("helvetica", "bold");
        doc.setFontSize(19);

        doc.text(
            "Masjid Raya Desa Bunga Tanjung",
            lebar / 2 + 10,
            15,
            { align: "center" }
        );

        doc.setTextColor(...hijau);
        doc.setFont("times", "bold");
        doc.setFontSize(10);

        doc.text(
            "KEC.TANAH COGOK KAB.KERINCI JAMBI",
            lebar / 2 + 10,
            23,
            { align: "center" }
        );

        doc.setFont("helvetica", "normal");
        doc.setFontSize(9);
        doc.setTextColor(...abu);

        doc.text(
            "Email: mesjidrayabt@gmail.com",
            lebar / 2 + 10,
            29,
            { align: "center" }
        );

        /* GARIS KOP */

        doc.setDrawColor(...hijau);
        doc.setLineWidth(1.1);

        doc.line(15, 42, lebar - 15, 42);

        doc.setDrawColor(...emas);
        doc.setLineWidth(0.3);

        doc.line(15, 44, lebar - 15, 44);

        /* JUDUL LAPORAN */

        doc.setTextColor(...hijau);
        doc.setFont("helvetica", "bold");
        doc.setFontSize(14);

        doc.text(
            "LAPORAN KEUANGAN MASJID",
            lebar / 2,
            55,
            { align: "center" }
        );

        doc.setTextColor(...abu);
        doc.setFont("helvetica", "normal");
        doc.setFontSize(9);

        const periode =
            "Periode: " +
            dataPDF.awal +
            " sampai " +
            dataPDF.akhir;

        doc.text(
            periode,
            lebar / 2,
            62,
            { align: "center" }
        );

        /* RINGKASAN KEUANGAN */

        const kotakY = 72;
        const kotakW = 56;
        const kotakH = 23;
        const jarak = 3;

        const posisi = [
            15,
            15 + kotakW + jarak,
            15 + (kotakW + jarak) * 2
        ];

        const ringkasan = [
            {
                judul: "UANG MASUK",
                nilai: formatRupiah(dataPDF.totalMasuk),
                warna: hijau
            },
            {
                judul: "UANG KELUAR",
                nilai: formatRupiah(dataPDF.totalKeluar),
                warna: [179, 76, 76]
            },
            {
                judul: "TOTAL SALDO",
                nilai: formatRupiah(dataPDF.totalSaldo),
                warna: emas
            }
        ];

        ringkasan.forEach((item, index) => {

            doc.setDrawColor(225, 230, 226);
            doc.setFillColor(250, 252, 250);

            doc.roundedRect(
                posisi[index],
                kotakY,
                kotakW,
                kotakH,
                2,
                2,
                "FD"
            );

            doc.setFont("helvetica", "normal");
            doc.setFontSize(8);
            doc.setTextColor(...abu);

            doc.text(
                item.judul,
                posisi[index] + 4,
                kotakY + 7
            );

            doc.setFont("helvetica", "bold");
            doc.setFontSize(10);
            doc.setTextColor(...item.warna);

            doc.text(
                item.nilai,
                posisi[index] + 4,
                kotakY + 16
            );

        });

        /* JUDUL TABEL */

        doc.setFont("helvetica", "bold");
        doc.setFontSize(10);
        doc.setTextColor(...hijau);

        doc.text(
            "RINCIAN TRANSAKSI",
            15,
            108
        );

        /* DATA TABEL */

        const rows = dataPDF.transaksi.map((item, index) => {

            return [
                index + 1,
                item.tanggal,
                item.jenis.toUpperCase(),
                item.keterangan,
                formatRupiah(item.jumlah)
            ];

        });

        if (rows.length === 0) {
            rows.push([
                "-",
                "-",
                "-",
                "Tidak ada transaksi",
                "-"
            ]);
        }

        doc.autoTable({

            startY: 113,

            head: [[
                "No",
                "Tanggal",
                "Jenis",
                "Keterangan",
                "Jumlah"
            ]],

            body: rows,

            theme: "grid",

            margin: {
                left: 15,
                right: 15,
                bottom: 20
            },

            styles: {
                font: "helvetica",
                fontSize: 8,
                cellPadding: 3,
                textColor: [65, 65, 65],
                lineColor: [225, 230, 226],
                lineWidth: 0.2,
                valign: "middle"
            },

            headStyles: {
                fillColor: hijau,
                textColor: [255, 255, 255],
                fontStyle: "bold",
                halign: "center"
            },

            columnStyles: {
                0: {
                    halign: "center",
                    cellWidth: 10
                },
                1: {
                    cellWidth: 27
                },
                2: {
                    cellWidth: 23,
                    halign: "center"
                },
                3: {
                    cellWidth: "auto"
                },
                4: {
                    cellWidth: 35,
                    halign: "right"
                }
            },

            alternateRowStyles: {
                fillColor: [247, 250, 248]
            },

            didDrawPage: function() {

                const halaman = doc.internal.getNumberOfPages();

                doc.setFont("helvetica", "normal");
                doc.setFontSize(8);
                doc.setTextColor(150, 150, 150);

                doc.text(
                    "Laporan Keuangan Masjid Raya Desa Bunga Tanjung",
                    15,
                    287
                );

                doc.text(
                    "Halaman " + halaman,
                    lebar - 15,
                    287,
                    { align: "right" }
                );

            }

        });

        /* TOTAL DAN TANDA TANGAN */

        let posisiY = doc.lastAutoTable.finalY + 10;

        if (posisiY > 245) {
            doc.addPage();
            posisiY = 25;
        }

        doc.setDrawColor(...emas);
        doc.setLineWidth(0.5);

        doc.line(
            15,
            posisiY,
            lebar - 15,
            posisiY
        );

        posisiY += 9;

        doc.setFont("helvetica", "bold");
        doc.setFontSize(9);
        doc.setTextColor(...hijau);

        doc.text(
            "TOTAL UANG MASUK:",
            15,
            posisiY
        );

        doc.text(
            formatRupiah(dataPDF.totalMasuk),
            lebar - 15,
            posisiY,
            { align: "right" }
        );

        posisiY += 7;

        doc.setTextColor(179, 76, 76);

        doc.text(
            "TOTAL UANG KELUAR:",
            15,
            posisiY
        );

        doc.text(
            formatRupiah(dataPDF.totalKeluar),
            lebar - 15,
            posisiY,
            { align: "right" }
        );

        posisiY += 7;

        doc.setTextColor(...emas);

        doc.text(
            "TOTAL SALDO:",
            15,
            posisiY
        );

        doc.text(
            formatRupiah(dataPDF.totalSaldo),
            lebar - 15,
            posisiY,
            { align: "right" }
        );

        posisiY += 18;

        if (posisiY > 255) {
            doc.addPage();
            posisiY = 25;
        }

        const tandaX = lebar - 65;

        doc.setFont("helvetica", "normal");
        doc.setFontSize(9);
        doc.setTextColor(...abu);

        doc.text(
            "Bunga Tanjung, " + new Date().toLocaleDateString("id-ID"),
            tandaX,
            posisiY,
            { align: "center" }
        );

        doc.text(
            "Bendahara Masjid",
            tandaX,
            posisiY + 7,
            { align: "center" }
        );

        doc.setFont("helvetica", "bold");
        doc.setTextColor(...hijau);

        doc.text(
            "",
            tandaX,
            posisiY + 30,
            { align: "center" }
        );

        /* SIMPAN PDF */

        doc.save(
            "Laporan-Keuangan-Masjid-" +
            dataPDF.awal +
            "-sampai-" +
            dataPDF.akhir +
            ".pdf"
        );

    } catch (error) {

        console.error(error);

        alert(
            "Gagal membuat PDF. Periksa koneksi internet dan pastikan library PDF berhasil dimuat."
        );

    } finally {

        tombol.disabled = false;

        tombol.innerHTML = `
            <i class="fa-solid fa-file-pdf"></i>
            Download PDF
        `;

    }

}

</script>

</body>
</html>
