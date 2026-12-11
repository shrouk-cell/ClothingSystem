<?php
session_start();

function escape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

// Check if cart is valid and not empty
if (
    !isset($_SESSION["cart"]) ||
    !is_array($_SESSION["cart"]) ||
    empty($_SESSION["cart"])
) {
    header("Location: cart.php");
    exit;
}

$cart = $_SESSION["cart"];
$total = 0;

// Validate cart items and calculate total
foreach ($cart as $item) {

    if (
        !is_array($item) ||
        !isset($item["name"], $item["price"], $item["quantity"]) ||
        !is_numeric($item["price"]) ||
        !is_numeric($item["quantity"]) ||
        $item["price"] < 0 ||
        $item["quantity"] <= 0
    ) {
        http_response_code(400);
        exit("Invalid cart information.");
    }

    $total += (float)$item["price"] * (int)$item["quantity"];
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $customer_name = trim($_POST["customer_name"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $phone = trim($_POST["phone"] ?? "");

    if (
        $customer_name === "" ||
        $address === "" ||
        $phone === ""
    ) {
        $message = "Please fill in all required fields.";

    } elseif (strlen($customer_name) > 100 || strlen($address) > 500) {
        $message = "Some information is too long.";

    } elseif (!preg_match('/^[0-9+\-\s()]{7,20}$/', $phone)) {
        $message = "Please enter a valid phone number.";

    } else {

        $_SESSION["pending_order"] = [
            "customer_name" => $customer_name,
            "address" => $address,
            "phone" => $phone,
            "items" => $cart,
            "total" => $total,
            "created_at" => date("Y-m-d H:i:s")
        ];

        header("Location: order_summary.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | Clothing System</title>
</head>
<body>

<main>
    <h1>Checkout</h1>

    <h2>Order Summary</h2>

    <p>Total Amount: <?= number_format($total, 2) ?></p>

    <?php if ($message !== ""): ?>
        <p role="alert"><?= escape($message) ?></p>
    <?php endif; ?>

    <form method="POST" action="checkout.php">

        <label for="customer_name">Full Name</label>
        <input
            type="text"
            id="customer_name"
            name="customer_name"
            maxlength="100"
            required
        >

        <label for="address">Delivery Address</label>
        <textarea
            id="address"
            name="address"
            maxlength="500"
            required
        ></textarea>

        <label for="phone">Phone Number</label>
        <input
            type="tel"
            id="phone"
            name="phone"
            maxlength="20"
            required
        >

        <button type="submit">Confirm Order</button>

    </form>

    <a href="cart.php">Back to Cart</a>
</main>

</body>
</html>