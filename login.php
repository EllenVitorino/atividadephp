<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>

<h2>Login</h2>

<?php
if (isset($_GET["msgerro"])) {
    echo "<p style='color:red'>" . $_GET["msgerro"] . "</p>";
}
?>

<form action="validar.php" method="post">
    Usuário: <input type="text" name="username" required><br><br>
    Senha: <input type="password" name="password" required><br><br>
    <button type="submit">Entrar</button>
</form>

</body>
</html>