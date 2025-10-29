<?php
require_once __DIR__ . '/../config.php';
if(!is_logged_in()) { header('Location: login.php'); exit; }
if(is_admin()) {
    $stmt = $pdo->query('SELECT o.*, u.name as user_name FROM orders o JOIN users u ON u.id=o.user_id ORDER BY o.created_at DESC');
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $stmt = $pdo->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC');
    $stmt->execute([$_SESSION['user']['id']]);
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Orders</title>
<link rel="stylesheet" href="/food-ordering-php/public/css/styles.css"></head><body>
<?php include __DIR__ . '/partials/header.php'; ?>
<main class="container">
    <h2>Orders</h2>
    <div class="card">
        <?php if(!$orders): ?>
            <p>No orders yet.</p>
        <?php else: ?>
            <table class="cart-table">
                <thead><tr><th>#</th><th>User</th><th>Total</th><th>Status</th><th>Date</th></tr></thead>
                <tbody>
                <?php foreach($orders as $o): ?>
                    <tr>
                        <td><?= $o['id'] ?></td>
                        <td><?= htmlspecialchars($o['user_name'] ?? ($_SESSION['user']['name'] ?? 'You')) ?></td>
                        <td>₹<?=number_format($o['total'],2)?></td>
                        <td><?=htmlspecialchars($o['status'])?></td>
                        <td><?=htmlspecialchars($o['created_at'])?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</main>
<?php include __DIR__ . '/partials/footer.php'; ?></body></html>
