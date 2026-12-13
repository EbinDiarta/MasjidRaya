<?php

session_start();

$host = "localhost";
$user = "root";
$pass = "";
$db   = "keuangan_masjid";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

function rupiah($angka)
{
    return "Rp " . number_format($angka, 0, ',', '.');
}

function wajib_admin()
{
    if (
        !isset($_SESSION["login"]) ||
        $_SESSION["login"] !== true ||
        !isset($_SESSION["role"]) ||
        $_SESSION["role"] !== "admin"
    ) {
        header("Location: ../login.php");
        exit;
    }
}