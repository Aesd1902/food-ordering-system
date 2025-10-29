<?php
require_once __DIR__ . '/../config.php';
$id = (int)($_GET['id'] ?? 0);
if(!$id) { header('Location: index.php'); exit; }
if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
$_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
$_SESSION['cart_count'] = array_sum($_SESSION['cart']);
header('Location: cart.php');
