<?php
require_once __DIR__ . '/../config.php';
$error='';
if($_SERVER['REQUEST_METHOD']==='POST') {
    $email = trim($_POST['email']);
    $pass = $_POST['password'];
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $u = $stmt->fetch(PDO::FETCH_ASSOC);
    if($u && password_verify($pass, $u['password'])) {
        unset($u['password']);
        $_SESSION['user'] = $u;
        // cart count
        $_SESSION['cart_count'] = array_sum($_SESSION['cart'] ?? []);
        header('Location: index.php'); exit;
    } else $error = 'Invalid credentials';
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Login</title>
<link rel="stylesheet" href="/food-ordering-php/public/css/styles.css"></head><body>
<?php include __DIR__ . '/partials/header.php'; ?>
<main class="container auth">
    <h2>Login</h2>
    <?php if($error): ?><div class="alert"><?=$error?></div><?php endif; ?>
    <form method="post" class="card">
        <label>Email <input name="email" type="email" required></label>
        <label>Password <input name="password" type="password" required></label>
        <button class="btn">Login</button>
    </form>
</main>
<?php include __DIR__ . '/partials/footer.php'; ?></body></html>
