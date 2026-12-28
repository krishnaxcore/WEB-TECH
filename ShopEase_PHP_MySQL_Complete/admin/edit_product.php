<?php
require '../config/db.php'; require '../config/functions.php'; require_admin();
$id=(int)($_GET['id']??$_POST['id']??0); $s=$conn->prepare('SELECT * FROM products WHERE id=?'); $s->execute([$id]); $product=$s->fetch();
if(!$product){http_response_code(404);exit('Product not found.');}
if($_SERVER['REQUEST_METHOD']==='POST'){
$name=trim($_POST['name']??''); $category=trim($_POST['category']??''); $price=$_POST['price']??''; $tag=trim($_POST['tag']??''); $image=trim($_POST['image']??''); $description=trim($_POST['description']??'');
if($name==='' || !is_numeric($price) || $price<0){$error='Enter a product name and valid price.';}else{$u=$conn->prepare('UPDATE products SET name=?,category=?,price=?,tag=?,image=?,description=? WHERE id=?');$u->execute([$name,$category,$price,$tag,$image,$description,$id]);header('Location: products.php?saved=1');exit;}
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Edit product | ShopEase</title><link rel="stylesheet" href="../style.css"></head><body class="admin-body"><main class="admin-form"><p class="eyebrow">SHOPEASE ADMIN</p><h1>Edit product</h1><p><a href="products.php">← Back to products</a></p><?php if(isset($error)): ?><p class="error-message"><?= e($error) ?></p><?php endif; ?><form method="post"><input type="hidden" name="id" value="<?= $id ?>"><label>Product name<input name="name" maxlength="150" required value="<?= e($product['name'] ?? '') ?>"></label>
<label>Category<select name="category" required><?php foreach(['Electronics','Accessories','Clothing','Home'] as $c): ?><option value="<?= e($c) ?>" <?= (($product['category']??'')===$c)?'selected':'' ?>><?= e($c) ?></option><?php endforeach; ?></select></label>
<label>Price (₹)<input type="number" name="price" min="0" step="0.01" required value="<?= e($product['price'] ?? '') ?>"></label>
<label>Tag<input name="tag" maxlength="60" value="<?= e($product['tag'] ?? '') ?>"></label>
<label>Image URL<input type="url" name="image" value="<?= e($product['image'] ?? '') ?>" placeholder="https://..."></label>
<label>Description<textarea name="description" rows="4"><?= e($product['description'] ?? '') ?></textarea></label><button class="button button-dark">Update product</button></form></main></body></html>