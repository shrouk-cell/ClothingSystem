<?php
require_once "db.php";

$email = "admin@clozex.com";
$newPassword = "ClozexAdmin2026!";

$hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

$stmt = mysqli_prepare(
    $conn,
    "UPDATE users SET password = ? WHERE email = ? AND role = 'admin'"
);

mysqli_stmt_bind_param($stmt, "ss", $hashedPassword, $email);
mysqli_stmt_execute($stmt);

echo mysqli_stmt_affected_rows($stmt) > 0
    ? "Admin password updated successfully."
    : "No account updated. Check the admin email and role.";

mysqli_stmt_close($stmt);
?>