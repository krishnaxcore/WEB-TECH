<?php
require '../config/db.php';
$count = (int)$conn->query("SELECT COUNT(*) FROM admins")->fetchColumn();
if ($count === 0) {
    $hash = password_hash('ShopEase@123', PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO admins (username,password_hash) VALUES (?,?)");
    $stmt->execute(['admin',$hash]);
    echo "Admin account created. Username: admin | Password: ShopEase@123<br><b>Delete this setup_admin.php file after setup.</b>";
} else {
    echo "An admin account already exists. Delete this setup_admin.php file.";
}
