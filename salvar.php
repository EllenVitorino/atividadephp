<?php
include 'conexao.php';

$nome = pg_escape_string($conn, $_POST['nome']);
$preco = floatval($_POST['preco']);
$status = 'true';

$sql = "INSERT INTO produto (produtonome, produtopreco, produtostatus)
        VALUES ('$nome', $preco, $status)";

if (pg_query($conn, $sql)) {
    header("Location: produto.php");
    exit;
} else {
    echo "Erro ao salvar produto!";
}
?>