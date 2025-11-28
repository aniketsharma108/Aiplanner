<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Saarthi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #e0f7ff, #73d3ff);
        }
        .container {
            display: flex;
            width: 90%;
            max-width: 850px;
            background-color: #fff;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            flex-direction: row;
        }
        .left-panel {
            flex: 1;
            background: linear-gradient(135deg, #59bce9, #73d3ff);
            color: #fff;
            text-align: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 20px;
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
            background-color: #f8fcff;
        }
        .right-panel h2 {
            color: #59bce9;
            text-align: center;
            margin-bottom: 15px;
        }
        .form-group label {
            color: #59bce9;
        }
        .btn-register {
            background-color: #59bce9;
            color: #fff;
            border: none;
            border-radius: 5px;
            padding: 10px;
            font-weight: bold;
            font-size: 16px;
            width: 100%;
            cursor: pointer;
            transition: 0.3s ease;
        }
        .btn-register:hover {
            background-color: #00bfff;
        }
        .btn-register:active {
            background-color: #1e90ff;
            transform: scale(0.98);
        }
        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
<a href="index.php" class="btn btn-secondary position-absolute top-0 start-0 m-3">Back</a>
<div class="container">
    <div class="left-panel">
        <h2>Welcome Back!</h2>
        <p>Enter your personal details to use all site features.</p>
        <button onclick="window.location.href='login.php'">Sign In</button>
    </div>
    <div class="right-panel">
        <h2>Create an Account</h2>
        <?php
        if (isset($_GET['success']) && $_GET['success'] === 'true') {
            echo "<div class='alert alert-success text-center'>Registration successful! You can now <a href='login.php'>login</a>.</div>";
        } elseif (isset($_GET['success']) && $_GET['success'] === 'false') {
            $message = isset($_GET['message']) ? urldecode($_GET['message']) : "An error occurred.";
            echo "<div class='alert alert-danger text-center'>$message</div>";
        }
        ?>
        <form action="register_process.php" method="POST" enctype="multipart/form-data">
            <div class="form-group mb-3">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" class="form-control" placeholder="Enter your username" required>
            </div>
            <div class="form-group mb-3">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" required>
            </div>
            <div class="form-group mb-3">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" required>
            </div>
            <div class="form-group mb-3">
                <label for="confirm-password">Confirm Password</label>
                <input type="password" id="confirm-password" name="confirm_password" class="form-control" placeholder="Confirm your password" required>
            </div>
            <div class="form-group mb-3">
                <label for="profile-image">Profile Image</label>
                <input type="file" id="profile-image" name="profile_image" class="form-control" accept="image/*" required>
            </div>
            <div class="form-group mb-3">
                <button type="submit" class="btn-register">Register</button>
            </div>
        </form>
        <div class="text-center mt-3">
            Already have an account? <a href="login.php" style="color: #59bce9;">Login</a>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
