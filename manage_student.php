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
    <title>Manage Students</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="manage_student.css">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-body">

            <!-- HEADER -->
            <div class="d-flex justify-content-between align-items-center mb-3">

                <h2>👨‍🎓 Manage Students</h2>

            
                <a href="admin_dashboard.php" class="btn btn-secondary">
                    ⬅ Back
                </a>

            </div>

            <!-- SEARCH BOX -->
            <input type="text" id="searchInput" class="form-control mb-3" placeholder="🔍 Search student...">

            <table class="table table-bordered text-center" id="studentTable">

                <tr class="table-dark">
                    <th>ID</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Email</th>
                </tr>

                <?php
                $sql = "SELECT * FROM users";
                $result = $conn->query($sql);

                while($row = $result->fetch_assoc()){
                ?>

                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['firstName']; ?></td>
                    <td><?php echo $row['lastName']; ?></td>
                    <td><?php echo $row['emailAdd']; ?></td>
                </tr>

                <?php } ?>

            </table>

        </div>

    </div>

</div>

<!-- JS SEARCH FUNCTION -->
<script>
document.getElementById("searchInput").addEventListener("keyup", function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll("#studentTable tr");

    for(let i = 1; i < rows.length; i++){
        let text = rows[i].innerText.toLowerCase();

        if(text.includes(filter)){
            rows[i].style.display = "";
        } else {
            rows[i].style.display = "none";
        }
    }
});
</script>

</body>
</html>