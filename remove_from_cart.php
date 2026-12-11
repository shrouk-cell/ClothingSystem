<?php
session_start();

// Allow POST requests only
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Method Not Allowed");
}

// Check if cart exists
if (!isset($_SESSION["cart"]) || !is_array($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}

// Validate product ID
$product_id = filter_input(INPUT_POST, "product_id", FILTER_VALIDATE_INT);

if (
    $product_id === false ||
    $product_id === null ||
    $product_id <= 0
) {
    http_response_code(400);
    exit("Invalid product ID.");
}

// Check if product exists in cart
if (!array_key_exists($product_id, $_SESSION["cart"])) {
    http_response_code(404);
    exit("Product not found in cart.");
}

// Remove product
unset($_SESSION["cart"][$product_id]);

// Redirect to cart page
header("Location: cart.php");
exit;
?>