<?php
session_start();

function escape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

$message = "";

$allowed_fabrics = [
    "Cotton",
    "Linen",
    "Jeans",
    "Melton",
    "Fleece",
    "Lycra Cotton",
    "Interlock",
    "Poplin",
    "Gabardine",
    "Denim",
    "Crepe",
    "Twill",
    "Canvas",
    "Chiffon",
    "Other"
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $clothing_type = trim($_POST["clothing_type"] ?? "");
    $fabric = trim($_POST["fabric"] ?? "");
    $color = trim($_POST["color"] ?? "");
    $notes = trim($_POST["notes"] ?? "");

    // Validate required fields
    if (
        $clothing_type === "" ||
        $fabric === "" ||
        $color === ""
    ) {
        $message = "Please fill in all required fields.";

    } elseif (
        strlen($clothing_type) > 100 ||
        strlen($color) > 50 ||
        strlen($notes) > 1000
    ) {
        $message = "Some fields exceed the allowed length.";

    } elseif (!in_array($fabric, $allowed_fabrics, true)) {
        $message = "Please select a valid fabric type.";

    } else {

        // Save custom order temporarily
        $_SESSION["custom_order"] = [
            "clothing_type" => $clothing_type,
            "fabric" => $fabric,
            "color" => $color,
            "notes" => $notes,
            "created_at" => date("Y-m-d H:i:s")
        ];

        header("Location: measurements.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Custom Order | Clothing System</title>
</head>
<body>

<main>
    <h1>Create a Custom Clothing Order</h1>

    <?php if ($message !== ""): ?>
        <p role="alert"><?= escape($message) ?></p>
    <?php endif; ?>

    <form action="custom_order.php" method="POST">

        <label for="clothing_type">Clothing Type</label>
        <input
            type="text"
            id="clothing_type"
            name="clothing_type"
            maxlength="100"
            required
        >

        <label for="fabric">Fabric Type</label>
        <select id="fabric" name="fabric" required>
            <option value="">Select Fabric</option>
            <?php foreach ($allowed_fabrics as $option): ?>
                <option value="<?= escape($option) ?>">
                    <?= escape($option) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="color">Color</label>
        <input
            type="text"
            id="color"
            name="color"
            maxlength="50"
            required
        >

        <label for="notes">Additional Notes</label>
        <textarea
            id="notes"
            name="notes"
            maxlength="1000"
        ></textarea>

        <button type="submit">Continue to Measurements</button>

    </form>
</main>

</body>
</html>