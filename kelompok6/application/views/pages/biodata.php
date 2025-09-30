<div class="container mt-5">
    <h2>Biodata</h2>
    <form method="post" action="<?= base_url('biodata/hasil') ?>">
        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="nim">NIM</label>
                <input type="text" class="form-control" id="nim" name="nim" placeholder="Masukan NIM">
            </div>
            <div class="form-group col-md-6">
                <label for="alamat">Alamat</label>
                <input type="text" class="form-control" id="alamat" name="alamat" placeholder="Masukan Alamat">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="nama">Nama</label>
                <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukan Nama">
            </div>
            <div class="form-group col-md-6">
                <label for="kelompok">Kelompok</label>
                <input type="text" class="form-control" id="kelompok" name="kelompok" placeholder="Masukan Kelompok">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group col-md-3">
                <label for="absen">Absen</label>
                <input type="text" class="form-control" id="absen" name="absen" placeholder="Masukan Nilai Absen">
            </div>
            <div class="form-group col-md-3">
                <label for="tugas">Tugas</label>
                <input type="text" class="form-control" id="tugas" name="tugas" placeholder="Masukan Nilai Tugas">
            </div>
            <div class="form-group col-md-3">
                <label for="uts">UTS</label>
                <input type="text" class="form-control" id="uts" name="uts" placeholder="Masukan Nilai UTS">
            </div>
            <div class="form-group col-md-3">
                <label for="uas">UAS</label>
                <input type="text" class="form-control" id="uas" name="uas" placeholder="Masukan Nilai UAS">
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Hitung Nilai</button>
    </form>
</div>