<html>

<head>
    <title>Program Menghitung Keliling Lingkaran Dengan PHP</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>
    <div class="container mt-5">
        <h1 class="text-center">Perhitungan Keliling Lingkaran</h1>
        <div class="row justify-content-center">
            <div class="col-md-4">
                <form method="post">
                    <div class="form-group">
                        <label class="mb-3" for="jari">Masukan Jari-Jari:</label>
                        <input type="text" class="form-control" name="jari" id="jari" required>
                    </div>

                    <button type="submit" class="btn btn-primary" name="hitung">Hitung</button>
                </form>

                <?php
                if (isset($_POST['hitung'])) {
                    $jari = $_POST['jari'];
                    $hasil = 2 * 3.14 * $jari;

                    echo '<div class="mt-3 alert alert-success">Hasil perhitungan Keliling Lingkaran adalah ' . number_format($hasil, 2) . '</div>';
                }
                ?>
            </div>
        </div>
    </div>

    <!-- Sertakan file Bootstrap JS dan jQuery (opsional) -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>