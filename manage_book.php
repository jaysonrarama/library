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

    <title>Manage Books</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="manage_student.css">

</head>

<body>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-body">

            <!-- HEADER -->
            <div class="d-flex justify-content-between align-items-center mb-4">

                <h2>📖 Manage Books</h2>

                <a href="admin_dashboard.php" class="btn btn-secondary">
                    ⬅ Back
                </a>

            </div>

            <!-- TABLE -->
            <div class="table-responsive">

                <table class="table table-bordered text-center align-middle">

                    <tr class="table-dark">

                        <th>ID</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Quantity</th>

                    </tr>

                    <?php

                    $sql = "SELECT * FROM books";

                    $result = $conn->query($sql);

                    if($result->num_rows > 0){

                        while($row = $result->fetch_assoc()){

                    ?>

                    <tr>

                        <td>
                            <?php echo $row['id']; ?>
                        </td>

                        <td>
                            <?php echo $row['title']; ?>
                        </td>

                        <td>
                            <?php echo $row['author']; ?>
                        </td>

                        <td>
                            <?php echo $row['quantity']; ?>
                        </td>

                    </tr>

                    <?php
                        }

                    } else {
                    ?>

                    <tr>

                        <td colspan="4">
                            No books found
                        </td>

                    </tr>

                    <?php } ?>

                </table>

            </div>

        </div>

    </div>

</div>

</body>
</html>