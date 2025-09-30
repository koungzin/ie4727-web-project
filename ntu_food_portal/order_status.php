<?php
require_once 'db.php';

$db = get_db();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$email = $_GET['email'] ?? '';

// If no query params, show a simple form
if (!$id || !$email) {
  echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><title>Order Status</title><link rel='stylesheet' href='styles.css'></head><body>";
  echo "<header class='site-header'><h1>Order Status</h1><nav class='nav'><a href='index.html'>Home</a><a href='order.html'>Place Order</a></nav></header>";
  echo "<main class='container'><form class='card' method='get' action='order_status.php'>";
  echo "<label for='id'>Order ID</label><input type='number' id='id' name='id' required min='1'>";
  echo "<label for='email'>Email</label><input type='email' id='email' name='email' required>";
  echo "<button type='submit' class='btn'>View Status</button></form></main>";
  echo "<footer class='site-footer'><p>&copy; ".date('Y')." NTU Food Portal</p></footer></body></html>";
  exit;
}

// Server-side validation
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  http_response_code(400);
  echo "Invalid email."; exit;
}

// Query order using Select with join, filtered by email
$stmt = $db->prepare("
  SELECT o.id, o.order_date, o.order_type, o.address, o.status, o.total_amount, c.name, c.email, c.phone
  FROM orders o
  JOIN customers c ON c.id = o.customer_id
  WHERE o.id = ? AND c.email = ?
");
$stmt->execute([$id, $email]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
  echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><title>Order Not Found</title><link rel='stylesheet' href='styles.css'></head><body>";
  echo "<header class='site-header'><h1>Order Status</h1><nav class='nav'><a href='index.html'>Home</a></nav></header>";
  echo "<main class='container'><div class='card'><p>No order found for the provided details.</p><p><a class='btn' href='order_status.php'>Try Again</a></p></div></main>";
  echo "<footer class='site-footer'><p>&copy; ".date('Y')." NTU Food Portal</p></footer></body></html>";
  exit;
}

// Fetch items
$items = $db->prepare("SELECT item_name, unit_price, quantity, subtotal FROM order_items WHERE order_id = ?");
$items->execute([$id]);
$rows = $items->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Order #<?=htmlspecialchars($order['id'])?> — Status</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<header class="site-header">
  <h1>Order #<?=htmlspecialchars($order['id'])?> — Status</h1>
  <nav class="nav">
    <a href="index.html">Home</a>
    <a href="order.html">Place Order</a>
  </nav>
</header>
<main class="container">
  <div class="card">
    <p><strong>Name:</strong> <?=htmlspecialchars($order['name'])?></p>
    <p><strong>Status:</strong> <?=htmlspecialchars($order['status'])?></p>
    <p><strong>Order Type:</strong> <?=htmlspecialchars($order['order_type'])?></p>
    <?php if ($order['order_type']==='Delivery'): ?>
      <p><strong>Address:</strong> <?=htmlspecialchars($order['address'])?></p>
    <?php endif; ?>
    <p><strong>Order Date:</strong> <?=htmlspecialchars($order['order_date'])?></p>
    <h3>Items</h3>
    <ul>
      <?php foreach ($rows as $r): ?>
        <li><?=htmlspecialchars($r['item_name'])?> × <?=$r['quantity']?> — S$<?=number_format($r['subtotal'],2)?></li>
      <?php endforeach; ?>
    </ul>
    <p><strong>Total:</strong> S$<?=number_format($order['total_amount'],2)?></p>
  </div>
</main>
<footer class="site-footer"><p>&copy; <?=date('Y')?> NTU Food Portal</p></footer>
</body>
</html>
