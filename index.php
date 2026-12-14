<?php
session_start();

// Sambungan ke database
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "borang_pendaftaran";

$conn = new mysqli($host, $user, $pass, $dbname);
$dbError = "";

if ($conn->connect_error) {
    $dbError = "Gagal sambung ke database: " . $conn->connect_error;
}

// Data kosong sebagai default
$data = [
    "nama" => "",
    "ic" => "",
    "email" => "",
    "tarikh" => "",
    "masa" => "",
    "tujuan" => ""
];

// Pilihan paparan (default: session)
$source = $_GET['source'] ?? 'session';

// Papar data Session
if ($source === "session" && isset($_SESSION['permohonan'])) {
    $data = array_merge($data, $_SESSION['permohonan']);
}

// Papar data Cookies
if ($source === "cookies" && isset($_COOKIE['permohonan'])) {
    $cookieData = json_decode($_COOKIE['permohonan'], true);

    if (is_array($cookieData)) {
        $data = array_merge($data, $cookieData);
    }
}

// Papar data Database (rekod tunggal)
if ($source === "database" && empty($dbError)) {
    $sql = "SELECT nama, ic, email, tarikh, masa, tujuan FROM permohonan ORDER BY id ASC LIMIT 1";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $dbData = $result->fetch_assoc();
        $data = array_merge($data, $dbData);
    }
}

// Ambil error dan bersihkan dari session
$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['errors']);

// Ambil mesej berjaya dan bersihkan dari session
$successMsg = $_SESSION['success'] ?? '';
unset($_SESSION['success']);

// Tutup sambungan database jika aktif
if (isset($conn) && !$conn->connect_error) {
    $conn->close();
}

// Helper elakkan HTML injection
function e($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

require 'borang.view.php';<?php
session_start();

// Sambungan ke database
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "borang_pendaftaran";

$conn = new mysqli($host, $user, $pass, $dbname);
$dbError = "";

if ($conn->connect_error) {
    $dbError = "Gagal sambung ke database: " . $conn->connect_error;
}

// Data kosong sebagai default
$data = [
    "nama" => "",
    "ic" => "",
    "email" => "",
    "tarikh" => "",
    "masa" => "",
    "tujuan" => ""
];

// Pilihan paparan (default: session)
$source = $_GET['source'] ?? 'session';

// Papar data Session
if ($source === "session" && isset($_SESSION['permohonan'])) {
    $data = array_merge($data, $_SESSION['permohonan']);
}

// Papar data Cookies
if ($source === "cookies" && isset($_COOKIE['permohonan'])) {
    $cookieData = json_decode($_COOKIE['permohonan'], true);

    if (is_array($cookieData)) {
        $data = array_merge($data, $cookieData);
    }
}

// Papar data Database (rekod tunggal)
if ($source === "database" && empty($dbError)) {
    $sql = "SELECT nama, ic, email, tarikh, masa, tujuan FROM permohonan ORDER BY id ASC LIMIT 1";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $dbData = $result->fetch_assoc();
        $data = array_merge($data, $dbData);
    }
}

// Ambil error dan bersihkan dari session
$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['errors']);

// Ambil mesej berjaya dan bersihkan dari session
$successMsg = $_SESSION['success'] ?? '';
unset($_SESSION['success']);

// Tutup sambungan database jika aktif
if (isset($conn) && !$conn->connect_error) {
    $conn->close();
}

// Helper elakkan HTML injection
function e($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

require 'borang.view.php';
