<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "web");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// SQL query to select all books
$sql = "SELECT id, title, publisher, author, edition, number_of_page, price, publish_date, isbn FROM books";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Output data as a table
    echo "<table border='1' cellpadding='5' cellspacing='0'>";
    echo "<tr>
            <th>ID</th>
            <th>Title</th>
            <th>Publisher</th>
            <th>Author</th>
            <th>Edition</th>
            <th>Pages</th>
            <th>Price</th>
            <th>Publish Date</th>
            <th>ISBN</th>
          </tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".$row['id']."</td>
                <td>".$row['title']."</td>
                <td>".$row['publisher']."</td>
                <td>".$row['author']."</td>
                <td>".$row['edition']."</td>
                <td>".$row['number_of_page']."</td>
                <td>".$row['price']."</td>
                <td>".$row['publish_date']."</td>
                <td>".$row['isbn']."</td>
              </tr>";
    }

    echo "</table>";
} else {
    echo "No books found.";
}

$conn->close();
?>