<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: login.php");
    exit();
}

$role = $_SESSION['role'];
$notif_type = "";

if (isset($_SESSION['notif'])) {
    $notif_type = $_SESSION['notif'];
    unset($_SESSION['notif']);
}

$query = "SELECT * FROM buku ORDER BY id DESC";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Buku Makmur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

    <nav class="navbar navbar-expand-lg sticky-top bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="#">
                <i class="bi bi-book-half me-2"></i>Toko Buku RezPON
            </a>
            <div class="d-flex align-items-center gap-3">
                <div class="text-end d-none d-md-block">
                    <small class="d-block text-muted" style="font-size: 0.75rem;">Login sebagai</small>
                    <span class="fw-semibold text-dark"><?= ucfirst($_SESSION['username']); ?> (<?= ucfirst($role); ?>)</span>
                </div>
                <a href="logout.php" class="btn btn-outline-danger btn-sm px-3 rounded-pill">Logout</a>
            </div>
        </div>
    </nav>

    <section class="hero-section text-center">
        <div class="container">
            <h1 class="display-4 fw-bold mb-3">Selamat Datang di Toko Buku RezPON</h1>
            <p class="lead mb-4 text-light opacity-75" style="max-width: 700px; margin: 0 auto;">
                Temukan ribuan koleksi buku terbaik untuk menambah wawasanmu.
                Kami menyediakan buku original dengan harga terjangkau dan proses pembelian yang mudah.
            </p>
            <div class="d-flex justify-content-center gap-3">
                <a href="#katalog" class="btn btn-light btn-lg rounded-pill px-5 fw-bold text-primary shadow">
                    <i class="bi bi-cart-fill me-2"></i> Mulai Belanja
                </a>
                <?php if ($role == 'admin') : ?>
                    <button type="button" class="btn btn-outline-light btn-lg rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#modalTambah">
                        <i class="bi bi-plus-lg"></i> Tambah Buku
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="container mb-5">
        <div class="row text-center g-4">
            <div class="col-md-4">
                <div class="p-4 bg-white rounded-4 shadow-sm h-100">
                    <i class="bi bi-check-circle-fill feature-icon"></i>
                    <h5 class="fw-bold">Buku Original</h5>
                    <p class="text-muted small mb-0">Kami hanya menjual buku asli langsung dari penerbit terpercaya.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 bg-white rounded-4 shadow-sm h-100">
                    <i class="bi bi-tags-fill feature-icon"></i>
                    <h5 class="fw-bold">Harga Terbaik</h5>
                    <p class="text-muted small mb-0">Dapatkan penawaran harga spesial dan diskon menarik setiap hari.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 bg-white rounded-4 shadow-sm h-100">
                    <i class="bi bi-lightning-charge-fill feature-icon"></i>
                    <h5 class="fw-bold">Proses Cepat</h5>
                    <p class="text-muted small mb-0">Pesan sekarang, stok langsung terupdate otomatis real-time.</p>
                </div>
            </div>
        </div>
    </section>

    <div class="container mb-5" id="katalog">
        <div class="card shadow border-0">
            <div class="card-header bg-white py-4 d-flex justify-content-between align-items-center border-bottom">
                <div>
                    <h4 class="mb-1 fw-bold text-primary">Katalog Buku Tersedia</h4>
                    <p class="text-muted mb-0 small">Silakan pilih buku...</p>
                </div>
                
                <?php if ($role == 'admin') : ?>
                    <button type="button" class="btn btn-primary btn-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalTambah">
                        <i class="bi bi-plus-lg me-1"></i> Data Baru
                    </button>
                <?php endif; ?>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0">
                        <thead class="table-light">
                            <tr class="align-middle text-nowrap"> 
                                <th class="ps-4 py-3">No</th>
                                <th>Informasi Buku</th>
                                <th class="text-center">Harga</th>
                                <th class="text-center">Stok</th> 
                                <th class="text-end pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            while ($row = mysqli_fetch_assoc($result)) : ?>
                                <tr>
                                    <td class="ps-4"><?= $no++; ?></td>
                                    <td>
                                        <div class="fw-bold text-dark"><?= $row['judul']; ?></div>
                                        <div class="text-muted small">Penulis: <?= $row['pengarang']; ?></div>
                                    </td>
                                    <td class="fw-semibold text-primary">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                                    <td>
                                        <span class="badge-stok <?= $row['stok'] > 5 ? 'stok-aman' : 'stok-bahaya'; ?>">
                                            <?= $row['stok']; ?> pcs
                                        </span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <?php if ($role == 'admin') : ?>
                                            <button type="button" class="btn btn-sm btn-light text-warning" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row['id']; ?>">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-light text-danger" data-bs-toggle="modal" data-bs-target="#modalHapus<?= $row['id']; ?>">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        <?php elseif ($role == 'pengunjung') : ?>
                                            <?php if ($row['stok'] > 0) : ?>
                                                <button type="button" class="btn btn-sm btn-primary rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalBeli<?= $row['id']; ?>">
                                                    Beli
                                                </button>
                                            <?php else : ?>
                                                <button class="btn btn-sm btn-secondary rounded-pill px-3" disabled>Habis</button>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </td>
                                </tr>

                                <div class="modal fade" id="modalEdit<?= $row['id']; ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title fw-bold">Edit Buku</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form method="POST" action="proses_buku.php">
                                                <div class="modal-body">
                                                    <input type="hidden" name="id_buku" value="<?= $row['id']; ?>">
                                                    <div class="mb-3">
                                                        <label class="small text-muted">Judul Buku</label>
                                                        <input type="text" name="judul" class="form-control" value="<?= $row['judul']; ?>" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="small text-muted">Pengarang</label>
                                                        <input type="text" name="pengarang" class="form-control" value="<?= $row['pengarang']; ?>" required>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-6 mb-3">
                                                            <label class="small text-muted">Harga</label>
                                                            <input type="number" name="harga" class="form-control" value="<?= $row['harga']; ?>" required>
                                                        </div>
                                                        <div class="col-6 mb-3">
                                                            <label class="small text-muted">Stok</label>
                                                            <input type="number" name="stok" class="form-control" value="<?= $row['stok']; ?>" required>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer border-0">
                                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" name="update_buku" class="btn btn-warning text-white">Update Data</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal fade" id="modalHapus<?= $row['id']; ?>" tabindex="-1">
                                    <div class="modal-dialog modal-sm">
                                        <div class="modal-content">
                                            <div class="modal-body text-center p-4">
                                                <i class="bi bi-exclamation-circle text-danger display-3 mb-3"></i>
                                                <h5 class="fw-bold">Hapus Data?</h5>
                                                <p class="text-muted small">Data tidak dapat dikembalikan.</p>
                                                <form method="POST" action="proses_buku.php">
                                                    <input type="hidden" name="id_buku" value="<?= $row['id']; ?>">
                                                    <div class="d-grid gap-2">
                                                        <button type="submit" name="hapus_buku" class="btn btn-danger">Hapus</button>
                                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal fade" id="modalBeli<?= $row['id']; ?>" tabindex="-1">
                                    <div class="modal-dialog modal-sm">
                                        <div class="modal-content text-center">
                                            <div class="modal-body p-4">
                                                <i class="bi bi-cart-check text-success display-3 mb-3"></i>
                                                <h5 class="fw-bold">Konfirmasi</h5>
                                                <p class="text-muted small">Beli buku <b><?= $row['judul']; ?></b>?</p>
                                                <form method="POST" action="proses_buku.php">
                                                    <input type="hidden" name="id_buku" value="<?= $row['id']; ?>">
                                                    <button type="submit" name="beli_buku" class="btn btn-success w-100 mb-2">Ya, Beli</button>
                                                    <button type="button" class="btn btn-link text-muted btn-sm text-decoration-none" data-bs-dismiss="modal">Batal</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalTambah" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Buku</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="proses_buku.php">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="small text-muted">Judul Buku</label>
                            <input type="text" name="judul" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="small text-muted">Pengarang</label>
                            <input type="text" name="pengarang" class="form-control" required>
                        </div>
                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="small text-muted">Harga</label>
                                <input type="number" name="harga" class="form-control" required>
                            </div>
                            <div class="col-6 mb-3">
                                <label class="small text-muted">Stok</label>
                                <input type="number" name="stok" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" name="simpan_buku" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <footer class="text-center py-4 text-muted mt-5 border-top">
        <small>&copy; 2026 Toko Buku RezPON - Solusi Bacaan Berkualitas</small>
    </footer>

    <script>
        <?php if ($notif_type == "tambah_sukses") : ?>
            Swal.fire({ icon: 'success', title: 'Berhasil', text: 'Data buku berhasil ditambahkan!', timer: 2000, showConfirmButton: false });
        <?php elseif ($notif_type == "edit_sukses") : ?>
            Swal.fire({ icon: 'success', title: 'Terupdate', text: 'Data buku berhasil diperbarui!', timer: 2000, showConfirmButton: false });
        <?php elseif ($notif_type == "hapus_sukses") : ?>
            Swal.fire({ icon: 'success', title: 'Terhapus', text: 'Data buku berhasil dihapus!', timer: 2000, showConfirmButton: false });
        <?php elseif ($notif_type == "beli_sukses") : ?>
            Swal.fire({ 
                icon: 'success', 
                title: 'Terima Kasih!', 
                text: 'Pembelian berhasil. Selamat membaca!',
                confirmButtonColor: '#435ebe'
            });
        <?php elseif ($notif_type == "stok_habis") : ?>
            Swal.fire({ icon: 'error', title: 'Oops...', text: 'Stok buku ini sudah habis!' });
        <?php endif; ?>
    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>