<?php
session_start(); require_once __DIR__ . "/db.php";
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,"UTF-8");}
if(!isset($_SESSION["user"])||!is_array($_SESSION["user"])){header("Location: login.php");exit;}
if(($_SESSION["user"]["role"]??"")!=="admin"){http_response_code(403);exit("Access denied.");}
$id=filter_input(INPUT_GET,"id",FILTER_VALIDATE_INT); if(!$id){http_response_code(400);exit("Invalid custom order ID.");}
$stmt=mysqli_prepare($conn,"SELECT * FROM custom_orders WHERE custom_order_id=?"); mysqli_stmt_bind_param($stmt,"i",$id); mysqli_stmt_execute($stmt); $order=mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if(!$order){http_response_code(404);exit("Custom order not found.");}
$measurements=[]; $m=mysqli_prepare($conn,"SELECT measurement_name,measurement_value FROM measurements WHERE custom_order_id=? ORDER BY measurement_id"); mysqli_stmt_bind_param($m,"i",$id); mysqli_stmt_execute($m); $mr=mysqli_stmt_get_result($m); while($r=mysqli_fetch_assoc($mr))$measurements[]=$r;
$files=[]; $f=mysqli_prepare($conn,"SELECT file_path,original_filename,mime_type FROM design_files WHERE custom_order_id=? ORDER BY design_id"); mysqli_stmt_bind_param($f,"i",$id); mysqli_stmt_execute($f); $fr=mysqli_stmt_get_result($f); while($r=mysqli_fetch_assoc($fr))$files[]=$r;
$statuses=["Pending","Awaiting Price Confirmation","Processing","Completed","Cancelled"];
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Custom Order Details | Clozex</title><style>body{font-family:Arial;background:#f5f6f8;margin:0;padding:24px;color:#222}main{max-width:850px;margin:auto;background:white;padding:24px;border-radius:12px}dt{font-weight:bold;margin-top:14px}dd{margin:5px 0;color:#444}input,select,button{padding:10px;margin-top:8px}button{background:#222;color:white;border:0;border-radius:5px;cursor:pointer}.design{max-width:320px;display:block;margin:10px 0}</style></head><body><main>
<h1>Custom Order #<?= (int)$id ?></h1>
<dl>
<?php foreach(["customer_name"=>"Customer","customer_email"=>"Email","customer_phone"=>"Phone","shipping_address"=>"Address","customer_city"=>"City","payment_method"=>"Payment","clothing_type"=>"Clothing Type","fabric"=>"Fabric","color"=>"Color","size"=>"Size","notes"=>"Notes","created_at"=>"Created At"] as $key=>$label): if(array_key_exists($key,$order)): ?><dt><?=e($label)?></dt><dd><?=e($order[$key] ?? "")?></dd><?php endif; endforeach; ?>
<dt>Final Price</dt><dd><?= $order['final_price'] !== null ? number_format((float)$order['final_price'],2).' EGP' : 'Not set' ?></dd>
</dl>
<h2>Measurements</h2><?php if(!$measurements): ?><p>No measurements saved.</p><?php else: ?><ul><?php foreach($measurements as $m): ?><li><?=e($m['measurement_name'])?>: <?=e($m['measurement_value'])?> cm</li><?php endforeach; ?></ul><?php endif; ?>
<h2>Design Files</h2><?php if(!$files): ?><p>No design image uploaded.</p><?php else: foreach($files as $file): ?><p><a href="<?=e($file['file_path'])?>" target="_blank" rel="noopener"><?=e($file['original_filename'] ?: 'Open design file')?></a></p><?php endforeach; endif; ?>
<h2>Set Final Price & Update Order</h2>
<form method="post" action="update_order_status.php">
<input type="hidden" name="order_type" value="custom">
<input type="hidden" name="order_id" value="<?= (int)$id ?>">
<label for="final_price"><strong>Final Price (EGP)</strong></label><br>
<input id="final_price" type="number" name="final_price" min="0.01" step="0.01" placeholder="Enter price in EGP" value="<?= $order['final_price'] !== null ? e(number_format((float)$order['final_price'], 2, '.', '')) : '' ?>">
<p><small>Enter the agreed final price. Leave it empty if you only want to change the status.</small></p>
<label for="status"><strong>Order Status</strong></label><br>
<select id="status" name="status"><?php foreach($statuses as $s): ?><option value="<?=e($s)?>" <?=$order['status']===$s?'selected':''?>><?=e($s)?></option><?php endforeach; ?></select>
<button type="submit">Save Changes</button>
</form>
<p><a href="orders.php">Back to Orders</a> | <a href="admin_dashboard.php">Dashboard</a></p>
</main></body></html>
