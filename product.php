<?php include 'header.php';
$id = $_GET["id"];
$stmt = $pdo->prepare("SELECT * FROM products WHERE id=?");
$stmt->execute([$id]);
$p = $stmt->fetch();
?>
<h1><?= $p["name"] ?></h1>
<img src="uploads/<?= $p["image"] ?>" width="200">
<p><?= $p["description"] ?></p>
<p><b><?= $p["price"] ?> €</b></p>
<form action="add_to_cart.php" method="POST">
    <input type="hidden" name="id" value="<?= $id ?>">
    <button type="submit">Añadir al carrito</button>
</form>
<?php include 'footer.php'; ?>