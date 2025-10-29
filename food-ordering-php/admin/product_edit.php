<?php
require_once __DIR__ . '/../config.php';
if(!is_admin()) { header('Location: /food-ordering-php/public/login.php'); exit; }
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM products WHERE id=?'); $stmt->execute([$id]); $p = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$p) { header('Location: products.php'); exit; }
$error='';
if($_SERVER['REQUEST_METHOD']==='POST') {
    $name = trim($_POST['name']); $desc = trim($_POST['description']); $price = (float)$_POST['price'];
    $pdo->prepare('UPDATE products SET name=?,description=?,price=? WHERE id=?')->execute([$name,$desc,$price,$id]);
    header('Location: products.php'); exit;
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Edit Product</title>
<link rel="stylesheet" href="/food-ordering-php/public/css/styles.css"></head><body>
<header class="site-header"><div class="brand"><a href="/food-ordering-php/public">FoodX</a></div>
<nav><a href="/food-ordering-php/admin">Dashboard</a><a href="/food-ordering-php/admin/products.php">Products</a><a href="/food-ordering-php/admin/orders.php">Orders</a><a href="/food-ordering-php/public/logout.php">Logout</a></nav></header>
<main class="container auth">
    <h2>Edit Product</h2>
    <?php if($error): ?><div class="alert"><?=$error?></div><?php endif; ?>
    <form method="post" class="card">
        <label>Name <input name="name" value="<?=htmlspecialchars($p['name'])?>" required></label>
        <label>Description <textarea name="description"><?=htmlspecialchars($p['description'])?></textarea></label>
        <label>Price <input name="price" type="number" step="0.01" value="<?=$p['price']?>" required></label>
        <button class="btn">Save</button>
    </form>
</main>
</body></html>
