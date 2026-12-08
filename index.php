
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Permohonan Cuti Pelajar</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <!-- Button Session, Cookies dan MySQL -->
    <div class="d-flex justify-content-end gap-2 mb-4">
        <button type="submit" form="borang" name="paparan" value="session" class="btn btn-primary">Session</button>
        <button type="submit" form="borang" name="paparan" value="cookies" class="btn btn-warning">Cookies</button>
        <button type="submit" form="borang" name="paparan" value="mysql" class="btn btn-success">MySQL</button>
    </div>

    <!-- Tajuk Borang -->
    <h2 class="text-center mb-4">Borang Permohonan Cuti Pelajar</h2>

    <!-- Borang Permohonan -->
    <form id="borang" action="proses.php" method="POST">

        <div class="mb-3">
            <label class="form-label">Nama Penuh <span class="text-danger">*</span></label>
            <input type="text" name="nama" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">No. Kad Pengenalan <span class="text-danger">*</span></label>
            <input type="text" name="ic" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">E-mel <span class="text-danger">*</span></label>
            <input type="text" name="email" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Tarikh Permohonan <span class="text-danger">*</span></label>
            <input type="date" name="tarikh" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Sebab Permohonan <span class="text-danger">*</span></label>
            <textarea name="sebab" class="form-control" rows="3"></textarea>
        </div>

        <div class="text-center">
            <button type="submit" name="submit" value="1" class="btn btn-primary">Submit</button>
        </div>

    </form>

</div>

</body>
</html>
