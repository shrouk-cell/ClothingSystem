<?php
session_start();

// Escape output safely
function escape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

// Check if an order exists
if (
    !isset($_SESSION["pending_order"]) ||
    !is_array($_SESSION["pending_order"])
) {
    header("Location: products.php");
    exit;
}

$order = $_SESSION["pending_order"];

// Validate order structure
$required_fields = [
    "customer_name",
    "address",
    "phone",
    "items",
    "total",
    "created_at"
];

foreach ($required_fields as $field) {
    if (!array_key_exists($field, $order)) {
        http_response_code(400);
        exit("Invalid order information.");
    }
}

if (!is_array($order["items"]) || empty($order["items"])) {
    http_response_code(400);
    exit("Invalid order items.");
}

// Calculate total from order items
$total = 0;

foreach ($order["items"] as $item) {

    if (
        !is_array($item) ||
        !isset($item["name"], $item["price"], $item["quantity"]) ||
        !is_numeric($item["price"]) ||
        !is_numeric($item["quantity"]) ||
        $item["price"] < 0 ||
        $item["quantity"] <= 0
    ) {
        http_response_code(400);
        exit("Invalid product information.");
    }

    $total += (float)$item["price"] * (int)$item["quantity"];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders | Clothing System</title>
</head>
<body>

<main>
    <h1>Order Summary</h1>

    <section>
        <h2>Customer Information</h2>

        <p>
            <strong>Name:</strong>
            <?= escape($order["customer_name"]) ?>
        </p>

        <p>
            <strong>Address:</strong>
            <?= escape($order["address"]) ?>
        </p>

        <p>
            <strong>Phone:</strong>
            <?= escape($order["phone"]) ?>
        </p>

        <p>
            <strong>Order Date:</strong>
            <?= escape($order["created_at"]) ?>
        </p>
    </section>

    <section>
        <h2>Ordered Products</h2>

        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($order["items"] as $item): ?>

                    <?php
                    $price = (float)$item["price"];
                    $quantity = (int)$item["quantity"];
                    $subtotal = $price * $quantity;
                    ?>

                    <tr>
                        <td><?= escape($item["name"]) ?></td>
                        <td><?= number_format($price, 2) ?></td>
                        <td><?= $quantity ?></td>
                        <td><?= number_format($subtotal, 2) ?></td>
                    </tr>

                <?php endforeach; ?>
            </tbody>
        </table>

        <h2>
            Total Amount:
            <?= number_format($total, 2) ?>
        </h2>
    </section>

    <a href="products.php">Continue Shopping</a>
    <a href="index.php">Back to Home</a>

</main>

</body>
</html>