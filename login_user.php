<?php
require "db.php";
session_start();

if ($_POST) {
    $email = $_POST["email"];
    $pass = md5($_POST["password"]);

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email=? AND password=?");
    $stmt->execute([$email, $pass]);

    if ($stmt->rowCount() == 1) {
        $u = $stmt->fetch();
        $_SESSION["user_id"] = $u["id"];
        $_SESSION["user_name"] = $u["name"];

        header("Location: index.php");
        exit;
    } else {
        $error = "Datos incorrectos";
    }
}
?>

<h1>Iniciar sesión</h1>

<?php if (isset($error)) echo "<p style='color:red'>$error</p>"; ?>

<form method="POST">
    Email: <input name="email"><br>
    Contraseña: <input type="password" name="password"><br>
    <button>Entrar</button>
</form>

<a href="register.php">Registrarme</a>
