<?php


$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Ganti dengan validasi ke database
    if ($username === 'admin' && $password === 'admin123') {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username']  = $username;
        header('Location: dashboard_admin.php');
        exit;
    } else {
        $error = 'Username atau password salah.';
    }
}

// Redirect jika sudah login
if (!empty($_SESSION['admin_logged_in'])) {
    header('Location: dashboard_admin.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login Admin — Antrian Publik</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.x/tabler-icons.min.css" />
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: system-ui, sans-serif;
      min-height: 100vh;
      display: flex; align-items: center; justify-content: center;
      background: #0f3460;
      padding: 1rem;
      position: relative;
      overflow: hidden;
    }

    /* Background decorative blobs */
    body::before, body::after {
      content: ''; position: absolute; border-radius: 50%;
      pointer-events: none;
    }
    body::before {
      width: 420px; height: 420px;
      background: rgba(56, 139, 211, 0.12);
      top: -80px; left: -80px;
    }
    body::after {
      width: 520px; height: 520px;
      background: rgba(56, 139, 211, 0.1);
      bottom: -120px; right: -100px;
    }

    /* Subtle grid pattern overlay */
    .bg-pattern {
      position: absolute; inset: 0; pointer-events: none;
      background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M 10 0 L 0 0 0 10' fill='none' stroke='white' stroke-opacity='0.04' stroke-width='1'/%3E%3C/svg%3E");
    }

    /* Card */
    .card {
      position: relative; z-index: 10;
      background: #fff; border-radius: 16px;
      width: 100%; max-width: 420px;
      overflow: hidden;
      box-shadow: 0 24px 64px rgba(0,0,0,.35);
    }
    .card-top-bar {
      height: 5px;
      background: linear-gradient(90deg, #185FA5, #378ADD, #185FA5);
    }
    .card-body { padding: 2.25rem 2rem 2rem; display: flex; flex-direction: column; gap: 1.75rem; }

    /* Header */
    .card-header { text-align: center; display: flex; flex-direction: column; align-items: center; gap: 1rem; }
    .shield-icon {
      width: 76px; height: 76px; border-radius: 50%;
      background: linear-gradient(135deg, #0C447C, #185FA5);
      display: flex; align-items: center; justify-content: center;
      font-size: 36px; color: #fff;
      box-shadow: 0 4px 16px rgba(24,95,165,.4);
      outline: 4px solid #E6F1FB;
    }
    .card-header h1 { font-size: 18px; font-weight: 600; color: #0C447C; line-height: 1.3; }
    .card-header h2 { font-size: 15px; font-weight: 500; color: #185FA5; margin-top: 2px; }
    .portal-badge {
      display: inline-flex; align-items: center; gap: 6px;
      padding: 4px 12px; border-radius: 999px;
      background: #E6F1FB; border: 1px solid #B5D4F4;
      margin-top: 4px;
    }
    .portal-dot { width: 7px; height: 7px; border-radius: 50%; background: #185FA5; animation: pulse 1.6s ease-in-out infinite; }
    @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:.3} }
    .portal-badge span { font-size: 11px; color: #0C447C; font-weight: 500; }

    /* Form */
    .form-group { display: flex; flex-direction: column; gap: 6px; }
    .form-label { font-size: 13px; font-weight: 500; color: #374151; }
    .input-wrap { position: relative; }
    .input-wrap i {
      position: absolute; top: 50%; left: 12px;
      transform: translateY(-50%);
      font-size: 18px; color: #9ca3af; pointer-events: none;
    }
    .form-input {
      width: 100%; padding: 10px 12px 10px 40px;
      border-radius: 8px; border: 1.5px solid #e8eaf0;
      font-size: 14px; font-family: inherit; color: #1a1a2e;
      background: #fff; transition: border-color .15s, box-shadow .15s;
      outline: none;
    }
    .form-input:focus { border-color: #185FA5; box-shadow: 0 0 0 3px #E6F1FB; }

    /* Error */
    .alert-error {
      background: #FCEBEB; border: 1px solid #F7C1C1;
      border-radius: 8px; padding: 0.65rem 1rem;
      font-size: 13px; color: #a32d2d;
      display: flex; align-items: center; gap: 8px;
    }
    .alert-error i { font-size: 16px; flex-shrink: 0; }

    /* Submit button */
    .btn-submit {
      width: 100%; padding: 11px;
      border-radius: 9px; border: none; cursor: pointer;
      background: linear-gradient(135deg, #0C447C, #185FA5);
      color: #fff; font-size: 15px; font-weight: 500;
      font-family: inherit;
      transition: opacity .15s, transform .1s;
      box-shadow: 0 4px 12px rgba(24,95,165,.35);
    }
    .btn-submit:hover  { opacity: .9; }
    .btn-submit:active { transform: scale(.98); }

    /* Footer */
    .card-footer {
      border-top: 1px solid #f0f1f5; padding-top: 1rem;
      text-align: center; font-size: 11px; color: #9ca3af;
    }
  </style>
</head>
<body>
<div class="bg-pattern"></div>

<div class="card">
  <div class="card-top-bar"></div>
  <div class="card-body">

    <!-- Header -->
    <div class="card-header">
      <div class="shield-icon"><i class="ti ti-shield-check"></i></div>
      <div>
        <h1>Sistem Informasi Manajemen</h1>
        <h2>Antrian Pelayanan Publik</h2>
        <div class="portal-badge">
          <div class="portal-dot"></div>
          <span>Portal Administrator</span>
        </div>
      </div>
    </div>

    <!-- Error -->
    <?php if ($error): ?>
    <div class="alert-error">
      <i class="ti ti-alert-circle"></i>
      <?= htmlspecialchars($error) ?>
    </div>
    <?php endif; ?>

    <!-- Form -->
    <form method="POST" style="display:flex;flex-direction:column;gap:1rem;">
      <div class="form-group">
        <label class="form-label" for="username">Username</label>
        <div class="input-wrap">
          <i class="ti ti-user"></i>
          <input
            class="form-input" id="username" name="username" type="text"
            placeholder="Masukkan username" required autocomplete="username"
            value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
          />
        </div>
      </div>

      <div class="form-group">
        <label class="form-label" for="password">Password</label>
        <div class="input-wrap">
          <i class="ti ti-lock"></i>
          <input
            class="form-input" id="password" name="password" type="password"
            placeholder="Masukkan password" required autocomplete="current-password"
          />
        </div>
      </div>

      <button type="submit" class="btn-submit">Masuk</button>
    </form>

    <!-- Footer -->
    <div class="card-footer">
      &copy; <?= date('Y') ?> Sistem Antrian Pelayanan Publik
    </div>

  </div>
</div>

</body>
</html>