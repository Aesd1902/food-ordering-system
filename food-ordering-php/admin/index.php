<?php
require_once __DIR__ . '/../config.php';
if(!is_admin()) { header('Location: /food-ordering-php/public/login.php'); exit; }
// Simple stats
$users = $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$products = $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
$orders = $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn();
?>
<!doctype html><html><head><meta charset="utf-8"><title>Admin Dashboard</title>
<link rel="stylesheet" href="/food-ordering-php/public/css/styles.css"></head><body>
<header class="site-header"><div class="brand"><a href="/food-ordering-php/public">FoodX</a></div>
<nav><a href="/food-ordering-php/admin">Dashboard</a><a href="/food-ordering-php/admin/products.php">Products</a><a href="/food-ordering-php/admin/orders.php">Orders</a><a href="/food-ordering-php/public/logout.php">Logout</a></nav></header>
<main class="container">
    <h2>Admin Dashboard</h2>
    <div class="cards">
        <div class="stat card"><h3><?= $users ?></h3><p>Users</p></div>
        <div class="stat card"><h3><?= $products ?></h3><p>Products</p></div>
        <div class="stat card"><h3><?= $orders ?></h3><p>Orders</p></div>
    </div>
</main>
</body></html>
