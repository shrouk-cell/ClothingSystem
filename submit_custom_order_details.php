<?php
require_once __DIR__ . "/_common.php";
session_start();
if ($_SERVER["REQUEST_METHOD"] !== "POST") json_response(false, "Method Not Allowed.", [], 405);
$data = json_input();
$id = (int)($data["custom_order_id"] ?? 0);
$name = trim((string)($data["customer_name"] ?? ""));
$email = trim((string)($data["customer_email"] ?? ""));
$phone = trim((string)($data["customer_phone"] ?? ""));
$address = trim((string)($data["shipping_address"] ?? ""));
$city = trim((string)($data["customer_city"] ?? ""));
$payment = trim((string)($data["payment_method"] ?? ""));
if ($id <= 0 || $name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || $phone === "" || $address === "" || $city === "" || !in_array($payment, ["Cash on Delivery", "Pay on Pickup"], true)) {
    json_response(false, "Please complete all customer and payment details correctly.", [], 400);
}
if (strlen($name)>100 || strlen($email)>150 || strlen($phone)>20 || strlen($city)>100 || strlen($address)>2000) json_response(false, "Some information is too long.", [], 400);
$stmt = mysqli_prepare($conn, "UPDATE custom_orders SET customer_name=?, customer_email=?, customer_phone=?, shipping_address=?, customer_city=?, payment_method=?, status='Awaiting Price Confirmation' WHERE custom_order_id=?");
if (!$stmt) json_response(false, "Unable to prepare custom order update. Please apply the database update SQL.", [], 500);
mysqli_stmt_bind_param($stmt, "ssssssi", $name, $email, $phone, $address, $city, $payment, $id);
if (!mysqli_stmt_execute($stmt) || mysqli_stmt_affected_rows($stmt) < 0) json_response(false, "Unable to save customer details.", [], 500);
if (mysqli_stmt_affected_rows($stmt) === 0) {
    $check = mysqli_prepare($conn, "SELECT custom_order_id FROM custom_orders WHERE custom_order_id=?");
    mysqli_stmt_bind_param($check, "i", $id); mysqli_stmt_execute($check);
    if (!mysqli_stmt_get_result($check)->fetch_assoc()) json_response(false, "Custom order was not found.", [], 404);
}
json_response(true, "Custom order details saved. Awaiting price confirmation.", ["custom_order_id"=>$id, "status"=>"Awaiting Price Confirmation"]);
?>