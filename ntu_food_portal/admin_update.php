<?php
require_once 'db.php';
$db = get_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id = (int)($_POST['id'] ?? 0);
  $status = $_POST['status'] ?? '';
  $allowed = ['Received','Preparing','Ready for Pickup','Out for Delivery','Completed','Cancelled'];
  if ($id > 0 && in_array($status, $allowed)) {
    $stmt = $db->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([$status, $id]);
    $message = "Order #{$id} updated to '{$status}'.";
  } else {
    $message = "Invalid input.";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin — Update Order</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<header class="site-header">
  <h1>Admin — Update Order Status</h1>
  <nav class="nav">
    <a href="index.html">Home</a>
    <a href="order_status.php">Order Status</a>
  </nav>
</header>
<main class="container">
  <form class="card" method="post">
    <?php if (!empty($message)): ?><p><strong><?=htmlspecialchars($message)?></strong></p><?php endif; ?>
    <label for="id">Order ID</label>
    <input type="number" id="id" name="id" required min="1">

    <label for="status">New Status</label>
    <select id="status" name="status" required>
      <option>Received</option>
      <option>Preparing</option>
      <option>Ready for Pickup</option>
      <option>Out for Delivery</option>
      <option>Completed</option>
      <option>Cancelled</option>
    </select>

    <button type="submit" class="btn">Update</button>
  </form>
</main>
<footer class="site-footer"><p>&copy; <?=date('Y')?> NTU Food Portal</p></footer>
</body>
</html>
