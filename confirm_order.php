<?php
require 'db.php'; session_start();
$d = $_SESSION["checkout"];
$stmt = $pdo->prepare("INSERT INTO orders(user_type,name,email,password,address)
VALUES(?,?,?,?,?)");
$stmt->execute([
$d["type"], $d["name"]??null, $d["email"],
isset($d["password"])?md5($d["password"]):null, $d["address"]
]);
$order_id=$pdo->lastInsertId();
foreach($_SESSION["cart"] as $item){
$pdo->prepare("INSERT INTO order_items(order_id,product_id,quantity)
VALUES(?,?,?)")->execute([$order_id,$item["id"],$item["quantity"]]);
}
unset($_SESSION["cart"]); unset($_SESSION["checkout"]);
echo "Pedido confirmado ID $order_id"; ?>