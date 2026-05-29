<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ambil Antrian</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background: linear-gradient(to right, #0b1f5f, #1e3c8f);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Poppins, sans-serif;
        }

        .card-antrian{
            width: 100%;
            max-width: 700px;
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        h2{
            font-weight: bold;
            margin-bottom: 30px;
            text-align: center;
            color: #0b1f5f;
        }

        .btn-primary{
            background: #1e3c8f;
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-weight: bold;
        }

        .btn-primary:hover{
            background: #12295f;
        }
    </style>
</head>
<body>

<div class="card-antrian">

    <h2>Form Ambil Antrian</h2>

    <form action="<?= base_url('ambil-antrian/simpan') ?>" method="post">

        <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Nomor HP</label>
            <input type="text" name="no_hp" class="form-control" placeholder="Contoh: 08123456789" required>
        </div>

        <div class="mb-4">
            <label class="form-label">Pilih Layanan</label>

            <select name="layanan" class="form-select" required>

                <option value="">-- Pilih Layanan --</option>

                <?php foreach($layanan as $l): ?>

                    <option value="<?= $l['id_layanan']; ?>">
                        <?= $l['nama_layanan']; ?>
                    </option>

                <?php endforeach; ?>

            </select>
        </div>

        <button type="submit" class="btn btn-primary w-100">
            Ambil Nomor Antrian
        </button>

    </form>

</div>

</body>
</html>