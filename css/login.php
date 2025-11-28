<?php
session_start(); // Start session

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "trip";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Prepare SQL query
    $sql = "SELECT * FROM userdb WHERE email = ?";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("s", $email);

        if ($stmt->execute()) {
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $user = $result->fetch_assoc();

                if (password_verify($password, $user['password'])) {
                    $_SESSION['username'] = $user['name']; // Store username in session
                    $_SESSION['email'] = $user['email']; // Store email in session

                    echo "<script>
                        alert('Successfully logged in!');
                        window.location.href = 'index.php'; // Redirect to index page
                    </script>";
                    exit();
                } else {
                    echo "<script>alert('Invalid password!');</script>";
                }
            } else {
                echo "<script>alert('Invalid email or password!');</script>";
            }
        } else {
            echo "Error executing query: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Error preparing statement: " . $conn->error;
    }
}
$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Saarthi</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Styling remains the same as before */
        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #ffffff, #73d3ff);
        }
        .container {
            display: flex;
            width: 90%;
            max-width: 700px;
            background-color: #fff;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }
        .left-panel {
            flex: 1;
            background: linear-gradient(135deg, #59bce9, #73d3ff);
            background-size: cover;
            background-position: center;
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 30px;
        }
        .left-panel h2 {
            font-size: 2rem;
            margin-bottom: 20px;
        }
        .left-panel p {
            margin-bottom: 30px;
            line-height: 1.5;
        }
        .left-panel button {
            padding: 12px 25px;
            background-color: #fff;
            color: #59bce9;
            border: 2px solid #fff;
            border-radius: 20px;
            cursor: pointer;
            font-weight: bold;
            font-size: 16px;
            transition: 0.3s ease;
        }
        .left-panel button:hover {
            background-color: #59bce9;
            color: #fff;
        }
        .right-panel {
            flex: 1.5;
            padding: 30px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background-color: #f0f0f075;
        }
        .right-panel h2 {
            color: #59bce9;
            text-align: center;
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            font-size: 14px;
            color: #59bce9;
        }
        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .form-group button {
        width: 100%;
        padding: 10px;
        background-color: #59bce9; /* Default color */
        color: #fff;
        border: none;
        border-radius: 5px;
        font-weight: bold;
        transition: background-color 0.3s ease, transform 0.1s ease; /* Smooth transition */
    }

    .form-group button:hover {
        background-color: #00bfff; /* Deep sky blue when hovered */
    }

    .form-group button:active {
        background-color: #59bce9; /* Dimmed blue when clicked */
        transform: scale(0.98); /* Optional press effect */
    }


        .extra-options {
            text-align: center;
            margin-top: 20px;
        }
        .extra-options a {
            color: #59bce9;
            text-decoration: none;
            font-weight: bold;
        }
        .extra-options a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <a href="index.php" class="btn btn-secondary position-absolute top-0 start-0 m-3">Back</a>
    <div class="container">
        <!-- Left Panel -->
        <div class="left-panel">
            <h2>Welcome Back!</h2>
            <p>To continue your journey, please login to your account.</p>
            <button onclick="window.location.href='register.php'">Register</button>
        </div>

        <!-- Right Panel -->
        <div class="right-panel">
            <h2>Login</h2>
            <form action="" method="POST">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" required>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </div>
            </form>
            <div class="extra-options">
                <p>Don't have an account? <a href="register.php">Register here</a></p>
                <a href="#" class="forgot-password">Forgot Password?</a>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
