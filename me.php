<?php
require_once __DIR__ . "/_common.php";
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
session_start();
if(!isset($_SESSION["user"])||!is_array($_SESSION["user"])) json_response(true,"",["logged_in"=>false]);
json_response(true,"",["logged_in"=>true,"user"=>$_SESSION["user"]]);
?>