<?php
require_once __DIR__ . '/../config.php';
// Simple products listing with search and pagination
$q = $_GET['q'] ?? '';
$page = max(1, (int)($_GET['page'] ?? 1));
$limit = 6;
$offset = ($page-1)*$limit;
$params = [];
$sql = 'SELECT SQL_CALC_FOUND_ROWS * FROM products';
if ($q) {
    $sql .= ' WHERE name LIKE :q OR description LIKE :q';
    $params[':q'] = "%$q%";
}
$sql .= ' ORDER BY created_at DESC LIMIT :limit OFFSET :offset';
$stmt = $pdo->prepare($sql);
foreach ($params as $k=>$v) $stmt->bindValue($k,$v);
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = $pdo->query('SELECT FOUND_ROWS()')->fetchColumn();
$pages = ceil($total/$limit);
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Food Ordering - Home</title>
    <link rel="stylesheet" href="/food-ordering-php/public/css/styles.css">
</head>
<body>
<?php include __DIR__ . '/partials/header.php'; ?>
<main class="container">
    <div class="hero">
        <h1>Delicious food, delivered fast</h1>
        <form method="get" class="search-form">
            <input name="q" placeholder="Search dishes..." value="<?=htmlspecialchars($q)?>">
            <button>Search</button>
        </form>
    </div>
    <div class="grid">
        <?php foreach($products as $p): ?>
        <div class="card">
            <img src="/food-ordering-php/public/assets/food-placeholder.png" alt="food">
            <h3><?=htmlspecialchars($p['name'])?></h3>
            <p class="desc"><?=htmlspecialchars($p['description'])?></p>
            <div class="row-between">
                <strong>₹<?=number_format($p['price'],2)?></strong>
                <div>
                    <a class="btn" href="/food-ordering-php/public/product.php?id=<?=$p['id']?>">View</a>
                    <a class="btn ghost" href="/food-ordering-php/public/cart_add.php?id=<?=$p['id']?>">Add</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="pagination">
        <?php for($i=1;$i<=$pages;$i++): ?>
            <a class="<?= $i==$page? 'active':'' ?>" href="?q=<?=urlencode($q)?>&page=<?=$i?>"><?=$i?></a>
        <?php endfor; ?>
    </div>
</main>
<?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
