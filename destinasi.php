<?php ?>
<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Destinasi Wisata</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold">🌍 GoWisata</a>
    </div>
</nav>

<div class="container py-5">
    <h2 class="text-center mb-5">🌍 Pilih Destinasi Wisata Favorit</h2>

    <div class="row g-4">
        
        <!-- CARD 1 -->
         <div class="col-md-4">
            <div class="card wisata-card">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQRZqPWsn-DyTw7qSrAjenFvPuQsrCvnKjMsw&s" class="card-img-top">
                <div class="card-body text-center">
                    <h5>Saloka Theme Park</h5>
                    <p class="harga">Rp120.000</p>
                    <button class="btn btn-warning pesan-btn" onclick="pesanTiket('Pantai Bali','Rp50.000')">Pesan Tiket</button>
                </div>
            </div>
        </div>
        
        <!-- CARD 2 -->
         <div class="col-md-4">
            <div class="card wisata-card">
                <img src="https://awsimages.detik.net.id/community/media/visual/2019/03/08/96d60356-f54f-4b9d-a5af-4cbc8c24f3c7_43.jpeg?w=600&q=90" class="card-img-top">
                <div class="card-body text-center">
                    <h5>Gunung Bromo</h5>
                    <p class="harga">Rp54.000</p>
                    <button class="btn btn-warning pesan-btn" onclick="pesanTiket('Gunung Bromo','Rp40.000')">Pesan Tiket</button>
                </div>
            </div>
        </div>
        
        <!-- CARD 3 -->
         <div class="col-md-4">
            <div class="card wisata-card">
                <img src="https://akcdn.detik.net.id/visual/2025/06/10/fakta-menarik-raja-ampat-foto-unsplashcomsimon-spring-1749562020339_169.png?w=1200&q=90" class="card-img-top">
                <div class="card-body text-center">
                    <h5>Raja Ampat</h5>
                    <p class="harga">Rp70.000</p>
                    <button class="btn btn-warning pesan-btn" onclick="pesanTiket('Raja Ampat','Rp70.000')">Pesan Tiket</button>
                </div>
            </div>
        </div>
        
        <!-- CARD 4 -->
         <div class="col-md-4">
            <div class="card wisata-card">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT7OM01Hpm8lN8VlvB0rVRT1nIxcHEC5_f5pQ&s" class="card-img-top">
                <div class="card-body text-center">
                    <h5>Solo Safari</h5>
                    <p class="harga">Rp45.000</p>
                    <button class="btn btn-warning pesan-btn" onclick="pesanTiket('Danau Toba','Rp45.000')">Pesan Tiket</button>
                </div>
            </div>
        </div>
        
        <!-- CARD 5 -->
         <div class="col-md-4">
            <div class="card wisata-card">
                <img src="https://encrypted-tbn3.gstatic.com/images?q=tbn:ANd9GcRYjd_AdX84M7qpvH7oaF042Vhqd0iEqjZd0z3m8AcJzJ_-mpbs" class="card-img-top">
                <div class="card-body text-center">
                    <h5>Candi Borobudur</h5>
                    <p class="harga">Rp60.000</p>
                    <button class="btn btn-warning pesan-btn" onclick="pesanTiket('Candi Borobudur','Rp60.000')">Pesan Tiket</button>
                </div>
            </div>
        </div>
        
        <!-- CARD 6 -->
         <div class="col-md-4">
            <div class="card wisata-card">
                <img src="https://asset.kompas.com/crops/vEYhqHZtFtBSHdSty4yOKzoebtE=/68x0:755x458/1200x800/data/photo/2021/05/06/609377da73201.jpg" class="card-img-top">
                <div class="card-body text-center">
                    <h5>The Lawu Park</h5>
                    <p class="harga">Rp20.000</p>
                    <button class="btn btn-warning pesan-btn" onclick="pesanTiket('Gunung Rinjani','Rp55.000')">Pesan Tiket</button>
                </div>
            </div>
        </div>
        
        <!-- CARD 7 -->
         <div class="col-md-4">
            <div class="card wisata-card">
                <img src="https://s-light.tiket.photos/t/01E25EBZS3W0FY9GTG6C42E1SE/rsfit19201280gsm/events/2023/02/27/0a058f5d-0a8f-4786-a9a7-f1ce72b5aecb-1677480708452-83c74269952404a6069d23b5469fad72.jpg" class="card-img-top">
                <div class="card-body text-center">
                    <h5>Jatim Park 1</h5>
                    <p class="harga">Rp115.000</p>
                    <button class="btn btn-warning pesan-btn" onclick="pesanTiket('Komodo','Rp75.000')">Pesan Tiket</button>
                </div>
            </div>
        </div>
        
        <!-- CARD 8 -->
         <div class="col-md-4">
            <div class="card wisata-card">
                <img src="https://jadiberangkat.id/wp-content/uploads/2024/12/kawah-ijen-banyuwangi-2.webp" class="card-img-top">
                <div class="card-body text-center">
                    <h5>Kawah Ijen</h5>
                    <p class="harga">Rp30.000</p>
                    <button class="btn btn-warning pesan-btn" onclick="pesanTiket('Kawah Ijen','Rp50.000')">Pesan Tiket</button>
                </div>
            </div>
        </div>
        
        <!-- CARD 9 -->
         <div class="col-md-4">
            <div class="card wisata-card">
                <img src="https://lh3.googleusercontent.com/gpms-cs-s/AFfmt2ad59udC4UwASCHNoqTgR2nf1kR6rY6q1uYJ6i7rOAdCGaWAokPm4m5zDg31T-mEQkamdm7E3dN7E2EQUze-57Mp5hAYloD3vCCWeqI8XH8uZJE5tS7HoW8urpLHZIg1H6SLg=w400-h300-n-k-no" class="card-img-top">
                <div class="card-body text-center">
                    <h5>Pura Tirta Empul</h5>
                    <p class="harga">Rp75.000</p>
                    <button class="btn btn-warning pesan-btn" onclick="pesanTiket('Pulau Derawan','Rp65.000')">Pesan Tiket</button>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- POPUP MODAL -->
 <div class="modal fade" id="tiketModal">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">🎟 Tiket Berhasil Dipilih</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <p id="infoTiket"></p>
                <button class="btn btn-success">Lanjut Pembayaran</button>
            </div>
        </div>
    </div>
</div>

<script src="script.js"></script>

</body>
</html>