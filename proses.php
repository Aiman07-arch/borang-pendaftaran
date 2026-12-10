<?php

session_start();

// Ambil data daripada borang
$data = [
    "nama" => trim($_POST['nama'] ?? ''),
    "ic" => trim($_POST['ic'] ?? ''),
    "email" => trim($_POST['email'] ?? ''),
    "tarikh" => trim($_POST['tarikh'] ?? ''),
    "masa" => trim($_POST['masa'] ?? ''),
    "tujuan" => trim($_POST['tujuan'] ?? '')
];

// Validation
$errors = [];

// Nama
if ($data['nama'] == "") {
    $errors['nama'] = "Sila isi nama penuh";
}

// IC
if ($data['ic'] == "") {
    $errors['ic'] = "Sila isi nombor kad pengenalan";
}
elseif (!ctype_digit($data['ic'])) {
    $errors['ic'] = "IC mestilah angka sahaja";
}
elseif (strlen($data['ic']) != 12) {
    $errors['ic'] = "IC mestilah 12 digit";
}

// Email
if ($data['email'] == "") {
    $errors['email'] = "Sila isi e-mel";
}
elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = "E-mel anda tidak lengkap";
}

// Tarikh
if ($data['tarikh'] == "") {
    $errors['tarikh'] = "Sila pilih tarikh";
}

// Masa
if ($data['masa'] == "") {
    $errors['masa'] = "Sila pilih masa";
}

// Tujuan
if ($data['tujuan'] == "") {
    $errors['tujuan'] = "Sila isi tujuan permohonan";
}

// Jika ada error
if (!empty($errors)) {

    $_SESSION['errors'] = $errors;
    $_SESSION['permohonan'] = $data;

    header("Location: index.php?source=session");
    exit;
}

// Simpan dalam Session
$_SESSION['permohonan'] = $data;

// Simpan dalam Cookies selama 2 minit
setcookie(
    "permohonan",
    json_encode($data),
    time() + 120,
    "/"
);

// Simpan dalam Database
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "borang_pendaftaran";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Gagal sambung ke database: " . $conn->connect_error);
}

$stmt = $conn->prepare("INSERT INTO permohonan (nama, ic, email, tarikh, masa, tujuan) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param(
    "ssssss",
    $data['nama'],
    $data['ic'],
    $data['email'],
    $data['tarikh'],
    $data['masa'],
    $data['tujuan']
);

if (!$stmt->execute()) {
    die("Gagal simpan rekod ke database: " . $stmt->error);
}

$stmt->close();
$conn->close();

// Set mesej berjaya untuk popup
$_SESSION['success'] = "Tahniah! Anda telah berjaya mendaftar permohonan keluar asrama.";

// Kembali ke index.php
header("Location: index.php?source=session");
exit;
