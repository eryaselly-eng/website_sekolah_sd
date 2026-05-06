<?php
session_start();
if (!isset($_SESSION['admin'])) { header("location:../login.php"); exit; }
include '../config/koneksi.php';

// Proses Setujui
if (isset($_GET['setujui'])) {
    $id = $_GET['setujui'];
    mysqli_query($koneksi, "UPDATE admin SET status=1 WHERE id='$id'");
    header("location:persetujuan.php?pesan=disetujui");
}

// Proses Hapus/Tolak
if (isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['hapus']);
    $hapus = mysqli_query($koneksi, "DELETE FROM admin WHERE id='$id' AND status=0");
    if($hapus) {
        header("location:persetujuan.php?pesan=dihapus");
    } else {
        header("location:persetujuan.php?pesan=gagal");
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Persetujuan Admin - Admin SD</title>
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
                <a href="persetujuan.php" class="active"><i class="bi bi-person-check me-2"></i> Persetujuan Admin</a>
                <a href="tambah_berita.php"><i class="bi bi-newspaper me-2"></i> Berita</a>
                <a href="tambah_guru.php"><i class="bi bi-people me-2"></i> Guru</a>
                <a href="galeri.php"><i class="bi bi-images me-2"></i> Galeri</a>
                <a href="kegiatan.php"><i class="bi bi-calendar-event me-2"></i> Kegiatan</a>
                <a href="pengaturan.php"><i class="bi bi-gear me-2"></i> Pengaturan</a>
                <hr>
                <a href="../logout.php" class="text-danger"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
            </nav>
            <main class="col-md-9 col-lg-10 content">
                <h3>Persetujuan Pendaftaran Admin Baru</h3>
                <hr>
                
                <?php if(isset($_GET['pesan'])): ?>
                    <?php if($_GET['pesan'] == 'disetujui'): ?>
                        <div class="alert alert-success small py-2">Akun berhasil disetujui!</div>
                    <?php elseif($_GET['pesan'] == 'dihapus'): ?>
                        <div class="alert alert-danger small py-2">Pendaftaran berhasil ditolak dan dihapus.</div>
                    <?php endif; ?>
                <?php endif; ?>

                <div class="card shadow-sm">
                    <div class="card-body p-0">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Username Pendaftar</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                $adm = mysqli_query($koneksi, "SELECT * FROM admin WHERE status=0");
                                if(mysqli_num_rows($adm) == 0) echo "<tr><td colspan='4' class='text-center py-4 text-muted'>Tidak ada pendaftaran baru.</td></tr>";
                                while($a = mysqli_fetch_array($adm)){
                                ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><strong><?php echo $a['username']; ?></strong></td>
                                    <td><span class="badge bg-warning text-dark">Menunggu</span></td>
                                    <td>
                                        <a href="persetujuan.php?setujui=<?php echo $a['id']; ?>" class="btn btn-success btn-sm">Setujui</a>
                                        <a href="persetujuan.php?hapus=<?php echo $a['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Tolak dan hapus akun ini?')">Tolak</a>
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
