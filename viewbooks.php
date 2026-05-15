<?php
include 'conn.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Books</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS FILE -->
    <link rel="stylesheet" href="viewbooks.css">
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">

        <span class="navbar-brand">📚 Latest Books</span>

        <div class="d-flex gap-2">

            <input type="text" id="searchInput"
            class="form-control form-control-sm"
            placeholder="Search books...">

            <a href="index.php" class="btn btn-outline-light btn-sm">Home</a>
            <a href="login.php" class="btn btn-primary btn-sm">Login</a>

        </div>

    </div>
</nav>

<div class="container mt-4">

    <div class="row">

        <?php
        $sql = "SELECT * FROM books ORDER BY id DESC";
        $result = $conn->query($sql);

        if($result->num_rows > 0){

            while($row = $result->fetch_assoc()){
        ?>

        <!-- BOOK CARD -->
        <div class="col-md-4 mb-4 book-item">

            <div class="card shadow book-card">

                <!-- CLICKABLE IMAGE -->
                <img 
                    src="uploads/<?php echo $row['image']; ?>" 
                    class="book-img clickable"
                    onclick="showBook(
                        '<?php echo $row['title']; ?>',
                        '<?php echo $row['author']; ?>',
                        '<?php echo $row['quantity'] - $row['borrowed']; ?>',
                        this.src
                    )"
                >

                <div class="card-body">

                    <h5><?php echo $row['title']; ?></h5>

                    <p class="text-muted">
                        Author: <?php echo $row['author']; ?>
                    </p>

                    <p>
                        Available: <?php echo $row['quantity'] - $row['borrowed']; ?>
                    </p>

                </div>

            </div>

        </div>

        <?php } } else { ?>

        <h4 class="text-center mt-5">No books available</h4>

        <?php } ?>

    </div>

</div>

<!-- MODAL -->
<div class="modal fade" id="bookModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="modalTitle">Book Info</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body text-center">

        <img id="modalImg" class="img-fluid mb-3 modal-img">

        <p><strong>Author:</strong> <span id="modalAuthor"></span></p>
        <p><strong>Available:</strong> <span id="modalAvailable"></span></p>

      </div>

    </div>
  </div>
</div>

<!-- SEARCH JS -->
<script>
document.getElementById("searchInput").addEventListener("keyup", function() {

    let value = this.value.toLowerCase();
    let books = document.querySelectorAll(".book-item");

    books.forEach(book => {

        let text = book.innerText.toLowerCase();

        book.style.display = text.includes(value) ? "" : "none";
    });

});
</script>

<!-- MODAL JS -->
<script>
function showBook(title, author, available, image){

    document.getElementById("modalTitle").innerText = title;
    document.getElementById("modalAuthor").innerText = author;
    document.getElementById("modalAvailable").innerText = available;
    document.getElementById("modalImg").src = image;

    let modal = new bootstrap.Modal(document.getElementById('bookModal'));
    modal.show();
}
</script>

<!-- BOOTSTRAP JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>