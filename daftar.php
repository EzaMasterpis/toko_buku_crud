<?php
include 'koneksi.php';

$notifikasi = "";

if (isset($_POST['daftar'])) {
    $username = htmlspecialchars($_POST['username']);
    $password = htmlspecialchars($_POST['password']);
    $role = 'pengunjung'; 

    // Cek Username
    $cek_user = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username'");
    
    if (mysqli_num_rows($cek_user) > 0) {
        $notifikasi = "gagal_username";
    } else {
        $query = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')";
        if (mysqli_query($koneksi, $query)) {
            $notifikasi = "sukses";
        } else {
            $notifikasi = "gagal_db";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Akun</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="d-flex align-items-center justify-content-center" style="height: 100vh;">

    <div class="card shadow p-4" style="width: 400px;">
        <div class="text-center mb-4">
            <h3 class="text-primary fw-bold">Daftar Member</h3>
            <p class="text-muted small">Buat akun untuk mulai membeli buku</p>
        </div>
        
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Buat username unik" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>
            <button type="submit" name="daftar" class="btn btn-success w-100">Daftar Sekarang</button>
        </form>

        <div class="mt-3 text-center">
            <small>Sudah punya akun? <a href="login.php" class="text-decoration-none fw-bold">Login disini</a></small>
        </div>
    </div>

    <script>
        <?php if ($notifikasi == "sukses") : ?>
            Swal.fire({
                title: 'Pendaftaran Berhasil!',
                text: 'Akun Anda telah dibuat. Silakan login.',
                icon: 'success',
                confirmButtonColor: '#435ebe',
                confirmButtonText: 'Lanjut ke Login'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location = 'login.php';
                }
            });
        
        <?php elseif ($notifikasi == "gagal_username") : ?>
            Swal.fire({
                title: 'Gagal!',
                text: 'Username sudah terpakai, silakan coba yang lain.',
                icon: 'error',
                confirmButtonColor: '#dc3545'
            });

        <?php elseif ($notifikasi == "gagal_db") : ?>
            Swal.fire({
                title: 'Error!',
                text: 'Terjadi kesalahan sistem.',
                icon: 'error'
            });
        <?php endif; ?>
    </script>

</body>
</html>