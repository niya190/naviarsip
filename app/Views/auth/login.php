<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Arsip Navigasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .card-login { width: 100%; max-width: 400px; padding: 20px; border-radius: 10px; }
    </style>
</head>
<body>

<div class="card card-login shadow bg-white">
    <div class="text-center mb-4">
        <h4 class="fw-bold text-primary">ARSIP NAVIGASI</h4>
        <p class="text-muted">Silakan login untuk masuk</p>
    </div>

    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger text-center">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <form action="/login/proses" method="post">
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" required autofocus placeholder="Masukkan username">
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required placeholder="Masukkan password">
        </div>
        <button type="submit" class="btn btn-primary w-100 py-2">MASUK</button>
    </form>
    
    <div class="text-center mt-3 text-muted">
        <small>Distrik Navigasi Kelas I Tanjung Pinang</small>
    </div>
</div>

</body>
</html>