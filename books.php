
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

$sql = "SELECT Book.*, Publisher.Publisher_Name
        FROM Book
        JOIN Publisher
        ON Book.Publisher_ID = Publisher.Publisher_ID
        ORDER BY Book.Book_ID";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Books | University Library</title>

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
            max-width: 1200px;
            margin: auto;
        }

        h1 {
            color: #14243b;
            margin-bottom: 10px;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .actions {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .back {
            color: #14243b;
            text-decoration: none;
            font-weight: bold;
        }

        .add-button {
            background: #14243b;
            color: white;
            padding: 12px 18px;
            border-radius: 7px;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
        }

        .add-button:hover {
            background: #263f63;
        }

        .table-box {
            background: white;
            padding: 20px;
            border-radius: 12px;
            overflow-x: auto;
            box-shadow: 0 5px 20px rgba(20,36,59,0.08);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #e5e9ef;
            font-size: 14px;
        }

        th {
            background: #14243b;
            color: white;
        }

        tr:hover {
            background: #f7f9fc;
        }

        .available {
            color: #21864b;
            font-weight: bold;
        }

        .unavailable {
            color: #c0392b;
            font-weight: bold;
        }

        .edit-button {
            display: inline-block;
            background: #e8efff;
            color: #2456a6;
            padding: 7px 12px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            font-size: 13px;
        }

        .edit-button:hover {
            background: #d5e2ff;
        }
		
		.delete-button {
			background: #ffe8e8;
			color: #c0392b;
			padding: 7px 12px;
			border: none;
			border-radius: 5px;
			cursor: pointer;
			font-weight: bold;
			font-size: 13px;
		}

		.delete-button:hover {
			background: #ffd5d5;
		}
    </style>
</head>

<body>

<div class="container">

    <div class="top">
        <div>
            <h1>Manage Books</h1>
            <p>View all books in the university library.</p>
        </div>

        <div class="actions">
            <a href="add_book.php" class="add-button">+ Add New Book</a>
            <a href="dashboard.php" class="back">← Dashboard</a>
        </div>
    </div>

    <div class="table-box">

        <table>
            <tr>
                <th>ID</th>
                <th>Book Title</th>
                <th>ISBN</th>
                <th>Year</th>
                <th>Category</th>
                <th>Edition</th>
                <th>Publisher</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php if ($result && $result->num_rows > 0): ?>

                <?php while ($book = $result->fetch_assoc()): ?>

                    <tr>
                        <td><?php echo $book["Book_ID"]; ?></td>

                        <td><?php echo htmlspecialchars($book["Title"]); ?></td>

                        <td><?php echo htmlspecialchars($book["ISBN"]); ?></td>

                        <td><?php echo $book["Publication_Year"]; ?></td>

                        <td><?php echo htmlspecialchars($book["Category"]); ?></td>

                        <td><?php echo htmlspecialchars($book["Edition"]); ?></td>

                        <td><?php echo htmlspecialchars($book["Publisher_Name"]); ?></td>

                        <td class="<?php echo strtolower($book["Availability_Status"]); ?>">
                            <?php echo htmlspecialchars($book["Availability_Status"]); ?>
                        </td>

                        <td>
							<a href="edit_book.php?id=<?php echo $book['Book_ID']; ?>"
								class="edit-button">Edit</a>

							<form action="delete_book.php" method="POST"
								  style="display:inline;"
								  onsubmit="return confirm('Are you sure you want to delete this book?');">

								<input type="hidden" name="book_id"
									   value="<?php echo $book['Book_ID']; ?>">

								<button type="submit" class="delete-button">Delete</button>
							</form>
						</td>
                    </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td colspan="9">No books found.</td>
                </tr>

            <?php endif; ?>

        </table>

    </div>

</div>

</body>
</html>
