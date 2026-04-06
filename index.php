<?php ?>
<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>GoWisata - Jelajahi Indonesia</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold">🌍 GoWisata</a>

        <!-- tombol login -->
        <a href="login.php" class="btn btn-warning">Login</a>
    </div>
</nav>

<!-- HERO -->
<section class="hero text-center text-white d-flex align-items-center" style="height:90vh; background:#0d6efd;">
    <div class="container">
        <h1 class="hero-title">Jelajahi Keindahan Indonesia</h1>
        <p class="hero-text">Temukan destinasi wisata terbaik dengan mudah bersama GoWisata</p>

        <!-- tombol ke destinasi -->
        <<a href="destinasi.php"> class="btn btn-warning btn-lg mt-3">Mulai Jelajah</a>
    </div>
</section>

<!-- FITUR -->
 <section class="fitur">
    <div class="container">
        <h2 class="text-center mb-5">Kenapa Memilih GoWisata?</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="fitur-card text-center">
                    <h4>🌍 Banyak Destinasi</h4>
                    <p>Ratusan tempat wisata populer di Indonesia.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="fitur-card text-center">
                    <h4>🎟 Pesan Mudah</h4>
                    <p>Pemesanan tiket cepat dan praktis.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="fitur-card text-center">
                    <h4>💰 Harga Terjangkau</h4>
                    <p>Dapatkan harga tiket terbaik untuk liburan.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="text-center p-3 bg-dark text-white">
    <p>© 2026 GoWisata | Sistem Tiket Online Wisata</p>
</footer>

<script src="script.js"></script>

</body>
</html>