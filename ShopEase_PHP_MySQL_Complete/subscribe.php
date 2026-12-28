<?php
require 'config/db.php';
$email = trim($_POST['email'] ?? '');
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { exit('Please enter a valid email address. <a href="index.php">Go back</a>'); }
$stmt = $conn->prepare('INSERT IGNORE INTO newsletter_subscribers (email) VALUES (?)');
$stmt->execute([$email]);
header('Location: index.php?subscribed=1#featured');
exit;
