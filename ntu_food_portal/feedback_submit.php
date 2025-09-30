<?php
require_once 'db.php';
function clean($v) { return htmlspecialchars(trim($v ?? ''), ENT_QUOTES, 'UTF-8'); }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: feedback.html'); exit; }

$name = clean($_POST['name'] ?? '');
$email = clean($_POST['email'] ?? '');
$rating = (int)($_POST['rating'] ?? 0);
$comments = clean($_POST['comments'] ?? '');

$errors = [];
if (strlen($name) < 3) $errors[] = "Name must be at least 3 characters.";
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email address.";
if ($rating < 1 || $rating > 5) $errors[] = "Rating must be 1–5.";
if (strlen($comments) < 5) $errors[] = "Comments required.";

if ($errors) {
  echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><title>Feedback Error</title><link rel='stylesheet' href='styles.css'></head><body>";
  echo "<header class='site-header'><h1>Feedback</h1></header><main class='container'><div class='card'><ul>";
  foreach ($errors as $e) echo "<li>".htmlspecialchars($e)."</li>";
  echo "</ul><p><a class='btn' href='feedback.html'>Back</a></p></div></main></body></html>"; exit;
}

$db = get_db();
$stmt = $db->prepare("INSERT INTO feedback (name, email, rating, comments, submitted_at) VALUES (?, ?, ?, ?, NOW())");
$stmt->execute([$name, $email, $rating, $comments]);

echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><title>Thanks</title><link rel='stylesheet' href='styles.css'></head><body>";
echo "<header class='site-header'><h1>Thank You!</h1></header>";
echo "<main class='container'><div class='card'><p>We appreciate your feedback.</p><p><a class='btn' href='index.html'>Back to Home</a></p></div></main>";
echo "<footer class='site-footer'><p>&copy; ".date('Y')." NTU Food Portal</p></footer></body></html>";
