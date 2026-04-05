<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "web");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Example: delete book with id = 1
$id = 1;

// Prepare the delete statement
$stmt = $conn->prepare("DELETE FROM books WHERE id = ?");

// Bind the parameter (i = integer)
$stmt->bind_param("i", $id);

// Execute
if ($stmt->execute()) {
    echo ($stmt->affected_rows > 0) ? "Book deleted successfully." : "No book found with the given ID.";
} else {
    echo "Error: " . $stmt->error;
}

// Close
$stmt->close();
$conn->close();
?>