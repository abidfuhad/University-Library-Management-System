
<?php
session_start();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

include "db.php";

$message = "";
$message_type = "";

$publishers = $conn->query(
    "SELECT Publisher_ID, Publisher_Name FROM Publisher ORDER BY Publisher_Name"
);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST["title"]);
    $isbn = trim($_POST["isbn"]);
    $year = (int) $_POST["year"];
    $category = trim($_POST["category"]);
    $edition = trim($_POST["edition"]);
    $status = $_POST["status"];
    $publisher_id = (int) $_POST["publisher_id"];

    $stmt = $conn->prepare(
        "INSERT INTO Book
        (Title, ISBN, Publication_Year, Category, Edition, Availability_Status, Publisher_ID)
        VALUES (?, ?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "ssisssi",
        $title,
        $isbn,
        $year,
        $category,
        $edition,
        $status,
        $publisher_id
    );

    if ($stmt->execute()) {
        $message = "Book added successfully!";
        $message_type = "success";
    } else {
        $message = "Failed to add book. Please check the information.";
        $message_type = "error";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Book | University Library</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f4f9;
            padding: 30px;
        }

        .container {
            max-width: 600px;
            margin: 30px auto;
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(20,36,59,0.08);
        }

        h1 {
            color: #14243b;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #7b8493;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #26364b;
            font-weight: bold;
            font-size: 14px;
        }

        input, select {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #dce2eb;
            border-radius: 7px;
            font-size: 14px;
        }

        button {
            width: 100%;
            padding: 14px;
            background: #14243b;
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #263f63;
        }

        .message {
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 7px;
            font-size: 14px;
        }

        .success {
            background: #e8f7ee;
            color: #21864b;
        }

        .error {
            background: #fff0f0;
            color: #c0392b;
        }

        .back {
            display: inline-block;
            margin-top: 20px;
            color: #14243b;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Add New Book</h1>
    <p class="subtitle">Enter the book information below.</p>

    <?php if ($message != ""): ?>
        <div class="message <?php echo $message_type; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <label>Book Title</label>
        <input type="text" name="title" required>

        <label>ISBN</label>
        <input type="text" name="isbn" required>

        <label>Publication Year</label>
        <input type="number" name="year" min="1000" max="2100" required>

        <label>Category</label>
        <input type="text" name="category" required>

        <label>Edition</label>
        <input type="text" name="edition" required>

        <label>Publisher</label>
        <select name="publisher_id" required>
            <option value="">Select Publisher</option>

            <?php while ($publisher = $publishers->fetch_assoc()): ?>
                <option value="<?php echo $publisher["Publisher_ID"]; ?>">
                    <?php echo htmlspecialchars($publisher["Publisher_Name"]); ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Availability Status</label>
        <select name="status" required>
            <option value="Available">Available</option>
            <option value="Unavailable">Unavailable</option>
        </select>

        <button type="submit">Add Book</button>

    </form>

    <a href="books.php" class="back">← Back to Books</a>

</div>

</body>
</html>
