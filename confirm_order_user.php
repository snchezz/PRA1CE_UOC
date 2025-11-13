<?php
require "db.php";
session_start();

$u = $pdo->prepare("SELECT * FROM users WHERE id=?");
$u->execute([$_SESSION["user_id"]]);
$user = $u->fetch(PDO::FETCH_ASSOC);

$stmt = $pdo->prepare("
INSERT INTO orders(user_type,name,email,password,address)
VALUES ('registered', ?, ?, NULL, ?)
");

$stmt->execute([
    $user["name"],
    $user["email"],
    $user["address"]
]);

$order_id = $pdo->lastInsertId();

foreach($_SESSION["cart"] as $item){
    $pdo->prepare("
        INSERT INTO order_items(order_id,product_id,quantity)
        VALUES(?,?,?)
    ")->execute([$order_id,$item["id"],$item["quantity"]]);
}

unset($_SESSION["cart"]);

echo "Pedido confirmado. ID: $order_id";
