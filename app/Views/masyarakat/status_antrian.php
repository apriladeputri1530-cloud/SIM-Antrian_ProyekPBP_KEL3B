<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Antrian</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>

        *{
            font-family: 'Poppins', sans-serif;
        }

        body{
            background: linear-gradient(135deg, #0f172a, #1e3a8a);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .status-card{
            width: 100%;
            max-width: 550px;
            border: none;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }

        .header{
            background: linear-gradient(to right, #1e3a8a, #2563eb);
            padding: 35px;
            text-align: center;
            color: white;
        }

        .header h2{
            font-weight: 700;
            margin-bottom: 10px;
        }

        .content{
            background: white;
            padding: 40px;
            text-align: center;
        }

        .nomor{
            font-size: 55px;
            font-weight: 700;
            color: #2563eb;
            margin: 20px 0;
        }

        .info{
            text-align: left;
            margin-top: 30px;
        }

        .info-item{
            margin-bottom: 15px;
            padding: 15px;
            border-radius: 12px;
            background: #f8fafc;
        }

        .label{
            font-size: 14px;
            color: #64748b;
        }

        .value{
            font-size: 16px;
            font-weight: 600;
            color: #0f172a;
        }

        .status-badge{
            display: inline-block;
            padding: 10px 18px;
            border-radius: 30px;
            background: #facc15;
            color: #000;
            font-weight: 600;
            margin-top: 15px;
        }

        .btn-home{
            margin-top: 30px;
            width: 100%;
            height: 50px;
            border: none;
            border-radius: 12px;
            background: #2563eb;
            color: white;
            font-weight: 600;
        }

        .btn-home:hover{
            background: #1d4ed8;
        }

    </style>

</head>
<body>

<div class="card status-card">

    <div class="header">
        <h2>Status Antrian</h2>
        <p>Silakan tunggu hingga nomor Anda dipanggil</p>
    </div>

    <div class="content">

        <p>Nomor Antrian Anda</p>

        <div class="nomor">
            <?= $nomor ?>
        </div>

        <div class="status-badge">
            <?= ucfirst($status) ?>
        </div>

        <div class="info">

            <div class="info-item">
                <div class="label">Nama</div>
                <div class="value"><?= $nama ?></div>
            </div>

            <div class="info-item">
                <div class="label">Nomor HP</div>
                <div class="value"><?= $telepon ?></div>
            </div>

            <div class="info-item">
                <div class="label">Layanan</div>
                <div class="value"><?= $layanan ?></div>
            </div>

        </div>

        <a href="<?= base_url('/') ?>">
            <button class="btn-home">
                Kembali ke Beranda
            </button>
        </a>

    </div>

</div>

</body>
</html>