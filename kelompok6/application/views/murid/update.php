
<body>
    <div class="container mt-5">
        <h1>Edit Murid</h1>
        <form action="<?php echo site_url('murid/update_murid'); ?>" method="post">
            <input type="hidden" name="murid_id" value="<?php echo $murid->id; ?>">
            <div class="form-group">
                <label for="nama">Nama:</label>
                <input type="text" class="form-control" name="nama" value="<?php echo $murid->nama; ?>">
            </div>
            <div class="form-group">
                <label for="alamat">Alamat:</label>
                <input type="text" class="form-control" name="alamat" value="<?php echo $murid->alamat; ?>">
            </div>
            <div class="form-group">
                <label for="kelamin">Kelamin:</label>
                <input type="text" class="form-control" name="kelamin" value="<?php echo $murid->kelamin; ?>">
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
</body>

</html>