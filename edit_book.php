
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

if (!isset($_GET["id"])) {
    header("Location: books.php");
    exit();
}

$book_id = (int) $_GET["id"];

$stmt = $conn->prepare("SELECT * FROM Book WHERE Book_ID = ?");
$stmt->bind_param("i", $book_id);
$stmt->execute();

$result = $stmt->get_result();
$book = $result->fetch_assoc();
$stmt->close();

if (!$book) {
    die("Book not found.");
}

$message = "";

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
        "UPDATE Book
         SET Title = ?, ISBN = ?, Publication_Year = ?,
             Category = ?, Edition = ?, Availability_Status = ?,
             Publisher_ID = ?
         WHERE Book_ID = ?"
    );

    $stmt->bind_param(
        "ssisssii",
        $title,
        $isbn,
        $year,
        $category,
        $edition,
        $status,
        $publisher_id,
        $book_id
    );

    if ($stmt->execute()) {
        header("Location: books.php");
        exit();
    } else {
        $message = "Failed to update book.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Book | University Library</title>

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
            color: #c0392b;
            margin-bottom: 15px;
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

    <h1>Edit Book</h1>
    <p class="subtitle">Update the book information below.</p>

    <?php if ($message != ""): ?>
        <p class="message"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="POST">

        <label>Book Title</label>
        <input type="text" name="title"
               value="<?php echo htmlspecialchars($book["Title"]); ?>" required>

        <label>ISBN</label>
        <input type="text" name="isbn"
               value="<?php echo htmlspecialchars($book["ISBN"]); ?>" required>

        <label>Publication Year</label>
        <input type="number" name="year"
               value="<?php echo $book["Publication_Year"]; ?>"
               min="1000" max="2100" required>

        <label>Category</label>
        <input type="text" name="category"
               value="<?php echo htmlspecialchars($book["Category"]); ?>" required>

        <label>Edition</label>
        <input type="text" name="edition"
               value="<?php echo htmlspecialchars($book["Edition"]); ?>" required>

        <label>Publisher</label>
        <select name="publisher_id" required>

            <?php while ($publisher = $publishers->fetch_assoc()): ?>

                <option value="<?php echo $publisher["Publisher_ID"]; ?>"
                    <?php if ($publisher["Publisher_ID"] == $book["Publisher_ID"]) echo "selected"; ?>>

                    <?php echo htmlspecialchars($publisher["Publisher_Name"]); ?>

                </option>

            <?php endwhile; ?>

        </select>

        <label>Availability Status</label>
        <select name="status" required>
            <option value="Available"
                <?php if ($book["Availability_Status"] == "Available") echo "selected"; ?>>
                Available
            </option>

            <option value="Unavailable"
                <?php if ($book["Availability_Status"] == "Unavailable") echo "selected"; ?>>
                Unavailable
            </option>
        </select>

        <button type="submit">Update Book</button>

    </form>

    <a href="books.php" class="back">← Back to Books</a>

</div>

</body>
</html>
