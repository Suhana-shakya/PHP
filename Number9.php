<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "web");

// Check connection
if (!$conn) {
    die("Connection failed" );
}

// SQL insert using prepared statement
$stmt = $conn->prepare("INSERT INTO books 
(id, title, publisher, author, edition, number_of_page, price, publish_date, isbn) 
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

// Example values (no user input)
$id = 1;
$title = "Database Systems";
$publisher = "McGraw Hill";
$author = "Navathe";
$edition = "5th";
$pages = 600;
$price = 45.99;
$publish_date = "2022-05-10";
$isbn = "9780071234567";

// Bind parameters
$stmt->bind_param("issssisss", 
    $id, 
    $title, 
    $publisher, 
    $author, 
    $edition, 
    $pages, 
    $price, 
    $publish_date, 
    $isbn
);

// Execute
if ($stmt->execute()) {
    echo "Book inserted successfully";
} else {
    echo "Error: " . $stmt->error;
}

// Close
$stmt->close();
$conn->close();
?>