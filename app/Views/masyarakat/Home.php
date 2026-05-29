<!DOCTYPE html>
<html>
<head>
    <title>Sistem Antrian</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f4f7fb;
            font-family:Poppins;
        }

        .hero{
            min-height:100vh;
            display:flex;
            align-items:center;
        }

        .title{
            font-size:48px;
            font-weight:700;
            color:#0d1b52;
        }

        .btn-main{
            background:#0d1b52;
            color:white;
            padding:12px 30px;
            border-radius:12px;
            text-decoration:none;
        }

        .navbar{
            background:white;
            box-shadow:0 2px 10px rgba(0,0,0,.05);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">

        <a class="navbar-brand fw-bold" href="/">
            SIM ANTRIAN
        </a>

        <div class="ms-auto">

            <a href="<?= base_url('ambil-antrian') ?>" class="btn btn-primary me-2">
                Ambil Antrian
            </a>

            <a href="<?= base_url('admin') ?>" class="btn btn-outline-dark">
                Login Admin
            </a>

        </div>
    </div>
</nav>

<div class="container hero">

    <div class="row align-items-center w-100">

        <div class="col-md-6">

            <h1 class="title">
                Sistem Informasi Manajemen Antrian Pelayanan Publik
            </h1>

            <p class="mt-4 text-secondary">
                Pelayanan publik modern, cepat, dan efisien.
            </p>

            <div class="mt-4">

                <a href="<?= base_url('ambil-antrian') ?>" class="btn-main">
                    Ambil Nomor Antrian
                </a>

            </div>

        </div>

        <div class="col-md-6 text-center">

            <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                 width="400">

        </div>

    </div>

</div>

</body>
</html>