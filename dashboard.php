<?php
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: login.html"); 
    exit();
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark"> <div class="container-fluid">
        <a class="navbar-brand" href="#">My Account</a>
        <div class="d-flex">
            <span class="navbar-text text-white me-3">
                Welcome, <?php echo htmlspecialchars($_SESSION['email']); ?>
            </span>
            <a href="?logout=1" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">Hello, <?php echo explode(' ', $_SESSION['email'])[0]; ?>!</h1>
            <p class="lead">Welcome to your personal dashboard.</p>
            <hr>
        </div>
    </div>
    
    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card shadow-sm mb-3">
                <div class="card-body text-center">
                    <h5 class="card-title">My Profile</h5>
                    <p class="card-text text-muted">Manage your personal information.</p>
                    <a href="#" class="btn btn-primary">Edit Profile</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm mb-3">
                <div class="card-body text-center">
                    <h5 class="card-title">Order History</h5>
                    <p class="card-text text-muted">Check your recent purchases.</p>
                    <a href="#" class="btn btn-primary">View Orders</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>