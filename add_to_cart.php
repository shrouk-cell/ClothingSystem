<?php
session_start();
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Method Not Allowed");
}

if (!isset($_SESSION["cart"]) || !is_array($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}

$product_id = filter_input(INPUT_POST, "product_id", FILTER_VALIDATE_INT);
$quantity = filter_input(INPUT_POST, "quantity", FILTER_VALIDATE_INT);

if (!$product_id || $product_id <= 0 || !$quantity || $quantity <= 0 || $quantity > 100) {
    http_response_code(400);
    exit("Invalid product information.");
}

$stmt = mysqli_prepare(
    $conn,
    "SELECT product_id, product_name, price, stock_quantity
     FROM products
     WHERE product_id = ? AND is_active = 1"
);
mysqli_stmt_bind_param($stmt, "i", $product_id);
mysqli_stmt_execute($stmt);
$product = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$product) {
    http_response_code(404);
    exit("Product not found.");
}

if ($quantity > (int)$product["stock_quantity"]) {
    http_response_code(400);
    exit("Requested quantity is not available.");
}

if (isset($_SESSION["cart"][$product_id])) {
    $new_quantity = (int)$_SESSION["cart"][$product_id]["quantity"] + $quantity;

    if ($new_quantity > 100 || $new_quantity > (int)$product["stock_quantity"]) {
        http_response_code(400);
        exit("Requested quantity is not available.");
    }

    $_SESSION["cart"][$product_id]["quantity"] = $new_quantity;
} else {
    $_SESSION["cart"][$product_id] = [
        "product_id" => (int)$product["product_id"],
        "name" => $product["product_name"],
        "price" => (float)$product["price"],
        "quantity" => $quantity
    ];
}

header("Location: cart.php");
exit;
?>