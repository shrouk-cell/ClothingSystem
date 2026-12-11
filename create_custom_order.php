<?php
require_once __DIR__ . "/_common.php"; session_start();
if($_SERVER["REQUEST_METHOD"]!=="POST") json_response(false,"Method Not Allowed.",[],405);
$type=trim((string)($_POST["clothing_type"]??"")); $color=trim((string)($_POST["color"]??"")); $size=trim((string)($_POST["size"]??""));
$fabric=trim((string)($_POST["fabric"]??"")); $notes=trim((string)($_POST["notes"]??"")); $mjson=(string)($_POST["measurements"]??"");
$m=json_decode($mjson,true);
$accessory=in_array($type,["cap","tote"],true);
if($type===""||$color===""||$size===""||!is_array($m)||(!$accessory&&empty($m))) json_response(false,"Please complete the custom design information.",[],400);
if($fabric==="") json_response(false,"Please choose a fabric type.",[],400);
if(strlen($type)>50||strlen($color)>50||strlen($size)>20||strlen($notes)>1000) json_response(false,"Some fields are too long.",[],400);
$uid=isset($_SESSION["user"]["user_id"])?(int)$_SESSION["user"]["user_id"]:null;
if($uid!==null){$stmt=mysqli_prepare($conn,"INSERT INTO custom_orders (user_id,clothing_type,color,size,fabric,notes) VALUES (?,?,?,?,?,?)"); mysqli_stmt_bind_param($stmt,"isssss",$uid,$type,$color,$size,$fabric,$notes);}
else{$stmt=mysqli_prepare($conn,"INSERT INTO custom_orders (user_id,clothing_type,color,size,fabric,notes) VALUES (NULL,?,?,?,?,?)"); mysqli_stmt_bind_param($stmt,"sssss",$type,$color,$size,$fabric,$notes);}
if(!$stmt||!mysqli_stmt_execute($stmt)) json_response(false,"Unable to save custom order.",[],500);
$coid=mysqli_insert_id($conn);
$mstmt=mysqli_prepare($conn,"INSERT INTO measurements (custom_order_id,measurement_name,measurement_value) VALUES (?,?,?)");
foreach($m as $mn=>$mv){
    $mn=trim((string)$mn); $mv=(float)preg_replace('/[^0-9.]/','',(string)$mv);
    if($mn!==""&&$mv>0&&$mv<=500){mysqli_stmt_bind_param($mstmt,"isd",$coid,$mn,$mv); mysqli_stmt_execute($mstmt);}
}
if(isset($_FILES["designImage"])&&$_FILES["designImage"]["error"]!==UPLOAD_ERR_NO_FILE){
    $f=$_FILES["designImage"];
    if($f["error"]!==UPLOAD_ERR_OK||$f["size"]<=0||$f["size"]>5*1024*1024) json_response(false,"Design image must be a valid image up to 5 MB.",[],400);
    $info=@getimagesize($f["tmp_name"]); $mime=(new finfo(FILEINFO_MIME_TYPE))->file($f["tmp_name"]); $allowed=["image/jpeg"=>"jpg","image/png"=>"png","image/webp"=>"webp"];
    if($info===false||!isset($allowed[$mime])||($info["mime"]??"")!==$mime) json_response(false,"Only JPG, PNG, and WEBP images are allowed.",[],400);
    $dir=__DIR__."/../uploads/"; if(!is_dir($dir)&&!mkdir($dir,0755,true)) json_response(false,"Unable to prepare upload directory.",[],500);
    $fn=bin2hex(random_bytes(16)).".".$allowed[$mime]; if(!move_uploaded_file($f["tmp_name"],$dir.$fn)) json_response(false,"Unable to save the design image.",[],500);
    $path="uploads/".$fn; $orig=basename($f["name"]); $size_bytes=(int)$f["size"];
    $ds=mysqli_prepare($conn,"INSERT INTO design_files (custom_order_id,file_path,original_filename,mime_type,file_size) VALUES (?,?,?,?,?)");
    mysqli_stmt_bind_param($ds,"isssi",$coid,$path,$orig,$mime,$size_bytes); mysqli_stmt_execute($ds);
}
json_response(true,"Custom order submitted successfully.",["custom_order_id"=>(int)$coid,"status"=>"Pending"]);
?>