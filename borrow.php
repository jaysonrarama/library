<?php
include 'conn.php';

if(isset($_GET['id'])){

    $id = $_GET['id'];

    // check current data
    $sql = "SELECT * FROM books WHERE id=$id";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();

    if($row){

        $quantity = $row['quantity'];
        $borrowed = $row['borrowed'];

        // check kung may available pa
        if($borrowed < $quantity){

            $sql2 = "UPDATE books 
                     SET borrowed = borrowed + 1 
                     WHERE id=$id";

            $conn->query($sql2);

            header("Location: dashboard.php");
            exit();

        } else {
            echo "<script>
                    alert('No more available books to borrow');
                    window.location='dashboard.php';
                  </script>";
        }

    } else {
        echo "Book not found!";
    }

} else {
    header("Location: dashboard.php");
    exit();
}
?>