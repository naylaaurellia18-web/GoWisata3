<?php ?>
<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Pesan Tiket</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">
    <h2 class="text-center mb-4">Form Pemesanan Tiket</h2>

    <div class="card p-4">
        <p><b>Destinasi:</b> <span id="destinasi"></span></p>
        <p><b>Harga:</b> <span id="harga"></span></p>

        <input id="nama" class="form-control mb-3" placeholder="Nama Pemesan">
        <input id="jumlah" class="form-control mb-3" type="number" placeholder="Jumlah Tiket">

        <button class="btn btn-success w-100" onclick="pesanSukses()">Pesan Sekarang</button>
    </div>
</div>

<script>
let destinasiEl = document.getElementById("destinasi")
let hargaEl = document.getElementById("harga")

if(destinasiEl){
    destinasiEl.innerText = localStorage.getItem("destinasi")
}

if(hargaEl){
    hargaEl.innerText = localStorage.getItem("harga")
}

function pesanSukses(){
    let nama = document.getElementById("nama").value
    let jumlah = document.getElementById("jumlah").value

    if(nama === "" || jumlah === ""){
        alert("Isi data dulu!")
        return
    }

    alert("Tiket berhasil dipesan 🎉")
}
</script>

</body>
</html>