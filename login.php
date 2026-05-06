<?php
session_start();
include 'config/koneksi.php';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    $query = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='$username' AND password='$password'");
    $cek   = mysqli_num_rows($query);
    $data  = mysqli_fetch_array($query);

    if ($cek > 0) {
        if ($data['status'] == 1) {
            $_SESSION['admin'] = $username;
            header("location:admin/index.php");
        } else {
            $error = "Akun Anda sedang menunggu persetujuan admin utama.";
        }
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Website SD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background: #f8f9fa; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .login-card { width: 100%; max-width: 400px; padding: 2rem; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); background: #fff; }
    </style>
</head>
<body>
    <div class="login-card">
        <h3 class="text-center mb-4">Login Admin</h3>
        <?php if(isset($error)): ?>
            <div class="alert alert-danger text-center small py-2"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if(isset($_GET['pesan']) && $_GET['pesan'] == 'registrasi_berhasil'): ?>
            <div class="alert alert-success text-center small py-2">Akun berhasil dibuat! Silakan login.</div>
        <?php endif; ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" name="login" class="btn btn-primary w-100 mb-4 py-2 fw-bold shadow-sm">Masuk</button>
            
            <div class="text-center">
                <p class="mb-3 small text-secondary">Belum punya akun? <a href="register.php" class="fw-bold text-decoration-none">Daftar Admin</a></p>
                <hr>
                <a href="index.php" class="btn btn-light btn-sm text-secondary rounded-pill px-4 shadow-sm">
                    <i class="bi bi-house-door me-1"></i> Kembali ke Beranda
                </a>
            </div>
        </form>
    </div>
</body>
</html>
