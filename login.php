<?php
require_once __DIR__ . "/_common.php";
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
session_start();
if($_SERVER["REQUEST_METHOD"]!=="POST") json_response(false,"Method Not Allowed.",[],405);
$d=json_input(); $email=trim((string)($d["email"]??"")); $pass=(string)($d["password"]??"");
if($email===""||$pass==="") json_response(false,"Email and password are required.",[],400);
$stmt=mysqli_prepare($conn,"SELECT user_id,full_name,email,password,phone,address,role FROM users WHERE email=? LIMIT 1");
mysqli_stmt_bind_param($stmt,"s",$email); mysqli_stmt_execute($stmt); $u=mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if(!$u||!password_verify($pass,$u["password"])) json_response(false,"Invalid email or password.",[],401);
session_regenerate_id(true);
$_SESSION["user"]=["user_id"=>(int)$u["user_id"],"full_name"=>$u["full_name"],"email"=>$u["email"],"phone"=>$u["phone"],"address"=>$u["address"],"role"=>strtolower((string)$u["role"])];
json_response(true,"Login successful.",["user"=>$_SESSION["user"]]);
?>