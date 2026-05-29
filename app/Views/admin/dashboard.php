<!DOCTYPE html>
<html>
<head>

    <title>Dashboard Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>

        *{
            font-family:Poppins;
        }

        body{
            background:#f1f5f9;
        }

        .sidebar{
            width:260px;
            height:100vh;
            position:fixed;
            background:#0f172a;
            padding:30px 20px;
        }

        .sidebar h3{
            color:white;
            font-weight:700;
            margin-bottom:40px;
        }

        .sidebar a{
            display:block;
            color:#cbd5e1;
            text-decoration:none;
            padding:12px;
            border-radius:10px;
            margin-bottom:10px;
        }

        .sidebar a:hover{
            background:#1e293b;
            color:white;
        }

        .content{
            margin-left:280px;
            padding:40px;
        }

        .card-box{
            border:none;
            border-radius:20px;
            padding:25px;
            color:white;
        }

        .bg1{
            background:#2563eb;
        }

        .bg2{
            background:#0f766e;
        }

        .bg3{
            background:#7c3aed;
        }

    </style>

</head>
<body>

<div class="sidebar">

    <h3>SIM ANTRIAN</h3>

    <a href="<?= base_url('admin/dashboard') ?>">
        Dashboard
    </a>

    <a href="<?= base_url('admin/layanan') ?>">
        Data Layanan
    </a>

    <a href="<?= base_url('admin/antrian') ?>">
        Data Antrian
    </a>

    <a href="<?= base_url('admin/logout') ?>">
        Logout
    </a>

</div>

<div class="content">

    <h2 class="mb-4 fw-bold">
        Dashboard Administrator
    </h2>

    <div class="row">

        <div class="col-md-4 mb-4">

            <div class="card-box bg1">

                <h5>Total Antrian</h5>

                <h1><?= $total_antrian ?></h1>

            </div>

        </div>

        <div class="col-md-4 mb-4">

            <div class="card-box bg2">

                <h5>Total Layanan</h5>

                <h1><?= $total_layanan ?></h1>

            </div>

        </div>

        <div class="col-md-4 mb-4">

            <div class="card-box bg3">

                <h5>Antrian Hari Ini</h5>

                <h1><?= count($antrian) ?></h1>

            </div>

        </div>

    </div>

    <div class="card border-0 rounded-4 shadow-sm mt-4">

        <div class="card-body">

            <h5 class="mb-4">
                Data Antrian Terbaru
            </h5>

            <table class="table">

                <thead>

                    <tr>
                        <th>No</th>
                        <th>Nomor</th>
                        <th>Status</th>
                    </tr>

                </thead>

                <tbody>

                <?php $no=1; ?>
                <?php foreach($antrian as $a): ?>

                    <tr>

                        <td><?= $no++ ?></td>

                        <td><?= $a['nomor_antrian'] ?></td>

                        <td><?= $a['status'] ?></td>

                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>