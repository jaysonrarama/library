<?php
include 'conn.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>About Us - Library System</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="style.css">
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-dark">
   <div class="container-fluid">

        <span class="navbar-brand">📚 Library System</span>

        <div>
            <a href="index.php" class="btn btn-outline-light btn-sm">Home</a>
            <a href="login.php" class="btn btn-primary btn-sm">Login</a>
        </div>

    </div>
</nav>

<!-- CONTENT -->
<div class="container mt-5">

    <div class="card shadow p-4">

        <h1 class="text-center mb-3">About Library System</h1>

        <p class="text-muted text-center">
            The Library Management System is a simple web application that helps manage books efficiently.
        </p>

        <hr>

        <h4>📌 Features</h4>
        <ul>
            <li>Add new books</li>
            <li>View book records</li>
            <li>Delete books</li>
            <li>User login system</li>
        </ul>

        <h4>👨‍💻 Developer</h4>
        <p>Your Name Here</p>

        <h4>🎯 Purpose</h4>
        <p>
            This system is created for school project purposes to demonstrate CRUD operations using PHP and MySQL.
        </p>

    </div>

</div>

</body>
</html>