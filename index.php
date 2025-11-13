<?php include 'header.php';

$categories = $pdo->query("SELECT * FROM categories")->fetchAll();

foreach($categories as $cat){
    echo '<div class="category">
            <img src="uploads/'.$cat['image'].'" width="120">
            <a href="category.php?id='.$cat['id'].'">'.$cat['name'].'</a>
          </div>';
}

include 'footer.php'; ?>