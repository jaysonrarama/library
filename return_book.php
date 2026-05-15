<?php
session_start();
include 'conn.php';

if(!isset($_SESSION['emailAdd'])){
    header("Location: login.php");
    exit();
}

$success = false;

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $student_name = $_POST['student_name'];
    $book_title = $_POST['book_title'];

    
    $sql = "INSERT INTO returned_books (student_name, book_title)
            VALUES ('$student_name', '$book_title')";

    if($conn->query($sql) === TRUE){
        $success = true;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Return Book</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="return_book.css">
</head>

<body>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-body">

            <!-- HEADER -->
            <div class="d-flex justify-content-between align-items-center mb-3">

                <h2>📕 Return Book</h2>

                <a href="dashboard.php" class="btn btn-secondary">
                    ⬅ Back
                </a>

            </div>

            <!-- SUCCESS -->
            <?php if($success): ?>

                <div id="successAlert" class="alert alert-success">

                    ✅ Successfully returned the book!

                </div>

            <?php endif; ?>

            <!-- FORM -->
            <form method="POST">

                <input type="text"
                    name="student_name"
                    class="form-control mb-3"
                    placeholder="Student Name"
                    required>

                <input type="text"
                    name="book_title"
                    class="form-control mb-3"
                    placeholder="Book Title"
                    required>

                <button type="submit" class="btn btn-success">
                    Return Book
                </button>

            </form>

        </div>

    </div>

</div>

<!-- AUTO HIDE -->
<script>
setTimeout(() => {

    let alertBox = document.getElementById("successAlert");

    if(alertBox){

        alertBox.style.transition = "0.5s";
        alertBox.style.opacity = "0";

        setTimeout(() => {

            alertBox.remove();

        }, 500);
    }

}, 3000);
</script>

</body>
</html>