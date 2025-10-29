<?php
require_once __DIR__ . '/../config.php';
if(!is_admin()) { header('Location: /food-ordering-php/public/login.php'); exit; }
// handle delete
if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare('DELETE FROM products WHERE id=?')->execute([$id]);
    header('Location: products.php');
}
$stmt = $pdo->query('SELECT * FROM products ORDER BY created_at DESC');
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html><html><head><meta charset="utf-8"><title>Manage Products</title>
<link rel="stylesheet" href="/food-ordering-php/public/css/styles.css"></head><body>
<header class="site-header"><div class="brand"><a href="/food-ordering-php/public">FoodX</a></div>
<nav><a href="/food-ordering-php/admin">Dashboard</a><a href="/food-ordering-php/admin/products.php">Products</a><a href="/food-ordering-php/admin/orders.php">Orders</a><a href="/food-ordering-php/public/logout.php">Logout</a></nav></header>
<main class="container">
    <h2>Products <a class="btn" href="product_add.php">Add</a></h2>
    <div class="card">
        <table class="cart-table">
            <thead><tr><th>ID</th><th>Name</th><th>Price</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach($products as $p): ?>
                <tr><td><?=$p['id']?></td><td><?=htmlspecialchars($p['name'])?></td><td>₹<?=number_format($p['price'],2)?></td>
                <td><a class="btn ghost" href="product_edit.php?id=<?=$p['id']?>">Edit</a>
                <a class="btn danger" href="?delete=<?=$p['id']?>" onclick="return confirm('Delete?')">Delete</a></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>
</body></html>
