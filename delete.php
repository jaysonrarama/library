<?php
include 'conn.php';

$id = $_GET['id'];

$sql = "DELETE FROM books WHERE id='$id'";

if($conn->query($sql)){
    header("Location: dashboard.php");
}
?>