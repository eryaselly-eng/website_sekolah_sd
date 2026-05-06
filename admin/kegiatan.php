<?php
session_start();
if (!isset($_SESSION['admin'])) { header("location:../login.php"); exit; }
include '../config/koneksi.php';

if (isset($_POST['simpan'])) {
    $nama      = $_POST['nama_kegiatan'];
    $keterangan = $_POST['keterangan'];
    $tanggal    = $_POST['tanggal'];
    $foto_nama  = $_FILES['foto']['name'];
    
    if ($foto_nama != "") {
        move_uploaded_file($_FILES['foto']['tmp_name'], "../uploads/" . $foto_nama);
        mysqli_query($koneksi, "INSERT INTO kegiatan (nama_kegiatan, keterangan, foto, tanggal) VALUES ('$nama', '$keterangan', '$foto_nama', '$tanggal')");
    }
    header("location:kegiatan.php");
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM kegiatan WHERE id='$id'");
    header("location:kegiatan.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kegiatan Sekolah - Admin SD</title>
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
                <a href="galeri.php"><i class="bi bi-images me-2"></i> Galeri</a>
                <a href="kegiatan.php" class="active"><i class="bi bi-calendar-event me-2"></i> Kegiatan</a>
                <a href="pengaturan.php"><i class="bi bi-gear me-2"></i> Pengaturan</a>
                <hr>
                <a href="../logout.php" class="text-danger"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
            </nav>
            <main class="col-md-9 col-lg-10 content">
                <h3>Tambah Kegiatan Sekolah</h3>
                <hr>
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">Nama Kegiatan</label>
                                <input type="text" name="nama_kegiatan" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tanggal Pelaksanaan</label>
                                <input type="date" name="tanggal" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Keterangan Singkat</label>
                                <textarea name="keterangan" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Foto Kegiatan</label>
                                <input type="file" name="foto" class="form-control" required>
                            </div>
                            <button type="submit" name="simpan" class="btn btn-primary">Simpan Kegiatan</button>
                        </form>
                    </div>
                </div>

                <div class="card shadow-sm">
                    <div class="card-body p-0">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Foto</th>
                                    <th>Kegiatan</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                $keg = mysqli_query($koneksi, "SELECT * FROM kegiatan ORDER BY id DESC");
                                while($k = mysqli_fetch_array($keg)){
                                ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><img src="../uploads/<?php echo $k['foto']; ?>" width="60" class="rounded"></td>
                                    <td><?php echo $k['nama_kegiatan']; ?></td>
                                    <td><?php echo $k['tanggal']; ?></td>
                                    <td>
                                        <a href="kegiatan.php?hapus=<?php echo $k['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus kegiatan ini?')">Hapus</a>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
