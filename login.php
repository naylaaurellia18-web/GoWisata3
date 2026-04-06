<?php ?>
<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login - GoWisata</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow p-4" style="width:380px; border-radius:15px;">
        
        <h3 class="text-center mb-4 text-primary">GoWisata Account</h3>

        <!-- SWITCH -->
        <div class="d-flex justify-content-center gap-2 mb-3">
            <button class="btn btn-primary btn-sm" onclick="showLogin()">Login</button>
            <button class="btn btn-warning btn-sm" onclick="showRegister()">Register</button>
        </div>

        <!-- LOGIN -->
        <form id="loginForm" onsubmit="loginUser(event)">
            <div class="mb-3">
                <input type="text" id="loginUsername" class="form-control" placeholder="Username" required>
            </div>

            <div class="mb-2">
                <input type="password" id="loginPassword" class="form-control" placeholder="Password" required>
            </div>

            <button type="submit" class="btn btn-warning w-100">Login</button>
        </form>

        <!-- REGISTER -->
        <form id="registerForm" style="display:none;" onsubmit="registerUser(event)">
            <div class="mb-3">
                <input type="text" id="username" class="form-control" placeholder="Username Baru" required>
            </div>

            <div class="mb-2">
                <input type="password" id="password" class="form-control" placeholder="Password Baru" required>
            </div>

            <button type="submit" class="btn btn-success w-100">Daftar</button>
        </form>

    </div>
</div>

<script src="script.js"></script>

</body>
</html>