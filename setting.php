<?php
session_start();
include 'conn.php';

if(!isset($_SESSION['emailAdd'])){
    header("Location: index.php");
    exit();
}

// get user info
$email = $_SESSION['emailAdd'];

$sql = "SELECT * FROM users WHERE emailAdd='$email'";
$result = $conn->query($sql);
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Settings</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-dark px-3">

    <span class="navbar-brand"> ⚙️Settings & Privacy </span>

    <div class="ms-auto">
        <a href="dashboard.php" class="btn btn-outline-light btn-sm">Back</a>
    </div>

</nav>

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-body">

            <h2 class="mb-4">User Profile</h2>

            <table class="table table-bordered">

                <tr>
                    <th>First Name</th>
                    <td><?php echo $user['firstName']; ?></td>
                </tr>

                <tr>
                    <th>Last Name</th>
                    <td><?php echo $user['lastName']; ?></td>
                </tr>

                <tr>
                    <th>Email</th>
                    <td><?php echo $user['emailAdd']; ?></td>
                </tr>

                <tr>
                    <th>Mobile</th>
                    <td><?php echo $user['mobileNo']; ?></td>
                </tr>

            </table>

        </div>
    </div>

</div>

</body>
</html>