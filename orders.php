<?php
session_start();
require_once __DIR__ . "/db.php";

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); }
if (!isset($_SESSION["user"]) || !is_array($_SESSION["user"])) { header("Location: login.php"); exit; }
if (($_SESSION["user"]["role"] ?? "") !== "admin") { http_response_code(403); exit("Access denied."); }

$regularOrders = [];
$customOrders = [];
$error = "";

$sql = "SELECT order_id, customer_name, customer_email, customer_phone, customer_city, total_amount, status, created_at FROM orders ORDER BY created_at DESC, order_id DESC";
$res = mysqli_query($conn, $sql);
if ($res) { while ($r = mysqli_fetch_assoc($res)) $regularOrders[] = $r; }
else { $error = "Could not load standard orders: " . mysqli_error($conn); }

$customSql = "SELECT custom_order_id, customer_name, customer_email, customer_phone, clothing_type, fabric, color, size, final_price, status, created_at FROM custom_orders ORDER BY created_at DESC, custom_order_id DESC";
$customRes = mysqli_query($conn, $customSql);
if ($customRes) { while ($r = mysqli_fetch_assoc($customRes)) $customOrders[] = $r; }
else { $error .= ($error ? " | " : "") . "Could not load custom orders. Check that the custom_orders upgrade columns (fabric and customer details/final_price) have been added. " . mysqli_error($conn); }
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Manage Orders | Clozex</title>
<style>
body{font-family:Arial,sans-serif;background:#f5f6f8;color:#222;margin:0;padding:24px}main{max-width:1200px;margin:auto}.top{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}section{background:#fff;padding:20px;margin:22px 0;border-radius:12px;box-shadow:0 2px 10px #0000000d}table{width:100%;border-collapse:collapse;min-width:760px}th,td{padding:11px;border-bottom:1px solid #e5e5e5;text-align:left}th{background:#f0f1f3}.table-wrap{overflow-x:auto}.btn{display:inline-block;padding:8px 12px;background:#222;color:#fff;text-decoration:none;border-radius:6px}.muted{color:#666}.error{padding:12px;background:#fff0f0;color:#9b1c1c;border-radius:8px}
</style></head><body><main>
<div class="top"><div><h1>Orders Management</h1><p class="muted">Standard product orders and custom clothing orders.</p></div><a class="btn" href="admin_dashboard.php">Back to Dashboard</a></div>
<?php if ($error): ?><p class="error"><?=e($error)?></p><?php endif; ?>
<section><h2>Product Orders (<?=count($regularOrders)?>)</h2>
<?php if (!$regularOrders): ?><p class="muted">No product orders found.</p><?php else: ?><div class="table-wrap"><table><thead><tr><th>Order #</th><th>Customer</th><th>Email</th><th>Phone</th><th>City</th><th>Total</th><th>Status</th><th>Date</th><th></th></tr></thead><tbody>
<?php foreach($regularOrders as $o): ?><tr><td>#<?= (int)$o['order_id']?></td><td><?=e($o['customer_name'])?></td><td><?=e($o['customer_email'])?></td><td><?=e($o['customer_phone'])?></td><td><?=e($o['customer_city'])?></td><td><?=number_format((float)$o['total_amount'],2)?> EGP</td><td><?=e($o['status'])?></td><td><?=e($o['created_at'])?></td><td><a href="admin_order_details.php?id=<?=(int)$o['order_id']?>">Details</a></td></tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?></section>
<section><h2>Custom Clothing Orders (<?=count($customOrders)?>)</h2>
<?php if (!$customOrders): ?><p class="muted">No custom clothing orders found.</p><?php else: ?><div class="table-wrap"><table><thead><tr><th>Custom #</th><th>Customer</th><th>Clothing</th><th>Fabric</th><th>Color</th><th>Size</th><th>Final Price</th><th>Status</th><th>Date</th><th></th></tr></thead><tbody>
<?php foreach($customOrders as $o): ?><tr><td>#<?= (int)$o['custom_order_id']?></td><td><?=e($o['customer_name'] ?: 'Not provided')?><br><small><?=e($o['customer_email'])?></small></td><td><?=e($o['clothing_type'])?></td><td><?=e($o['fabric'])?></td><td><?=e($o['color'])?></td><td><?=e($o['size'])?></td><td><?= $o['final_price'] !== null ? number_format((float)$o['final_price'],2).' EGP' : 'Not set' ?></td><td><?=e($o['status'])?></td><td><?=e($o['created_at'])?></td><td><a href="custom_order_details.php?id=<?=(int)$o['custom_order_id']?>">Details</a></td></tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?></section>
</main></body></html>
