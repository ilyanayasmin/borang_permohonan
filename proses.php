<?php

session_start();

// Sambungan database
$conn = new mysqli("localhost", "root", "", "db_permohonan");

// Semak sambungan database
if ($conn->connect_error) {
    die("Database connection failed");
}

// Jika pengguna klik Session, Cookies atau MySQL
if (isset($_POST['paparan'])) {
    $paparan = $_POST['paparan'];
    header("Location: index.php?paparan=" . $paparan);
    exit();
}

// Ambil data daripada borang
$nama = trim($_POST['nama'] ?? '');
$ic = trim($_POST['ic'] ?? '');
$email = trim($_POST['email'] ?? '');
$tarikh = trim($_POST['tarikh'] ?? '');
$sebab = trim($_POST['sebab'] ?? '');

// Simpan data sementara untuk paparan semula
$data = [
    'nama' => $nama,
    'ic' => $ic,
    'email' => $email,
    'tarikh' => $tarikh,
    'sebab' => $sebab
];

// Validation
$errors = [];

if ($nama == '') {
    $errors['nama'] = "Sila isi nama penuh.";
}

if ($ic == '') {
    $errors['ic'] = "Sila isi nombor kad pengenalan.";
} elseif (!ctype_digit($ic)) {
    $errors['ic'] = "Nombor kad pengenalan mestilah angka sahaja.";
} elseif (strlen($ic) != 12) {
    $errors['ic'] = "Nombor kad pengenalan mestilah 12 digit.";
}

if ($email == '') {
    $errors['email'] = "Sila isi e-mel anda.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = "E-mel anda tidak lengkap.";
}

if ($tarikh == '') {
    $errors['tarikh'] = "Sila pilih tarikh permohonan.";
} else {
    $date = DateTime::createFromFormat('Y-m-d', $tarikh);

    if (!$date || $date->format('Y-m-d') !== $tarikh) {
        $errors['tarikh'] = "Tarikh permohonan tidak sah.";
    }
}

if ($sebab == '') {
    $errors['sebab'] = "Sila isi sebab permohonan.";
}

// Jika ada error
if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $data;

    header("Location: index.php");
    exit();
}

// Simpan dalam Session
$_SESSION['permohonan'] = $data;

// Simpan dalam Cookies selama 5 minit
setcookie(
    'permohonan',
    json_encode($data),
    time() + 300,
    '/'
);

// Semak sama ada rekod sudah wujud
$check = $conn->prepare("SELECT id FROM permohonan WHERE id = 1");
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {

    // UPDATE jika rekod sudah wujud
    $stmt = $conn->prepare(
        "UPDATE permohonan SET nama=?, ic=?, email=?, tarikh=?, sebab=? WHERE id=1"
    );

    $stmt->bind_param("sssss", $nama, $ic, $email, $tarikh, $sebab);

} else {

    // INSERT jika rekod belum wujud
    $stmt = $conn->prepare(
        "INSERT INTO permohonan (id, nama, ic, email, tarikh, sebab)
         VALUES (1, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param("sssss", $nama, $ic, $email, $tarikh, $sebab);
}

// Jalankan arahan database
$stmt->execute();

// Tutup sambungan
$check->close();
$stmt->close();
$conn->close();

// Kembali ke index.php
header("Location: index.php");
exit();

?>