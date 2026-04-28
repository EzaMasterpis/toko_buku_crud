<?php
session_start();
include 'koneksi.php';


// TAMBAH
if (isset($_POST['simpan_buku'])) {
    $judul = htmlspecialchars($_POST['judul']);
    $pengarang = htmlspecialchars($_POST['pengarang']);
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    
    mysqli_query($koneksi, "INSERT INTO buku (judul, pengarang, harga, stok) VALUES ('$judul', '$pengarang', '$harga', '$stok')");
    
    $_SESSION['notif'] = "tambah_sukses";
    header("Location: index.php");
    exit();
}

// EDIT
if (isset($_POST['update_buku'])) {
    $id = $_POST['id_buku'];
    $judul = htmlspecialchars($_POST['judul']);
    $pengarang = htmlspecialchars($_POST['pengarang']);
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    
    mysqli_query($koneksi, "UPDATE buku SET judul='$judul', pengarang='$pengarang', harga='$harga', stok='$stok' WHERE id='$id'");
    
    $_SESSION['notif'] = "edit_sukses";
    header("Location: index.php");
    exit();
}

// HAPUS
if (isset($_POST['hapus_buku'])) {
    $id = $_POST['id_buku'];
    mysqli_query($koneksi, "DELETE FROM buku WHERE id='$id'");
    
    $_SESSION['notif'] = "hapus_sukses";
    header("Location: index.php");
    exit();
}

// BELI
if (isset($_POST['beli_buku'])) {
    $id = $_POST['id_buku'];
    $cek = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT stok FROM buku WHERE id='$id'"));
    
    if ($cek['stok'] > 0) {
        mysqli_query($koneksi, "UPDATE buku SET stok = stok - 1 WHERE id='$id'");
        $_SESSION['notif'] = "beli_sukses";
    } else {
        $_SESSION['notif'] = "stok_habis";
    }
    
    header("Location: index.php");
    exit();
}
?>