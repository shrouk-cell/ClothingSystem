<?php
session_start();

// Make sure a custom order exists
if (
    !isset($_SESSION["custom_order"]) ||
    !is_array($_SESSION["custom_order"])
) {
    header("Location: custom_order.php");
    exit;
}

$message = "";

$upload_directory = __DIR__ . "/uploads/";
$max_file_size = 5 * 1024 * 1024;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (
        !isset($_FILES["design"]) ||
        !is_array($_FILES["design"])
    ) {
        $message = "Please select an image.";

    } else {

        $file = $_FILES["design"];

        if ($file["error"] !== UPLOAD_ERR_OK) {

            $message = "File upload failed. Please try again.";

        } elseif (
            !isset($file["size"]) ||
            $file["size"] <= 0 ||
            $file["size"] > $max_file_size
        ) {

            $message = "Image size must be between 1 byte and 5 MB.";

        } else {

            // Verify actual image content
            $image_info = @getimagesize($file["tmp_name"]);

            if ($image_info === false) {

                $message = "The uploaded file is not a valid image.";

            } else {

                // Verify MIME type using Fileinfo
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime_type = $finfo->file($file["tmp_name"]);

                $allowed_types = [
                    "image/jpeg" => "jpg",
                    "image/png" => "png",
                    "image/webp" => "webp"
                ];

                if (
                    !isset($allowed_types[$mime_type]) ||
                    $image_info["mime"] !== $mime_type
                ) {

                    $message = "Only JPG, PNG, and WEBP images are allowed.";

                } else {

                    if (
                        !is_dir($upload_directory) &&
                        !mkdir($upload_directory, 0755, true)
                    ) {
                        $message = "Unable to prepare upload directory.";

                    } else {

                        $file_name = bin2hex(random_bytes(16))
                            . "." . $allowed_types[$mime_type];

                        $destination = $upload_directory . $file_name;

                        if (
                            move_uploaded_file(
                                $file["tmp_name"],
                                $destination
                            )
                        ) {

                            // Save relative path temporarily
                            $_SESSION["custom_order"]["design"] =
                                "uploads/" . $file_name;

                            header("Location: custom_order.php");
                            exit;

                        } else {

                            $message = "Unable to save the uploaded image.";

                        }
                    }
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Design | Clothing System</title>
</head>
<body>

<main>
    <h1>Upload Your Design</h1>

    <p>Upload a JPG, PNG, or WEBP image. Maximum size: 5 MB.</p>

    <?php if ($message !== ""): ?>
        <p role="alert">
            <?= htmlspecialchars($message, ENT_QUOTES, "UTF-8") ?>
        </p>
    <?php endif; ?>

    <form action="upload_design.php" method="POST" enctype="multipart/form-data">

        <label for="design">Choose Design Image</label>

        <input
            type="file"
            id="design"
            name="design"
            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
            required
        >

        <button type="submit">Upload Design</button>

    </form>

</main>

</body>
</html>