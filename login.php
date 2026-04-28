<?php
session_start();
include 'koneksi.php';

$error = false;

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Cek user di database
    $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($koneksi, $query);
    
    if (mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
        
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $data['role'];
        $_SESSION['status'] = "login";

        header("Location: index.php");
        exit();
    } else {
        $error = true;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="d-flex align-items-center justify-content-center" style="height: 100vh;">

    <div class="card shadow p-4" style="width: 400px;">
        <h3 class="text-center mb-4 fw-bold">Login User</h3>
        
        <form method="POST">
            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" name="login" class="btn btn-primary w-100">Masuk</button>
        </form>
        
        <div class="mt-4 text-center">
            <p class="mb-1">Belum punya akun?</p>
            <a href="daftar.php" class="btn btn-outline-success btn-sm w-100">Buat Akun Baru</a>
        </div>
        
        <div class="mt-3 text-center">
            <small class="text-muted">Akun Demo:<br>Admin: <b>admin/admin123</b><br>Pengunjung: <b>budi/budi123</b></small>
        </div>
    </div>

    <script>
        <?php if ($error == true) : ?>
            Swal.fire({
                icon: 'error',
                title: 'Login Gagal!',
                text: 'Username atau Password salah.',
                confirmButtonColor: '#0d6efd',
                confirmButtonText: 'Coba Lagi'
            });
        <?php endif; ?>
    </script>

</body>
</html>