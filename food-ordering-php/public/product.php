<?php
require_once __DIR__ . '/../config.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
$stmt->execute([$id]);
$p = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$p) {
    header('Location: index.php'); exit;
}
?>
<!doctype html><html><head>
<meta charset="utf-8"><title><?=htmlspecialchars($p['name'])?></title>
<link rel="stylesheet" href="/food-ordering-php/public/css/styles.css">
</head><body>
<?php include __DIR__ . '/partials/header.php'; ?>
<main class="container">
    <div class="product-detail">
        <img src="/food-ordering-php/public/assets/food-placeholder.png" alt="food">
        <div class="info">
            <h2><?=htmlspecialchars($p['name'])?></h2>
            <p><?=nl2br(htmlspecialchars($p['description']))?></p>
            <p class="price">₹<?=number_format($p['price'],2)?></p>
            <a class="btn" href="/food-ordering-php/public/cart_add.php?id=<?=$p['id']?>">Add to Cart</a>
        </div>
    </div>
</main>
<?php include __DIR__ . '/partials/footer.php'; ?>
</body></html>
