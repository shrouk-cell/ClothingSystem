<?php
require_once "db.php";

function escape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

$search_query = trim($_GET["q"] ?? "");
$products = [];
$message = "";

if ($search_query === "") {

    $message = "Please enter a product name to search.";

} elseif (strlen($search_query) > 100) {

    $message = "Search text is too long.";

} else {

    $search_term = "%" . $search_query . "%";

    $sql = "SELECT product_id, product_name, description, price
            FROM products
            WHERE product_name LIKE ?
            OR description LIKE ?
            ORDER BY product_name ASC";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {

        error_log("Search prepare failed: " . mysqli_error($conn));
        http_response_code(500);
        $message = "Unable to perform search right now.";

    } else {

        mysqli_stmt_bind_param(
            $stmt,
            "ss",
            $search_term,
            $search_term
        );

        if (!mysqli_stmt_execute($stmt)) {

            error_log("Search execution failed: " . mysqli_stmt_error($stmt));
            http_response_code(500);
            $message = "Unable to perform search right now.";

        } else {

            $result = mysqli_stmt_get_result($stmt);

            if ($result) {
                while ($product = mysqli_fetch_assoc($result)) {
                    $products[] = $product;
                }

                mysqli_free_result($result);
            }
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Products | Clothing System</title>
</head>
<body>

<main>
    <h1>Search Products</h1>

    <form action="search.php" method="GET">

        <label for="q">Product Name</label>

        <input
            type="search"
            id="q"
            name="q"
            maxlength="100"
            value="<?= escape($search_query) ?>"
            placeholder="Search for products..."
            required
        >

        <button type="submit">Search</button>

    </form>

    <?php if ($message !== ""): ?>

        <p role="status"><?= escape($message) ?></p>

    <?php elseif (empty($products)): ?>

        <p>No matching products found.</p>

    <?php else: ?>

        <section aria-label="Search results">

            <h2>Search Results</h2>

            <?php foreach ($products as $product): ?>

                <article>

                    <h3>
                        <?= escape($product["product_name"]) ?>
                    </h3>

                    <p>
                        <?= escape($product["description"] ?? "") ?>
                    </p>

                    <p>
                        Price:
                        <?= number_format((float)$product["price"], 2) ?>
                    </p>

                    <form action="add_to_cart.php" method="POST">

                        <input
                            type="hidden"
                            name="product_id"
                            value="<?= (int)$product["product_id"] ?>"
                        >

                        <input
                            type="hidden"
                            name="name"
                            value="<?= escape($product["product_name"]) ?>"
                        >

                        <input
                            type="hidden"
                            name="price"
                            value="<?= escape($product["price"]) ?>"
                        >

                        <label for="quantity_<?= (int)$product["product_id"] ?>">
                            Quantity
                        </label>

                        <input
                            type="number"
                            id="quantity_<?= (int)$product["product_id"] ?>"
                            name="quantity"
                            min="1"
                            max="100"
                            value="1"
                            required
                        >

                        <button type="submit">Add to Cart</button>

                    </form>

                </article>

            <?php endforeach; ?>

        </section>

    <?php endif; ?>

</main>

</body>
</html>