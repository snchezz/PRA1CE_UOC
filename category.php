<?php include 'header.php';
$id = $_GET["id"];
$cat = $pdo->prepare("SELECT * FROM categories WHERE id=?");
$cat->execute([$id]);
$cat = $cat->fetch();
echo "<h1>".$cat['name']."</h1>";
$stmt = $pdo->prepare("SELECT * FROM products WHERE category_id=?");
$stmt->execute([$id]);
foreach($stmt as $p){
    echo '<div class="product">
            <img src="uploads/'.$p['image'].'" width="120">
            <a href="product.php?id='.$p['id'].'">'.$p['name'].'</a>
          </div>';
}
include 'footer.php'; ?>