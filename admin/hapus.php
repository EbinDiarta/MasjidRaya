<?php

require_once "../config.php";

wajib_admin();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: riwayat.php");
    exit;
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: riwayat.php");
    exit;
}

$stmt = $conn->prepare("
    DELETE FROM transaksi
    WHERE id = ?
");

$stmt->bind_param("i", $id);

$stmt->execute();

$stmt->close();

header("Location: riwayat.php");
exit;