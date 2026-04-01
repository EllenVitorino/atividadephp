<?php
session_start();

if (!isset($_SESSION["logado"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Home</title>
</head>
<body>

<?php include "menu.php"; ?>

<h2>Bem-vindo, <?php echo $_SESSION["username"]; ?></h2>

<p>Tentativas: <?php echo $_SESSION["tentativa"]; ?></p>

</body>
</html>