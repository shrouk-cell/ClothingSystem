<?php
require_once __DIR__ . "/_common.php";
$category_id = filter_input(INPUT_GET, "category_id", FILTER_VALIDATE_INT);
if ($category_id !== null && $category_id !== false && $category_id > 0) {
    $stmt = mysqli_prepare($conn, "SELECT product_id, category_id, product_name, description, price, stock_quantity, image_path FROM products WHERE is_active = 1 AND category_id = ? ORDER BY product_id ASC");
    mysqli_stmt_bind_param($stmt, "i", $category_id); mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $result = mysqli_query($conn, "SELECT product_id, category_id, product_name, description, price, stock_quantity, image_path FROM products WHERE is_active = 1 ORDER BY product_id ASC");
}
if (!$result) json_response(false, "Unable to load products.", [], 500);
$products=[];
while($row=mysqli_fetch_assoc($result)){
    $row["product_id"]=(int)$row["product_id"]; $row["category_id"]=(int)$row["category_id"];
    $row["price"]=(float)$row["price"]; $row["stock_quantity"]=(int)$row["stock_quantity"];
    $products[]=$row;
}
json_response(true,"",["products"=>$products]);
?>