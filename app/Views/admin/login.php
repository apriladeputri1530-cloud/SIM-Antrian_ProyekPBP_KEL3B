<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>

        *{
            font-family: 'Poppins', sans-serif;
        }

        body{
            height:100vh;
            background: linear-gradient(135deg,#0f172a,#1e3a8a);
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .login-card{
            width:100%;
            max-width:420px;
            background:white;
            padding:40px;
            border-radius:25px;
            box-shadow:0 20px 40px rgba(0,0,0,.2);
        }

        .title{
            font-size:30px;
            font-weight:700;
            color:#0f172a;
        }

        .btn-login{
            height:50px;
            border:none;
            border-radius:12px;
            background:#2563eb;
            color:white;
            font-weight:600;
        }

    </style>

</head>
<body>

<div class="login-card">

    <h2 class="title text-center mb-4">
        Portal Administrator
    </h2>

    <form action="<?= base_url('admin/login') ?>" method="post">

        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>

        <div class="mb-4">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" class="btn-login w-100">
            Login
        </button>

    </form>

</div>

</body>
</html>