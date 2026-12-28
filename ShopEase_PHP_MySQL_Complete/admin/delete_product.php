<?php
require '../config/db.php'; require '../config/functions.php'; require_admin();
if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: products.php');exit;}
$id=(int)($_POST['id']??0); $s=$conn->prepare('DELETE FROM products WHERE id=?'); $s->execute([$id]);
header('Location: products.php?deleted=1'); exit;
