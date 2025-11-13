<?php
require "db.php";
session_start();
include "header.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: checkout.php");
    exit;
}

$user = $pdo->prepare("SELECT * FROM users WHERE id=?");
$user->execute([$_SESSION["user_id"]]);
$user = $user->fetch(PDO::FETCH_ASSOC);
?>

<h1>Resumen del pedido</h1>

<b>Nombre:</b> <?= $user["name"] ?><br>
<b>Email:</b> <?= $user["email"] ?><br>
<b>Dirección:</b> <?= $user["address"] ?><br><br>

<h2>Productos</h2>
<?php
foreach ($_SESSION["cart"] as $item) {
    $p = $pdo->prepare("SELECT * FROM products WHERE id=?");
    $p->execute([$item["id"]]);
    $prod = $p->fetch(PDO::FETCH_ASSOC);

    echo $item["quantity"]." x ".$prod["name"]."<br>";
}
?>

<br>
<form action="confirm_order_user.php" method="POST">
    <button>Confirmar compra</button>
</form>

<?php include "footer.php"; ?>
