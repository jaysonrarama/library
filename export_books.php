<?php
include 'conn.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="books.csv"');

$output = fopen("php://output", "w");

fputcsv($output, ['ID', 'Title', 'Author', 'Quantity', 'Date']);

$sql = "SELECT id, title, author, quantity, created_at FROM books";
$result = $conn->query($sql);

while($row = $result->fetch_assoc()){

    fputcsv($output, [
        $row['id'],
        $row['title'],
        $row['author'],
        $row['quantity'],
      date('Y-m-d H:i:s', strtotime($row['created_at']))
    ]);
}

fclose($output);
exit;
?>