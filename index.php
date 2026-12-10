<?php

session_start();

// Sambungan database
$conn = new mysqli("localhost", "root", "", "db_permohonan");

// Semak sambungan database
if ($conn->connect_error) {
    die("Database connection failed");
}

// Pilih jenis paparan
$paparan = $_GET['paparan'] ?? 'session';

// Sediakan data kosong
$data = [
    'nama' => '',
    'ic' => '',
    'email' => '',
    'tarikh' => '',
    'sebab' => ''
];

// Paparan berdasarkan pilihan button
if ($paparan == 'session') {

    if (isset($_SESSION['permohonan'])) {
        $data = $_SESSION['permohonan'];
    }

} elseif ($paparan == 'cookies') {

    if (isset($_COOKIE['permohonan'])) {
        $cookieData = json_decode($_COOKIE['permohonan'], true);

        if (is_array($cookieData)) {
            $data = array_merge($data, $cookieData);
        }
    }

} elseif ($paparan == 'mysql') {

    $result = $conn->query(
        "SELECT * FROM permohonan WHERE id = 1"
    );

    if ($result && $result->num_rows > 0) {
        $data = $result->fetch_assoc();
    }
}

// Ambil mesej error daripada Session
$errors = $_SESSION['errors'] ?? [];

// Ambil semula data jika validation gagal
if (isset($_SESSION['old'])) {
    $data = $_SESSION['old'];
}

// Buang mesej error selepas digunakan
unset($_SESSION['errors']);
unset($_SESSION['old']);

$conn->close();

require 'borang.view.php';