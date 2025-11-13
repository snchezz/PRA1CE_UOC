<?php require 'db.php'; session_start();
if(!isset($_SESSION["admin"])) die("No autorizado");
$orders=$pdo->query("SELECT * FROM orders ORDER BY id DESC")->fetchAll();
echo "<h1>Pedidos</h1>";
foreach($orders as $o){
echo "Pedido ".$o["id"]." - ".$o["user_type"]." <a href='order_detail.php?id=".$o["id"]."'>Ver</a><br>";
}