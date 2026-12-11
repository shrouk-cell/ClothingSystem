<?php
session_start();

// Initialize cart safely
if (!isset($_SESSION["cart"]) || !is_array($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}

$cart = $_SESSION["cart"];
$total = 0;

function escape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart | Clothing System</title>
</head>
<body>

<main>
    <h1>Shopping Cart</h1>

    <?php if (empty($cart)): ?>

        <p>Your shopping cart is empty.</p>
        <a href="products.php">Continue Shopping</a>

    <?php else: ?>

        <table>
            <thead>
                <tr>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

            <?php foreach ($cart as $product_id => $item): ?>

                <?php
                if (!is_array($item)) {
                    continue;
                }

                $name = $item["name"] ?? "Unknown Product";
                $price = $item["price"] ?? 0;
                $quantity = $item["quantity"] ?? 0;

                if (
                    !is_numeric($price) ||
                    !is_numeric($quantity) ||
                    $price < 0 ||
                    $quantity <= 0
                ) {
                    continue;
                }

                $price = (float)$price;
                $quantity = (int)$quantity;

                $subtotal = $price * $quantity;
                $total += $subtotal;
                ?>

                <tr>
                    <td><?= escape($name) ?></td>

                    <td><?= number_format($price, 2) ?></td>

                    <td><?= $quantity ?></td>

                    <td><?= number_format($subtotal, 2) ?></td>

                    <td>
                        <form action="remove_from_cart.php" method="POST">
                            <input
                                type="hidden"
                                name="product_id"
                                value="<?= escape($product_id) ?>"
                            >

                            <button type="submit">Remove</button>
                        </form>
                    </td>
                </tr>

            <?php endforeach; ?>

            </tbody>
        </table>

        <h2>
            Total:
            <?= number_format($total, 2) ?>
        </h2>

        <a href="products.php">Continue Shopping</a>
        <a href="checkout.php">Proceed to Checkout</a>

    <?php endif; ?>

</main>

</body>
</html>