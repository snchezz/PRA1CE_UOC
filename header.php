<?php
session_start();
require 'db.php';

$count = 0;
if(isset($_SESSION["cart"])) {
    $count = array_sum(array_column($_SESSION["cart"], "quantity"));
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Tienda PHP</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <nav>
    <a href="index.php">Home</a>

    <?php
    // Obtener categorías dinámicamente
    $cats = $pdo->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);

    foreach($cats as $c){
        echo '<a href="category.php?id='.$c['id'].'">'.$c['name'].'</a>';
    }
    ?>

    <a class="cart" href="cart.php">🛒 (<?= $count ?>)</a>

    <!-- Zona de usuario -->
    <span style="margin-left:20px;">

    <?php if(isset($_SESSION["user_id"])): ?>
        <span style="color:white;">👤 Hola <?= $_SESSION["user_name"]; ?></span>
        <a href="logout.php">Logout</a>

    <?php else: ?>
        <a href="login_user.php">Login</a>
        <a href="register.php">Registro</a>
    <?php endif; ?>

    </span>

  </nav>
</header>

<main>
