<?php
require_once __DIR__ . "/_common.php"; session_start(); $_SESSION=[]; session_destroy(); json_response(true,"Logged out successfully.");
?>