<?php
session_start();
require "conexao.php";

$user = $_POST["username"];
$pass = $_POST["password"];

// VALIDA USUÁRIO ATIVO
$sql = "SELECT * FROM usuario 
        WHERE username='$user' 
        AND password='$pass'
        AND status = true";

$resultado = pg_query($conn, $sql);

if ($linha = pg_fetch_assoc($resultado)) {

    $_SESSION["logado"] = true;
    $_SESSION["username"] = $user;

    // controle de tentativas
    if (!isset($_SESSION["tentativa"])) {
        $_SESSION["tentativa"] = 1;
    } else {
        $_SESSION["tentativa"]++;
    }

    header("Location: index.php");

} else {
    header("Location: login.php?msgerro=Login inválido!");
    exit();
}
?>