<?php
session_start();

function escape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

if (!isset($_SESSION["custom_order"]) || !is_array($_SESSION["custom_order"])) {
    header("Location: custom_order.php");
    exit;
}

$order = $_SESSION["custom_order"];
$typeText = strtolower(trim(($order["clothing_type"] ?? "") . " " . ($order["fabric"] ?? "")));

if (strpos($typeText, "jean") !== false || strpos($typeText, "pant") !== false || strpos($typeText, "trouser") !== false) {
    $sectionTitle = "Pants Measurements";
    $measurement_fields = [
        "waist" => "Waist Circumference",
        "hips" => "Hip Circumference",
        "inseam" => "Inside Leg Length",
        "outseam" => "Outside Leg Length",
        "thigh" => "Thigh Circumference",
        "knee" => "Knee Circumference",
        "ankle" => "Ankle Circumference"
    ];
} elseif (strpos($typeText, "dress") !== false) {
    $sectionTitle = "Dress Measurements";
    $measurement_fields = [
        "shoulder" => "Shoulder Width",
        "chest" => "Bust / Chest Circumference",
        "waist" => "Waist Circumference",
        "hips" => "Hip Circumference",
        "sleeve" => "Sleeve Length",
        "length" => "Dress Length"
    ];
} else {
    $sectionTitle = "Upper Body Measurements";
    $measurement_fields = [
        "shoulder" => "Shoulder Width",
        "chest" => "Chest Circumference",
        "waist" => "Waist Circumference",
        "sleeve" => "Sleeve Length",
        "length" => "Clothing Length",
        "arm" => "Arm Circumference"
    ];
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $measurements = [];
    $valid = true;

    foreach ($measurement_fields as $field => $label) {
        $value = trim($_POST[$field] ?? "");
        if ($value === "" || !is_numeric($value)) {
            $valid = false;
            break;
        }

        $number = (float)$value;
        if (!is_finite($number) || $number <= 0 || $number > 500) {
            $valid = false;
            break;
        }

        $measurements[$field] = $number;
    }

    if (!$valid) {
        $message = "Please enter all displayed measurements using valid values in centimeters.";
    } else {
        $_SESSION["custom_order"]["measurements"] = $measurements;
        header("Location: upload_design.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Measurements | Clothing System</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; color: #222; margin: 0; }
        main { max-width: 680px; margin: 40px auto; padding: 28px; background: #fff; border-radius: 12px; box-shadow: 0 4px 16px rgba(0,0,0,.08); }
        h1 { margin-top: 0; text-align: center; }
        .hint { text-align: center; color: #666; }
        label { display: block; margin: 16px 0 7px; font-weight: bold; }
        input { width: 100%; box-sizing: border-box; padding: 12px; border: 1px solid #ccc; border-radius: 7px; }
        button { width: 100%; margin-top: 24px; padding: 14px; border: 0; border-radius: 7px; background: #222; color: #fff; font-size: 16px; cursor: pointer; }
        .error { color: #b00020; }
        @media (max-width: 600px) { main { margin: 18px 12px; padding: 20px; } }
    </style>
</head>
<body>
<main>
    <h1><?= escape($sectionTitle) ?></h1>
    <p class="hint">Enter only the measurements needed for this clothing type, in centimeters (cm).</p>

    <?php if ($message !== ""): ?>
        <p class="error" role="alert"><?= escape($message) ?></p>
    <?php endif; ?>

    <form action="measurements.php" method="POST">
        <?php foreach ($measurement_fields as $field => $label): ?>
            <label for="<?= escape($field) ?>"><?= escape($label) ?> (cm)</label>
            <input
                type="number"
                id="<?= escape($field) ?>"
                name="<?= escape($field) ?>"
                min="0.1"
                max="500"
                step="0.1"
                value="<?= escape($_POST[$field] ?? "") ?>"
                required
            >
        <?php endforeach; ?>
        <button type="submit">Continue to Design Upload</button>
    </form>
</main>
</body>
</html>
