<?php
require '../config/db.php'; require '../config/functions.php';
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $stmt=$conn->prepare('SELECT * FROM admins WHERE username=?');
  $stmt->execute([trim($_POST['username']??'')]); $admin=$stmt->fetch();
  if ($admin && password_verify($_POST['password']??'', $admin['password_hash'])) {
    session_regenerate_id(true); $_SESSION['admin_id']=$admin['id']; $_SESSION['admin_name']=$admin['username'];
    header('Location: products.php'); exit;
  }
  $error='Incorrect username or password.';
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin Login | ShopEase</title><link rel="stylesheet" href="../style.css"></head><body class="admin-body"><main class="admin-login"><a class="brand" href="../index.php"><span class="brand-mark">s.</span><span>shop<span class="brand-light">ease</span></span></a><h1>Admin login</h1><p>Sign in to manage the ShopEase product catalogue.</p><?php if($error): ?><p class="error-message"><?= e($error) ?></p><?php endif; ?><form method="post"><label>Username<input name="username" required autocomplete="username"></label><label>Password<input type="password" name="password" required autocomplete="current-password"></label><button class="button button-dark full-button">Login</button></form><p><a href="../index.php">← Back to website</a></p></main></body></html>
