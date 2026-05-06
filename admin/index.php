<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("location:../login.php");
    exit;
}
include '../config/koneksi.php';

// Hitung jumlah pendaftar yang belum disetujui
$cek_pending = mysqli_query($koneksi, "SELECT * FROM admin WHERE status=0");
$jumlah_pending = mysqli_num_rows($cek_pending);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Website SD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        .sidebar { min-height: 100vh; background: #212529; color: #fff; padding-top: 20px; }
        .sidebar a { color: #adb5bd; text-decoration: none; padding: 12px 20px; display: block; position: relative; }
        .sidebar a:hover, .sidebar a.active { background: #343a40; color: #fff; border-left: 4px solid #0d6efd; }
        .content { padding: 30px; }
        .badge-notif { position: absolute; right: 15px; top: 13px; font-size: 0.7rem; }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 sidebar">
                <h4 class="text-center mb-4">Admin SD</h4>
                <a href="index.php" class="active"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
                <a href="persetujuan.php">
                    <i class="bi bi-person-check me-2"></i> Persetujuan 
                    <?php if($jumlah_pending > 0): ?>
                        <span class="badge rounded-pill bg-danger badge-notif"><?php echo $jumlah_pending; ?></span>
                    <?php endif; ?>
                </a>
                <a href="tambah_berita.php"><i class="bi bi-newspaper me-2"></i> Tambah Berita</a>
                <a href="tambah_guru.php"><i class="bi bi-people me-2"></i> Tambah Guru</a>
                <a href="galeri.php"><i class="bi bi-images me-2"></i> Galeri</a>
                <a href="kegiatan.php"><i class="bi bi-calendar-event me-2"></i> Kegiatan</a>
                <a href="pengaturan.php"><i class="bi bi-gear me-2"></i> Pengaturan Tema</a>
                <hr>
                <a href="../logout.php" class="text-danger"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 col-lg-10 content">
                <?php if($jumlah_pending > 0): ?>
                    <div class="alert alert-warning alert-dismissible fade show shadow-sm border-0" role="alert">
                        <strong><i class="bi bi-exclamation-triangle-fill me-2"></i> Notifikasi!</strong> 
                        Ada <?php echo $jumlah_pending; ?> pendaftar admin baru yang menunggu persetujuan Anda.
                        <a href="persetujuan.php" class="alert-link ms-2 text-decoration-none">Klik di sini untuk proses.</a>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Dashboard Admin</h1>
                    <span>Halo, <strong><?php echo $_SESSION['admin']; ?></strong>!</span>
                </div>

                <!-- Section Berita -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white d-flex justify-content-between">
                        <span>Daftar Berita Terbaru</span>
                        <a href="tambah_berita.php" class="btn btn-light btn-sm">+ Tambah Berita</a>
                    </div>
                    <div class="card-body">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Foto</th>
                                    <th>Judul</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                $brt = mysqli_query($koneksi, "SELECT * FROM berita ORDER BY id DESC LIMIT 5");
                                while($d = mysqli_fetch_array($brt)){
                                ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><img src="../uploads/<?php echo $d['foto']; ?>" width="50"></td>
                                    <td><?php echo $d['judul']; ?></td>
                                    <td><?php echo $d['tanggal']; ?></td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Section Guru -->
                <div class="card shadow-sm">
                    <div class="card-header bg-success text-white d-flex justify-content-between">
                        <span>Daftar Guru & Karyawan</span>
                        <a href="tambah_guru.php" class="btn btn-light btn-sm">+ Tambah Guru</a>
                    </div>
                    <div class="card-body">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Foto</th>
                                    <th>Nama</th>
                                    <th>Jabatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                $gru = mysqli_query($koneksi, "SELECT * FROM guru_karyawan");
                                while($g = mysqli_fetch_array($gru)){
                                ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><img src="../uploads/<?php echo $g['foto']; ?>" width="50" class="rounded-circle"></td>
                                    <td><?php echo $g['nama']; ?></td>
                                    <td><?php echo $g['jabatan']; ?></td>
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
