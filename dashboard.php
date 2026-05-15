<?php
session_start();
include 'conn.php';

if(!isset($_SESSION['emailAdd'])){
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <link rel="stylesheet" href="dashboard.css">
</head>

<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-dark px-3">

    <span class="navbar-brand fw-bold">
        📚 Library MS
    </span>

    <div class="d-flex align-items-center gap-2 ms-auto">

      
        <a href="export_books.php" class="export-btn">
            Export Excel
        </a>

        <!-- ACCOUNT DROPDOWN -->
        <div class="dropdown">

            <button class="btn btn-secondary btn-sm dropdown-toggle"
            data-bs-toggle="dropdown">
                Account
            </button>

            <ul class="dropdown-menu dropdown-menu-end">

                <li>
                    <a class="dropdown-item" href="index.php">
                        Home
                    </a>
                </li>

                <li>
                    <a class="dropdown-item" href="about.php">
                        About
                    </a>
                </li>

                <li>
                    <a class="dropdown-item" href="setting.php">
                        Settings & Privacy
                    </a>
                </li>

                <li>
                    <a class="dropdown-item text-danger" href="logout.php">
                        Logout
                    </a>
                </li>

            </ul>

        </div>

    </div>

</nav>
<div>
  <a href="issuebooks.php" class="btn btn-warning btn-sm">
             📚 Issue Book
        </a>
        </a> 
<a href="return_book.php" class="btn btn-success btn-sm">
            🔁 Return Book
        </a>
 


        

</div>

<div class="container mt-5">

    <!-- ADD BOOK -->
    <div class="card shadow mb-4">
        <div class="card-body">

            <h2 class="mb-4">➕ Add Book</h2>

            <form action="insert.php" method="POST" enctype="multipart/form-data">

                <input type="text"
                name="title"
                class="form-control mb-3"
                placeholder="Book Title"
                required>

                <input type="text"
                name="author"
                class="form-control mb-3"
                placeholder="Author"
                required>

                <input type="number"
                name="quantity"
                class="form-control mb-3"
                placeholder="Quantity"
                required>

                <input type="file"
                name="image"
                class="form-control mb-3"
                required>

                <button type="submit"
                class="btn btn-primary">
                    Add Book
                </button>

            </form>

        </div>
    </div>

    <!-- BOOK LIST -->
    <div class="card shadow">
        <div class="card-body">

            <h2 class="mb-4">📖 Book List</h2>

            <table class="table table-bordered table-hover text-center align-middle">

                <tr class="table-dark">

                    <th>Image</th>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Total</th>
                    <th>Borrowed</th>
                    <th>Available</th>
                    <th>Date Added</th>
                    <th>Action</th>

                </tr>

                <?php

                $sql = "SELECT * FROM books";
                $result = $conn->query($sql);

                if($result->num_rows > 0){

                    while($row = $result->fetch_assoc()){

                        $borrowed = isset($row['borrowed']) ? $row['borrowed'] : 0;

                        $available = $row['quantity'] - $borrowed;
                ?>

                <tr>

                    <td>

                        <?php
                        if(!empty($row['image']) && file_exists("uploads/" . $row['image'])){
                        ?>

                        <img src="uploads/<?php echo $row['image']; ?>"
                        width="70"
                        height="90"
                        style="object-fit:cover; border-radius:10px;">

                        <?php
                        } else {
                            echo "No Image";
                        }
                        ?>

                    </td>

                    <td><?php echo $row['id']; ?></td>

                    <td><?php echo $row['title']; ?></td>

                    <td><?php echo $row['author']; ?></td>

                    <td><?php echo $row['quantity']; ?></td>

                    <td><?php echo $borrowed; ?></td>

                    <td><?php echo $available; ?></td>

                    <td>
                        <?php echo date("M d, Y", strtotime($row['created_at'])); ?>
                    </td>

                    <td>

                        <a href="borrow.php?id=<?php echo $row['id']; ?>"
                        class="btn btn-success btn-sm">
                            Borrow
                        </a>

                        <a href="delete.php?id=<?php echo $row['id']; ?>"
                        class="btn btn-danger btn-sm">
                            Delete
                        </a>

                    </td>

                </tr>

                <?php
                    }

                } else {
                ?>

                <tr>
                    <td colspan="9" class="text-center">
                        No books found
                    </td>
                </tr>

                <?php } ?>

            </table>

        </div>
    </div>

</div>

</body>
</html>