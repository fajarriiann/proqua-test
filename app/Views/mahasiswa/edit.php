<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h4 class="mb-0"><?= esc($title) ?></h4>
                </div>
                <div class="card-body">
                    <form action="/mahasiswa/update/<?= $mahasiswa['id'] ?>" method="post">
                        <?= csrf_field() ?>
                        <input type="hidden" name="_method" value="PUT">
                        <div class="mb-3">
                            <label for="nis" class="form-label">NIS</label>
                            <input type="text" class="form-control" id="nis" name="nis" value="<?= esc($mahasiswa['nis']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="nama" name="nama" value="<?= esc($mahasiswa['nama']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                            <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" value="<?= esc($mahasiswa['tanggal_lahir']) ?>" required>
                        </div>

                        <hr>
                        <h5 class="mb-3">Alamat</h5>

                        <div class="mb-3">
                            <label for="province_id" class="form-label">Provinsi</label>
                            <select class="form-select" id="province_id" name="province_id">
                                <option value="">-- Pilih Provinsi --</option>
                                <?php foreach ($provinces as $prov): ?>
                                    <option value="<?= $prov['id'] ?>" <?= ($prov['id'] == $mahasiswa['province_id']) ? 'selected' : '' ?>>
                                        <?= $prov['name'] ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="regency_id" class="form-label">Kabupaten/Kota</label>
                            <select class="form-select" id="regency_id" name="regency_id">
                                <option value="">-- Pilih Kabupaten/Kota --</option>
                                <?php foreach ($regencies as $reg): ?>
                                    <option value="<?= $reg['id'] ?>" <?= ($reg['id'] == $mahasiswa['regency_id']) ? 'selected' : '' ?>>
                                        <?= $reg['name'] ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="district_id" class="form-label">Kecamatan</label>
                            <select class="form-select" id="district_id" name="district_id">
                                <option value="">-- Pilih Kecamatan --</option>
                                <?php foreach ($districts as $dist): ?>
                                    <option value="<?= $dist['id'] ?>" <?= ($dist['id'] == $mahasiswa['district_id']) ? 'selected' : '' ?>>
                                        <?= $dist['name'] ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="alamat_detail" class="form-label">Alamat Detail</label>
                            <textarea class="form-control" id="alamat_detail" name="alamat_detail" rows="3"><?= esc($mahasiswa['alamat_detail']) ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">Update Data</button>
                        <a href="/mahasiswa" class="btn btn-secondary">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?= $this->endSection() ?>

<?= $this->section('page-scripts') ?>
    <script>
        $(document).ready(function() {

            $('#province_id').change(function() {
                var provinceId = $(this).val();
                if (provinceId != '') {
                    $.ajax({
                        url: "<?= base_url('mahasiswa/getkabupaten') ?>",
                        type: "POST",
                        data: {
                            province_id: provinceId
                        },
                        dataType: "json",
                        success: function(data) {
                            $('#regency_id').html('<option value="">-- Pilih Kabupaten/Kota --</option>');
                            $('#district_id').html('<option value="">-- Pilih Kecamatan --</option>');
                            $.each(data, function(key, value) {
                                $('#regency_id').append('<option value="' + value.id + '">' + value.name + '</option>');
                            });
                        }
                    });
                } else {
                    $('#regency_id').html('<option value="">-- Pilih Kabupaten/Kota --</option>');
                    $('#district_id').html('<option value="">-- Pilih Kecamatan --</option>');
                }
            });

            $('#regency_id').change(function() {
                var regencyId = $(this).val();
                if (regencyId != '') {
                    $.ajax({
                        url: "<?= base_url('mahasiswa/getkecamatan') ?>",
                        type: "POST",
                        data: {
                            regency_id: regencyId
                        },
                        dataType: "json",
                        success: function(data) {
                            $('#district_id').html('<option value="">-- Pilih Kecamatan --</option>');
                            $.each(data, function(key, value) {
                                $('#district_id').append('<option value="' + value.id + '">' + value.name + '</option>');
                            });
                        }
                    });
                } else {
                    $('#district_id').html('<option value="">-- Pilih Kecamatan --</option>');
                }
            });

        });
    </script>
<?= $this->endSection() ?>