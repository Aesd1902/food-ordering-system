<?php
require_once __DIR__ . '/../config.php';
if(!is_admin()) { header('Location: /food-ordering-php/public/login.php'); exit; }
$stmt = $pdo->query('SELECT o.*, u.name as user_name FROM orders o JOIN users u ON u.id=o.user_id ORDER BY o.created_at DESC');
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html><html><head><meta charset="utf-8"><title>Orders</title>
<link rel="stylesheet" href="/food-ordering-php/public/css/styles.css"></head><body>
<header class="site-header"><div class="brand"><a href="/food-ordering-php/public">FoodX</a></div>
<nav><a href="/food-ordering-php/admin">Dashboard</a><a href="/food-ordering-php/admin/products.php">Products</a><a href="/food-ordering-php/admin/orders.php">Orders</a><a href="/food-ordering-php/public/logout.php">Logout</a></nav></header>
<main class="container">
    <h2>Orders</h2>
    <div class="card">
        <table class="cart-table">
            <thead><tr><th>ID</th><th>User</th><th>Total</th><th>Status</th><th>Date</th></tr></thead>
            <tbody>
            <?php foreach($orders as $o): ?>
                <tr><td><?=$o['id']?></td><td><?=htmlspecialchars($o['user_name'])?></td><td>₹<?=number_format($o['total'],2)?></td><td><?=htmlspecialchars($o['status'])?></td><td><?=htmlspecialchars($o['created_at'])?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>
</body></html>
