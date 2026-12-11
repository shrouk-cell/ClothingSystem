<?php
require_once __DIR__ . "/_common.php"; session_start();
if($_SERVER["REQUEST_METHOD"]!=="POST") json_response(false,"Method Not Allowed.",[],405);
$d=json_input(); $c=$d["customer"]??[]; $items=$d["items"]??[]; $payment=trim((string)($d["payment_method"]??""));
$name=trim((string)($c["name"]??"")); $email=trim((string)($c["email"]??"")); $phone=trim((string)($c["phone"]??"")); $address=trim((string)($c["address"]??"")); $city=trim((string)($c["city"]??""));
if($name===""||$phone===""||$address===""||empty($items)) json_response(false,"Please complete the customer information and cart.",[],400);
if($email!==""&&!filter_var($email,FILTER_VALIDATE_EMAIL)) json_response(false,"Please enter a valid email.",[],400);
if(!in_array($payment,["Cash on Delivery","Pay on Pickup"],true)) json_response(false,"Invalid payment method.",[],400);
$verified=[]; $total=0.0;
foreach($items as $item){
    $pid=filter_var($item["product_id"]??null,FILTER_VALIDATE_INT); $qty=filter_var($item["quantity"]??null,FILTER_VALIDATE_INT);
    $size=trim((string)($item["size"]??"")); $color=trim((string)($item["color"]??""));
    if(!$pid||$qty<1||$qty>100) json_response(false,"Invalid cart item.",[],400);
    $stmt=mysqli_prepare($conn,"SELECT product_name,price,stock_quantity FROM products WHERE product_id=? AND is_active=1");
    mysqli_stmt_bind_param($stmt,"i",$pid); mysqli_stmt_execute($stmt); $p=mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if(!$p) json_response(false,"A product in your cart is no longer available.",[],400);
    if($qty>(int)$p["stock_quantity"]) json_response(false,"Not enough stock for ".$p["product_name"].".",[],400);
    $price=(float)$p["price"]; $sub=$price*$qty; $total+=$sub;
    $verified[]=["product_id"=>$pid,"product_name"=>$p["product_name"],"unit_price"=>$price,"size"=>$size,"color"=>$color,"quantity"=>$qty,"subtotal"=>$sub];
}
mysqli_begin_transaction($conn);
try{
    $uid=isset($_SESSION["user"]["user_id"])?(int)$_SESSION["user"]["user_id"]:null;
    if($uid!==null){
        $stmt=mysqli_prepare($conn,"INSERT INTO orders (user_id,customer_name,customer_email,customer_phone,shipping_address,customer_city,payment_method,total_amount) VALUES (?,?,?,?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt,"issssssd",$uid,$name,$email,$phone,$address,$city,$payment,$total);
    }else{
        $stmt=mysqli_prepare($conn,"INSERT INTO orders (user_id,customer_name,customer_email,customer_phone,shipping_address,customer_city,payment_method,total_amount) VALUES (NULL,?,?,?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt,"ssssssd",$name,$email,$phone,$address,$city,$payment,$total);
    }
    if(!$stmt||!mysqli_stmt_execute($stmt)) throw new Exception("Order insert failed");
    $order_id=mysqli_insert_id($conn);
    $istmt=mysqli_prepare($conn,"INSERT INTO order_items (order_id,product_id,product_name,unit_price,size,color,quantity,subtotal) VALUES (?,?,?,?,?,?,?,?)");
    $sstmt=mysqli_prepare($conn,"UPDATE products SET stock_quantity=stock_quantity-? WHERE product_id=? AND stock_quantity>=?");
    foreach($verified as $it){
        mysqli_stmt_bind_param($istmt,"iisdssid",$order_id,$it["product_id"],$it["product_name"],$it["unit_price"],$it["size"],$it["color"],$it["quantity"],$it["subtotal"]);
        if(!mysqli_stmt_execute($istmt)) throw new Exception("Order item insert failed");
        mysqli_stmt_bind_param($sstmt,"iii",$it["quantity"],$it["product_id"],$it["quantity"]);
        if(!mysqli_stmt_execute($sstmt)||mysqli_stmt_affected_rows($sstmt)!==1) throw new Exception("Stock update failed");
    }
    mysqli_commit($conn);
    json_response(true,"Order placed successfully.",["order_id"=>(int)$order_id,"total"=>round($total,2),"status"=>"Pending"]);
}catch(Throwable $e){mysqli_rollback($conn); error_log("Create order failed: ".$e->getMessage()); json_response(false,"Unable to place the order. Please try again.",[],500);}
?>