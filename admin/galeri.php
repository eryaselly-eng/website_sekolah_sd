<?php
session_start();
if (!isset($_SESSION['admin'])) { header("location:../login.php"); exit; }
include '../config/koneksi.php';

if (isset($_POST['simpan'])) {
    $judul = $_POST['judul'];
    $foto_nama = $_FILES['foto']['name'];
    $foto_tmp  = $_FILES['foto']['tmp_name'];
    if ($foto_nama != "") {
        move_uploaded_file($foto_tmp, "../uploads/" . $foto_nama);
        mysqli_query($koneksi, "INSERT INTO galeri (judul, foto) VALUES ('$judul', '$foto_nama')");
    }
    header("location:galeri.php");
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM galeri WHERE id='$id'");
    header("location:galeri.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Galeri - Admin SD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background: #f4f7f6; }
        .sidebar { min-height: 100vh; background: #212529; color: #fff; padding-top: 20px; }
        .sidebar a { color: #adb5bd; text-decoration: none; padding: 12px 20px; display: block; }
        .sidebar a:hover, .sidebar a.active { background: #0d6efd; color: #fff; }
        .content { padding: 30px; }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <nav class="col-md-3 col-lg-2 sidebar">
                <h4 class="text-center mb-4">Admin SD</h4>
                <a href="index.php"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
                <a href="tambah_berita.php"><i class="bi bi-newspaper me-2"></i> Berita</a>
                <a href="tambah_guru.php"><i class="bi bi-people me-2"></i> Guru</a>
                <a href="galeri.php" class="active"><i class="bi bi-images me-2"></i> Galeri</a>
                <a href="kegiatan.php"><i class="bi bi-calendar-event me-2"></i> Kegiatan</a>
                <a href="pengaturan.php"><i class="bi bi-gear me-2"></i> Pengaturan</a>
                <hr>
                <a href="../logout.php" class="text-danger"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
            </nav>
            <main class="col-md-9 col-lg-10 content">
                <h3>Kelola Galeri Foto</h3>
                <hr>
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-5 mb-2">
                                    <input type="text" name="judul" class="form-control" placeholder="Judul Foto" required>
                                </div>
                                <div class="col-md-5 mb-2">
                                    <input type="file" name="foto" class="form-control" required>
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" name="simpan" class="btn btn-primary w-100">Upload</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="row">
                    <?php
                    $gal = mysqli_query($koneksi, "SELECT * FROM galeri ORDER BY id DESC");
                    while($g = mysqli_fetch_array($gal)){
                    ?>
                    <div class="col-md-3 mb-4">
                        <div class="card h-100 shadow-sm">
                            <img src="../uploads/<?php echo $g['foto']; ?>" class="card-img-top" style="height: 150px; object-fit: cover;">
                            <div class="card-body p-2 text-center">
                                <p class="small mb-2"><?php echo $g['judul']; ?></p>
                                <a href="galeri.php?hapus=<?php echo $g['id']; ?>" class="btn btn-danger btn-sm w-100" onclick="return confirm('Hapus foto ini?')">Hapus</a>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
