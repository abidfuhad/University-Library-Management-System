
<?php
session_start();
include "db.php";

$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    $stmt = $conn->prepare(
        "SELECT User_ID, Username, Password FROM Users WHERE Username = ?"
    );

    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user["Password"])) {
            session_regenerate_id(true);

            $_SESSION["user_id"] = $user["User_ID"];
            $_SESSION["username"] = $user["Username"];

            header("Location: dashboard.php");
			exit();
        } else {
            $message = "Invalid username or password!";
            $message_type = "error";
        }
    } else {
        $message = "Invalid username or password!";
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

    <title>Login | University Library</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background: #f1f4f9;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .login-card {
            background: white;
            width: 100%;
            max-width: 420px;
            padding: 40px;
            border-radius: 14px;
            box-shadow: 0 8px 30px rgba(20, 36, 59, 0.10);
        }

        .logo {
			color: #14243b;
			font-size: 25px;
			font-weight: 800;
			letter-spacing: -0.5px;
			margin-bottom: 25px;
		}

        h2 {
            color: #14243b;
            font-size: 25px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #7b8493;
            font-size: 14px;
            margin-bottom: 30px;
        }

        label {
            display: block;
            color: #26364b;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #dce2eb;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
            margin-bottom: 20px;
        }

        input:focus {
            border-color: #263f63;
            box-shadow: 0 0 0 3px rgba(38, 63, 99, 0.10);
        }

        button {
            width: 100%;
            padding: 14px;
            background: #14243b;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        button:hover {
            background: #263f63;
        }

        .message {
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 7px;
            font-size: 13px;
        }

        .success {
			background: #e8f7ee;
			color: #21864b;
		}

        .register-link {
            text-align: center;
            margin-top: 25px;
            color: #7b8493;
            font-size: 14px;
        }

        .register-link a {
            color: #14243b;
            font-weight: bold;
            text-decoration: none;
        }

        .register-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="login-card">

        <div class="logo">University Library</div>

        <h2>Welcome Back</h2>
        <p class="subtitle">Sign in to your University Library account</p>

        <?php if ($message != ""): ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <label>Username</label>
            <input
                type="text"
                name="username"
                placeholder="Enter your username"
                required
            >

            <label>Password</label>
            <input
                type="password"
                name="password"
                placeholder="Enter your password"
                required
            >

            <button type="submit">Sign In</button>

        </form>

        <div class="register-link">
            Don't have an account?
            <a href="register.php">Create Account</a>
        </div>

    </div>

</body>
</html>
