<?php
require_once __DIR__ . '/../config.php';
if(!is_admin()) { header('Location: /food-ordering-php/public/login.php'); exit; }
$error='';
if($_SERVER['REQUEST_METHOD']==='POST') {
    $name = trim($_POST['name']); $desc = trim($_POST['description']); $price = (float)$_POST['price'];
    if(!$name) $error='Name required';
    else {
        $pdo->prepare('INSERT INTO products (name,description,price) VALUES (?,?,?)')->execute([$name,$desc,$price]);
        header('Location: products.php'); exit;
    }
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Add Product</title>
<link rel="stylesheet" href="/food-ordering-php/public/css/styles.css"></head><body>
<header class="site-header"><div class="brand"><a href="/food-ordering-php/public">FoodX</a></div>
<nav><a href="/food-ordering-php/admin">Dashboard</a><a href="/food-ordering-php/admin/products.php">Products</a><a href="/food-ordering-php/admin/orders.php">Orders</a><a href="/food-ordering-php/public/logout.php">Logout</a></nav></header>
<main class="container auth">
    <h2>Add Product</h2>
    <?php if($error): ?><div class="alert"><?=$error?></div><?php endif; ?>
    <form method="post" class="card">
        <label>Name <input name="name" required></label>
        <label>Description <textarea name="description"></textarea></label>
        <label>Price <input name="price" type="number" step="0.01" required></label>
        <button class="btn">Add</button>
    </form>
</main>
</body></html>
