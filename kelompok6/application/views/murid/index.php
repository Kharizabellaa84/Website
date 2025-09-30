<body>
    <style>
        .container{
            color: #000;
        }
        .table {
            color: black;
        }
        
    </style>
    <div class="container mt-5">
        <h1>Data Murid</h1>
        <a class="btn btn-success mt-2" href="<?php echo site_url('murid/tambah_murid'); ?>">Tambah</a>
        <table class="table table-bordered mt-4 col-10">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Kelamin</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1; // Inisialisasi nomor urut
                foreach ($murid as $row) :
                ?>
                    <tr>
                        <td><?php echo $no; ?></td>
                        <td><?php echo $row->nama; ?></td>
                        <td><?php echo $row->alamat; ?></td>
                        <td><?php echo $row->kelamin; ?></td>
                        <td>
                            <a class="btn btn-primary" href="<?php echo site_url('murid/edit_murid/' . $row->id); ?>">Edit</a>
                            <a class="btn btn-danger" href="<?php echo site_url('murid/delete_murid/' . $row->id); ?>">Delete</a>
                        </td>
                    </tr>
                <?php
                    $no++; // Increment nomor urut
                endforeach;
                ?>
            </tbody>
        </table>

    </div>
</body>

</html>