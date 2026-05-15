<?php
session_start();
include 'conn.php';

$loginErr = "";

if(isset($_POST['login'])){

    $emailAdd = $_POST['emailAdd'];
    $password = md5($_POST['password']); // IMPORTANT

    $sql = "SELECT * FROM users WHERE emailAdd='$emailAdd' AND password='$password'";
    $result = $conn->query($sql);

    if($result && $result->num_rows > 0){

        $row = $result->fetch_assoc();

        $_SESSION['emailAdd'] = $row['emailAdd'];
        $_SESSION['name'] = $row['firstName'];
        $_SESSION['role'] = $row['role'];

        // ROLE BASED REDIRECT
        if($row['role'] == "admin"){
            header("Location: admin_dashboard.php");
        } else {
            header("Location: dashboard.php");
        }

        exit();

    } else {
        $loginErr = "Invalid Email or Password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="login.css">
</head>

<body>

<div class="container">

    <div class="card">

        <div class="top-image">
            <img src="image/bgs.png" style="width:120px;">
        </div>

        <h2 style="text-align:center;">Login</h2>

        <form method="POST">

            <input type="email" name="emailAdd" placeholder="Email" required>

            <input type="password" name="password" placeholder="Password" required>

            <!-- ADMIN FORM OPTION -->
            <p style="text-align:center;">Login as:</p>
        

            <br><br>

            <input type="submit" name="login" value="Login" class="btn">

        </form>

        <p class="error"><?php echo $loginErr; ?></p>

        <p style="text-align:center;">
            <a href="register.php">Create account</a>
        </p>

    </div>

</div>

</body>
</html>