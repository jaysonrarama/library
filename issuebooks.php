<?php
session_start();
include 'conn.php';

if(!isset($_SESSION['emailAdd'])){
    header("Location: login.php");
    exit();
}

$success = "";

if(isset($_POST['issue'])){

    $student = $_POST['student'];
    $book = $_POST['book'];
    $reason = $_POST['reason'];

    if(!empty($student) && !empty($book) && !empty($reason)){

        // SAVE TO DATABASE
        $sql = "INSERT INTO issued_books (student, book, reason)
                VALUES ('$student', '$book', '$reason')";

        if($conn->query($sql) === TRUE){

            $success = "Book issued successfully!";

        } else {

            $success = "Error issuing book.";

        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Issue Book</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="issue_book.css">
</head>

<body>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-body">

            <h2 class="mb-4">📚 Issue Book</h2>

            <!-- SUCCESS ALERT -->
            <?php if($success != ""){ ?>

                <div id="successAlert" class="alert alert-success">

                    <?php echo $success; ?>

                </div>

            <?php } ?>

            <!-- FORM -->
            <form method="POST">

                <!-- STUDENT NAME -->
                <input type="text"
                name="student"
                class="form-control mb-3"
                placeholder="Student Name"
                required>

                <!-- BOOK SELECT -->
                <select name="book"
                class="form-control mb-3"
                required>

                    <option value="">
                        Select Book
                    </option>

                    <?php

                    $sql = "SELECT * FROM books";
                    $result = $conn->query($sql);

                    while($row = $result->fetch_assoc()){

                    ?>

                    <option value="<?php echo $row['title']; ?>">

                        <?php echo $row['title']; ?>

                    </option>

                    <?php } ?>

                </select>

                <!-- REASON -->
                <textarea
                    name="reason"
                    class="form-control mb-3"
                    placeholder="Reason for issuing the book..."
                    required></textarea>

                <!-- BUTTONS -->
                <div class="d-flex gap-2">

                    <button type="submit"
                    name="issue"
                    class="btn btn-primary">

                        Issue Book

                    </button>

                    <a href="dashboard.php"
                    class="btn btn-secondary">

                        ← Back

                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

<!-- AUTO HIDE SUCCESS -->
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