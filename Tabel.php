<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa</title>

    <!-- Bootstrap 4 -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">

    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap4.min.css">

    <style>
        body {
            background: linear-gradient(to right, #6c7a89, #95a5a6);
            font-family: Arial, sans-serif;
        }

        .card-custom {
            margin-top: 60px;
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }

        .card-header {
            background-color: #576882;
            color: white;
        }

        .btn-custom {
            background-color: #576882;
            border: none;
            color: white;
        }

        .btn-back {
            border: 2px solid #576882;
            color: #576882;
        }

        .btn-back:hover {
            background-color: #576882;
            color: white;
        }
    </style>
</head>

<body>

<div class="container">
    <div class="card card-custom shadow">
        <div class="card-header text-center">
            <h3>Data Mahasiswa Manajemen Informatika</h3>
        </div>
        <div class="card-body">

            <table id="mahasiswa" class="table table-striped table-bordered text-center">
                <thead class="bg-light">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Alamat</th>
                        <th>Angkatan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Kalea Syafa</td>
                        <td>C</td>
                        <td>Bali</td>
                        <td>2023</td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Farea Zahwa</td>
                        <td>D</td>
                        <td>Bandung</td>
                        <td>2025</td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>Baskara Putra</td>
                        <td>A</td>
                        <td>Surabaya</td>
                        <td>2023</td>
                    </tr>
                    <tr>
                        <td>4</td>
                        <td>Nadine Aurelia</td>
                        <td>B</td>
                        <td>Semarang</td>
                        <td>2026</td>
                    </tr>
                    <tr>
                        <td>5</td>
                        <td>Giorgio Armour</td>
                        <td>B</td>
                        <td>Jember</td>
                        <td>2025</td>
                    </tr>
                </tbody>
            </table>

            <!-- Tombol -->
            <div class="d-flex justify-content-center gap-3 mt-4">
                <a href="form.php" class="btn btn-custom px-4">
                    Input Form
                </a>

                <a href="belajar.php" class="btn btn-back px-4 ml-2">
                    ← Back
                </a>
            </div>

        </div>
    </div>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>

<!-- Bootstrap JS -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js"></script>

<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap4.min.js"></script>

<script>
$(document).ready(function() {
    $('#mahasiswa').DataTable({
        "pageLength": 2,      
        "lengthChange": false,
        "ordering": true,
        "searching": true,
        "info": true
    });
});
</script>

</body>
</html>