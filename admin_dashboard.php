<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();

require_once "db.php";

// Check if the user is logged in
if (
    !isset($_SESSION["user"]) ||
    !is_array($_SESSION["user"])
) {
    header("Location: login.php");
    exit;
}

// Check admin permissions
if (($_SESSION["user"]["role"] ?? "") !== "admin") {
    http_response_code(403);
    exit("Access denied. You do not have permission to access this page.");
}

// Get pending orders count from the database
$pending_orders_count = 0;
$pending_custom_orders_count = 0;
$result = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM orders WHERE status = 'Pending'"
);

if ($result) {
    $row = mysqli_fetch_assoc($result);
    $pending_orders_count = (int)($row["total"] ?? 0);
}
$custom_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM custom_orders WHERE status IN ('Pending', 'Awaiting Price Confirmation')");
if ($custom_result) {
    $custom_row = mysqli_fetch_assoc($custom_result);
    $pending_custom_orders_count = (int)($custom_row["total"] ?? 0);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Clothing System</title>
</head>
<body>

    <main>
        <h1>Admin Dashboard</h1>

        <section>
            <h2>Orders Overview</h2>

            <p>Pending Product Orders: <?= (int) $pending_orders_count ?></p>
            <p>Pending Custom Orders: <?= (int) $pending_custom_orders_count ?></p>
        </section>

        <nav>
            <a href="products.php">Manage Products</a>
            <a href="orders.php">View All Orders</a>
            <a href="index.php">Back to Home</a>
            <a href="logout.php">Logout</a>
        </nav>
    </main>

</body>
</html>