<!DOCTYPE html>
<html>
<head>

    <title>Data Antrian</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body style="background:#f1f5f9">

<div class="container py-5">

    <div class="d-flex justify-content-between mb-4">

        <h2>Data Antrian</h2>

        <a href="<?= base_url('admin/dashboard') ?>" class="btn btn-dark">
            Dashboard
        </a>

    </div>

    <div class="card border-0 rounded-4 shadow-sm">

        <div class="card-body">

            <table class="table">

                <thead>

                    <tr>
                        <th>No</th>
                        <th>Nomor</th>
                        <th>Nama</th>
                        <th>Layanan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>

                </thead>

                <tbody>

                <?php $no=1; ?>
                <?php foreach($antrian as $a): ?>

                    <tr>

                        <td><?= $no++ ?></td>

                        <td><?= $a['nomor_antrian'] ?></td>

                        <td><?= $a['nama'] ?></td>

                        <td><?= $a['nama_layanan'] ?></td>

                        <td>

                            <?php if($a['status']=='menunggu'): ?>

                                <span class="badge bg-warning">
                                    Menunggu
                                </span>

                            <?php elseif($a['status']=='dipanggil'): ?>

                                <span class="badge bg-primary">
                                    Dipanggil
                                </span>

                            <?php else: ?>

                                <span class="badge bg-success">
                                    Selesai
                                </span>

                            <?php endif; ?>

                        </td>

                        <td>

                            <a href="<?= base_url('admin/antrian/panggil/'.$a['id_antrian']) ?>"
                               class="btn btn-primary btn-sm">

                                Panggil

                            </a>

                            <a href="<?= base_url('admin/antrian/selesai/'.$a['id_antrian']) ?>"
                               class="btn btn-success btn-sm">

                                Selesai

                            </a>

                            <a href="<?= base_url('admin/antrian/hapus/'.$a['id_antrian']) ?>"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin hapus antrian?')">

                                Hapus
                            </a>

                        </td>

                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>