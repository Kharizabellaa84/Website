<body>
    <div class="container mt-5">
        <h1>Tambah Murid</h1>
        <form action="<?php echo site_url('murid/proses_tambah_murid'); ?>" method="post">
            <div class="form-group">
                <label for="nama">Nama:</label>
                <input type="text" class="form-control" name="nama">
            </div>
            <div class="form-group">
                <label for="alamat">Alamat:</label>
                <input type="text" class="form-control" name="alamat">
            </div>
            <div class="form-group">
                <label for="kelamin">Kelamin:</label>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" name="kelamin[]" value="Laki-laki">
                    <label class="form-check-label">Laki-laki</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" name="kelamin[]" value="Perempuan">
                    <label class="form-check-label">Perempuan</label>
                </div>
            </div>
            <button type="submit" class="btn btn-success">Tambah</button>
        </form>
    </div>
</body>

</html>