<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header">
                    <div class="row">
                        <div class="col-md-6">
                            <h4 class="mb-0"><?= esc($title) ?></h4>
                        </div>
                        <div class="col-md-6 text-end">
                            <a href="/mahasiswa/create" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Tambah Data
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">

                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?= session()->getFlashdata('success') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <div class="table-responsive">
                        <table class="table table-striped table-bordered">
                            <thead>
                            <tr>
                                <th>No</th>
                                <th>NIS</th>
                                <th>Nama</th>
                                <th>Tgl. Lahir</th>
                                <th>Alamat</th>
                                <th>Aksi</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php $no = 1; ?>
                            <?php foreach ($mahasiswa as $mhs): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= esc($mhs['nis']) ?></td>
                                    <td><?= esc($mhs['nama']) ?></td>
                                    <td><?= date('d M Y', strtotime($mhs['tanggal_lahir'])) ?></td>
                                    <td>
                                        <?= esc($mhs['alamat_detail']) ?><br>
                                        <small class="text-muted">
                                            Kec. <?= esc($mhs['district_name']) ?>,
                                            <?= esc($mhs['regency_name']) ?>,
                                            Prov. <?= esc($mhs['province_name']) ?>
                                        </small>
                                    </td>
                                    <td>
                                        <a href="/mahasiswa/edit/<?= $mhs['id'] ?>" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form action="/mahasiswa/delete/<?= $mhs['id'] ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="_method" value="DELETE">
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?= $this->endSection() ?>