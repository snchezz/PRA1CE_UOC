<?php
require "db.php";
session_start();

if ($_POST) {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $pass = md5($_POST["password"]);
    $address = $_POST["address"];

    // Comprobar email duplicado
    $check = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $check->execute([$email]);

    if ($check->rowCount() > 0) {
        $error = "El email ya está registrado.";
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO users(name,email,password,address) 
            VALUES(?,?,?,?)
        ");
        $stmt->execute([$name, $email, $pass, $address]);

        $_SESSION["user_id"] = $pdo->lastInsertId();
        $_SESSION["user_name"] = $name;

        header("Location: index.php");
        exit;
    }
}
?>

<h1>Registro</h1>

<?php if (isset($error)) echo "<p style='color:red'>$error</p>"; ?>

<form method="POST">
    Nombre: <input name="name"><br>
    Email: <input name="email"><br>
    Contraseña: <input type="password" name="password"><br>
    Dirección: <textarea name="address"></textarea><br>
    <button>Registrarme</button>
</form>

<a href="login_user.php">¿Ya tienes cuenta? Inicia sesión</a>
