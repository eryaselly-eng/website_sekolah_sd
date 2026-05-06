<?php
include 'config/koneksi.php';
// Ambil data pengaturan
$set = mysqli_query($koneksi, "SELECT * FROM pengaturan WHERE id=1");
$p = mysqli_fetch_array($set);
$warna_nav  = $p['warna_navbar'];
$warna_foot = $p['warna_footer'];
$warna_text = $p['warna_teks_hero'];
$banner     = $p['foto_hero'] != "" ? "uploads/".$p['foto_hero'] : "https://images.unsplash.com/photo-1546410531-bb4caa1b424d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1351&q=80";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $p['nama_sekolah']; ?> - Website Resmi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root { 
            --nav-color: <?php echo $warna_nav; ?>; 
            --foot-color: <?php echo $warna_foot; ?>;
            --text-hero: <?php echo $warna_text; ?>;
        }
        .bg-primary { background-color: var(--nav-color) !important; }
        .btn-primary { background-color: var(--nav-color) !important; border-color: var(--nav-color) !important; }
        .text-primary { color: var(--nav-color) !important; }
        
        .hero { background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('<?php echo $banner; ?>'); background-size: cover; background-position: center; color: var(--text-hero); padding: 120px 0; text-align: center; }
        .footer-custom { background-color: var(--foot-color) !important; color: white; }
        .card-img-top { height: 200px; object-fit: cover; }
        .teacher-card img { width: 120px; height: 120px; object-fit: cover; border-radius: 50%; margin-top: -60px; border: 5px solid white; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .teacher-card { margin-top: 60px; text-align: center; border: none; box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="#">
                <?php if($p['logo']): ?>
                    <img src="uploads/<?php echo $p['logo']; ?>" width="40" class="me-2 rounded shadow-sm">
                <?php endif; ?>
                <?php echo strtoupper($p['nama_sekolah']); ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="#berita">Berita</a></li>
                    <li class="nav-item"><a class="nav-link" href="#kegiatan">Kegiatan</a></li>
                    <li class="nav-item"><a class="nav-link" href="#struktur">Struktur</a></li>
                    <li class="nav-item"><a class="nav-link" href="#galeri">Galeri</a></li>
                    <li class="nav-item"><a class="nav-link" href="#guru">Guru & Staf</a></li>
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-outline-light btn-sm px-4 rounded-pill" href="login.php">
                            <i class="bi bi-person-lock me-1"></i> Login Admin
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="hero">
        <div class="container">
            <h1 class="display-3 fw-bold"><?php echo $p['nama_sekolah']; ?></h1>
            <p class="lead mb-4"><?php echo $p['slogan']; ?></p>
            <a href="#berita" class="btn btn-light btn-lg px-5 rounded-pill shadow">Lihat Berita</a>
        </div>
    </header>

    <!-- Berita Terbaru -->
    <section id="berita" class="py-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-5">
                <h2 class="fw-bold m-0">Berita Terbaru</h2>
                <div class="line flex-grow-1 ms-4 bg-light" style="height: 2px;"></div>
            </div>
            <div class="row">
                <?php
                $brt = mysqli_query($koneksi, "SELECT * FROM berita ORDER BY id DESC LIMIT 3");
                if(mysqli_num_rows($brt) == 0) echo "<p class='text-center'>Belum ada berita.</p>";
                while($d = mysqli_fetch_array($brt)){
                ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm border-0 overflow-hidden">
                        <?php if($d['foto']): ?>
                            <img src="uploads/<?php echo $d['foto']; ?>" class="card-img-top" alt="Berita">
                        <?php else: ?>
                            <img src="https://via.placeholder.com/400x250" class="card-img-top" alt="Berita">
                        <?php endif; ?>
                        <div class="card-body p-4">
                            <small class="text-primary fw-bold"><?php echo date('d M Y', strtotime($d['tanggal'])); ?></small>
                            <h5 class="card-title mt-2 fw-bold"><?php echo $d['judul']; ?></h5>
                            <p class="card-text text-secondary small"><?php echo substr($d['isi'], 0, 100); ?>...</p>
                            <a href="#" class="btn btn-link text-primary p-0 text-decoration-none fw-bold">Selengkapnya &rarr;</a>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </section>

    <!-- Guru & Karyawan -->
    <section id="guru" class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold">Guru & Karyawan</h2>
            <div class="row justify-content-center">
                <?php
                $gru = mysqli_query($koneksi, "SELECT * FROM guru_karyawan");
                if(mysqli_num_rows($gru) == 0) echo "<p class='text-center'>Data guru belum tersedia.</p>";
                while($g = mysqli_fetch_array($gru)){
                ?>
                <div class="col-md-3">
                    <div class="card teacher-card shadow-sm border-0 p-3">
                        <div class="card-body">
                            <?php if($g['foto']): ?>
                                <img src="uploads/<?php echo $g['foto']; ?>" alt="Guru">
                            <?php else: ?>
                                <img src="https://via.placeholder.com/120" alt="Guru">
                            <?php endif; ?>
                            <h5 class="mt-3 mb-1 fw-bold"><?php echo $g['nama']; ?></h5>
                            <p class="text-primary small mb-0 fw-bold"><?php echo $g['jabatan']; ?></p>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </section>

    <!-- Kegiatan Sekolah -->
    <section id="kegiatan" class="py-5">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold">Kegiatan Sekolah</h2>
            <div class="row">
                <?php
                $keg = mysqli_query($koneksi, "SELECT * FROM kegiatan ORDER BY id DESC LIMIT 4");
                while($k = mysqli_fetch_array($keg)){
                ?>
                <div class="col-md-3 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <img src="uploads/<?php echo $k['foto']; ?>" class="card-img-top" style="height: 180px; object-fit: cover;">
                        <div class="card-body">
                            <h6 class="fw-bold mb-1"><?php echo $k['nama_kegiatan']; ?></h6>
                            <small class="text-muted d-block mb-2"><?php echo date('d M Y', strtotime($k['tanggal'])); ?></small>
                            <p class="small text-secondary mb-0"><?php echo substr($k['keterangan'], 0, 80); ?>...</p>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </section>

    <!-- Struktur Organisasi -->
    <section id="struktur" class="py-5 bg-white">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold">Struktur Organisasi</h2>
            <div class="text-center">
                <?php if($p['foto_struktur']): ?>
                    <img src="uploads/<?php echo $p['foto_struktur']; ?>" class="img-fluid rounded shadow-lg" style="max-width: 800px;">
                <?php else: ?>
                    <div class="alert alert-light border text-center p-5">
                        <i class="bi bi-diagram-3 display-1 text-light"></i>
                        <p class="text-muted mt-3">Gambar struktur organisasi belum diunggah.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Galeri Sekolah -->
    <section id="galeri" class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold">Galeri Foto</h2>
            <div class="row g-3">
                <?php
                $gal = mysqli_query($koneksi, "SELECT * FROM galeri ORDER BY id DESC LIMIT 8");
                while($g = mysqli_fetch_array($gal)){
                ?>
                <div class="col-md-3">
                    <div class="position-relative overflow-hidden rounded shadow-sm gallery-item" style="height: 200px;">
                        <img src="uploads/<?php echo $g['foto']; ?>" class="w-100 h-100" style="object-fit: cover;">
                        <div class="position-absolute bottom-0 start-0 w-100 p-2 text-white bg-dark bg-opacity-50 small">
                            <?php echo $g['judul']; ?>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </section>

    <footer class="footer-custom py-5 mt-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <h5 class="fw-bold mb-1"><?php echo $p['nama_sekolah']; ?></h5>
                    <p class="small text-secondary mb-0">&copy; 2024 Seluruh Hak Cipta Dilindungi.</p>
                </div>
                <div class="col-md-6 text-center text-md-end mt-4 mt-md-0">
                    <a href="login.php" class="btn btn-outline-secondary btn-sm px-4">
                        <i class="bi bi-shield-lock me-1"></i> Admin Area
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
