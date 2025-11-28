<?php
session_start();

// Check if the response data is available in the session
if (!isset($_SESSION['gemini_response'])) {
    header('Location: index.php'); // Redirect back if no response data
    exit();
}

$responseData = $_SESSION['gemini_response'];
unset($_SESSION['gemini_response']); // Clear the session data
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Trip Plan</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Your Trip Plan</h1>
    </header>
    <main>
        <div class="response-container">
            <h2>Here is your trip plan:</h2>
            <p><?php echo nl2br(htmlspecialchars($responseData)); ?></p>
        </div>
    </main>
    <footer>
        <p>Thank you for using our service!</p>
    </footer>
</body>
</html>