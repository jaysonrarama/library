<?php
include 'conn.php';

$firstName = $lastName = $mobileNo = $emailAdd = "";

if(isset($_POST['register'])){

    $firstName = trim($_POST['firstName']);
    $lastName  = trim($_POST['lastName']);
    $mobileNo  = trim($_POST['mobileNo']);
    $emailAdd  = trim($_POST['emailAdd']);
    $passwordRaw = $_POST['password'];

    if(empty($firstName) || empty($lastName) || empty($emailAdd) || empty($passwordRaw)){
        echo "<script>alert('Please fill all required fields');</script>";
    } else {

        $password = md5($passwordRaw);

        $sql = "INSERT INTO users(firstName,lastName,mobileNo,emailAdd,password)
                VALUES('$firstName','$lastName','$mobileNo','$emailAdd','$password')";

        if($conn->query($sql)){
            echo "<script>
                alert('Registered Successfully');
                window.location='index.php';
            </script>";
        } else {
            echo "<script>alert('Database error: ".$conn->error."');</script>";
        }
    }
}
?>

<link rel="stylesheet" href="register.css">

<div class="container">

    <div class="form-card">
        <h2>SIGNUP</h2>
        <div class="top-image">
        <img src="image/bgs.png" style="width:120px;">
</div>

        <form method="post">

            <input type="text" name="firstName" placeholder="First Name" value="<?php echo $firstName; ?>" required>

            <input type="text" name="lastName" placeholder="Last Name" value="<?php echo $lastName; ?>" required>

            <input type="text" name="mobileNo" placeholder="Mobile Number" value="<?php echo $mobileNo; ?>">

            <input type="email" name="emailAdd" placeholder="Email" value="<?php echo $emailAdd; ?>" required>

            <input type="password" name="password" placeholder="Password" required>

            <input type="submit" name="register" value="SIGN UP" class="signup-btn">
             <a href="login.php" class="btn btn-outline-light btn-sm">
                sign in
            </a>
            

        </form>
    </div>

</div>