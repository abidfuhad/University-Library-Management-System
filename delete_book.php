<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $book_id = $_POST["book_id"];

    $stmt = $conn->prepare("DELETE FROM Book WHERE Book_ID = ?");
    $stmt->bind_param("i", $book_id);

    if ($stmt->execute()) {
        header("Location: books.php?deleted=success");
        exit();
    } else {
        echo "Error deleting book: " . $conn->error;
    }

    $stmt->close();
}

$conn->close();
?>