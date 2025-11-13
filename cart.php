<?php include 'header.php';
if(!isset($_SESSION["cart"]) || empty($_SESSION["cart"])){
    echo "<h2>Carrito vacío</h2>";
    include 'footer.php'; exit;
}
echo "<h1>Carrito</h1>";
foreach($_SESSION["cart"] as $item){
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id=?");
    $stmt->execute([$item["id"]]);
    $p = $stmt->fetch();
    echo '<div class="product">
            <img src="uploads/'.$p['image'].'" width="80">
            '.$p['name'].' x '.$item["quantity"].'
            <a href="remove_from_cart.php?id='.$p['id'].'">Eliminar</a>
          </div>';
}
echo '<br><a href="checkout.php"><button>Checkout</button></a>';
include 'footer.php'; ?>