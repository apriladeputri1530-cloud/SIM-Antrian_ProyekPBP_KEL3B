<!DOCTYPE html>
<html>
<head>

    <title>Data Layanan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body style="background:#f1f5f9">

<div class="container py-5">

    <div class="d-flex justify-content-between mb-4">

        <h2>Data Layanan</h2>

        <a href="<?= base_url('admin/dashboard') ?>" class="btn btn-dark">
            Dashboard
        </a>

    </div>

    <div class="card border-0 rounded-4 shadow-sm mb-4">

        <div class="card-body">

            <form action="<?= base_url('admin/layanan/tambah') ?>" method="post">

                <div class="mb-3">
                    <label>Nama Layanan</label>
                    <input type="text" name="nama_layanan" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control"></textarea>
                </div>

                <button class="btn btn-primary">
                    Tambah Layanan
                </button>

            </form>

        </div>

    </div>

    <div class="card border-0 rounded-4 shadow-sm">

        <div class="card-body">

            <table class="table">

                <thead>

                    <tr>
                        <th>No</th>
                        <th>Layanan</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>

                </thead>

                <tbody>

                <?php $no=1; ?>
                <?php foreach($layanan as $l): ?>

                    <tr>

                        <td><?= $no++ ?></td>

                        <td><?= $l['nama_layanan'] ?></td>

                        <td><?= $l['deskripsi'] ?></td>

                        <td>

                            <a href="<?= base_url('admin/layanan/hapus/'.$l['id_layanan']) ?>"
                               class="btn btn-danger btn-sm">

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