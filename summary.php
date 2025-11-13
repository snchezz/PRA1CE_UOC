<?php include 'header.php';
$_SESSION["checkout"] = $_POST;
$d = $_POST;
?>
<h1>Resumen</h1>
<?php
foreach($d as $k=>$v) echo "<b>$k:</b> $v<br>";
echo "<h2>Productos</h2>";
foreach($_SESSION["cart"] as $item){
    $stmt=$pdo->prepare("SELECT * FROM products WHERE id=?");
    $stmt->execute([$item["id"]]);
    $p=$stmt->fetch();
    echo $item["quantity"]." x ".$p["name"]."<br>";
}
?>
<form action="confirm_order.php" method="POST">
<button>Confirmar</button>
</form>
<?php include 'footer.php'; ?>