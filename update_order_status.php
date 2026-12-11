<?php
session_start(); require_once __DIR__ . "/db.php";
if(!isset($_SESSION["user"])||!is_array($_SESSION["user"])){header("Location: login.php");exit;}
if(($_SESSION["user"]["role"]??"")!=="admin"){http_response_code(403);exit("Access denied.");}
if($_SERVER["REQUEST_METHOD"]!=="POST"){http_response_code(405);exit("Method Not Allowed");}
$id=filter_input(INPUT_POST,"order_id",FILTER_VALIDATE_INT);$type=$_POST["order_type"]??"regular";$status=trim($_POST["status"]??"");
if(!$id){http_response_code(400);exit("Invalid order ID.");}
if($type==="custom"){
    $allowed=["Pending","Awaiting Price Confirmation","Processing","Completed","Cancelled"];
    if(!in_array($status,$allowed,true)){http_response_code(400);exit("Invalid custom order status.");}
    $priceRaw=trim($_POST["final_price"] ?? "");
    if($priceRaw !== ""){
        if(!is_numeric($priceRaw) || (float)$priceRaw <= 0){http_response_code(400);exit("Please enter a valid final price greater than zero.");}
        $price=(float)$priceRaw;
        $sql="UPDATE custom_orders SET status=?, final_price=? WHERE custom_order_id=?";
        $stmt=mysqli_prepare($conn,$sql);
        if(!$stmt){http_response_code(500);exit("Unable to prepare custom order update.");}
        mysqli_stmt_bind_param($stmt,"sdi",$status,$price,$id);
    } else {
        $sql="UPDATE custom_orders SET status=? WHERE custom_order_id=?";
        $stmt=mysqli_prepare($conn,$sql);
        if(!$stmt){http_response_code(500);exit("Unable to prepare custom order update.");}
        mysqli_stmt_bind_param($stmt,"si",$status,$id);
    }
    if(!mysqli_stmt_execute($stmt)){http_response_code(500);exit("Unable to update custom order.");}
    $back="custom_order_details.php?id=".$id;
    header("Location: ".$back);exit;
}
elseif($type==="regular"){$allowed=["Pending","Processing","Completed","Cancelled"];if(!in_array($status,$allowed,true)){http_response_code(400);exit("Invalid order status.");}$sql="UPDATE orders SET status=? WHERE order_id=?";$back="admin_order_details.php?id=".$id;}
else{http_response_code(400);exit("Invalid order type.");}
$stmt=mysqli_prepare($conn,$sql);if(!$stmt){http_response_code(500);exit("Unable to prepare status update.");}mysqli_stmt_bind_param($stmt,"si",$status,$id);if(!mysqli_stmt_execute($stmt)){http_response_code(500);exit("Unable to update order status.");}if(mysqli_stmt_affected_rows($stmt)===0){$checkTable=$type==="custom"?"custom_orders":"orders";$checkCol=$type==="custom"?"custom_order_id":"order_id";$check=mysqli_prepare($conn,"SELECT $checkCol FROM $checkTable WHERE $checkCol=?");mysqli_stmt_bind_param($check,"i",$id);mysqli_stmt_execute($check);if(!mysqli_stmt_get_result($check)->fetch_assoc()){http_response_code(404);exit("Order not found.");}}
header("Location: ".$back);exit;
?>
