<?php
session_start();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION["username"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | University Library</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f4f9;
            min-height: 100vh;
        }

        .navbar {
            background: #14243b;
            color: white;
            padding: 22px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar h2 {
            font-size: 22px;
        }

        .logout {
            background: white;
            color: #14243b;
            padding: 10px 18px;
            border-radius: 7px;
            text-decoration: none;
            font-weight: bold;
        }

        .container {
            max-width: 1000px;
            margin: 60px auto;
            padding: 20px;
        }

        .welcome {
            margin-bottom: 35px;
        }

        .welcome h1 {
            color: #14243b;
            margin-bottom: 10px;
        }

        .welcome p {
            color: #7b8493;
        }

        .dashboard-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(20, 36, 59, 0.08);
        }

        .dashboard-card h2 {
            color: #14243b;
            margin-bottom: 15px;
        }

        .manage-btn {
            display: inline-block;
            background: #14243b;
            color: white;
            padding: 13px 22px;
            border-radius: 7px;
            text-decoration: none;
            margin-top: 15px;
        }

        .manage-btn:hover {
            background: #263f63;
        }
    </style>
</head>

<body>

    <div class="navbar">
        <h2>University Library</h2>
        <a href="logout.php" class="logout">Logout</a>
    </div>

    <div class="container">

        <div class="welcome">
            <h1>Welcome, <?php echo htmlspecialchars($username); ?>!</h1>
            <p>Welcome to the University Library Management System.</p>
        </div>

        <div class="dashboard-card">
            <h2>Dashboard</h2>
            <p>Manage your library books from here.</p>

            <a href="books.php" class="manage-btn">Manage Books</a>
        </div>

    </div>
<script>
    window.addEventListener("pageshow", function(event) {
        if (event.persisted) {
            window.location.replace("login.php");
        }
    });
</script>
</body>
</html>