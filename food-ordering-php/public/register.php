<?php
require_once __DIR__ . '/../config.php';
$error='';
if($_SERVER['REQUEST_METHOD']==='POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass = $_POST['password'];
    if(!$name || !$email || !$pass) $error='All fields required';
    else {
        $h = password_hash($pass, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO users (name,email,password) VALUES (?,?,?)');
        try {
            $stmt->execute([$name,$email,$h]);
            header('Location: login.php'); exit;
        } catch(Exception $e) {
            $error = 'Email already exists';
        }
    }
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Register</title>
<link rel="stylesheet" href="/food-ordering-php/public/css/styles.css"></head><body>
<?php include __DIR__ . '/partials/header.php'; ?>
<main class="container auth">
    <h2>Create account</h2>
    <?php if($error): ?><div class="alert"><?=$error?></div><?php endif; ?>
    <form method="post" class="card">
        <label>Name <input name="name" required></label>
        <label>Email <input name="email" type="email" required></label>
        <label>Password <input name="password" type="password" required></label>
        <button class="btn">Register</button>
    </form>
</main>
<?php include __DIR__ . '/partials/footer.php'; ?></body></html>
