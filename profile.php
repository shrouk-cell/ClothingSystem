<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION["user"]) || !is_array($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION["user"];

// Get user information safely
$full_name = htmlspecialchars($user["full_name"] ?? "", ENT_QUOTES, "UTF-8");
$email = htmlspecialchars($user["email"] ?? "", ENT_QUOTES, "UTF-8");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile | Clothing System</title>
</head>
<body>

    <main>
        <h1>My Profile</h1>

        <section>
            <h2>Account Information</h2>

            <p>
                <strong>Full Name:</strong>
                <?= $full_name ?>
            </p>

            <p>
                <strong>Email:</strong>
                <?= $email ?>
            </p>
        </section>

        <a href="index.php">Back to Home</a>
        <a href="logout.php">Logout</a>
    </main>

</body>
</html>