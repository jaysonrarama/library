<?php
include 'conn.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Library System Home</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="index.css">

    <!-- JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">

        <span class="navbar-brand">📚 Library System</span>

        <div class="d-flex gap-2">

            <a href="index.php" class="btn btn-outline-light btn-sm">Home</a>
            <a href="login.php" class="btn btn-outline-light btn-sm">Login</a>
            <a href="register.php" class="btn btn-warning btn-sm">Register</a>
            <a href="about.php" class="btn btn-info btn-sm">About</a>

        </div>

    </div>
</nav>

<!-- HERO -->
<div class="container text-center mt-5 hero">

    <h1 class="fw-bold fade-in">Welcome to Library Management System</h1>

    <p class="subtitle fade-in">
        Manage books easily: add, view, and organize your library records.
    </p>

    <a href="login.php" class="btn btn-primary btn-lg mt-3">Get Started</a>
    <a href="viewbooks.php" class="btn btn-success btn-lg mt-3">View Books</a>

</div>

<!-- FEATURES -->
<div class="container mt-5">

    <div class="row text-center">

        <div class="col-md-4">
            <div class="card shadow p-3 feature-card">
                <h4>📖 Add Books</h4>
                <p>Quickly add new books to the library.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow p-3 feature-card">
                <h4>🔍 Manage</h4>
                <p>View and manage all book records.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow p-3 feature-card">
                <h4>🗂 Organized</h4>
                <p>Keep your library clean and organized.</p>
            </div>
        </div>

    </div>

</div>

<!-- FEATURED BOOKS (FIXED SEPARATE SECTION) -->
<div class="container mt-5 featured-section">

    <h2 class="text-center mb-4">📚 Featured Books</h2>

    <div class="row">

        <div class="col-md-3 book">
            <div class="card shadow p-2">
                <img src="image/tom.png" class="img-fluid">
                <h5 class="mt-2">Top Computer Science Books</h5>
                <p>Tom Jonhson</p>
            </div>
        </div>

        <div class="col-md-3 book">
            <div class="card shadow p-2">
                <img src="image/alche.jpg" class="img-fluid">
                <h5>The Alchemist</h5>
                <p>Paulo Coelho</p>
            </div>
        </div>

        <div class="col-md-3 book">
            <div class="card shadow p-2">
                <img src="image/atomic.jpg" class="img-fluid">
                <h5>Atomic Habits</h5>
                <p>James Clear</p>
            </div>
        </div>

        <div class="col-md-3 book">
            <div class="card shadow p-2">
                <img src="image/richdad.avif" class="img-fluid">
                <h5>Rich Dad Poor Dad</h5>
                <p>Robert Kiyosaki</p>
            </div>
        </div>

    </div>

</div>

<!-- JS ANIMATION -->
<script>
$(document).ready(function(){

    $(".fade-in").hide().fadeIn(1500);

    $(".book").hover(
        function(){
            $(this).css("transform","scale(1.05)");
        },
        function(){
            $(this).css("transform","scale(1)");
        }
    );

});
</script>

</body>
</html>