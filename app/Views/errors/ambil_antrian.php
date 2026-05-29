<!DOCTYPE html>
<html>
<head>

    <title>Ambil Antrian</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#f4f6f9;
        }

        .header-custom{
            background:linear-gradient(to right,#0d47a1,#1565c0);
        }

        .btn-custom{
            background:linear-gradient(to right,#0d47a1,#1565c0);
            color:white;
        }

    </style>

</head>

<body>

<!-- HEADER -->
<div class="header-custom text-white p-4 shadow">

    <div class="container">

        <h2>
            Sistem Informasi Manajemen Antrian
        </h2>

        <p>
            Pelayanan Publik
        </p>

    </div>

</div>

<!-- CONTENT -->
<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-7">

            <!-- CARD -->
            <div class="card shadow border-0 rounded-4">

                <div class="card-body p-5">

                    <h3 class="mb-4 text-primary">
                        Form Pengambilan Antrian
                    </h3>

                    <form>

                        <div class="mb-3">

                            <label>
                                Nama Lengkap
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                placeholder="Masukkan nama"
                            >

                        </div>

                        <div class="mb-3">

                            <label>
                                Nomor Telepon
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                placeholder="08xxxxxxxx"
                            >

                        </div>

                        <div class="mb-4">

                            <label>
                                Jenis Layanan
                            </label>

                            <select class="form-select">

                                <option>
                                    Pilih Layanan
                                </option>

                                <option>
                                    Pembuatan KTP
                                </option>

                                <option>
                                    Akta Kelahiran
                                </option>

                            </select>

                        </div>

                        <button class="btn btn-custom w-100">
                            Ambil Nomor Antrian
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>