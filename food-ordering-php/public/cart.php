<?php
require_once __DIR__ . '/../config.php';
$cart = $_SESSION['cart'] ?? [];
$items = [];
$total = 0;
if($cart) {
    $in = implode(',', array_fill(0,count($cart),'?'));
    $stmt = $pdo->prepare('SELECT * FROM products WHERE id IN ('.$in.')');
    $stmt->execute(array_keys($cart));
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach($rows as $r) {
        $r['qty'] = $cart[$r['id']];
        $r['subtotal'] = $r['qty'] * $r['price'];
        $total += $r['subtotal'];
        $items[] = $r;
    }
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Cart</title>
<link rel="stylesheet" href="/food-ordering-php/public/css/styles.css"></head><body>
<?php include __DIR__ . '/partials/header.php'; ?>
<main class="container">
    <h2>Your Cart</h2>
    <div class="card">
        <?php if(!$items): ?>
            <p>Your cart is empty. <a href="index.php">Shop now</a></p>
        <?php else: ?>
            <table class="cart-table">
                <thead><tr><th>Item</th><th>Price</th><th>Qty</th><th>Subtotal</th></tr></thead>
                <tbody>
                <?php foreach($items as $it): ?>
                    <tr>
                        <td><?=htmlspecialchars($it['name'])?></td>
                        <td>₹<?=number_format($it['price'],2)?></td>
                        <td><?=$it['qty']?></td>
                        <td>₹<?=number_format($it['subtotal'],2)?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <div class="row-between">
                <strong>Total: ₹<?=number_format($total,2)?></strong>
                <?php if(is_logged_in()): ?>
                    <a class="btn" href="checkout.php">Checkout</a>
                <?php else: ?>
                    <a class="btn" href="login.php">Login to Checkout</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</main>
<?php include __DIR__ . '/partials/footer.php'; ?></body></html>
