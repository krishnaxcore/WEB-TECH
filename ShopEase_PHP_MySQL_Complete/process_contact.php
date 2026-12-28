<?php
require 'config/db.php';
$name = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');
if ($name === '' || $email === '' || $subject === '' || $message === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: contact.php?error=' . urlencode('Please complete all required fields with a valid email.'));
    exit;
}
if ($phone !== '' && !preg_match('/^[0-9+() .-]{7,20}$/', $phone)) {
    header('Location: contact.php?error=' . urlencode('Please enter a valid phone number.'));
    exit;
}
$stmt = $conn->prepare('INSERT INTO contact_messages (full_name,email,phone,subject,message) VALUES (?,?,?,?,?)');
$stmt->execute([$name,$email,$phone,$subject,$message]);
header('Location: contact.php?sent=1');
exit;
