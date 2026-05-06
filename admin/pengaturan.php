<?php
session_start();
if (!isset($_SESSION['admin'])) { header("location:../login.php"); exit; }
include '../config/koneksi.php';

// Ambil data pengaturan saat ini
$data = mysqli_query($koneksi, "SELECT * FROM pengaturan WHERE id=1");
$p = mysqli_fetch_array($data);

if (isset($_POST['update'])) {
    $nama   = $_POST['nama_sekolah'];
    $slogan = $_POST['slogan'];
    $warna_nav   = $_POST['warna_nav'];
    $warna_foot  = $_POST['warna_foot'];
    $warna_hero  = $_POST['warna_hero'];
    
    // Upload Foto Hero Baru jika ada
    $foto_hero    = $_FILES['foto_hero']['name'];
    $foto_struktur = $_FILES['foto_struktur']['name'];
    $logo         = $_FILES['logo']['name'];
    
    $update_sql = "UPDATE pengaturan SET 
                    nama_sekolah='$nama', 
                    slogan='$slogan', 
                    warna_navbar='$warna_nav', 
                    warna_footer='$warna_foot', 
                    warna_teks_hero='$warna_hero' ";

    if ($foto_hero != "") {
        move_uploaded_file($_FILES['foto_hero']['tmp_name'], "../uploads/" . $foto_hero);
        $update_sql .= ", foto_hero='$foto_hero' ";
    }
    
    if ($foto_struktur != "") {
        move_uploaded_file($_FILES['foto_struktur']['tmp_name'], "../uploads/" . $foto_struktur);
        $update_sql .= ", foto_struktur='$foto_struktur' ";
    }
    
    if ($logo != "") {
        move_uploaded_file($_FILES['logo']['tmp_name'], "../uploads/" . $logo);
        $update_sql .= ", logo='$logo' ";
    }

    $update_sql .= " WHERE id=1";

    if (mysqli_query($koneksi, $update_sql)) {
        header("location:pengaturan.php?pesan=update_berhasil");
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengaturan Tema - Admin SD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background: #f4f7f6; }
        .sidebar { min-height: 100vh; background: #212529; color: #fff; padding-top: 20px; }
        .sidebar a { color: #adb5bd; text-decoration: none; padding: 12px 20px; display: block; }
        .sidebar a:hover, .sidebar a.active { background: #0d6efd; color: #fff; }
        .content { padding: 30px; }
        .card { border: none; border-radius: 15px; }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <nav class="col-md-3 col-lg-2 sidebar">
                <h4 class="text-center mb-4">Admin SD</h4>
                <a href="index.php"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
                <a href="tambah_berita.php"><i class="bi bi-newspaper me-2"></i> Tambah Berita</a>
                <a href="tambah_guru.php"><i class="bi bi-people me-2"></i> Tambah Guru</a>
                <a href="pengaturan.php" class="active"><i class="bi bi-gear me-2"></i> Pengaturan Tema</a>
                <hr>
                <a href="../logout.php" class="text-danger"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
            </nav>
            <main class="col-md-9 col-lg-10 content">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3><i class="bi bi-palette me-2"></i> Custom Tema & Website</h3>
                    <?php if(isset($_GET['pesan'])): ?>
                        <span class="badge bg-success px-3 py-2">Berhasil diperbarui!</span>
                    <?php endif; ?>
                </div>

                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="row mb-4">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label fw-bold">Nama Sekolah / Judul Website</label>
                                    <input type="text" name="nama_sekolah" class="form-control form-control-lg" value="<?php echo $p['nama_sekolah']; ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold small">Warna Navbar</label>
                                    <input type="color" name="warna_nav" class="form-control form-control-color w-100" value="<?php echo $p['warna_navbar']; ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold small">Warna Footer</label>
                                    <input type="color" name="warna_foot" class="form-control form-control-color w-100" value="<?php echo $p['warna_footer']; ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold small">Warna Teks Banner</label>
                                    <input type="color" name="warna_hero" class="form-control form-control-color w-100" value="<?php echo $p['warna_teks_hero']; ?>">
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold">Slogan Sekolah</label>
                                <textarea name="slogan" class="form-control" rows="2"><?php echo $p['slogan']; ?></textarea>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Upload Logo Sekolah</label>
                                    <input type="file" name="logo" class="form-control mb-2">
                                    <?php if($p['logo']): ?>
                                        <img src="../uploads/<?php echo $p['logo']; ?>" width="60" class="img-thumbnail">
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Upload Banner Utama</label>
                                    <input type="file" name="foto_hero" class="form-control mb-2">
                                    <?php if($p['foto_hero']): ?>
                                        <img src="../uploads/<?php echo $p['foto_hero']; ?>" width="100" class="img-thumbnail">
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Upload Struktur Organisasi</label>
                                    <input type="file" name="foto_struktur" class="form-control mb-2">
                                    <?php if($p['foto_struktur']): ?>
                                        <img src="../uploads/<?php echo $p['foto_struktur']; ?>" width="100" class="img-thumbnail">
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <hr>
                            <button type="submit" name="update" class="btn btn-primary px-5 py-2">
                                <i class="bi bi-check-circle me-2"></i> Simpan Perubahan
                            </button>
                        </form>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
