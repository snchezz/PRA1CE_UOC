<?php
include 'header.php';

// Si el usuario ya está logueado, saltar el formulario
if (isset($_SESSION["user_id"])) {
    header("Location: summary_user.php");
    exit;
}
?>
<h1>Checkout</h1>

<h2>Invitado</h2>
<form method="POST" action="summary.php">
    <input type="hidden" name="type" value="guest">
    Email: <input name="email"><br><br>
    Dirección: <textarea name="address"></textarea><br><br>
    <button>Continuar como invitado</button>
</form>

<hr><br>

<h2>Registrado</h2>
<form method="POST" action="summary.php">
    <input type="hidden" name="type" value="registered">
    Nombre: <input name="name"><br><br>
    Email: <input name="email"><br><br>
    Password: <input type="password" name="password"><br><br>
    Dirección: <textarea name="address"></textarea><br><br>
    <button>Continuar registrado</button>
</form>

<?php include 'footer.php'; ?>
