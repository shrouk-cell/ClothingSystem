<?php
require_once __DIR__ . "/_common.php";
if($_SERVER["REQUEST_METHOD"]!=="POST") json_response(false,"Method Not Allowed.",[],405);
$d=json_input(); $name=trim((string)($d["full_name"]??"")); $email=trim((string)($d["email"]??"")); $pass=(string)($d["password"]??"");
$phone=trim((string)($d["phone"]??"")); $address=trim((string)($d["address"]??""));
if($name===""||$email===""||$pass==="") json_response(false,"Full name, email and password are required.",[],400);
if(!filter_var($email,FILTER_VALIDATE_EMAIL)) json_response(false,"Please enter a valid email.",[],400);
if(strlen($pass)<8) json_response(false,"Password must be at least 8 characters.",[],400);
$hash=password_hash($pass,PASSWORD_DEFAULT); $role="customer";
$stmt=mysqli_prepare($conn,"INSERT INTO users (full_name,email,password,phone,address,role) VALUES (?,?,?,?,?,?)");
mysqli_stmt_bind_param($stmt,"ssssss",$name,$email,$hash,$phone,$address,$role);
if(!mysqli_stmt_execute($stmt)){ if(mysqli_stmt_errno($stmt)===1062) json_response(false,"This email is already registered.",[],409); json_response(false,"Registration failed.",[],500); }
json_response(true,"Account created successfully.");
?>