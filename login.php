<?php session_start(); if (isset($_SESSION['admin'])) header("Location: index.php"); ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-body">
                    <h4 class="text-center mb-4">Login Admin</h4>

                    <?php if (isset($_GET['error'])): ?>
                        <div class="alert alert-danger text-center">Username atau password salah!</div>
                    <?php endif; ?>

                    <form action="cek_login.php" method="post">
                        <div class="mb-3">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control" required autofocus>
                        </div>
                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Login</button>
                        </div>
                    </form>

                    <p class="text-center mt-3 text-muted">© <?= date('Y') ?> Sistem Ekskul</p>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
