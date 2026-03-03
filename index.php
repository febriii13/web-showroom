<?php
session_start();
include 'koneksi.php';

$query = "SELECT * FROM cars";
$result = mysqli_query($conn, $query);
$cars = mysqli_fetch_all($result, MYSQLI_ASSOC);

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auto Car Showroom</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-transparent fixed-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="assets/logo.png" alt="Logo" width="35" height="35" class="me-2">
                <span>Auto Car Showroom</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#cars">Mobil</a></li>
                    <li class="nav-item"><a class="nav-link" href="#promo">Promo</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Kontak</a></li>
                    <?php if (isset($_SESSION['username'])): ?>
                        <li class="nav-item"><a class="nav-link" href="?logout">Logout</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <section id="home" class="hero-section text-center text-white d-flex align-items-center">
        <div class="container">
            <h1 class="display-1 fw-bold">AUTO CAR SHOWROOM</h1>
            <p class="lead">Best Car, Best Deal</p>
            <a href="#cars" class="btn btn-primary btn-lg">Lihat Mobil</a>
        </div>
    </section>

    <section class="py-5 bg-light">
        <div class="container">
            <div id="carCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="assets/unggulan1.png" class="d-block w-100" alt="Mobil Unggulan 1">
                    </div>
                    <div class="carousel-item">
                        <img src="assets/unggulan2.png" class="d-block w-100" alt="Mobil Unggulan 2">
                    </div>
                    <div class="carousel-item">
                        <img src="assets/unggulan3.png" class="d-block w-100" alt="Mobil Unggulan 3">
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>
            </div>
        </div>
    </section>

    <section id="cars" class="py-5">
        <div class="container">
            <h2 class="text-center mb-4">Daftar Mobil</h2>
            <div class="row">
                <?php foreach ($cars as $car): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card car-card h-100">
                            <img src="<?php echo $car['gambar']; ?>" class="card-img-top" alt="<?php echo $car['nama_mobil']; ?>">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $car['nama_mobil']; ?></h5>
                                <p class="card-text text-primary fw-bold">Rp <?php echo number_format($car['harga'], 0, ',', '.'); ?></p>
                                <p class="card-text"><?php echo substr($car['deskripsi'], 0, 100) . '...'; ?></p>
                                <a href="#" class="btn btn-outline-primary">Detail</a>
                                <?php if (isset($_SESSION['username'])): ?>
                                    <a href="#" class="btn btn-primary ms-2">Pesan</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section id="promo" class="py-5 bg-secondary text-white">
        <div class="container">
            <h2 class="text-center mb-4">Promo Spesial</h2>
            <div class="row">
                <?php foreach ($cars as $car): if ($car['promo']): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card car-card h-100">
                            <span class="badge bg-danger">Promo</span>
                            <img src="<?php echo $car['gambar']; ?>" class="card-img-top" alt="<?php echo $car['nama_mobil']; ?>">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $car['nama_mobil']; ?></h5>
                                <p class="card-text text-warning fw-bold">Rp <?php echo number_format($car['harga'] * 0.9, 0, ',', '.'); ?> (Diskon 10%)</p>
                            </div>
                        </div>
                    </div>
                <?php endif; endforeach; ?>
            </div>
        </div>
    </section>

    <footer class="bg-dark text-white py-4">
        <div class="container text-center">
            <h5>Auto Car Showroom</h5>
            <p>Showroom mobil terpercaya dengan koleksi terbaik.</p>
            <p>Hubungi: <a href="https://wa.me/82390257694 (febryan saputra)" class="text-white">WhatsApp:+6282390257694 (Febryan Saputra)</a></p>
            <div>
                <a href="#" class="text-white me-3"><i class="fab fa-facebook"></i></a>
                <a href="#" class="text-white me-3"><i class="fab fa-instagram"></i></a>
                <a href="#" class="text-white"><i class="fab fa-twitter"></i></a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>