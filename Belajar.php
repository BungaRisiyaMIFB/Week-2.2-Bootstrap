<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome Halo</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">

    <style>
        body {
            background: linear-gradient(135deg, #879bb8, #47637a);
            min-height: 100vh;
        }

        .card-custom {
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(92, 97, 121, 0.2);
            overflow: hidden;
        }

        .card-header {
            background-color: #8eaddc;
            color: white;
            font-weight: bold;
            font-size: 24px;
        }

        .btn-custom {
            background-color: #7390bb;
            border: none;
            border-radius: 30px;
            padding: 10px 30px;
            transition: 0.3s;
        }

        .btn-custom:hover {
            background-color: #6081b1;
            transform: scale(1.05);
        }
    </style>
</head>
<body>

<?php include 'novbar.php'; ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card card-custom text-center">
                <div class="card-header">
                    Selamat Datang MIF
                </div>
                <div class="card-body">
                    <p class="card-text text-muted">
                        Data Mahasiswa Prodi Manajemen Informatika
                    </p>
                    <a href="tabel.php" class="btn btn-custom text-white">
                        Klik Untuk Mulai
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JS Bootstrap -->
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>

</body>
</html>
