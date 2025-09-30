<div class="container mt-5">
    <h2>Hasil Perhitungan Nilai Biodata</h2>
    <table class="table mt-2 col-8">
        <tr>
            <th>NIM :</th>
            <td><?= $nim ?></td>
        </tr>
        <tr>
            <th>Nama :</th>
            <td><?= $nama ?></td>
        </tr>
        <tr>
            <th>Alamat :</th>
            <td><?= $alamat ?></td>
        </tr>
        <tr>
            <th>Kelompok :</th>
            <td><?= $kelompok ?></td>
        </tr>
        <tr>
            <th>Nilai Absen :</th>
            <td><?= $absen ?></td>
        </tr>
        <tr>
            <th>Nilai Tugas :</th>
            <td><?= $tugas ?></td>
        </tr>
        <tr>
            <th>Nilai UTS :</th>
            <td><?= $uts ?></td>
        </tr>
        <tr>
            <th>Nilai UAS :</th>
            <td><?= $uas ?></td>
        </tr>
        <tr>
            <th>TOTAL :</th>
            <td><?= $total ?></td>
        </tr>
    </table>
    <a href="<?= base_url('biodata') ?>" class="btn btn-primary">Kembali</a>
</div>