<?php
require_once __DIR__ . "/_common.php";
$id=filter_input(INPUT_GET,"id",FILTER_VALIDATE_INT);
if(!$id || $id<1) json_response(false,"Invalid product ID.",[],400);
$stmt=mysqli_prepare($conn,"SELECT product_id,category_id,product_name,description,price,stock_quantity,image_path FROM products WHERE product_id=? AND is_active=1");
mysqli_stmt_bind_param($stmt,"i",$id); mysqli_stmt_execute($stmt);
$p=mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if(!$p) json_response(false,"Product not found.",[],404);
$p["product_id"]=(int)$p["product_id"]; $p["category_id"]=(int)$p["category_id"]; $p["price"]=(float)$p["price"]; $p["stock_quantity"]=(int)$p["stock_quantity"];
json_response(true,"",["product"=>$p]);
?>