<?php
require 'db.php'; session_start();
if($_POST){
    $stmt=$pdo->prepare("SELECT * FROM admin WHERE username=? AND password=MD5(?)");
    $stmt->execute([$_POST["username"],$_POST["password"]]);
    if($stmt->rowCount()==1){ $_SESSION["admin"]=true; header("Location: admin.php"); }
    else echo "Login incorrecto";
}
?>
<form method="POST">
<input name="username" placeholder="usuario"><br>
<input name="password" type="password"><br>
<button>Entrar</button>
</form>