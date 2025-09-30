<?php
require_once 'db.php';

// Helper to sanitize input
function clean($v) {
  return htmlspecialchars(trim($v ?? ''), ENT_QUOTES, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: order.html'); exit;
}

$name = clean($_POST['name'] ?? '');
$email = clean($_POST['email'] ?? '');
$phone = clean($_POST['phone'] ?? '');
$order_type = clean($_POST['order_type'] ?? '');
$address = clean($_POST['address'] ?? '');
$items = $_POST['items'] ?? [];

// Basic server-side validation
$errors = [];
if (strlen($name) < 3) $errors[] = "Name must be at least 3 characters.";
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email address.";
if (!preg_match('/^[0-9]{8}$/', $phone)) $errors[] = "Phone must be 8 digits.";
if (!in_array($order_type, ['Pickup','Delivery'])) $errors[] = "Order type is required.";
if ($order_type === 'Delivery' && strlen($address) < 5) $errors[] = "Address required for delivery.";

// Build order items
$order_items = [];
$total = 0.0;
foreach ($items as $nameKey => $meta) {
  $checked = isset($meta['checked']);
  $qty = isset($meta['qty']) ? (int)$meta['qty'] : 0;
  $price = isset($meta['price']) ? (float)$meta['price'] : 0.0;
  if ($checked && $qty > 0) {
    $subtotal = $qty * $price;
    $total += $subtotal;
    $order_items[] = ['item_name'=>$nameKey, 'unit_price'=>$price, 'quantity'=>$qty, 'subtotal'=>$subtotal];
  }
}
if (count($order_items) === 0) $errors[] = "Please select at least one item with quantity > 0.";

if (!empty($errors)) {
  echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><title>Order Error</title><link rel='stylesheet' href='styles.css'></head><body>";
  echo "<header class='site-header'><h1>Order Error</h1><nav class='nav'><a href='index.html'>Home</a><a href='menu.html'>Menu</a><a href='order.html'>Place Order</a></nav></header>";
  echo "<main class='container'><div class='card'><h2>Please fix the following:</h2><ul>";
  foreach ($errors as $e) echo "<li>".htmlspecialchars($e)."</li>";
  echo "</ul><p><a class='btn' href='order.html'>Back to Order Form</a></p></div></main>";
  echo "<footer class='site-footer'><p>&copy; ".date('Y')." NTU Food Portal</p></footer></body></html>";
  exit;
}

// Create / reuse customer
$db = get_db();
$db->beginTransaction();

// Upsert customer by email
$stmt = $db->prepare("SELECT id FROM customers WHERE email = ?");
$stmt->execute([$email]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if ($row) {
  $customer_id = (int)$row['id'];
  $up = $db->prepare("UPDATE customers SET name=?, phone=? WHERE id=?");
  $up->execute([$name, $phone, $customer_id]);
} else {
  $ins = $db->prepare("INSERT INTO customers (name, email, phone) VALUES (?, ?, ?)");
  $ins->execute([$name, $email, $phone]);
  $customer_id = (int)$db->lastInsertId();
}

// Insert order
$insO = $db->prepare("INSERT INTO orders (customer_id, order_date, order_type, address, status, total_amount) VALUES (?, NOW(), ?, ?, 'Received', ?)");
$insO->execute([$customer_id, $order_type, $address, $total]);
$order_id = (int)$db->lastInsertId();

// Insert items
$insI = $db->prepare("INSERT INTO order_items (order_id, item_name, unit_price, quantity, subtotal) VALUES (?, ?, ?, ?, ?)");
foreach ($order_items as $it) {
  $insI->execute([$order_id, $it['item_name'], $it['unit_price'], $it['quantity'], $it['subtotal']]);
}

$db->commit();

// Email acknowledgement (send only to your own account on local server as per guidelines)
$to = $email; // set to your own local test email if needed
$subject = "NTU Food Portal - Order Confirmation #{$order_id}";
$body = "Dear {$name},\n\nThank you for your order. Your Order ID is {$order_id}.\nStatus: Received\nTotal: S$".number_format($total,2)."\n\nItems:\n";
foreach ($order_items as $it) {
  $body .= "- {$it['item_name']} x{$it['quantity']} (S$".number_format($it['subtotal'],2).")\n";
}
$body .= "\nTo view status, visit: ".(isset($_SERVER['HTTPS'])?'https://':'http://').$_SERVER['HTTP_HOST'].dirname($_SERVER['REQUEST_URI'])."/order_status.php?id={$order_id}&email=".urlencode($email)."\n\nRegards,\nNTU Food Portal";
$headers = "From: no-reply@localhost\r\n";

// @mail($to, $subject, $body, $headers);

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Order Confirmation</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<header class="site-header">
  <h1>Order Confirmation</h1>
  <nav class="nav">
    <a href="index.html">Home</a>
    <a href="menu.html">Menu</a>
    <a href="order.html">Place Order</a>
    <a href="order_status.php">Order Status</a>
  </nav>
</header>
<main class="container">
  <div class="card">
    <h2>Thank you, <?=htmlspecialchars($name)?>!</h2>
    <p>Your order has been received.</p>
    <p><strong>Order ID:</strong> #<?=$order_id?></p>
    <p><strong>Status:</strong> Received</p>
    <p><strong>Total:</strong> S$<?=number_format($total,2)?></p>
    <h3>Items</h3>
    <ul>
      <?php foreach ($order_items as $it): ?>
        <li><?=htmlspecialchars($it['item_name'])?> × <?=$it['quantity']?> — S$<?=number_format($it['subtotal'],2)?></li>
      <?php endforeach; ?>
    </ul>
    <p><a class="btn" href="order_status.php?id=<?=$order_id?>&email=<?=urlencode($email)?>">Check Order Status</a></p>
  </div>
</main>
<footer class="site-footer"><p>&copy; <?=date('Y')?> NTU Food Portal</p></footer>
</body>
</html>
