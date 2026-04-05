<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "web");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Example: Update the book with id = 1
$id = 1;  // Book ID to update
$title = "Database Systems Updated";
$publisher = "McGraw Hill Education";
$author = "Navathe";
$edition = "6th";
$pages = 650;
$price = 50.00;
$publish_date = "2023-03-01";
$isbn = "9780071234567";

// Prepare the update statement
$stmt = $conn->prepare("UPDATE books SET 
    title = ?, 
    publisher = ?, 
    author = ?, 
    edition = ?, 
    number_of_page = ?, 
    price = ?, 
    publish_date = ?, 
    isbn = ? 
    WHERE id = ?");

// Bind parameters (types: s = string, i = integer, d = double)
$stmt->bind_param(
    "ssssidsii", // 9 types
    $title, $publisher, $author, $edition, $pages, $price, $publish_date, $isbn, $id
);

// Execute
if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo "Book updated successfully.";
    } else {
        echo "No book found with the given ID or no changes made.";
    }
} else {
    echo "Error: " . $stmt->error;
}

// Close
$stmt->close();
$conn->close();
?>