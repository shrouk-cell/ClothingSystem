<?php
header("Content-Type: application/json; charset=utf-8");
require_once __DIR__ . "/../db.php";
function json_input(): array {
    $raw = file_get_contents("php://input");
    if ($raw === false || trim($raw) === "") return [];
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}
function json_response(bool $success, string $message = "", array $data = [], int $status = 200): void {
    http_response_code($status);
    echo json_encode(["success"=>$success,"message"=>$message,"data"=>$data], JSON_UNESCAPED_UNICODE);
    exit;
}
?>