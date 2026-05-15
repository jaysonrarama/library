<?php
session_start();
include 'conn.php';

if(!isset($_SESSION['emailAdd']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <link rel="stylesheet" href="dashboard.css">
</head>

<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-dark px-3">

    <span class="navbar-brand fw-bold">
        👑 Admin Panel - Library MS
    </span>

    <div class="d-flex align-items-center gap-2 ms-auto">

        <span class="text-light me-2">
            Welcome, <?php echo $_SESSION['name']; ?> 👋
        </span>

        <div class="dropdown">

            <button class="btn btn-danger btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                Admin
            </button>

            <ul class="dropdown-menu dropdown-menu-end">

                <li><a class="dropdown-item" href="manage_book.php">Manage Books</a></li>
                <li><a class="dropdown-item" href="manage_student.php">Manage Students</a></li>
                <li><a class="dropdown-item" href="export_books.php">Export Excel</a></li>

                <li><hr class="dropdown-divider"></li>

                <li>
                    <a class="dropdown-item text-danger" href="logout.php">
                        Logout
                    </a>
                </li>

            </ul>

        </div>

    </div>

</nav>

<!-- QUICK ACTION BUTTONS -->
<div class="container mt-4">

    <div class="row text-center">

        <div class="col-md-3 mb-3">
            <a href="issuebooks_overview.php" class="btn btn-warning w-100">
                📚 Issue Book
            </a>
        </div>

        <div class="col-md-3 mb-3">
            <a href="returnbooks_overview.php" class="btn btn-success w-100">
                🔁 Return Book
            </a>
        </div>

        <div class="col-md-3 mb-3">
            <a href="manage_book.php" class="btn btn-info w-100">
                📖 Manage Books
            </a>
        </div>

        <div class="col-md-3 mb-3">
            <a href="manage_student.php" class="btn btn-primary w-100">
                👨‍🎓 Students
            </a>
        </div>

    </div>


<div class="container mt-4">

    <div class="card shadow">
        <div class="card-body">

            <h3 class="mb-3">🔁 Returned Books Overview</h3>

            <table class="table table-bordered text-center">

                <tr class="table-dark">

                    <th>ID</th>
                    <th>Student</th>
                    <th>Book</th>
                    <th>Date Returned</th>

                </tr>

                <?php

                $sql = "SELECT * FROM returned_books ORDER BY id DESC";
                $result = $conn->query($sql);

                if($result && $result->num_rows > 0){

                    while($row = $result->fetch_assoc()){

                ?>

                <tr>

                    <td><?php echo $row['id']; ?></td>

                    <td><?php echo $row['student_name']; ?></td>

                    <td><?php echo $row['book_title']; ?></td>

                    <td>
                        <?php echo date("M d, Y", strtotime($row['created_at'])); ?>
                    </td>

                </tr>

                <?php
                    }

                } else {
                ?>

                <tr>

                    <td colspan="4">
                        No returned books found
                    </td>

                </tr>

                <?php } ?>

            </table>

        </div>
    </div>

</div>

</body>
</html>