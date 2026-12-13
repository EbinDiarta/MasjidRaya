
<?php
require_once "../config.php";
wajib_admin();
?>

<!DOCTYPE html>
<html lang="id">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Cetak Laporan | Keuangan Masjid</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
:root {
    --primary: #087f5b;
    --primary-dark: #064e3b;
    --gold: #d6ad60;
    --background: #f5f7f2;
    --text: #263b32;
    --muted: #84938b;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'DM Sans', sans-serif;
    background: var(--background);
    min-height: 100vh;
    padding: 35px 20px;
    color: var(--text);
    position: relative;
    overflow-x: hidden;
}

body::before,
body::after {
    content: "";
    position: fixed;
    border: 1px solid rgba(8,127,91,.08);
    border-radius: 50%;
    pointer-events: none;
}

body::before {
    width: 450px;
    height: 450px;
    top: -200px;
    right: -150px;
}

body::after {
    width: 350px;
    height: 350px;
    bottom: -180px;
    left: -100px;
}

.container {
    max-width: 650px;
    margin: auto;
    position: relative;
    z-index: 1;
}

/* HEADER */

.top-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.brand {
    display: flex;
    align-items: center;
    gap: 13px;
}

.logo {
    width: 48px;
    height: 48px;
    background: linear-gradient(145deg, #087f5b, #064e3b);
    border-radius: 14px;
    display: flex;
    justify-content: center;
    align-items: center;
    color: white;
    font-size: 21px;
    box-shadow: 0 7px 17px rgba(6,95,70,.18);
}

.header-text h2 {
    font-size: 15px;
    font-weight: 800;
    color: #064e3b;
}

.header-text p {
    font-size: 10px;
    color: var(--muted);
    margin-top: 4px;
}

.back-top {
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 8px;
    color: #52645a;
    background: white;
    padding: 10px 15px;
    border-radius: 10px;
    font-size: 11px;
    font-weight: 700;
    border: 1px solid #e8eee8;
    transition: .25s;
}

.back-top:hover {
    background: var(--primary);
    color: white;
}

/* MAIN CARD */

.main-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 15px 50px rgba(22,70,49,.08);
    border: 1px solid #e9eee9;
}

/* CARD HEADER */

.card-header {
    background:
        radial-gradient(circle at 90% 10%, rgba(214,173,96,.18), transparent 30%),
        linear-gradient(135deg, #065f46, #087f5b);
    padding: 30px 35px;
    color: white;
    position: relative;
    overflow: hidden;
}

.card-header::before {
    content: "۞";
    position: absolute;
    font-size: 170px;
    color: rgba(255,255,255,.05);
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
    background: rgba(255,255,255,.13);
    border: 1px solid rgba(255,255,255,.2);
    border-radius: 30px;
    font-size: 10px;
    font-weight: 700;
    margin-bottom: 15px;
    letter-spacing: .5px;
}

.card-header h1 {
    font-family: 'Playfair Display', serif;
    font-size: 27px;
    margin-bottom: 8px;
}

.card-header p {
    font-size: 12px;
    color: rgba(255,255,255,.78);
    line-height: 1.8;
    max-width: 480px;
}

/* FORM */

.form-content {
    padding: 32px 35px 35px;
}

.form-heading {
    margin-bottom: 25px;
}

.form-heading h3 {
    font-size: 15px;
    font-weight: 800;
    color: #263b32;
    margin-bottom: 5px;
}

.form-heading p {
    font-size: 11px;
    color: var(--muted);
}

.form-group {
    margin-bottom: 21px;
}

.form-group label {
    display: block;
    font-size: 12px;
    font-weight: 700;
    color: #34483d;
    margin-bottom: 9px;
}

.input-wrapper {
    position: relative;
}

.input-wrapper i {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #8a9b91;
    font-size: 14px;
    pointer-events: none;
}

input[type="date"] {
    width: 100%;
    height: 51px;
    border: 1px solid #e1e9e2;
    border-radius: 11px;
    padding: 0 15px 0 43px;
    background: #fafcf9;
    font-family: 'DM Sans', sans-serif;
    font-size: 13px;
    color: #263b32;
    outline: none;
    transition: .25s;
    cursor: pointer;
}

input[type="date"]:focus {
    background: white;
    border-color: var(--primary);
    box-shadow: 0 0 0 4px rgba(8,127,91,.08);
}

/* DATE INFORMATION */

.date-info {
    display: flex;
    gap: 10px;
    padding: 13px 15px;
    background: #f0f8f3;
    border: 1px solid #e0eee4;
    border-radius: 11px;
    margin-top: 5px;
    margin-bottom: 25px;
}

.date-info i {
    color: var(--primary);
    font-size: 14px;
    margin-top: 2px;
}

.date-info p {
    font-size: 10px;
    line-height: 1.7;
    color: #64766b;
}

/* BUTTONS */

.button-group {
    display: flex;
    gap: 12px;
    margin-top: 27px;
}

.btn {
    flex: 1;
    border: none;
    padding: 14px 16px;
    border-radius: 11px;
    text-decoration: none;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 9px;
    font-family: 'DM Sans', sans-serif;
    font-size: 12px;
    font-weight: 800;
    cursor: pointer;
    transition: .25s;
}

.btn-print {
    background: linear-gradient(135deg, #087f5b, #065f46);
    color: white;
    box-shadow: 0 7px 15px rgba(8,127,91,.16);
}

.btn-print:hover {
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

/* FOOTER */

.footer {
    text-align: center;
    margin-top: 25px;
    color: #94a39a;
    font-size: 10px;
    line-height: 1.9;
}

.footer i {
    color: var(--gold);
    margin-right: 4px;
}

.footer strong {
    color: #52645a;
}

/* RESPONSIVE */

@media(max-width: 500px) {
    body {
        padding: 22px 13px;
    }

    .logo {
        width: 42px;
        height: 42px;
        font-size: 18px;
    }

    .header-text h2 {
        font-size: 12px;
    }

    .header-text p {
        font-size: 9px;
    }

    .back-top {
        padding: 9px 11px;
        font-size: 10px;
    }

    .card-header {
        padding: 25px 22px;
    }

    .card-header h1 {
        font-size: 23px;
    }

    .card-header p {
        font-size: 11px;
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

    <!-- HEADER -->
    <div class="top-header">

        <div class="brand">

            <div class="logo">
                <i class="fa-solid fa-mosque"></i>
            </div>

            <div class="header-text">
                <h2>KEUANGAN MASJID</h2>
                <p>Sistem Informasi Pengelolaan Dana Masjid</p>
            </div>

        </div>

        <a href="dashboard.php" class="back-top">
            <i class="fa-solid fa-arrow-left"></i>
            Dashboard
        </a>

    </div>


    <!-- MAIN CARD -->
    <div class="main-card">

        <!-- CARD HEADER -->
        <div class="card-header">

            <div class="header-content">

                <div class="badge">
                    <i class="fa-solid fa-file-pdf"></i>
                    CETAK LAPORAN
                </div>

                <h1>Cetak Laporan Keuangan</h1>

                <p>
                    Pilih periode laporan yang ingin dicetak.
                    Sistem akan menyiapkan laporan pemasukan
                    dan pengeluaran masjid dalam format PDF.
                </p>

            </div>

        </div>


        <!-- FORM CONTENT -->
        <div class="form-content">

            <div class="form-heading">
                <h3>Periode Laporan</h3>
                <p>Tentukan rentang tanggal laporan keuangan.</p>
            </div>

            <form action="pdf.php" method="GET" id="reportForm">

                <div class="form-group">

                    <label for="awal">
                        <i class="fa-regular fa-calendar me-1"></i>
                        Tanggal Awal
                    </label>

                    <div class="input-wrapper">

                        <i class="fa-solid fa-calendar-days"></i>

                        <input
                            type="date"
                            id="awal"
                            name="awal"
                            required
                        >

                    </div>

                </div>


                <div class="form-group">

                    <label for="akhir">
                        <i class="fa-regular fa-calendar-check me-1"></i>
                        Tanggal Akhir
                    </label>

                    <div class="input-wrapper">

                        <i class="fa-solid fa-calendar-check"></i>

                        <input
                            type="date"
                            id="akhir"
                            name="akhir"
                            required
                        >

                    </div>

                </div>


                <div class="date-info">

                    <i class="fa-solid fa-circle-info"></i>

                    <p>
                        Pastikan tanggal awal tidak melebihi tanggal akhir.
                        Seluruh transaksi dalam periode tersebut akan
                        dimasukkan ke dalam laporan.
                    </p>

                </div>


                <div class="button-group">

                    <button type="submit" class="btn btn-print">
                        <i class="fa-solid fa-file-pdf"></i>
                        CETAK LAPORAN
                    </button>

                    <a href="dashboard.php" class="btn btn-back">
                        <i class="fa-solid fa-arrow-left"></i>
                        KEMBALI
                    </a>

                </div>

            </form>

        </div>

    </div>


    <!-- FOOTER -->
    <div class="footer">

        <i class="fa-solid fa-moon"></i>

        Mengelola Amanah, Menjaga Kepercayaan

        <br>

        Sistem Informasi Keuangan Masjid

        <br>

        Developed by <strong>Ebin Diarta Pratama</strong>

    </div>

</div>

<script>
const awal = document.getElementById("awal");
const akhir = document.getElementById("akhir");
const form = document.getElementById("reportForm");

awal.addEventListener("change", function () {
    akhir.min = this.value;

    if (akhir.value && akhir.value < this.value) {
        akhir.value = "";
    }
});

akhir.addEventListener("change", function () {
    awal.max = this.value;

    if (awal.value && awal.value > this.value) {
        awal.value = "";
    }
});

form.addEventListener("submit", function (e) {
    if (awal.value > akhir.value) {
        e.preventDefault();
        alert("Tanggal awal tidak boleh melebihi tanggal akhir.");
    }
});
</script>

</body>
</html>
