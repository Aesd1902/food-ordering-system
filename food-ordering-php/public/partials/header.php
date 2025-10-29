<?php
$user = $_SESSION['user'] ?? null;
?>
<header class="site-header">
    <div class="brand"><a href="/food-ordering-php/public">FoodX</a></div>
    <nav>
        <a href="/food-ordering-php/public">Home</a>
        <a href="/food-ordering-php/public/orders.php">My Orders</a>
        <?php if(!$user): ?>
            <a href="/food-ordering-php/public/login.php">Login</a>
            <a href="/food-ordering-php/public/register.php" class="btn">Register</a>
        <?php else: ?>
            <span class="muted">Hi, <?=htmlspecialchars($user['name'])?></span>
            <?php if($user['role'] === 'admin'): ?>
                <a href="/food-ordering-php/admin">Admin</a>
            <?php endif; ?>
            <a href="/food-ordering-php/public/cart.php">Cart (<?=(int)($_SESSION['cart_count']??0)?>)</a>
            <a href="/food-ordering-php/public/logout.php">Logout</a>
        <?php endif; ?>
    </nav>
</header>
