<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Borang Permohonan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

    <!-- 3 Button -->
    <div class="d-flex justify-content-end gap-2 mb-4">

        <a href="index.php?source=session"
           class="btn btn-primary">
            Session
        </a>

        <a href="index.php?source=cookies"
           class="btn btn-success">
            Cookies
        </a>

        <a href="index.php?source=database"
           class="btn btn-dark">
            MySQL
        </a>

    </div>

    <?php if (!empty($successMsg)): ?>
        <div id="successAlert" class="alert alert-success alert-dismissible fade show d-flex align-items-center justify-content-between" role="alert">
            <div>
                <strong>Tahniah!</strong> <?= e($successMsg) ?>
            </div>
            <div class="d-flex align-items-center gap-2 ms-3">
                <button type="button"
                        class="btn btn-sm btn-outline-success"
                        onclick="document.getElementById('successAlert').remove()">
                    Tutup
                </button>
                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Close"></button>
            </div>
        </div>
    <?php endif; ?>

    <?php if (!empty($dbError)): ?>
        <div class="alert alert-danger"><?= e($dbError) ?></div>
    <?php endif; ?>

    <div class="card shadow">
        <div class="card-body">

            <h3 class="text-center mb-4">
                BORANG PERMOHONAN KELUAR ASRAMA
            </h3>

            <form action="proses.php" method="POST">

                <!-- Nama -->
                <div class="mb-3">

                    <label class="form-label">
                        Nama Penuh <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="nama"
                        class="form-control"
                        value="<?= e($data['nama']) ?>">

                    <small class="text-danger">
                        <?= e($errors['nama'] ?? '') ?>
                    </small>

                </div>

                <!-- IC -->
                <div class="mb-3">

                    <label class="form-label">
                        No. Kad Pengenalan <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="ic"
                        class="form-control"
                        value="<?= e($data['ic']) ?>">

                    <small class="text-danger">
                        <?= e($errors['ic'] ?? '') ?>
                    </small>

                </div>

                <!-- Email -->
                <div class="mb-3">

                    <label class="form-label">
                        E-mel <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="email"
                        class="form-control"
                        value="<?= e($data['email']) ?>">

                    <small class="text-danger">
                        <?= e($errors['email'] ?? '') ?>
                    </small>

                </div>

                <!-- Tarikh -->
                <div class="mb-3">

                    <label class="form-label">
                        Tarikh Keluar <span class="text-danger">*</span>
                    </label>

                    <input type="date" name="tarikh"
                        class="form-control"
                        value="<?= e($data['tarikh']) ?>">

                    <small class="text-danger">
                        <?= e($errors['tarikh'] ?? '') ?>
                    </small>

                </div>

                <!-- Masa -->
                <div class="mb-3">

                    <label class="form-label">
                        Masa Keluar <span class="text-danger">*</span>
                    </label>

                    <input type="time" name="masa"
                        class="form-control"
                        value="<?= e($data['masa']) ?>">

                    <small class="text-danger">
                        <?= e($errors['masa'] ?? '') ?>
                    </small>

                </div>

                <!-- Tujuan -->
                <div class="mb-3">

                    <label class="form-label">
                        Tujuan Permohonan <span class="text-danger">*</span>
                    </label>

                    <textarea name="tujuan"
                        class="form-control"
                        rows="3"><?= e($data['tujuan']) ?></textarea>

                    <small class="text-danger">
                        <?= e($errors['tujuan'] ?? '') ?>
                    </small>

                </div>

                <!-- Submit -->
                <button type="submit"
                    class="btn btn-primary w-100">
                    Submit
                </button>

            </form>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
