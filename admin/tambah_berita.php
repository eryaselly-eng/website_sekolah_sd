<?php
session_start();
if (!isset($_SESSION['admin'])) { header("location:../login.php"); exit; }
include '../config/koneksi.php';

if (isset($_POST['simpan'])) {
    $judul   = $_POST['judul'];
    $isi     = $_POST['isi'];
    $tanggal = date('Y-m-d');
    
    // Proses Upload Foto
    $foto_nama = $_FILES['foto']['name'];
    $foto_tmp  = $_FILES['foto']['tmp_name'];
    $upload_dir = "../uploads/";

    if ($foto_nama != "") {
        move_uploaded_file($foto_tmp, $upload_dir . $foto_nama);
        $query = "INSERT INTO berita (judul, isi, tanggal, foto) VALUES ('$judul', '$isi', '$tanggal', '$foto_nama')";
    } else {
        $query = "INSERT INTO berita (judul, isi, tanggal) VALUES ('$judul', '$isi', '$tanggal')";
    }

    if (mysqli_query($koneksi, $query)) {
        header("location:index.php?pesan=berhasil");
    } else {
        $error = "Gagal menambah data!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Berita - Admin SD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f6; }
        .sidebar { min-height: 100vh; background: #212529; color: #fff; padding-top: 20px; }
        .sidebar a { color: #adb5bd; text-decoration: none; padding: 10px 20px; display: block; }
        .content { padding: 30px; }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <nav class="col-md-2 sidebar">
                <h4 class="text-center mb-4">Admin SD</h4>
                <a href="index.php">Dashboard</a>
                <a href="tambah_berita.php" class="active">Tambah Berita</a>
                <a href="tambah_guru.php">Tambah Guru</a>
                <a href="galeri.php">Galeri</a>
                <a href="kegiatan.php">Kegiatan</a>
                <a href="pengaturan.php">Pengaturan Tema</a>
                <hr>
                <a href="../logout.php" class="text-danger">Logout</a>
            </nav>
            <main class="col-md-10 content">
                <h3>Tambah Berita Terbaru</h3>
                <hr>
                <div class="card shadow-sm">
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">Judul Berita</label>
                                <input type="text" name="judul" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Isi Berita</label>
                                <textarea name="isi" class="form-control" rows="5" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Foto Berita</label>
                                <input type="file" name="foto" class="form-control">
                            </div>
                            <button type="submit" name="simpan" class="btn btn-primary">Simpan Berita</button>
                            <a href="index.php" class="btn btn-secondary">Batal</a>
                        </form>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
