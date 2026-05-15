<?php
session_start();
include 'conn.php';

if(!isset($_SESSION['emailAdd'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Issued Books Overview</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
     <link rel="stylesheet" href="dashboard.css">

</head>

<body class="bg-light">

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <h3>📌 Issued Books Overview</h3>

                <a href="admin_dashboard.php" class="btn btn-secondary">
                    ⬅ Back
                </a>

            </div>

            <table class="table table-bordered table-hover text-center">

                <tr class="table-dark">

                    <th>ID</th>
                    <th>Student</th>
                    <th>Book</th>
                    <th>Reason</th>
                    <th>Date</th>

                </tr>

                <?php

                $sql = "SELECT * FROM issued_books ORDER BY id DESC";

                $result = $conn->query($sql);

                if($result && $result->num_rows > 0){

                    while($row = $result->fetch_assoc()){

                ?>

                <tr>

                    <td><?php echo $row['id']; ?></td>

                    <td><?php echo $row['student']; ?></td>

                    <td><?php echo $row['book']; ?></td>

                    <td><?php echo $row['reason']; ?></td>

                    <td>
                        <?php echo date("M d, Y", strtotime($row['created_at'])); ?>
                    </td>

                </tr>

                <?php
                    }

                } else {
                ?>

                <tr>

                    <td colspan="5">
                        No issued books found
                    </td>

                </tr>

                <?php } ?>

            </table>

        </div>

    </div>

</div>

</body>
</html>