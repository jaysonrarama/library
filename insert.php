<?php
include 'conn.php';

$title = $_POST['title'];
$author = $_POST['author'];
$quantity = $_POST['quantity'];

/* IMAGE */
$imageName = $_FILES['image']['name'];
$tmpName = $_FILES['image']['tmp_name'];

/* MOVE IMAGE TO uploads FOLDER */
move_uploaded_file($tmpName, "uploads/" . $imageName);

/* INSERT */
$sql = "INSERT INTO books(title,author,quantity,image)
        VALUES('$title','$author','$quantity','$imageName')";

if($conn->query($sql)){
    header("Location: dashboard.php");
    exit();
}else{
    echo "Error: " . $conn->error;
}
?>