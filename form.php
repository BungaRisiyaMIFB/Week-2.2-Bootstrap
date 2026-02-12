<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Form Input Data Mahasiswa MIF</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #8696ad, #4dabf7);
            min-height: 100vh;
        }

        .card-custom {
            border-radius: 20px;
        }

        .btn-custom {
            background-color: #617594;
            border: none;
            transition: 0.3s;
        }

        .btn-custom:hover {
            background-color: #4e6d9b;
            transform: scale(1.03);
        }
    </style>
</head>
<body>

<!-- 🔷 NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">MIF</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="belajar.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Form Input</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="tabel.php">Data Mahasiswa</a>
                </li>
            </ul>
        </div>
    </div>
</nav>


<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow-lg card-custom">
                <div class="card-header text-center bg-primary text-white">
                    <h3 class="mb-0">Form Input Data Mahasiswa MIF</h3>
                </div>

                <div class="card-body">
                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label">Nama Mahasiswa</label>
                            <input type="text" class="form-control" name="nama" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">NIM Mahasiswa</label>
                            <input type="text" class="form-control" name="nim" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kelas</label>
                            <select class="form-select" name="Kelas" required>
                                <option value="">-- Pilih Kelas --</option>
                                <option>A</option>
                                <option>B</option>
                                <option>C</option>
                                <option>D</option>
                                <option>E</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea class="form-control" name="alamat" rows="3" required></textarea>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-custom text-white">Simpan Data</button>
                            <button type="reset" class="btn btn-outline-secondary">Reset</button>
                        </div>

                    </form>
                </div>
            </div>

            <div class="mt-3 text-center">
                <a href="belajar.php" class="btn btn-outline-light">Kembali</a>
            </div>

            <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $nama   = htmlspecialchars($_POST['nama']);
                $nim    = htmlspecialchars($_POST['nim']);
                $Kelas  = htmlspecialchars($_POST['Kelas']);
                $alamat = htmlspecialchars($_POST['alamat']);
            ?>

                <div class="alert alert-info mt-4 shadow">
                    <h5 class="fw-bold">Data Berhasil Disimpan:</h5>
                    <p><strong>Nama:</strong> <?= $nama ?></p>
                    <p><strong>NIM:</strong> <?= $nim ?></p>
                    <p><strong>Kelas:</strong> <?= $Kelas ?></p>
                    <p><strong>Alamat:</strong> <?= $alamat ?></p>
                    <p><strong>Angkatan:</strong> <?= $Angkatan ?></p>
                </div>

            <?php } ?>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
