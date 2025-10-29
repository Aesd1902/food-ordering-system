<?php
require_once __DIR__ . '/../config.php';
if(!is_logged_in()) { header('Location: login.php'); exit; }
$cart = $_SESSION['cart'] ?? [];
if(!$cart){ header('Location: cart.php'); exit; }
$items = [];
$total = 0;
$in = implode(',', array_fill(0,count($cart),'?'));
$stmt = $pdo->prepare('SELECT * FROM products WHERE id IN ('.$in.')');
$stmt->execute(array_keys($cart));
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach($rows as $r) {
    $r['qty'] = $cart[$r['id']];
    $r['subtotal'] = $r['qty']*$r['price'];
    $total += $r['subtotal'];
    $items[] = $r;
}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST') {
    $addr = trim($_POST['address']);
    if(!$addr) $error='Address required';
    else {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare('INSERT INTO orders (user_id,total,address) VALUES (?,?,?)');
        $stmt->execute([$_SESSION['user']['id'],$total,$addr]);
        $oid = $pdo->lastInsertId();
        $stmt = $pdo->prepare('INSERT INTO order_items (order_id,product_id,qty,price) VALUES (?,?,?,?)');
        foreach($items as $it) {
            $stmt->execute([$oid,$it['id'],$it['qty'],$it['price']]);
        }
        $pdo->commit();
        unset($_SESSION['cart']);
        $_SESSION['cart_count'] = 0;
        header('Location: orders.php'); exit;
    }
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Checkout</title>
<link rel="stylesheet" href="/food-ordering-php/public/css/styles.css"></head><body>
<?php include __DIR__ . '/partials/header.php'; ?>
<main class="container auth">
    <h2>Checkout</h2>
    <?php if($error): ?><div class="alert"><?=$error?></div><?php endif; ?>
    <div class="card">
        <p><strong>Total:</strong> ₹<?=number_format($total,2)?></p>
        <form method="post">
            <label>Address<textarea name="address" required></textarea></label>
            <button class="btn">Place Order</button>
        </form>
    </div>
</main>
<?php include __DIR__ . '/partials/footer.php'; ?></body></html>
