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

?>

<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Borang Permohonan Cuti Pelajar</title>
    <!-- Projek Borang Permohonan FASA 1 -->

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <!-- Button Session, Cookies dan MySQL -->
    <div class="d-flex justify-content-end gap-2 mb-4">

        <button type="submit" form="borang"
            name="paparan" value="session"
            class="btn btn-primary">
            Session
        </button>

        <button type="submit" form="borang"
            name="paparan" value="cookies"
            class="btn btn-warning">
            Cookies
        </button>

        <button type="submit" form="borang"
            name="paparan" value="mysql"
            class="btn btn-success">
            MySQL
        </button>

    </div>

    <!-- Tajuk Borang -->
    <h2 class="text-center mb-4">
        Borang Permohonan Cuti Pelajar
    </h2>

    <!-- Borang Permohonan -->
    <form id="borang" action="proses.php" method="POST">

        <!-- Nama Penuh -->
        <div class="mb-3">

            <label class="form-label">
                Nama Penuh <span class="text-danger">*</span>
            </label>

            <input type="text" name="nama"
                class="form-control"
                value="<?= htmlspecialchars($data['nama'] ?? '') ?>">

            <?php if (isset($errors['nama'])) { ?>
                <small class="text-danger">
                    <?= $errors['nama'] ?>
                </small>
            <?php } ?>

        </div>

        <!-- Nombor Kad Pengenalan -->
        <div class="mb-3">

            <label class="form-label">
                No. Kad Pengenalan <span class="text-danger">*</span>
            </label>

            <input type="text" name="ic"
                class="form-control"
                value="<?= htmlspecialchars($data['ic'] ?? '') ?>">

            <?php if (isset($errors['ic'])) { ?>
                <small class="text-danger">
                    <?= $errors['ic'] ?>
                </small>
            <?php } ?>

        </div>

        <!-- E-mel -->
        <div class="mb-3">

            <label class="form-label">
                E-mel <span class="text-danger">*</span>
            </label>

            <input type="text" name="email"
                class="form-control"
                value="<?= htmlspecialchars($data['email'] ?? '') ?>">

            <?php if (isset($errors['email'])) { ?>
                <small class="text-danger">
                    <?= $errors['email'] ?>
                </small>
            <?php } ?>

        </div>

        <!-- Tarikh -->
        <div class="mb-3">

            <label class="form-label">
                Tarikh Permohonan <span class="text-danger">*</span>
            </label>

            <input type="date" name="tarikh"
                class="form-control"
                value="<?= htmlspecialchars($data['tarikh'] ?? '') ?>">

            <?php if (isset($errors['tarikh'])) { ?>
                <small class="text-danger">
                    <?= $errors['tarikh'] ?>
                </small>
            <?php } ?>

        </div>

        <!-- Sebab Permohonan -->
        <div class="mb-3">

            <label class="form-label">
                Sebab Permohonan <span class="text-danger">*</span>
            </label>

            <textarea name="sebab"
                class="form-control"
                rows="3"><?= htmlspecialchars($data['sebab'] ?? '') ?></textarea>

            <?php if (isset($errors['sebab'])) { ?>
                <small class="text-danger">
                    <?= $errors['sebab'] ?>
                </small>
            <?php } ?>

        </div>

        <!-- Submit -->
        <div class="text-center">

            <button type="submit" name="submit"
                value="1" class="btn btn-primary">
                Submit
            </button>

        </div>

    </form>

</div>

</body>
</html>
