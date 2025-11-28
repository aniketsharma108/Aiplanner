<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "trip";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $profile_image = $_FILES['profile_image'];

    // Validate passwords match
    if ($password !== $confirm_password) {
        header("Location: register.php?success=false&message=Passwords do not match!");
        exit;
    }

    // Hash the password for security
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    // Handle file upload
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($profile_image["name"]);
    $upload_ok = 1;

    // Ensure the uploads directory exists
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    // Validate image file
    $image_file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    if (!in_array($image_file_type, ['jpg', 'jpeg', 'png', 'gif'])) {
        header("Location: register.php?success=false&message=Only JPG, JPEG, PNG & GIF files are allowed.");
        exit;
    }

    if ($upload_ok && move_uploaded_file($profile_image["tmp_name"], $target_file)) {
        // Insert data into the database
        $sql = "INSERT INTO userdb (name, email, password, profile_image) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $username, $email, $hashed_password, $target_file);

        if ($stmt->execute()) {
            header("Location: register.php?success=true");
        } else {
            header("Location: register.php?success=false&message=" . urlencode("Error: " . $stmt->error));
        }
        $stmt->close();
    } else {
        header("Location: register.php?success=false&message=Error uploading file.");
    }
}

$conn->close();
?>
